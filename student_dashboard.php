<?php
require_once __DIR__ . '/auth/check.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/models/User.php';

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
if ($roleName !== 'Student') {
    die('Access denied. Students only.');
}

$studentId = (int)$user['id'];

// Get results
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total, AVG(score) as average FROM results WHERE student_id = ?");
    $stmt->execute([$studentId]);
    $resultSummary = $stmt->fetch();
    
    $stmt = $pdo->prepare("
        SELECT r.*, s.title AS subject_title, u.name AS teacher_name 
        FROM results r 
        JOIN subjects s ON r.subject_id = s.id 
        JOIN users u ON r.teacher_id = u.id 
        WHERE r.student_id = ? 
        ORDER BY r.created_at DESC LIMIT 5
    ");
    $stmt->execute([$studentId]);
    $recentResults = $stmt->fetchAll();
} catch (Exception $e) {
    $resultSummary = ['total' => 0, 'average' => 0];
    $recentResults = [];
}

// Get timetable
try {
    $stmt = $pdo->query("
        SELECT t.*, s.title AS subject_title, c.name AS class_name 
        FROM timetable t 
        LEFT JOIN subjects s ON t.subject_id = s.id 
        LEFT JOIN classes c ON t.class_id = c.id 
        ORDER BY FIELD(t.day, 'Mon','Tue','Wed','Thu','Fri'), t.start_time
    ");
    $allTimetable = $stmt->fetchAll();
} catch (Exception $e) {
    $allTimetable = [];
}

// Get materials
try {
    $stmt = $pdo->query("SELECT m.*, s.title AS subject_title FROM materials m JOIN subjects s ON m.subject_id = s.id ORDER BY m.created_at DESC LIMIT 5");
    $materials = $stmt->fetchAll();
} catch (Exception $e) {
    $materials = [];
}

$page_title = 'Student Dashboard';
$page_css = 'assets/css/admin.css';
$extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.welcome-banner { background:linear-gradient(135deg, #667eea, #764ba2); color:white; padding:25px 30px; border-radius:12px; margin-bottom:20px; }
.stat-card { background:white; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.06); display:flex; justify-content:space-between; align-items:center; }
.stat-icon { width:48px; height:48px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; }
.grade-a { background:#d4edda; color:#155724; padding:3px 12px; border-radius:15px; font-weight:600; font-size:0.85rem; }
.grade-b { background:#cce5ff; color:#004085; padding:3px 12px; border-radius:15px; font-weight:600; font-size:0.85rem; }
.grade-c { background:#fff3cd; color:#856404; padding:3px 12px; border-radius:15px; font-weight:600; font-size:0.85rem; }
.grade-f { background:#f8d7da; color:#721c24; padding:3px 12px; border-radius:15px; font-weight:600; font-size:0.85rem; }
.day-tabs { display:flex; gap:5px; margin-bottom:15px; flex-wrap:wrap; }
.day-tab { padding:6px 14px; border-radius:20px; cursor:pointer; font-size:0.85rem; border:1px solid #dee2e6; background:white; }
.day-tab.active { background:#4e73df; color:white; border-color:#4e73df; }
</style>';

include __DIR__ . '/includes/header.php'; ?>
<style>.navbar.fixed-top{display:none!important}body{padding-top:0!important}</style>
<?php
include __DIR__ . '/includes/student_sidebar.php';
?>
<div class="sidebar-overlay" data-toggle="sidebar"></div>

<div class="admin-topbar">
  <button class="btn btn-light d-lg-none me-2" data-toggle="sidebar"><i class="fa fa-bars"></i></button>
  <h5 style="margin:0; margin-left:60px;">Student Dashboard</h5>
</div>

<div class="admin-content">
  <div class="container-fluid">
    
    <!-- Welcome Banner -->
    <div class="welcome-banner">
      <h3>Hello, <?php echo htmlspecialchars($user['name']); ?>! 👋</h3>
      <p class="mb-0 opacity-75">Here's your academic overview.</p>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="stat-card">
          <div>
            <div class="text-muted small">My Results</div>
            <div class="h3 mb-0"><?php echo $resultSummary['total']; ?></div>
          </div>
          <div class="stat-icon" style="background:#e8f0fe; color:#4e73df;"><i class="fa fa-star"></i></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card">
          <div>
            <div class="text-muted small">Average Score</div>
            <div class="h3 mb-0"><?php echo $resultSummary['average'] ? round($resultSummary['average'], 1) . '%' : 'N/A'; ?></div>
          </div>
          <div class="stat-icon" style="background:#e8f8f5; color:#1cc88a;"><i class="fa fa-chart-line"></i></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card">
          <div>
            <div class="text-muted small">Materials</div>
            <div class="h3 mb-0"><?php echo count($materials); ?></div>
          </div>
          <div class="stat-icon" style="background:#fef9e7; color:#f6c23e;"><i class="fa fa-folder-open"></i></div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <!-- Recent Results -->
      <div class="col-lg-7">
        <div class="card bg-white p-3 mb-3">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">📊 Recent Results</h5>
            <a href="student_results.php" class="btn btn-sm btn-outline-primary">View All</a>
          </div>
          <?php if (empty($recentResults)): ?>
            <p class="text-muted text-center py-3">No results yet. Teachers will add grades soon.</p>
          <?php else: ?>
            <table class="table table-hover">
              <thead><tr><th>Subject</th><th>Score</th><th>Grade</th><th>Teacher</th></tr></thead>
              <tbody>
                <?php foreach ($recentResults as $r): 
                  $gc = 'grade-a';
                  $fc = $r['grade_letter'][0] ?? '';
                  if ($fc === 'B') $gc = 'grade-b';
                  elseif ($fc === 'C') $gc = 'grade-c';
                  elseif (in_array($fc, ['D','F'])) $gc = 'grade-f';
                ?>
                <tr>
                  <td><?php echo htmlspecialchars($r['subject_title']); ?></td>
                  <td><strong><?php echo $r['score']; ?>%</strong></td>
                  <td><span class="<?php echo $gc; ?>"><?php echo $r['grade_letter']; ?></span></td>
                  <td><small><?php echo htmlspecialchars($r['teacher_name']); ?></small></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>
      </div>

      <!-- Timetable + Quick Links -->
      <div class="col-lg-5">
        <div class="card bg-white p-3 mb-3">
          <h5 class="mb-3">📅 Weekly Timetable</h5>
          <?php $days = ['Mon'=>'Monday','Tue'=>'Tuesday','Wed'=>'Wednesday','Thu'=>'Thursday','Fri'=>'Friday']; ?>
          <div class="day-tabs">
            <?php foreach ($days as $code => $name): ?>
              <div class="day-tab <?php echo $code === date('D') ? 'active' : ''; ?>" onclick="showDay('<?php echo $code; ?>', this)">
                <?php echo substr($name,0,3); ?>
              </div>
            <?php endforeach; ?>
          </div>
          <?php foreach ($days as $code => $name): ?>
          <div class="day-schedule" id="day-<?php echo $code; ?>" style="<?php echo $code === date('D') ? '' : 'display:none;'; ?>">
            <?php 
            $daySlots = array_filter($allTimetable, function($s) use ($code) { return $s['day'] === $code; });
            if (empty($daySlots)): ?>
              <p class="text-muted text-center py-3">No classes</p>
            <?php else: 
              foreach ($daySlots as $slot): ?>
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                  <div>
                    <strong><?php echo htmlspecialchars($slot['subject_title'] ?? 'Class'); ?></strong>
                    <?php if (!empty($slot['class_name'])): ?>
                      <br><small class="text-muted"><?php echo htmlspecialchars($slot['class_name']); ?></small>
                    <?php endif; ?>
                  </div>
                  <small class="text-muted"><?php echo substr($slot['start_time'],0,5) . '-' . substr($slot['end_time'],0,5); ?></small>
                </div>
              <?php endforeach;
            endif; ?>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="card bg-white p-3">
          <h5 class="mb-3">🔗 Quick Links</h5>
          <a href="student_results.php" class="btn btn-primary w-100 mb-2"><i class="fa fa-star me-2"></i>View All Results</a>
          <a href="student_materials.php" class="btn btn-outline-primary w-100"><i class="fa fa-download me-2"></i>Learning Materials</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php 
$page_js = 'assets/js/admin.js';
$extra_footer = '<script>
// Sidebar toggle
document.addEventListener("DOMContentLoaded", function() {
  var toggleBtns = document.querySelectorAll("[data-toggle=\"sidebar\"]");
  var sidebar = document.getElementById("student-sidebar");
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
});

// Day tab switcher
function showDay(code, el) {
  var schedules = document.querySelectorAll(".day-schedule");
  for (var i = 0; i < schedules.length; i++) {
    schedules[i].style.display = "none";
  }
  document.getElementById("day-" + code).style.display = "";
  
  var tabs = document.querySelectorAll(".day-tab");
  for (var j = 0; j < tabs.length; j++) {
    tabs[j].classList.remove("active");
  }
  el.classList.add("active");
}
</script>';

include __DIR__ . '/includes/footer.php'; 
?>