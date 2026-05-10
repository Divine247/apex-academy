<?php
require_once __DIR__ . '/auth/check.php';
require_once __DIR__ . '/config/db.php';
require_role_name('Teacher');
$user = auth_get_current_user();
date_default_timezone_set('Africa/Lagos'); // Change to your timezone

// Build live metrics for the teacher
$teacherId = (int)($_SESSION['user_id'] ?? ($user['id'] ?? 0)); 


// Wrap DB metric reads in try/catch so missing tables don't throw a fatal error.
try {
  // Materials uploaded by this teacher
  $stmt = $pdo->prepare('SELECT COUNT(*) FROM materials WHERE uploaded_by = :tid');
  $stmt->execute(['tid' => $teacherId]);
  $materialsCount = (int)$stmt->fetchColumn();

  

  // Students in system (counts role name starting with 'Student')
  $studentStmt = $pdo->query("SELECT COUNT(*) FROM users u JOIN roles r ON u.role_id = r.id WHERE LOWER(r.name) LIKE 'student%'");
  $studentCount = (int)$studentStmt->fetchColumn();

  // Count distinct classes the teacher has interacted with (via subjects for materials/assignments)
   $stmt = $pdo->prepare("SELECT COUNT(DISTINCT s.class_id) FROM subjects s WHERE s.id IN (SELECT subject_id FROM materials WHERE uploaded_by = :tid) AND s.class_id IS NOT NULL");
  $stmt->execute(['tid' => $teacherId]);
  $totalClasses = (int)$stmt->fetchColumn();

    // ===== ADD THIS: Today's activities count =====
  // Today's activities count - with error handling
// In the try block of teacher_dashboard.php, add:
try {
    // Today's activities count
     // Today's activities count
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM activities WHERE user_id = :uid AND DATE(created_at) = CURDATE()");
  $stmt->execute(['uid' => $teacherId]);
  $todayActivities = (int)$stmt->fetchColumn();
    
    // Debug log
    error_log("Teacher ID: {$teacherId}, Today's activities: {$todayActivities}");
    
} catch (PDOException $e) {
    error_log("Activities count error: " . $e->getMessage());
    $todayActivities = 0;
}
  // =============================================

} catch (PDOException $e) {
  // Log for debugging, and show a friendly message in the UI below.
  error_log('Teacher dashboard DB error: ' . $e->getMessage());
  $dbErrorMessage = 'Some required database tables are missing or the database is not initialized. Run <a href="' . app_url('setup_database.php') . '">setup_database.php</a> to create them.';

  // Fallback values
    $materialsCount = $studentCount = $totalClasses = 0;
  $todayActivities = 0; // ADD THIS LINE
}

$page_title = 'Teacher Dashboard';
$page_css = 'assets/css/admin.css';
$extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.activity-item {
    transition: background-color 0.2s ease;
}
.activity-item:hover {
    background-color: #f8f9fa;
    padding-left: 5px;
}
.activity-item:last-child {
    border-bottom: none !important;
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
}
.activity-icon-small {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    flex-shrink: 0;
}
.bg-opacity-10 {
    --bs-bg-opacity: 0.1;
}
#teacherActivities {
    max-height: 400px;
    overflow-y: auto;
}
#teacherActivities::-webkit-scrollbar {
    width: 5px;
}
#teacherActivities::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}
#teacherActivities::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}
</style>';

include __DIR__ . '/includes/header.php'; ?>
<style>.navbar.fixed-top{display:none!important}body{padding-top:0!important}</style>
<?php
include __DIR__ . '/includes/teacher_sidebar.php';
?>
<div class="admin-topbar">
  <button class="btn btn-light d-lg-none me-2" data-toggle="sidebar"><i class="fa fa-bars"></i></button>
  <h5  style="margin:0; margin-left:60px;"><?php echo htmlspecialchars($user['name']); ?>'s Dashboard</h5>
</div>

