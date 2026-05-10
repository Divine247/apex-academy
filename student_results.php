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
    die('Access denied.');
}

$stmt = $pdo->prepare("
    SELECT r.*, s.title AS subject_title, u.name AS teacher_name
    FROM results r 
    JOIN subjects s ON r.subject_id = s.id 
    JOIN users u ON r.teacher_id = u.id 
    WHERE r.student_id = ? 
    ORDER BY r.term, s.title
");
$stmt->execute([$user['id']]);
$results = $stmt->fetchAll();

$groupedResults = [];
foreach ($results as $r) {
    $groupedResults[$r['term']][] = $r;
}

$page_title = 'My Results';
$page_css = 'assets/css/admin.css';
$extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.grade-a { background:#d4edda; color:#155724; padding:4px 14px; border-radius:20px; font-weight:600; }
.grade-b { background:#cce5ff; color:#004085; padding:4px 14px; border-radius:20px; font-weight:600; }
.grade-c { background:#fff3cd; color:#856404; padding:4px 14px; border-radius:20px; font-weight:600; }
.grade-f { background:#f8d7da; color:#721c24; padding:4px 14px; border-radius:20px; font-weight:600; }
</style>';

include __DIR__ . '/includes/header.php'; ?>
<style>.navbar.fixed-top{display:none!important}body{padding-top:0!important}</style>
<?php
include __DIR__ . '/includes/student_sidebar.php';
?>
<div class="sidebar-overlay" data-toggle="sidebar"></div>

<div class="admin-topbar">
  <button class="btn btn-light d-lg-none me-2" data-toggle="sidebar"><i class="fa fa-bars"></i></button>
  <h5 style="margin:0; margin-left:60px;">⭐ My Results</h5>
</div>

<div class="admin-content">
  <div class="container-fluid">
    
    <?php if (empty($results)): ?>
      <div class="text-center py-5">
        <i class="fa fa-star fa-4x text-muted mb-3"></i>
        <h4>No Results Yet</h4>
        <p class="text-muted">Your teachers will add grades here soon.</p>
      </div>
    <?php else: ?>
      <?php foreach ($groupedResults as $term => $termResults): ?>
      <div class="card bg-white p-3 mb-4">
        <h5 class="mb-3"><?php echo htmlspecialchars($term); ?></h5>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr><th>Subject</th><th>Score</th><th>Grade</th><th>Teacher</th><th>Remarks</th></tr>
            </thead>
            <tbody>
              <?php 
              $total = 0;
              foreach ($termResults as $r): 
                $total += $r['score'];
                $gc = 'grade-a';
                $fc = $r['grade_letter'][0] ?? '';
                if ($fc === 'B') $gc = 'grade-b';
                elseif ($fc === 'C') $gc = 'grade-c';
                elseif (in_array($fc, ['D','F'])) $gc = 'grade-f';
              ?>
              <tr>
                <td><strong><?php echo htmlspecialchars($r['subject_title']); ?></strong></td>
                <td><?php echo $r['score']; ?>%</td>
                <td><span class="<?php echo $gc; ?>"><?php echo $r['grade_letter']; ?></span></td>
                <td><small><?php echo htmlspecialchars($r['teacher_name']); ?></small></td>
                <td><small><?php echo htmlspecialchars($r['remarks'] ?? '-'); ?></small></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr class="table-light fw-bold">
                <td>Average</td>
                <td><?php echo count($termResults) > 0 ? round($total / count($termResults), 1) : 0; ?>%</td>
                <td colspan="3"></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
      <?php endforeach; ?>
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