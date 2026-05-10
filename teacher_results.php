<?php
require_once __DIR__ . '/auth/check.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Subject.php';
require_once __DIR__ . '/models/Activity.php';

// Direct auth check
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user = User::findById($pdo, (int)$_SESSION['user_id']);
if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$roleName = User::roleName($pdo, (int)$user['role_id']);
if ($roleName !== 'Teacher') {
    die('Access denied. Teachers only.');
}

$message = '';
$messageType = 'success';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_result') {
        $student_id = (int)($_POST['student_id'] ?? 0);
        $subject_id = (int)($_POST['subject_id'] ?? 0);
        $score = (float)($_POST['score'] ?? 0);
        $term = $_POST['term'] ?? 'First Term';
        $academic_year = $_POST['academic_year'] ?? date('Y');
        $remarks = trim($_POST['remarks'] ?? '');
        
        // Calculate grade letter
        $grade_letter = calculateGrade($score);
        
        if ($student_id && $subject_id && $score >= 0) {
            try {
                // Check if result already exists
                $check = $pdo->prepare("SELECT id FROM results WHERE student_id=? AND subject_id=? AND term=? AND academic_year=?");
                $check->execute([$student_id, $subject_id, $term, $academic_year]);
                $existing = $check->fetch();
                
                if ($existing) {
                    // Update
                    $stmt = $pdo->prepare("UPDATE results SET score=?, grade_letter=?, remarks=?, teacher_id=? WHERE id=?");
                    $stmt->execute([$score, $grade_letter, $remarks, $user['id'], $existing['id']]);
                    $message = 'Result updated successfully!';
                } else {
                    // Insert
                    $stmt = $pdo->prepare("INSERT INTO results (student_id, subject_id, teacher_id, score, grade_letter, term, academic_year, remarks) VALUES (?,?,?,?,?,?,?,?)");
                    $stmt->execute([$student_id, $subject_id, $user['id'], $score, $grade_letter, $term, $academic_year, $remarks]);
                    $message = 'Result added successfully!';
                }
                
                Activity::log($pdo, $user['id'], $user['name'], 'create', "Added result for student ID {$student_id}", 'result', $student_id);
                
            } catch (Exception $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'danger';
            }
        } else {
            $message = 'Please fill all required fields';
            $messageType = 'warning';
        }
        
        header('Location: teacher_results.php?msg=' . urlencode($message) . '&type=' . $messageType);
        exit;
    }
}

function calculateGrade($score) {
    if ($score >= 90) return 'A+';
    if ($score >= 80) return 'A';
    if ($score >= 70) return 'B';
    if ($score >= 60) return 'C';
    if ($score >= 50) return 'D';
    return 'F';
}

$message = $_GET['msg'] ?? '';
$messageType = $_GET['type'] ?? 'success';

// Get data
$subjects = Subject::all($pdo);

// Get students
$students = $pdo->query("SELECT id, name, email FROM users WHERE role_id = (SELECT id FROM roles WHERE name='Student' LIMIT 1) ORDER BY name")->fetchAll();

