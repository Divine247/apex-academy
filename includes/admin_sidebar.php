<?php
// Admin sidebar include — use alongside includes/header.php and includes/footer.php
function admin_is_active($file) {
  $curr = basename($_SERVER['SCRIPT_NAME']);
  return $curr === $file ? 'active' : '';
}
?>
<div id="admin-sidebar" class="admin-sidebar bg-dark text-white">
  <div class="sidebar-header p-3 d-flex align-items-center">
    <div class="brand-text">
      <strong>Apex Admin</strong>
    </div>
    <button id="sidebar-minimize" class="btn btn-sm btn-primary ms-auto" title="Toggle sidebar" type="button" style="border-radius:50%; width:32px; height:32px; display:flex; align-items:center; justify-content:center;">
      <i class="fa fa-angle-double-left"></i>
    </button>
  </div>
  <nav class="nav flex-column p-2">
    <a class="nav-link text-white <?php echo admin_is_active('admin_dashboard.php'); ?>" href="<?php echo app_url('admin_dashboard.php'); ?>"><i class="fa fa-tachometer-alt me-2"></i><span class="nav-text">Dashboard</span></a>
    <a class="nav-link text-white <?php echo admin_is_active('admin_manage_users.php'); ?>" href="<?php echo app_url('admin_manage_users.php'); ?>"><i class="fa fa-users me-2"></i><span class="nav-text">Manage Users</span></a>
    <a class="nav-link text-white <?php echo admin_is_active('admin_manage_classes.php'); ?>" href="<?php echo app_url('admin_manage_classes.php'); ?>"><i class="fa fa-chalkboard-teacher me-2"></i><span class="nav-text">Manage Classes</span></a>
    <a class="nav-link text-white <?php echo admin_is_active('admin_manage_subjects.php'); ?>" href="<?php echo app_url('admin_manage_subjects.php'); ?>"><i class="fa fa-book me-2"></i><span class="nav-text">Manage Subjects</span></a>
    <a class="nav-link text-white <?php echo admin_is_active('admin_manage_news.php'); ?>" href="<?php echo app_url('admin_manage_news.php'); ?>"><i class="fa fa-newspaper me-2"></i><span class="nav-text">Manage News</span></a>
    <div class="mt-3"></div>
    <a class="nav-link text-white" href="<?php echo app_url('auth/logout.php'); ?>"><i class="fa fa-sign-out-alt me-2"></i><span class="nav-text">Logout</span></a>
  </nav>
</div>