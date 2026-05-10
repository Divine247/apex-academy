<?php
// Start session first
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Subject.php';
require_once __DIR__ . '/models/SchoolClass.php';
require_once __DIR__ . '/models/Activity.php';

// Direct auth check (no redirects)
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
    $dashboards = [
        'Admin' => 'admin_dashboard.php',
        'Parent' => 'parent_dashboard.php',
        'Student' => 'student_dashboard.php'
    ];
    $redirect = isset($dashboards[$roleName]) ? $dashboards[$roleName] : 'login.php';
    header('Location: ' . $redirect);
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $day = $_POST['day'] ?? 'Mon';
        $start_time = $_POST['start_time'] ?? '08:00';
        $end_time = $_POST['end_time'] ?? '09:00';
        $subject_id = !empty($_POST['subject_id']) ? (int)$_POST['subject_id'] : null;
        $class_id = !empty($_POST['class_id']) ? (int)$_POST['class_id'] : null;
        
        try {
            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE timetable SET day=?, start_time=?, end_time=?, subject_id=?, class_id=? WHERE id=? AND teacher_id=?');
                $stmt->execute([$day, $start_time, $end_time, $subject_id, $class_id, $id, $user['id']]);
                if ($user) Activity::log($pdo, $user['id'], $user['name'], 'update', "Updated timetable slot", 'timetable', $id);
            } else {
                $stmt = $pdo->prepare('INSERT INTO timetable (teacher_id, day, start_time, end_time, subject_id, class_id) VALUES (?,?,?,?,?,?)');
                $stmt->execute([$user['id'], $day, $start_time, $end_time, $subject_id, $class_id]);
                $newId = (int)$pdo->lastInsertId();
                if ($newId && $user) Activity::log($pdo, $user['id'], $user['name'], 'create', "Added timetable slot", 'timetable', $newId);
            }
        } catch (Exception $e) {
            // Handle silently
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM timetable WHERE id=? AND teacher_id=?');
            $stmt->execute([$id, $user['id']]);
            if ($user) Activity::log($pdo, $user['id'], $user['name'], 'delete', "Deleted timetable slot", 'timetable', $id);
        }
    }
    
    // Redirect to prevent form resubmission
    header('Location: teacher_timetable.php');
    exit;
}

// Get data for display
$subjects = Subject::all($pdo);
$classes = SchoolClass::all($pdo);

