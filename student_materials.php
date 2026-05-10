<?php
require_once __DIR__ . '/auth/check.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/models/User.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user = User::findById($pdo, (int)$_SESSION['user_id']);
$roleName = User::roleName($pdo, (int)$user['role_id']);

if ($roleName !== 'Student') {
    die('Access denied. Students only.');
}

// Get all materials with subject and teacher info
try {
    $stmt = $pdo->query("
        SELECT m.*, s.title AS subject_title, s.code AS subject_code, 
               u.name AS teacher_name
        FROM materials m 
        JOIN subjects s ON m.subject_id = s.id 
        JOIN users u ON m.uploaded_by = u.id 
        ORDER BY m.created_at DESC
    ");
    $materials = $stmt->fetchAll();
    
    // Get unique subjects for filter
    $subjects = $pdo->query("
        SELECT DISTINCT s.id, s.title, s.code 
        FROM materials m 
        JOIN subjects s ON m.subject_id = s.id 
        ORDER BY s.title
    ")->fetchAll();
    
} catch (Exception $e) {
    $materials = [];
    $subjects = [];
}

// Search and filter
$search = $_GET['search'] ?? '';
$subjectFilter = $_GET['subject'] ?? '';

if ($search || $subjectFilter) {
    $filtered = [];
    foreach ($materials as $m) {
        $match = true;
        if ($search && stripos($m['title'], $search) === false && stripos($m['description'] ?? '', $search) === false) {
            $match = false;
        }
        if ($subjectFilter && $m['subject_id'] != $subjectFilter) {
            $match = false;
        }
        if ($match) $filtered[] = $m;
    }
    $materials = $filtered;
}

$page_title = 'Learning Materials';
$page_css = 'assets/css/admin.css';
$extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.material-card { background:white; border-radius:12px; padding:20px; box-shadow:0 2px 10px rgba(0,0,0,0.06); transition:transform 0.2s,box-shadow 0.2s; height:100%; }
.material-card:hover { transform:translateY(-3px); box-shadow:0 5px 20px rgba(0,0,0,0.1); }
.material-icon { width:50px; height:50px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:24px; }
.icon-pdf { background:#fde8e8; color:#c0392b; }
.icon-word { background:#e8f0fe; color:#2980b9; }
.icon-ppt { background:#fef3e0; color:#e67e22; }
.icon-excel { background:#e8f8e8; color:#27ae60; }
.icon-link { background:#e8e8f8; color:#8e44ad; }
.icon-file { background:#f0f0f0; color:#666; }
.search-box { background:white; padding:20px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.06); margin-bottom:20px; }
.file-type-badge { font-size:0.75rem; padding:3px 10px; border-radius:15px; font-weight:600; }
</style>';

include __DIR__ . '/includes/header.php'; ?>
<style>.navbar.fixed-top{display:none!important}body{padding-top:0!important}</style>
<?php
include __DIR__ . '/includes/student_sidebar.php';
?>
<div class="sidebar-overlay" data-toggle="sidebar"></div>

<div class="admin-topbar">
  <button class="btn btn-light d-lg-none me-2" data-toggle="sidebar"><i class="fa fa-bars"></i></button>
  <h5 style="margin:0; margin-left:60px;">📚 Learning Materials</h5>
</div>

<div class="admin-content">
  <div class="container-fluid">
    
    <!-- Search & Filter -->
    <div class="search-box">
      <form method="get" class="row g-2">
        <div class="col-md-6">
          <div class="input-group">
            <span class="input-group-text"><i class="fa fa-search"></i></span>
            <input type="text" name="search" class="form-control" placeholder="Search materials..." value="<?php echo htmlspecialchars($search); ?>">
          </div>
        </div>
        <div class="col-md-4">
          <select name="subject" class="form-select">
            <option value="">All Subjects</option>
            <?php foreach ($subjects as $s): ?>
              <option value="<?php echo $s['id']; ?>" <?php echo $subjectFilter == $s['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($s['title'] . ' (' . $s['code'] . ')'); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary w-100"><i class="fa fa-filter me-1"></i> Filter</button>
        </div>
      </form>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-3">
      <div class="col-md-3">
        <div class="stat-card bg-white">
          <div><div class="text-muted small">Total Materials</div><div class="h4 mb-0"><?php echo count($materials); ?></div></div>
          <div class="icon bg-primary"><i class="fa fa-folder-open fa-lg"></i></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card bg-white">
          <div><div class="text-muted small">Subjects</div><div class="h4 mb-0"><?php echo count($subjects); ?></div></div>
          <div class="icon bg-success"><i class="fa fa-book fa-lg"></i></div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="stat-card bg-white">
          <div>
            <div class="text-muted small">Welcome</div>
            <div class="h6 mb-0">Download learning materials uploaded by your teachers</div>
          </div>
          <div class="icon bg-info"><i class="fa fa-download fa-lg"></i></div>
        </div>
      </div>
    </div>

    <!-- Materials Grid -->
    <?php if (empty($materials)): ?>
      <div class="text-center py-5">
        <i class="fa fa-folder-open fa-5x text-muted mb-3"></i>
        <h4>No Materials Found</h4>
        <p class="text-muted">No learning materials available yet. Check back later!</p>
      </div>
    <?php else: ?>
      <div class="row g-3">
        <?php foreach ($materials as $m): 
          $ext = pathinfo($m['url'] ?? '', PATHINFO_EXTENSION);
          $iconClass = 'icon-file';
          $icon = 'fa-file';
          $typeLabel = 'File';
          
          if (in_array($ext, ['pdf'])) { $iconClass = 'icon-pdf'; $icon = 'fa-file-pdf'; $typeLabel = 'PDF'; }
          elseif (in_array($ext, ['doc','docx'])) { $iconClass = 'icon-word'; $icon = 'fa-file-word'; $typeLabel = 'Word'; }
          elseif (in_array($ext, ['ppt','pptx'])) { $iconClass = 'icon-ppt'; $icon = 'fa-file-powerpoint'; $typeLabel = 'PPT'; }
          elseif (in_array($ext, ['xls','xlsx'])) { $iconClass = 'icon-excel'; $icon = 'fa-file-excel'; $typeLabel = 'Excel'; }
          elseif (filter_var($m['url'], FILTER_VALIDATE_URL)) { $iconClass = 'icon-link'; $icon = 'fa-link'; $typeLabel = 'Link'; }
        ?>
        <div class="col-md-6 col-lg-4">
          <div class="material-card d-flex flex-column">
            <div class="d-flex align-items-start mb-3">
              <div class="material-icon <?php echo $iconClass; ?> me-3">
                <i class="fa <?php echo $icon; ?>"></i>
              </div>
              <div class="flex-grow-1">
                <h6 class="mb-1"><?php echo htmlspecialchars($m['title']); ?></h6>
                <span class="badge bg-info"><?php echo htmlspecialchars($m['subject_title']); ?></span>
              </div>
            </div>
            
            <?php if (!empty($m['description'])): ?>
              <p class="text-muted small mb-3"><?php echo htmlspecialchars(substr($m['description'], 0, 100)) . (strlen($m['description']) > 100 ? '...' : ''); ?></p>
            <?php endif; ?>
            
            <div class="mt-auto">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted">
                  <i class="fa fa-user me-1"></i><?php echo htmlspecialchars($m['teacher_name']); ?>
                </small>
                <small class="text-muted">
                  <i class="fa fa-calendar me-1"></i><?php echo date('M j, Y', strtotime($m['created_at'])); ?>
                </small>
              </div>
              
              <?php if (!empty($m['url'])): ?>
                <div class="d-flex gap-2">
                  <a href="<?php echo htmlspecialchars($m['url']); ?>" target="_blank" class="btn btn-primary btn-sm flex-grow-1">
                    <i class="fa fa-eye me-1"></i> View
                  </a>
                  <a href="<?php echo htmlspecialchars($m['url']); ?>" download class="btn btn-success btn-sm flex-grow-1">
                    <i class="fa fa-download me-1"></i> Download
                  </a>
                </div>
              <?php else: ?>
                <button class="btn btn-secondary btn-sm w-100" disabled>No file available</button>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php 
$page_js = 'assets/js/admin.js';
$extra_footer = '<script>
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
</script>';

include __DIR__ . '/includes/footer.php'; 
?>