// Get all results by this teacher
$stmt = $pdo->prepare("
    SELECT r.*, u.name AS student_name, s.title AS subject_title 
    FROM results r 
    JOIN users u ON r.student_id = u.id 
    JOIN subjects s ON r.subject_id = s.id 
    WHERE r.teacher_id = ? 
    ORDER BY r.created_at DESC
");
$stmt->execute([$user['id']]);
$results = $stmt->fetchAll();

$page_title = 'Student Results - Teacher';
$page_css = 'assets/css/admin.css';
$extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">';
include __DIR__ . '/includes/header.php'; ?>
<style>.navbar.fixed-top{display:none!important}body{padding-top:0!important}</style>
<?php
include __DIR__ . '/includes/teacher_sidebar.php';
?>
<div class="sidebar-overlay" data-toggle="sidebar"></div>

<div class="admin-topbar" style="display:flex; justify-content:space-between; align-items:center; padding:15px 20px; background:white; border-radius:8px; margin-bottom:20px; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
  <div style="display:flex; align-items:center; gap:10px;">
    <button class="btn btn-light d-lg-none" data-toggle="sidebar"><i class="fa fa-bars"></i></button>
    <h5 style="margin:0; margin-left:60px;">⭐ Student Results</h5>
  </div>
  <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addResultModal" style="font-weight:600; padding:10px 25px;">
    <i class="fa fa-plus-circle me-2"></i> Add Result
  </button>
</div>

<!-- Floating Add Button -->
<div style="position:fixed; bottom:30px; right:30px; z-index:999;">
  <button class="btn btn-primary rounded-circle shadow-lg" data-bs-toggle="modal" data-bs-target="#addResultModal" 
    style="width:65px; height:65px; font-size:28px;" title="Add Result">
    <i class="fa fa-plus"></i>
  </button>
</div>

<div class="admin-content">
  <div class="container-fluid">
    
    <?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
      <?php echo htmlspecialchars($message); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <div class="card bg-white p-3 text-center">
          <div class="text-muted">Total Results</div>
          <div class="h3 text-primary"><?php echo count($results); ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card bg-white p-3 text-center">
          <div class="text-muted">Students Graded</div>
          <div class="h3 text-success">
            <?php echo count(array_unique(array_column($results, 'student_id'))); ?>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card bg-white p-3 text-center">
          <div class="text-muted">Subjects</div>
          <div class="h3 text-info">
            <?php echo count(array_unique(array_column($results, 'subject_id'))); ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Results Table -->
    <div class="card bg-white p-3">
      <?php if (empty($results)): ?>
        <div class="text-center py-5">
          <i class="fa fa-star fa-4x text-muted mb-3"></i>
          <h5>No Results Yet</h5>
          <p class="text-muted">Click "Add Result" to start recording student grades</p>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr><th>Student</th><th>Subject</th><th>Score</th><th>Grade</th><th>Term</th><th>Date</th></tr>
            </thead>
            <tbody>
              <?php foreach ($results as $r): ?>
              <tr>
                <td><strong><?php echo htmlspecialchars($r['student_name']); ?></strong></td>
                <td><?php echo htmlspecialchars($r['subject_title']); ?></td>
                <td><?php echo $r['score']; ?>%</td>
                <td><span class="badge bg-<?php echo $r['grade_letter'] >= 'A' ? 'success' : ($r['grade_letter'] >= 'C' ? 'warning' : 'danger'); ?>"><?php echo $r['grade_letter']; ?></span></td>
                <td><?php echo htmlspecialchars($r['term']); ?></td>
                <td><small><?php echo date('M j, Y', strtotime($r['created_at'])); ?></small></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Add Result Modal -->
<div class="modal fade" id="addResultModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" class="modal-content">
      <input type="hidden" name="action" value="add_result">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fa fa-plus-circle me-2"></i>Add Student Result</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Student <span class="text-danger">*</span></label>
          <select name="student_id" class="form-select" required>
            <option value="">-- Select Student --</option>
            <?php foreach ($students as $s): ?>
              <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name'] . ' (' . $s['email'] . ')'); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Subject <span class="text-danger">*</span></label>
          <select name="subject_id" class="form-select" required>
            <option value="">-- Select Subject --</option>
            <?php foreach ($subjects as $s): ?>
              <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['title']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Score (%) <span class="text-danger">*</span></label>
          <input type="number" name="score" class="form-control" min="0" max="100" step="0.01" placeholder="e.g., 85.5" required>
        </div>
        <div class="row mb-3">
          <div class="col">
            <label class="form-label">Term</label>
            <select name="term" class="form-select">
              <option>First Term</option>
              <option>Second Term</option>
              <option>Third Term</option>
            </select>
          </div>
          <div class="col">
            <label class="form-label">Academic Year</label>
            <input type="text" name="academic_year" class="form-control" value="<?php echo date('Y'); ?>">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Remarks</label>
          <textarea name="remarks" class="form-control" rows="2" placeholder="Optional remarks..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Result</button>
      </div>
    </form>
  </div>
</div>

<?php
$page_js = 'assets/js/teacher.js';
$extra_footer = '
<script>
document.addEventListener("DOMContentLoaded", function() {
  // Sidebar toggle
  var toggleBtns = document.querySelectorAll("[data-toggle=\"sidebar\"]");
  var sidebar = document.getElementById("teacher-sidebar");
  var overlay = document.querySelector(".sidebar-overlay");
  
  toggleBtns.forEach(function(btn) {
    btn.addEventListener("click", function() {
      sidebar.classList.toggle("show");
      if (overlay) overlay.classList.toggle("show");
    });
  });
  
  if (overlay) {
    overlay.addEventListener("click", function() {
      sidebar.classList.remove("show");
      overlay.classList.remove("show");
    });
  }
});
</script>
';

include __DIR__ . '/includes/footer.php';
?>