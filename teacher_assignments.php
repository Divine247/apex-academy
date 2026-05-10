<?php
require_once __DIR__ . '/auth/check.php';
require_once __DIR__ . '/models/Assignment.php';
require_once __DIR__ . '/models/Subject.php';
require_once __DIR__ . '/models/Grade.php';
require_once __DIR__ . '/models/Activity.php';
require_once __DIR__ . '/config/db.php';

require_role_name('Teacher');
$user = auth_get_current_user();
if (!$user) {
  echo "DEBUG: User not found in session. Please <a href='login.php'>login again</a>.";
  exit;
}

$userRole = User::roleName($pdo, (int)$user['role_id']);
if ($userRole !== 'Teacher') {
  echo "DEBUG: Your role is '{$userRole}', not 'Teacher'. Your dashboard is: " . strtolower($userRole) . "_dashboard.php";
  exit;
}

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $subject_id = (int)($_POST['subject_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $due_date = trim($_POST['due_date'] ?? '');
        
        // Format datetime
        if ($due_date && strpos($due_date, 'T') !== false) {
            $due_date = str_replace('T', ' ', $due_date) . ':00';
        }
        
        if (!$subject_id || !$title) {
            $message = 'Subject and title are required';
            $messageType = 'danger';
        } else {
            try {
                $aid = Assignment::create(
                    $pdo, 
                    $subject_id, 
                    $title, 
                    $description, 
                    $due_date ?: null, 
                    $user ? (int)$user['id'] : null
                );
                
                if (!empty($aid) && $user) {
                    Activity::log($pdo, $user['id'], $user['name'], 'create', 
                        "Created assignment: {$title}", 'assignment', $aid);
                    $message = 'Assignment created successfully!';
                    $messageType = 'success';
                }
            } catch (Exception $e) {
                $message = 'Error creating assignment: ' . $e->getMessage();
                $messageType = 'danger';
            }
        }
    } elseif ($action === 'grade') {
    $assignment_id = (int)($_POST['assignment_id'] ?? 0);
    $student_id = (int)($_POST['student_id'] ?? 0);
    $gradeVal = trim($_POST['grade'] ?? '');
    $feedback = trim($_POST['feedback'] ?? '');
    
    if (!$assignment_id) {
        $message = 'Assignment ID is required';
        $messageType = 'danger';
    } elseif (!$student_id) {
        $message = 'Student ID is required';
        $messageType = 'danger';
    } else {
        try {
            // First, get the student role ID
            $roleStmt = $pdo->prepare("SELECT id FROM roles WHERE name = 'Student' OR name = 'student' LIMIT 1");
            $roleStmt->execute();
            $studentRole = $roleStmt->fetch();
            $studentRoleId = $studentRole ? (int)$studentRole['id'] : 4;
            
            // Check if student exists with the correct role
            $studentCheck = $pdo->prepare('SELECT id, name, role_id FROM users WHERE id = :id');
            $studentCheck->execute(['id' => $student_id]);
            $student = $studentCheck->fetch();
            
            if (!$student) {
                $message = 'No user found with ID: ' . $student_id;
                $messageType = 'danger';
            } elseif ((int)$student['role_id'] !== $studentRoleId) {
                // Get actual role name for error message
                $roleNameStmt = $pdo->prepare('SELECT name FROM roles WHERE id = :id');
                $roleNameStmt->execute(['id' => $student['role_id']]);
                $roleName = $roleNameStmt->fetchColumn();
                
                $message = 'User ' . htmlspecialchars($student['name']) . ' is a ' . ($roleName ?: 'non-student') . ', not a student. Please use a student ID.';
                $messageType = 'danger';
            } else {
                // Valid student - save the grade
                $gid = Grade::upsert($pdo, $assignment_id, $student_id, 
                    $gradeVal !== '' ? $gradeVal : null, 
                    $feedback
                );
                
                if ($gid && $user) {
                    Activity::log($pdo, $user['id'], $user['name'], 'update', 
                        "Graded student {$student['name']} (ID: {$student_id}) for assignment {$assignment_id}", 
                        'grade', $gid);
                    $message = 'Grade saved successfully for ' . htmlspecialchars($student['name']);
                    $messageType = 'success';
                } else {
                    $message = 'Failed to save grade';
                    $messageType = 'danger';
                }
            }
        } catch (PDOException $e) {
            $message = 'Database error: ' . $e->getMessage();
            $messageType = 'danger';
        } catch (Exception $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}
    } elseif ($action === 'delete') {
        $aid = (int)($_POST['id'] ?? 0);
        if ($aid) {
            try {
                $ok = Assignment::delete($pdo, $aid);
                if ($ok && $user) {
                    Activity::log($pdo, $user['id'], $user['name'], 'delete', 
                        "Deleted assignment ID {$aid}", 'assignment', $aid);
                    $message = 'Assignment deleted successfully!';
                    $messageType = 'success';
                }
            } catch (Exception $e) {
                $message = 'Error deleting assignment';
                $messageType = 'danger';
            }
        }
    }
    
    // Store message in session
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $messageType;
    }
    header('Location: ' . app_url('teacher_assignments.php'));
    exit;


// Get flash messages
$message = $_SESSION['flash_message'] ?? '';
$messageType = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash_message'], $_SESSION['flash_type']);

$subjects = Subject::all($pdo);
$assignments = Assignment::allByTeacher($pdo, $user ? (int)$user['id'] : 0);

// Calculate stats
$totalAssignments = count($assignments);
$activeAssignments = array_filter($assignments, function($a) {
    return empty($a['due_date']) || strtotime($a['due_date']) > time();
});
$overdueAssignments = $totalAssignments - count($activeAssignments);

$page_title = 'Assignments - Teacher Dashboard';
$page_css = 'assets/css/admin.css';
$extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/teacher_sidebar.php';
?>

<div class="sidebar-overlay" data-toggle="sidebar"></div>
<div class="admin-topbar">
  <button class="btn btn-light d-lg-none me-2" data-toggle="sidebar"><i class="fa fa-bars"></i></button>
  <div class="d-flex justify-content-between align-items-center w-100">
    <h5 class="ms-2 mb-0">📝 My Assignments</h5>
    <div class="ms-auto d-flex align-items-center gap-2">
      <!-- ADD ASSIGNMENT BUTTON -->
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAssignmentModal">
        <i class="fa fa-plus-circle me-1"></i> Add Assignment
      </button>
    </div>
  </div>
</div>

<div class="admin-content">
  <div class="container-fluid">
    
    <!-- Flash Messages -->
    <?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
      <i class="fa fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
      <?php echo htmlspecialchars($message); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <div class="card-compact bg-white p-3 text-center">
          <div class="text-muted mb-1">Total Assignments</div>
          <div class="h3 text-primary"><?php echo $totalAssignments; ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-compact bg-white p-3 text-center">
          <div class="text-muted mb-1">Active</div>
          <div class="h3 text-success"><?php echo count($activeAssignments); ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-compact bg-white p-3 text-center">
          <div class="text-muted mb-1">Overdue</div>
          <div class="h3 text-danger"><?php echo $overdueAssignments; ?></div>
        </div>
      </div>
    </div>

    <!-- Search -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="search-filter">
        <input type="search" id="assignmentSearch" class="form-control" placeholder="Search assignments...">
      </div>
    </div>

    <!-- Assignments Table -->
    <div class="card-compact bg-white p-3">
      <?php if (empty($assignments)): ?>
        <div class="text-center py-5">
          <i class="fa fa-clipboard-list fa-4x text-muted mb-3"></i>
          <h5>No Assignments Yet</h5>
          <p class="text-muted">Create your first assignment for students</p>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAssignmentModal">
            <i class="fa fa-plus-circle me-1"></i> Add Assignment
          </button>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Title</th>
                <th>Subject</th>
                <th>Description</th>
                <th>Due Date</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($assignments as $a): 
                $isOverdue = !empty($a['due_date']) && strtotime($a['due_date']) < time();
              ?>
                <tr class="assignment-row">
                  <td><?php echo (int)$a['id']; ?></td>
                  <td>
                    <strong><?php echo htmlspecialchars($a['title']); ?></strong>
                  </td>
                  <td>
                    <span class="badge bg-info">
                      <?php echo htmlspecialchars($a['subject_title'] ?? 'N/A'); ?>
                    </span>
                  </td>
                  <td>
                    <small class="text-muted">
                      <?php echo htmlspecialchars(substr($a['description'] ?? 'No description', 0, 50)) . 
                        (strlen($a['description'] ?? '') > 50 ? '...' : ''); ?>
                    </small>
                  </td>
                  <td>
                    <?php if ($a['due_date']): ?>
                      <span class="<?php echo $isOverdue ? 'text-danger' : 'text-success'; ?>">
                        <i class="fa fa-calendar me-1"></i>
                        <?php echo date('M j, Y g:i A', strtotime($a['due_date'])); ?>
                      </span>
                    <?php else: ?>
                      <span class="text-muted">No due date</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($isOverdue): ?>
                      <span class="badge bg-danger">Overdue</span>
                    <?php else: ?>
                      <span class="badge bg-success">Active</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end">
                    <div class="btn-group btn-group-sm">
                      <button class="btn btn-outline-secondary grade-btn" 
                        data-assignment-id="<?php echo (int)$a['id']; ?>"
                        data-bs-toggle="modal" data-bs-target="#gradeModal"
                        title="Grade">
                        <i class="fa fa-pen"></i>
                      </button>
                      <form method="post" class="d-inline" onsubmit="return confirm('Delete this assignment?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo (int)$a['id']; ?>">
                        <button type="submit" class="btn btn-outline-danger" title="Delete">
                          <i class="fa fa-trash"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Create Assignment Modal -->
<div class="modal fade" id="createAssignmentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" class="modal-content">
      <input type="hidden" name="action" value="create">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">
          <i class="fa fa-plus-circle me-2"></i>Create New Assignment
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Subject <span class="text-danger">*</span></label>
            <select name="subject_id" class="form-select" required>
              <option value="">-- Select Subject --</option>
              <?php foreach ($subjects as $s): ?>
                <option value="<?php echo $s['id']; ?>">
                  <?php echo htmlspecialchars($s['title'] . ' (' . $s['code'] . ')'); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Assignment Title <span class="text-danger">*</span></label>
            <input name="title" class="form-control" placeholder="e.g., Chapter 5 Homework" required>
          </div>
          <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" 
              placeholder="Provide instructions and details about the assignment..."></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Due Date & Time</label>
            <input name="due_date" type="datetime-local" class="form-control">
            <small class="text-muted">When students must submit by</small>
          </div>
          <div class="col-md-6">
            <label class="form-label">Total Points</label>
            <input type="number" class="form-control" placeholder="e.g., 100" min="0" max="1000">
            <small class="text-muted">Maximum points for this assignment</small>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="fa fa-times me-1"></i>Cancel
        </button>
        <button type="submit" class="btn btn-primary">
          <i class="fa fa-check me-1"></i>Create Assignment
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Grade Modal -->
<div class="modal fade" id="gradeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" class="modal-content">
      <input type="hidden" name="action" value="grade">
      <input type="hidden" name="assignment_id" id="grade-assignment-id" value="">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">
          <i class="fa fa-pen me-2"></i>Grade Student
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Assignment</label>
          <input type="text" id="display-assignment-id" class="form-control" disabled>
        </div>
        
        <!-- Option 1: Student ID Input -->
        <div class="mb-3">
          <label class="form-label">Student ID <span class="text-danger">*</span></label>
          <input name="student_id" id="studentIdInput" class="form-control" 
                 required placeholder="Enter student ID number">
          <small class="text-muted">Enter the student's ID number to grade their work</small>
        </div>
        
        <!-- Option 2: Student Search (Optional) -->
        <div class="mb-3">
          <label class="form-label">Or Search Student</label>
          <input type="text" id="studentSearch" class="form-control" 
                 placeholder="Type student name to search...">
          <div id="studentSearchResults" class="list-group mt-2" style="display:none; max-height: 200px; overflow-y: auto;">
          </div>
        </div>
        
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Grade</label>
            <select name="grade" class="form-select">
              <option value="">Select grade...</option>
              <option value="A">A</option>
              <option value="A-">A-</option>
              <option value="B+">B+</option>
              <option value="B">B</option>
              <option value="B-">B-</option>
              <option value="C+">C+</option>
              <option value="C">C</option>
              <option value="C-">C-</option>
              <option value="D">D</option>
              <option value="F">F</option>
              <option value="Pass">Pass</option>
              <option value="Fail">Fail</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Score (optional)</label>
            <input type="number" class="form-control" placeholder="e.g., 85" 
                   min="0" max="100" id="scoreInput">
            <small class="text-muted">Numeric score out of 100</small>
          </div>
        </div>
        
        <div class="mb-3 mt-3">
          <label class="form-label">Feedback</label>
          <textarea name="feedback" class="form-control" rows="4" 
            placeholder="Provide constructive feedback about the student's work..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-warning">
          <i class="fa fa-save me-1"></i>Save Grade
        </button>
      </div>
    </form>
  </div>
</div>

<?php
$page_js = 'assets/js/teacher.js';
// ...existing code...
?>

<!-- JavaScript must be AFTER PHP closing tag -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Grade button handler
    var gradeButtons = document.querySelectorAll('.grade-btn');
    for (var i = 0; i < gradeButtons.length; i++) {
        gradeButtons[i].addEventListener('click', function() {
            var aid = this.getAttribute('data-assignment-id');
            var input = document.getElementById('grade-assignment-id');
            if (input) {
                input.value = aid;
            }
        });
    }
    
    // Search functionality
    var searchInput = document.getElementById('assignmentSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            var query = this.value.toLowerCase();
            var rows = document.querySelectorAll('.assignment-row');
            
            for (var j = 0; j < rows.length; j++) {
                var text = rows[j].textContent.toLowerCase();
                if (text.indexOf(query) > -1) {
                    rows[j].style.display = '';
                } else {
                    rows[j].style.display = 'none';
                }
            }
        });
    }

    // Student search functionality
