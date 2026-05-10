<?php
// Student sidebar include
function student_is_active($file) {
  $curr = basename($_SERVER['SCRIPT_NAME']);
  return $curr === $file ? 'active' : '';
}
?>
<div id="student-sidebar" class="admin-sidebar bg-dark text-white">
  <div class="sidebar-header p-3 d-flex align-items-center">
    <div class="brand-text">
      <strong>Apex Student</strong>
    </div>
    <button id="sidebar-minimize" class="btn btn-sm btn-light ms-auto" title="Toggle sidebar" type="button"><i class="fa fa-angle-double-left"></i></button>
  </div>
  <nav class="nav flex-column p-2">
    <a class="nav-link text-white <?php echo student_is_active('student_dashboard.php'); ?>" href="<?php echo app_url('student_dashboard.php'); ?>"><i class="fa fa-tachometer-alt me-2"></i><span class="nav-text">Dashboard</span></a>
    <a class="nav-link text-white <?php echo student_is_active('student_results.php'); ?>" href="<?php echo app_url('student_results.php'); ?>"><i class="fa fa-star me-2"></i><span class="nav-text">My Results</span></a>
    <a class="nav-link text-white <?php echo student_is_active('student_materials.php'); ?>" href="<?php echo app_url('student_materials.php'); ?>"><i class="fa fa-download me-2"></i><span class="nav-text">Materials</span></a>
    <div class="mt-3"></div>
    <a class="nav-link text-white" href="<?php echo app_url('auth/logout.php'); ?>"><i class="fa fa-sign-out-alt me-2"></i><span class="nav-text">Logout</span></a>
  </nav>
</div>