// Get timetable slots
try {
    $stmt = $pdo->prepare("
        SELECT t.*, s.title AS subject_title, s.code AS subject_code, c.name AS class_name 
        FROM timetable t 
        LEFT JOIN subjects s ON t.subject_id = s.id 
        LEFT JOIN classes c ON t.class_id = c.id 
        WHERE t.teacher_id = ? 
        ORDER BY FIELD(t.day, 'Mon','Tue','Wed','Thu','Fri','Sat','Sun'), t.start_time
    ");
    $stmt->execute([$user['id']]);
    $slots = $stmt->fetchAll();
} catch (Exception $e) {
    $slots = [];
    $tableError = 'Timetable table not found. Please run setup_database.php to create it.';
}

// Prepare weekly timetable data
$days = ['Mon' => 'Monday', 'Tue' => 'Tuesday', 'Wed' => 'Wednesday', 'Thu' => 'Thursday', 'Fri' => 'Friday'];
$timeSlots = [];
for ($h = 8; $h <= 17; $h++) {
    $timeSlots[] = sprintf('%02d:00', $h);
}

// Colors for subjects
$subjectColors = ['#e3f2fd', '#fce4ec', '#e8f5e9', '#fff3e0', '#f3e5f5', '#e0f2f1', '#fbe9e7', '#e8eaf6'];

// Page setup
$page_title = 'My Timetable';
$page_css = 'assets/css/admin.css';
$extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">';
include __DIR__ . '/includes/header.php'; ?>
<style>.navbar.fixed-top{display:none!important}body{padding-top:0!important}</style>
<?php
include __DIR__ . '/includes/teacher_sidebar.php';
?>
<div class="sidebar-overlay" data-toggle="sidebar"></div>

<div class="admin-topbar" style="display: flex; justify-content: space-between; align-items: center; padding: 10px 20px; background: white; border-radius: 8px; margin-bottom: 20px;">
  <button class="btn btn-light d-lg-none me-2" data-toggle="sidebar"><i class="fa fa-bars"></i></button>
  <h5 style="margin:0; margin-left:60px;">📅 My Timetable</h5>
  <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#slotModal" style="white-space: nowrap; padding: 8px 16px; font-weight: 500;">
    <i class="fa fa-plus-circle me-1"></i> Add Slot
  </a>
</div>

<!-- Floating Add Button (visible on all screens) -->
<div style="position: fixed; bottom: 30px; right: 30px; z-index: 999;">
  <button class="btn btn-primary btn-lg rounded-circle shadow-lg" data-bs-toggle="modal" data-bs-target="#slotModal" 
    style="width: 60px; height: 60px; font-size: 24px;" title="Add Timetable Slot">
    <i class="fa fa-plus"></i>
  </button>
</div>

<div class="admin-content">
  <div class="container-fluid">
    
    <?php if (isset($tableError)): ?>
      <div class="alert alert-warning">
        <i class="fa fa-exclamation-triangle me-2"></i>
        <?php echo $tableError; ?>
      </div>
    <?php else: ?>

    <!-- Weekly Calendar Grid -->
    <div class="card-compact bg-white p-3 mb-4">
      <h5 class="mb-3">Weekly Schedule</h5>
      <div class="table-responsive">
        <table class="table table-bordered timetable-grid">
          <thead>
            <tr class="text-center bg-dark text-white">
              <th style="width:80px;">Time</th>
              <th>Monday</th>
              <th>Tuesday</th>
              <th>Wednesday</th>
              <th>Thursday</th>
              <th>Friday</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($timeSlots as $time): ?>
            <tr>
              <td class="text-center align-middle fw-bold bg-light time-cell">
                <?php echo $time; ?>
              </td>
              <?php 
              $dayKeys = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
              foreach ($dayKeys as $day): 
                $foundSlot = null;
                foreach ($slots as $slot) {
                  if ($slot['day'] === $day) {
                    $slotStart = substr($slot['start_time'], 0, 5);
                    $slotEnd = substr($slot['end_time'], 0, 5);
                    if ($time >= $slotStart && $time < $slotEnd) {
                      $foundSlot = $slot;
                      break;
                    }
                  }
                }
              ?>
              <td class="timetable-cell p-0" style="height:65px;">
                <?php if ($foundSlot): 
                  $colorIndex = ($foundSlot['subject_id'] ?? 0) % count($subjectColors);
                ?>
                <div class="slot-card" style="background-color: <?php echo $subjectColors[$colorIndex]; ?>;">
                  <div class="slot-content">
                    <strong><?php echo htmlspecialchars($foundSlot['subject_title'] ?? 'Free Period'); ?></strong>
                    <?php if (!empty($foundSlot['class_name'])): ?>
                      <br><small>Class: <?php echo htmlspecialchars($foundSlot['class_name']); ?></small>
                    <?php endif; ?>
                    <br><small class="text-muted"><?php echo substr($foundSlot['start_time'],0,5) . '-' . substr($foundSlot['end_time'],0,5); ?></small>
                  </div>
                  <div class="slot-actions">
                    <button class="btn btn-sm btn-light edit-btn" 
                      data-id="<?php echo $foundSlot['id']; ?>"
                      data-day="<?php echo $foundSlot['day']; ?>"
                      data-start="<?php echo $foundSlot['start_time']; ?>"
                      data-end="<?php echo $foundSlot['end_time']; ?>"
                      data-subject="<?php echo $foundSlot['subject_id'] ?? ''; ?>"
                      data-class="<?php echo $foundSlot['class_id'] ?? ''; ?>"
                      data-bs-toggle="modal" data-bs-target="#slotModal"
                      title="Edit"><i class="fa fa-edit"></i></button>
                    <form method="post" style="display:inline;" onsubmit="return confirm('Delete this slot?')">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?php echo $foundSlot['id']; ?>">
                      <button type="submit" class="btn btn-sm btn-light text-danger" title="Delete"><i class="fa fa-trash"></i></button>
                    </form>
                  </div>
                </div>
                <?php endif; ?>
              </td>
              <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- List View -->
    <div class="card-compact bg-white p-3">
      <h5 class="mb-3">All Slots (<?php echo count($slots); ?>)</h5>
      <?php if (empty($slots)): ?>
        <div class="text-center py-4">
          <i class="fa fa-calendar fa-3x text-muted mb-2"></i>
          <p class="text-muted">No timetable slots yet. Click "Add Slot" to create your schedule.</p>
        </div>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead>
            <tr>
              <th>Day</th>
              <th>Time</th>
              <th>Subject</th>
              <th>Class</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($slots as $s): ?>
            <tr>
              <td><span class="badge bg-secondary"><?php echo $days[$s['day']] ?? $s['day']; ?></span></td>
              <td><?php echo substr($s['start_time'],0,5) . ' - ' . substr($s['end_time'],0,5); ?></td>
              <td><?php echo htmlspecialchars($s['subject_title'] ?? '-'); ?></td>
              <td><?php echo htmlspecialchars($s['class_name'] ?? '-'); ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-secondary edit-btn" 
                  data-id="<?php echo $s['id']; ?>"
                  data-day="<?php echo $s['day']; ?>"
                  data-start="<?php echo $s['start_time']; ?>"
                  data-end="<?php echo $s['end_time']; ?>"
                  data-subject="<?php echo $s['subject_id'] ?? ''; ?>"
                  data-class="<?php echo $s['class_id'] ?? ''; ?>"
                  data-bs-toggle="modal" data-bs-target="#slotModal">
                  <i class="fa fa-edit"></i> Edit
                </button>
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete this slot?')">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                  <button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> Delete</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
    
    <?php endif; ?>
  </div>
</div>

<!-- Slot Modal -->
<div class="modal fade" id="slotModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" class="modal-content">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" id="slot-id" value="">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTitle"><i class="fa fa-plus-circle me-2"></i>Add Slot</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Day</label>
          <select name="day" id="slot-day" class="form-select" required>
            <?php foreach ($days as $key => $name): ?>
              <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row mb-3">
          <div class="col">
            <label class="form-label">Start Time</label>
            <input type="time" name="start_time" id="slot-start" class="form-control" value="08:00" required>
          </div>
          <div class="col">
            <label class="form-label">End Time</label>
            <input type="time" name="end_time" id="slot-end" class="form-control" value="09:00" required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Subject</label>
          <select name="subject_id" id="slot-subject" class="form-select">
            <option value="">Select subject (optional)</option>
            <?php foreach ($subjects as $s): ?>
              <option value="<?php echo $s['id']; ?>">
                <?php echo htmlspecialchars($s['title'] . ' (' . $s['code'] . ')'); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Class</label>
          <select name="class_id" id="slot-class" class="form-select">
            <option value="">Select class (optional)</option>
            <?php foreach ($classes as $c): ?>
              <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Slot</button>
      </div>
    </form>
  </div>
</div>

<?php
$page_js = 'assets/js/teacher.js';
$extra_footer = '
<script>
document.addEventListener("DOMContentLoaded", function() {
  // Sidebar toggle for mobile
  var toggleBtns = document.querySelectorAll("[data-toggle=\"sidebar\"]");
  var sidebar = document.getElementById("teacher-sidebar");
  var overlay = document.querySelector(".sidebar-overlay");
  
  if (sidebar) {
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
  }
  
  // Edit button handlers
  var editBtns = document.querySelectorAll(".edit-btn");
  for (var i = 0; i < editBtns.length; i++) {
    editBtns[i].addEventListener("click", function() {
      document.getElementById("slot-id").value = this.dataset.id;
      document.getElementById("slot-day").value = this.dataset.day;
      document.getElementById("slot-start").value = this.dataset.start.substring(0, 5);
      document.getElementById("slot-end").value = this.dataset.end.substring(0, 5);
      document.getElementById("slot-subject").value = this.dataset.subject || "";
      document.getElementById("slot-class").value = this.dataset.class || "";
      document.getElementById("modalTitle").innerHTML = "<i class=\"fa fa-edit me-2\"></i>Edit Slot";
    });
  }
  
  // Reset form when adding new slot
  var addBtn = document.getElementById("addSlotBtn");
  if (addBtn) {
    addBtn.addEventListener("click", function() {
      setTimeout(function() {
        document.getElementById("slot-id").value = "";
        document.getElementById("slot-day").value = "Mon";
        document.getElementById("slot-start").value = "08:00";
        document.getElementById("slot-end").value = "09:00";
        document.getElementById("slot-subject").value = "";
        document.getElementById("slot-class").value = "";
        document.getElementById("modalTitle").innerHTML = "<i class=\"fa fa-plus-circle me-2\"></i>Add Slot";
      }, 100);
    });
  }
});
</script>
';

include __DIR__ . '/includes/footer.php';
?>