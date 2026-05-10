<?php
$page_title = 'Admin Dashboard - Apex Academy';
$page_css = 'assets/css/admin.css';
$extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">';
// Get real stats for dashboard
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/models/Activity.php';

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalStudents = $pdo->query("SELECT COUNT(*) FROM users WHERE role_id = 4")->fetchColumn();
$totalTeachers = $pdo->query("SELECT COUNT(*) FROM users WHERE role_id = 2")->fetchColumn();
$totalClasses = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
$todayActivities = Activity::getTodayCount($pdo);

include __DIR__ . '/includes/header.php'; ?>
<style>.navbar.fixed-top{display:none!important}body{padding-top:0!important}</style>
<?php
include __DIR__ . '/includes/admin_sidebar.php';
?>
<div class="sidebar-overlay" data-toggle="sidebar"></div>
<div class="admin-topbar">
  <button class="btn btn-light d-lg-none me-2" data-toggle="sidebar"><i class="fa fa-bars"></i></button>
  <div class="ms-auto d-flex align-items-center gap-3">
  <h5 class="ms-2">Admin Dashboard - <?php echo htmlspecialchars($currentUser['name'] ?? 'Admin'); ?></h5>
  </div>
  </div>

<div class="admin-content">
  <div class="container-fluid">
    <!-- ========== STATS CARDS - PLACE HERE ========== -->
    <div class="row g-3 mb-3">
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card-compact bg-white stat-card">
          <div>
            <div class="h6 text-muted">Total Users</div>
            <div class="h3"><?php echo number_format($totalUsers); ?></div>
          </div>
          <div class="icon bg-primary"><i class="fa fa-users fa-lg"></i></div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card-compact bg-white stat-card">
          <div>
            <div class="h6 text-muted">Students</div>
            <div class="h3"><?php echo number_format($totalStudents); ?></div>
          </div>
          <div class="icon bg-success"><i class="fa fa-user-graduate fa-lg"></i></div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card-compact bg-white stat-card">
          <div>
            <div class="h6 text-muted">Teachers</div>
            <div class="h3"><?php echo number_format($totalTeachers); ?></div>
          </div>
          <div class="icon bg-warning"><i class="fa fa-chalkboard-teacher fa-lg"></i></div>
        </div>
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card-compact bg-white stat-card">
          <div>
            <div class="h6 text-muted">Classes</div>
            <div class="h3"><?php echo number_format($totalClasses); ?></div>
          </div>
          <div class="icon bg-info"><i class="fa fa-school fa-lg"></i></div>
        </div>
      </div>
    </div>
    <!-- ========== END STATS CARDS ========== -->
<!-- Main Content Row -->
    <div class="row g-3">
      <!-- Left Column - System Overview -->
      <div class="col-lg-12">
        <div class="card-compact bg-white p-3">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">System Overview</h5>
            <small class="text-muted">
              <i class="fa fa-calendar me-1"></i><?php echo date('F j, Y'); ?>
            </small>
          </div>
          <p class="mb-0 text-muted">Welcome to your admin dashboard. Manage users, classes, subjects, and news from the sidebar.</p>
        </div>
        
        <!-- ========== RECENT ACTIVITIES - PLACE HERE ========== -->
        <div class="card-compact bg-white mt-3 p-3">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">
              <i class="fa fa-history me-2 text-primary"></i>Recent Activities
            </h5>
            <button class="btn btn-sm btn-outline-primary" onclick="refreshActivities()">
              <i class="fa fa-sync-alt"></i> Refresh
            </button>
          </div>
          <div id="recentActivities">
            <div class="text-center py-3">
              <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
            </div>
          </div>
        </div>
        <!-- ========== END RECENT ACTIVITIES ========== -->
      </div>

        <!-- Right Column - Quick Actions & Stats 
      <div class="col-lg-4">
         Quick Actions Card 
        <div class="card-compact bg-white p-3 mb-3">
          <h6 class="mb-3">Quick Actions</h6>
          <div class="d-grid gap-2">
            <a class="btn btn-primary" href="<?php echo app_url('admin_manage_users.php'); ?>">
              <i class="fa fa-user-plus me-2"></i>Manage Users
            </a>
            <a class="btn btn-outline-secondary" href="<?php echo app_url('admin_manage_news.php'); ?>">
              <i class="fa fa-newspaper me-2"></i>Create News
            </a>
            <a class="btn btn-outline-secondary" href="<?php echo app_url('admin_manage_classes.php'); ?>">
              <i class="fa fa-door-open me-2"></i>Manage Classes
            </a>
            <a class="btn btn-outline-secondary" href="<?php echo app_url('admin_manage_subjects.php'); ?>">
              <i class="fa fa-book me-2"></i>Manage Subjects
            </a>
          </div>
        </div> -->
        
        <!-- Today's Activity Summary -->
        <div class="card-compact bg-white p-3">
          <h6 class="mb-3">Today's Summary</h6>
          <div class="text-center">
            <div class="display-4 text-primary"><?php echo $todayActivities; ?></div>
            <p class="text-muted">Activities Today</p>
          </div>
          <hr>
          <div class="d-flex justify-content-around text-center">
            <div>
              <div class="h5"><?php echo date('M'); ?></div>
              <small class="text-muted">Month</small>
            </div>
            <div>
              <div class="h5"><?php echo date('d'); ?></div>
              <small class="text-muted">Day</small>
            </div>
            <div>
              <div class="h5"><?php echo date('Y'); ?></div>
              <small class="text-muted">Year</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>



<?php
$page_js = 'assets/js/admin.js';
$extra_footer = '<script>
document.addEventListener("DOMContentLoaded", function() {
  var toggleBtns = document.querySelectorAll("[data-toggle=\"sidebar\"]");
  var sidebar = document.getElementById("admin-sidebar");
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
  
  loadActivities();
  setInterval(loadActivities, 30000);
});

function loadActivities() {
  var container = document.getElementById("recentActivities");
  if (!container) return;
  
  fetch("admin_api/activities.php?limit=10", {credentials:"same-origin"})
  .then(function(r) { return r.json(); })
  .then(function(data) {
    var acts = data.data || [];
    if (acts.length === 0) {
      container.innerHTML = "<p class=\"text-muted text-center py-3\">No recent activities</p>";
      return;
    }
    var h = "";
    for (var i = 0; i < acts.length; i++) {
      var a = acts[i];
      var icon = a.icon || "fa-history";
      var color = a.color || "secondary";
      var name = a.user_name || "System";
      var desc = a.description || "Activity";
      var time = a.time_ago || "Just now";
      
      h += "<div class=\"activity-item d-flex align-items-start mb-3 pb-3 border-bottom\">";
      h += "<div class=\"activity-icon bg-" + color + " bg-opacity-10 rounded-circle p-2 me-3\">";
      h += "<i class=\"fa " + icon + " text-" + color + "\"></i></div>";
      h += "<div class=\"flex-grow-1\">";
      h += "<div><strong>" + name + "</strong> <span class=\"text-muted\">" + desc + "</span></div>";
      h += "<small class=\"text-muted\">" + time + "</small>";
      h += "</div></div>";
    }
    container.innerHTML = h;
  })
  .catch(function() {
    container.innerHTML = "<div class=\"alert alert-warning\">Unable to load activities</div>";
  });
}

function refreshActivities() { loadActivities(); }
</script>';

include __DIR__ . '/includes/footer.php';
?>