var studentSearch = document.getElementById('studentSearch');
var studentResults = document.getElementById('studentSearchResults');
var studentIdInput = document.getElementById('studentIdInput');

if (studentSearch && studentResults && studentIdInput) {
    var searchTimeout;
    
    studentSearch.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        var query = this.value.trim();
        
        if (query.length < 2) {
            studentResults.style.display = 'none';
            return;
        }
        
        searchTimeout = setTimeout(function() {
            fetch('admin_api/users.php?q=' + encodeURIComponent(query) + '&role=4&per_page=10', {
                credentials: 'same-origin'
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.data && data.data.length > 0) {
                    studentResults.innerHTML = '';
                    studentResults.style.display = 'block';
                    
                    data.data.forEach(function(student) {
                        var item = document.createElement('a');
                        item.className = 'list-group-item list-group-item-action';
                        item.href = '#';
                        item.innerHTML = '<strong>' + student.name + '</strong> (ID: ' + student.id + ')';
                        item.addEventListener('click', function(e) {
                            e.preventDefault();
                            studentIdInput.value = student.id;
                            studentSearch.value = student.name + ' (ID: ' + student.id + ')';
                            studentResults.style.display = 'none';
                        });
                        studentResults.appendChild(item);
                    });
                } else {
                    studentResults.innerHTML = '<div class="list-group-item text-muted">No students found</div>';
                    studentResults.style.display = 'block';
                }
            })
            .catch(function(error) {
                console.error('Error searching students:', error);
            });
        }, 300);
    });
    
    // Hide results when clicking outside
    document.addEventListener('click', function(e) {
        if (e.target !== studentSearch && e.target !== studentResults) {
            studentResults.style.display = 'none';
        }
    });
}
    
    // Auto-hide alerts after 5 seconds
    var alerts = document.querySelectorAll('.alert');
    for (var k = 0; k < alerts.length; k++) {
        (function(alert) {
            setTimeout(function() {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    if (alert.parentNode) {
                        alert.parentNode.removeChild(alert);
                    }
                }, 500);
            }, 5000);
        })(alerts[k]);
    }
});
</script>

<style>
.assignment-row {
    transition: all 0.3s ease;
}
.assignment-row:hover {
    background-color: #f8f9fa;
}
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}
body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}
.site-content {
    flex: 1 0 auto;
}
footer {
    flex-shrink: 0;
}
</style>
';

include __DIR__ . '/includes/footer.php';
?>