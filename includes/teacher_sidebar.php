<?php
// Teacher sidebar include — use alongside includes/header.php and includes/footer.php
function teacher_is_active($file) {
  $curr = basename($_SERVER['SCRIPT_NAME']);
  return $curr === $file ? 'active' : '';
}
?>
<div id="teacher-sidebar" class="admin-sidebar bg-dark text-white">
  <div class="sidebar-header p-3 d-flex align-items-center">
    <div class="brand-text">
      <strong>Apex Teacher</strong>
    </div>
    <button id="sidebar-minimize" class="btn btn-sm btn-light ms-auto" title="Toggle sidebar" type="button"><i class="fa fa-angle-double-left"></i></button>
  </div>
  <nav class="nav flex-column p-2">
    <a class="nav-link text-white <?php echo teacher_is_active('teacher_dashboard.php'); ?>" href="<?php echo app_url('teacher_dashboard.php'); ?>"><i class="fa fa-tachometer-alt me-2"></i><span class="nav-text">Dashboard</span></a>
    <a class="nav-link text-white <?php echo teacher_is_active('teacher_materials.php'); ?>" href="<?php echo app_url('teacher_materials.php'); ?>"><i class="fa fa-folder-open me-2"></i><span class="nav-text">My Materials</span></a>
    <a class="nav-link text-white <?php echo teacher_is_active('teacher_timetable.php'); ?>" href="<?php echo app_url('teacher_timetable.php'); ?>"><i class="fa fa-calendar-alt me-2"></i><span class="nav-text">Timetable</span></a>
    <a class="nav-link text-white <?php echo teacher_is_active('teacher_results.php'); ?>" href="<?php echo app_url('teacher_results.php'); ?>"><i class="fa fa-star me-2"></i><span class="nav-text">Results</span></a>
    <div class="mt-3"></div>
    <a class="nav-link text-white" href="<?php echo app_url('auth/logout.php'); ?>"><i class="fa fa-sign-out-alt me-2"></i><span class="nav-text">Logout</span></a>
  </nav>
</div>