<div class="admin-content">
  <div class="container-fluid">
    <div class="row g-3 mb-3">
  <div class="col-md-6 col-lg-3">
    <div class="card-compact stat-card">
      <div>
        <h3 class="mb-0"><?php echo number_format($totalClasses); ?></h3>
        <div class="text-muted small">Total Classes</div>
      </div>
      <div class="icon bg-primary"><i class="fa fa-chalkboard-teacher fa-lg"></i></div>
    </div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="card-compact stat-card">
      <div>
        <h3 class="mb-0"><?php echo number_format($studentCount); ?></h3>
        <div class="text-muted small">Total Students</div>
      </div>
      <div class="icon bg-success"><i class="fa fa-user-graduate fa-lg"></i></div>
    </div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="card-compact stat-card">
      <div>
        <h3 class="mb-0"><?php echo number_format($materialsCount); ?></h3>
        <div class="text-muted small">Materials</div>
      </div>
      <div class="icon bg-warning"><i class="fa fa-folder-open fa-lg"></i></div>
    </div>
  </div>
  
  <!-- NEW: Today's Activities Card -->
  <div class="col-md-6 col-lg-3">
    <div class="card-compact stat-card">
      <div>
        <h3 class="mb-0"><?php echo number_format($todayActivities); ?></h3>
        <div class="text-muted small">Today's Activities</div>
      </div>
      <div class="icon bg-secondary"><i class="fa fa-history fa-lg"></i></div>
    </div>
  </div>
</div>

  
       

       <div class="card-compact bg-white p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Recent Activities</h6>
        <button class="btn btn-sm btn-outline-primary" onclick="loadTeacherActivities()">
            <i class="fa fa-sync-alt"></i>
        </button>
    </div>
    <div id="teacherActivities">
        <div class="text-center py-3">
            <span class="text-muted">Loading...</span>
        </div>
    </div>
</div>

      <!-- <div class="col-lg-4">
        <div class="card-compact bg-white p-3 mb-3">
          <h6>Quick Actions</h6>
          <div class="d-grid gap-2">
            <a href="teacher_materials.php" class="btn btn-primary">Upload Material</a>
            <a href="teacher_assignments.php" class="btn btn-outline-primary">Create Assignment</a>
            <a href="teacher_timetable.php" class="btn btn-outline-secondary">Edit Timetable</a>
          </div>
        </div> -->

<div class="col-md-6">
        <div class="card-compact bg-white p-3">
          <h6>Notifications</h6>
          <div class="small text-muted">No new notifications</div>
        </div>
      </div>
    </div>
</div>

    <div id="toastContainer" class="position-fixed bottom-0 end-0 p-3" style="z-index:1060"></div>

<?php
$page_js = 'assets/js/teacher.js';

$extra_footer = '
<script>
document.addEventListener("DOMContentLoaded", function(){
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
  
  // Load activities
  loadTeacherActivities();
  setInterval(loadTeacherActivities, 30000);
});

function loadTeacherActivities() {
  var container = document.getElementById("teacherActivities");
  if (!container) return;
  container.innerHTML = "<div class=\"text-center py-3\"><span class=\"text-muted\">Loading...</span></div>";
  
  fetch("admin_api/teacher_activities.php?limit=10", {credentials: "same-origin"})
  .then(function(r) { return r.json(); })
  .then(function(data) {
    var activities = data.data || [];
    if (activities.length === 0) {
      container.innerHTML = "<div class=\"text-muted text-center py-3\">No recent activities</div>";
      return;
    }
    var html = "";
    activities.forEach(function(a) {
      var icon = "fa-history", color = "secondary";
      if (a.action === "create" || a.action === "upload") { icon = "fa-plus-circle"; color = "success"; }
      else if (a.action === "update" || a.action === "grade") { icon = "fa-edit"; color = "warning"; }
      else if (a.action === "delete") { icon = "fa-trash-alt"; color = "danger"; }
      
      html += "<div class=\"activity-item d-flex align-items-start mb-2 pb-2 border-bottom\">";
      html += "<div class=\"me-2 mt-1\" style=\"width:28px;height:28px;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.05);border-radius:50%;\">";
      html += "<i class=\"fa " + icon + " text-" + color + " fa-xs\"></i></div>";
      html += "<div class=\"flex-grow-1\"><small>" + (a.description || "") + "</small>";
      html += "<br><small class=\"text-muted\">" + (a.time_ago || "Just now") + "</small></div></div>";
    });
    container.innerHTML = html;
  })
  .catch(function() {
    container.innerHTML = "<div class=\"text-muted text-center py-3\">Unable to load</div>";
  });
}
</script>
';

include __DIR__ . '/includes/footer.php';
?>