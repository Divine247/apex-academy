<?php
require_once __DIR__ . '/auth/check.php';
require_once __DIR__ . '/models/Material.php';
require_once __DIR__ . '/models/Subject.php';
require_once __DIR__ . '/models/Activity.php';
require_once __DIR__ . '/config/db.php';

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
    
    if ($action === 'upload') {
        $subject_id = (int)($_POST['subject_id'] ?? 0);
        $uploaded_by = (int)$user['id'];
        
        // Get all titles (array from multiple fields)
        $titles = $_POST['title'] ?? [];
        $descriptions = $_POST['description'] ?? [];
        $urls = $_POST['url'] ?? [];
        
        // Handle file uploads
        $files = $_FILES['material_file'] ?? null;
        
        $uploadCount = 0;
        $errors = [];
        
        // Process each material entry
        foreach ($titles as $index => $title) {
            $title = trim($title);
            $description = trim($descriptions[$index] ?? '');
            $url = trim($urls[$index] ?? '');
            
            // Skip empty entries
            if (empty($title)) continue;
            
            $finalUrl = $url;
            
            // Handle file upload for this index
            if ($files && !empty($files['name'][$index])) {
                $uploadDir = __DIR__ . '/assets/media/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $orig = $files['name'][$index];
                $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
                $tmpName = $files['tmp_name'][$index];
                $error = $files['error'][$index];
                
                if ($error === UPLOAD_ERR_OK) {
                    $safe = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($orig, PATHINFO_FILENAME));
                    $random = substr(md5(uniqid('', true)), 0, 10);
                    $filename = time() . '_' . $random . '_' . $safe . '.' . $ext;
                    $target = $uploadDir . $filename;
                    
                    if (move_uploaded_file($tmpName, $target)) {
                        $finalUrl = 'assets/media/' . $filename;
                    }
                }
            }
            
            // Save to database if we have title and either url or subject
            if ($title && $subject_id) {
                try {
                    $mid = Material::create($pdo, $subject_id, $title, $description, $finalUrl ?: null, $uploaded_by);
                    if ($mid) {
                        Activity::log($pdo, $user['id'], $user['name'], 'upload', "Uploaded material: {$title}", 'material', $mid);
                        $uploadCount++;
                    }
                } catch (Exception $e) {
                    $errors[] = "Failed to save '{$title}': " . $e->getMessage();
                }
            }
        }
        
        if ($uploadCount > 0) {
            $message = "✅ Successfully uploaded {$uploadCount} material(s)!";
            $messageType = 'success';
        }
        
        if (!empty($errors)) {
            $message .= " ⚠️ " . implode('; ', $errors);
            if ($uploadCount === 0) $messageType = 'danger';
        }
        
        if ($uploadCount === 0 && empty($errors)) {
            $message = 'Please enter at least one material title.';
            $messageType = 'warning';
        }
        
        // Redirect to prevent form resubmission
        header('Location: teacher_materials.php?msg=' . urlencode($message) . '&type=' . $messageType);
        exit;
        
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            try {
                Material::delete($pdo, $id);
                Activity::log($pdo, $user['id'], $user['name'], 'delete', "Deleted material ID {$id}", 'material', $id);
                $message = 'Material deleted!';
            } catch (Exception $e) {
                $message = 'Error deleting material';
                $messageType = 'danger';
            }
        }
        header('Location: teacher_materials.php?msg=' . urlencode($message) . '&type=' . $messageType);
        exit;
    }
}

// Get flash message
$message = $_GET['msg'] ?? '';
$messageType = $_GET['type'] ?? 'success';

// Get data
$subjects = Subject::all($pdo);
$materials = Material::allByTeacher($pdo, (int)$user['id']);

$page_title = 'My Materials - Teacher';
$page_css = 'assets/css/admin.css';
$extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.material-row { transition: all 0.2s ease; }
.material-row:hover { background: #f8f9fa; }
.material-entry-box { 
    background: #f8f9fa; 
    border-radius: 8px; 
    padding: 15px; 
    margin-bottom: 10px;
    border: 1px solid #dee2e6;
}
.material-entry-box:not(:first-child) {
    border-left: 3px solid #0d6efd;
}
.remove-material {
    cursor: pointer;
    color: #dc3545;
    font-size: 20px;
    font-weight: bold;
    line-height: 1;
    padding: 0 5px;
}
.remove-material:hover {
    color: #a71d2a;
}
</style>';

include __DIR__ . '/includes/header.php'; ?>
<style>.navbar.fixed-top{display:none!important}body{padding-top:0!important}</style>
<?php
include __DIR__ . '/includes/teacher_sidebar.php';
?>

<div class="admin-topbar">
  <button class="btn btn-light d-lg-none me-2" data-toggle="sidebar"><i class="fa fa-bars"></i></button>
  <div class="d-flex justify-content-between align-items-center w-100">
    <h5 style="margin:0; margin-left:60px;">📚 My Materials</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
      <i class="fa fa-plus-circle me-1"></i> Add Materials
    </button>
  </div>
</div>

<div class="admin-content">
  <div class="container-fluid">
    
    <!-- Flash Message -->
    <?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
      <?php echo $message; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <div class="card bg-white p-3 text-center shadow-sm">
          <div class="text-muted">Total Materials</div>
          <div class="h3 text-primary"><?php echo count($materials); ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card bg-white p-3 text-center shadow-sm">
          <div class="text-muted">Subjects Covered</div>
          <div class="h3 text-success">
            <?php 
              $uniqueSubjects = array_unique(array_column($materials, 'subject_id'));
              echo count($uniqueSubjects);
            ?>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card bg-white p-3 text-center shadow-sm">
          <div class="text-muted">Latest Upload</div>
          <div class="h6 text-info pt-2">
            <?php echo !empty($materials) ? date('M j, Y', strtotime($materials[0]['created_at'])) : 'N/A'; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Materials Table -->
    <div class="card bg-white p-3 shadow-sm">
      <?php if (empty($materials)): ?>
        <div class="text-center py-5">
          <i class="fa fa-folder-open fa-4x text-muted mb-3"></i>
          <h5>No Materials Yet</h5>
          <p class="text-muted">Click "Add Materials" to upload your first teaching resource</p>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="fa fa-plus-circle me-1"></i> Add Materials
          </button>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Title</th>
                <th>Subject</th>
                <th>Type</th>
                <th>Uploaded</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($materials as $m): 
                $fileType = '';
                if ($m['url']) {
                    $ext = pathinfo($m['url'], PATHINFO_EXTENSION);
                    if (in_array($ext, ['pdf'])) $fileType = 'PDF';
                    elseif (in_array($ext, ['doc','docx'])) $fileType = 'Word';
                    elseif (in_array($ext, ['ppt','pptx'])) $fileType = 'PPT';
                    elseif (in_array($ext, ['xls','xlsx'])) $fileType = 'Excel';
                    else $fileType = 'File';
                }
              ?>
              <tr class="material-row">
                <td><?php echo $m['id']; ?></td>
                <td><strong><?php echo htmlspecialchars($m['title']); ?></strong></td>
                <td><span class="badge bg-info"><?php echo htmlspecialchars($m['subject_title'] ?? 'N/A'); ?></span></td>
                <td>
                  <?php if ($fileType): ?>
                    <span class="badge bg-secondary"><?php echo $fileType; ?></span>
                  <?php else: ?>
                    <span class="badge bg-light text-dark">Link</span>
                  <?php endif; ?>
                </td>
                <td><small><?php echo date('M j, Y', strtotime($m['created_at'])); ?></small></td>
                <td class="text-end">
                  <?php if (!empty($m['url'])): ?>
                    <a class="btn btn-sm btn-outline-primary" href="<?php echo htmlspecialchars($m['url']); ?>" target="_blank" title="Open">
                      <i class="fa fa-external-link-alt"></i>
                    </a>
                    <a class="btn btn-sm btn-outline-success" href="<?php echo htmlspecialchars($m['url']); ?>" download title="Download">
                      <i class="fa fa-download"></i>
                    </a>
                  <?php endif; ?>
                  <form method="post" style="display:inline;" onsubmit="return confirm('Delete this material?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                      <i class="fa fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Bulk Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" enctype="multipart/form-data" class="modal-content">
      <input type="hidden" name="action" value="upload">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fa fa-cloud-upload-alt me-2"></i>Add Materials</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label fw-bold">Subject <span class="text-danger">*</span></label>
          <select name="subject_id" class="form-select" required>
            <option value="">-- Select Subject --</option>
            <?php foreach ($subjects as $s): ?>
              <option value="<?php echo $s['id']; ?>">
                <?php echo htmlspecialchars($s['title'] . ' (' . $s['code'] . ')'); ?>
              </option>
            <?php endforeach; ?>
          </select>
          <small class="text-muted">All materials in this batch will be assigned to this subject</small>
        </div>
        
        <hr>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="mb-0">Materials <small class="text-muted">(Add multiple at once)</small></h6>
          <span id="materialCount" class="badge bg-primary">1 material</span>
        </div>
        
        <div id="materialsContainer">
          <!-- Material Entry 1 -->
          <div class="material-entry-box">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge bg-secondary">Material #1</span>
            </div>
            <div class="row g-2">
              <div class="col-md-6 mb-2">
                <label class="form-label small">Title <span class="text-danger">*</span></label>
                <input type="text" name="title[]" class="form-control" placeholder="e.g., Chapter 1 Notes">
              </div>
              <div class="col-md-6 mb-2">
                <label class="form-label small">File (optional)</label>
                <input type="file" name="material_file[]" class="form-control">
              </div>
              <div class="col-md-6 mb-2">
                <label class="form-label small">Or URL</label>
                <input type="text" name="url[]" class="form-control" placeholder="https://example.com/file.pdf">
              </div>
              <div class="col-md-6 mb-2">
                <label class="form-label small">Description</label>
                <input type="text" name="description[]" class="form-control" placeholder="Brief description...">
              </div>
            </div>
            <!-- Add Another button inside this entry -->
            <div class="text-center mt-2">
              <button type="button" class="btn btn-sm btn-outline-secondary add-another-btn" onclick="addMaterialEntry()">
                <i class="fa fa-plus"></i> Add Another Material
              </button>
            </div>
          </div>
        </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
          <i class="fa fa-upload me-1"></i> Upload All Materials
        </button>
      </div>
    </form>
  </div>
</div>

<?php
$page_js = 'assets/js/admin.js';

$extra_footer = '<script>

var materialCount = 1;

function addMaterialEntry() {
    materialCount++;
    var container = document.getElementById("materialsContainer");
    
    var entry = document.createElement("div");
    entry.className = "material-entry-box";
    entry.innerHTML = "<div class=\"d-flex justify-content-between align-items-center mb-2\">" +
        "<span class=\"badge bg-secondary\">Material #" + materialCount + "</span>" +
        "<span class=\"remove-material\" onclick=\"removeMaterialEntry(this)\" title=\"Remove\">&times;</span>" +
        "</div>" +
        "<div class=\"row g-2\">" +
        "<div class=\"col-md-6 mb-2\"><label class=\"form-label small\">Title <span class=\"text-danger\">*</span></label>" +
        "<input type=\"text\" name=\"title[]\" class=\"form-control\" placeholder=\"Material title\"></div>" +
        "<div class=\"col-md-6 mb-2\"><label class=\"form-label small\">File (optional)</label>" +
        "<input type=\"file\" name=\"material_file[]\" class=\"form-control\"></div>" +
        "<div class=\"col-md-6 mb-2\"><label class=\"form-label small\">Or URL</label>" +
        "<input type=\"text\" name=\"url[]\" class=\"form-control\" placeholder=\"https://...\"></div>" +
        "<div class=\"col-md-6 mb-2\"><label class=\"form-label small\">Description</label>" +
        "<input type=\"text\" name=\"description[]\" class=\"form-control\" placeholder=\"Brief description\"></div>" +
        "</div>" +
        "<div class=\"text-center mt-2\">" +
        "<button type=\"button\" class=\"btn btn-sm btn-outline-secondary\" onclick=\"addMaterialEntry()\">" +
        "<i class=\"fa fa-plus\"></i> Add Another Material</button></div>";
    
    container.appendChild(entry);
    updateMaterialCount();
    entry.scrollIntoView({ behavior: "smooth", block: "center" });
}

function removeMaterialEntry(element) {
    var entries = document.querySelectorAll("#materialsContainer .material-entry-box");
    if (entries.length > 1) {
        element.closest(".material-entry-box").remove();
        materialCount--;
        updateMaterialNumbers();
        updateMaterialCount();
    }
}

function updateMaterialNumbers() {
    var entries = document.querySelectorAll("#materialsContainer .material-entry-box");
    entries.forEach(function(entry, index) {
        var badge = entry.querySelector(".badge");
        if (badge) badge.textContent = "Material #" + (index + 1);
    });
}

function updateMaterialCount() {
    var entries = document.querySelectorAll("#materialsContainer .material-entry-box");
    var countBadge = document.getElementById("materialCount");
    if (countBadge) {
        var count = entries.length;
        countBadge.textContent = count + " material" + (count !== 1 ? "s" : "");
    }
}

document.addEventListener("DOMContentLoaded", function() {
var toggleBtns = document.querySelectorAll("[data-toggle=\"sidebar\"]");
var sidebar = document.getElementById("teacher-sidebar");
var overlay = document.querySelector(".sidebar-overlay");

toggleBtns.forEach(function(btn) {
  btn.addEventListener("click", function() {
    sidebar.classList.toggle("show");
    if (overlay) overlay.classList.toggle("show");
  });
});

    var addBtn = document.querySelector("[data-bs-target=\"#uploadModal\"]");
    if (addBtn) {
        addBtn.addEventListener("click", function() {
            setTimeout(function() {
                var container = document.getElementById("materialsContainer");
                if (!container) return;
                var entries = container.querySelectorAll(".material-entry-box");
                for (var i = 1; i < entries.length; i++) {
                    entries[i].remove();
                }
                materialCount = 1;
                var firstEntry = entries[0];
                if (firstEntry) {
                    var inputs = firstEntry.querySelectorAll("input");
                    for (var j = 0; j < inputs.length; j++) {
                        if (inputs[j].type !== "hidden") inputs[j].value = "";
                    }
                }
                updateMaterialCount();
            }, 200);
        });
    }
    
    setTimeout(function() {
        var alerts = document.querySelectorAll(".alert");
        for (var k = 0; k < alerts.length; k++) {
            (function(alert) {
                alert.style.transition = "opacity 0.5s";
                alert.style.opacity = "0";
                setTimeout(function() {
                    if (alert.parentNode) alert.parentNode.removeChild(alert);
                }, 500);
            })(alerts[k]);
        }
    }, 5000);
});
</script>';

include __DIR__ . '/includes/footer.php';
?>