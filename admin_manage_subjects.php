<?php
$page_title = 'Manage Subjects - Apex Admin';
$page_css = 'assets/css/admin.css';
$extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">'
  . '<style>html,body{height:100%;}body{display:flex;flex-direction:column;min-height:100vh;} .site-content{flex:1;}</style>';
include __DIR__ . '/includes/header.php'; ?>
<style>.navbar.fixed-top{display:none!important}body{padding-top:0!important}</style>
<?php
include __DIR__ . '/includes/admin_sidebar.php';
?>
<div class="sidebar-overlay" data-toggle="sidebar"></div>
<div class="admin-topbar">
  <button class="btn btn-light d-lg-none me-2" data-toggle="sidebar"><i class="fa fa-bars"></i></button>
  <h5 style="margin-left: 60px;">Manage Subjects</h5>
</div>

<div class="admin-content">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <input id="subjectsSearch" class="form-control" placeholder="Search subjects..." style="min-width:240px">
      <div><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubjectModal">Add Subject</button></div>
    </div>

    <div class="card-compact bg-white">
      <div class="table-responsive">
        <table id="subjectsTable" class="table datatable">
          <thead><tr><th>Code</th><th>Title</th><th>Class</th><th>Actions</th></tr></thead>
          <tbody>
          </tbody>
        </table>
        <nav><ul id="subjectsPager" class="pagination mt-3"></ul></nav>
      </div>
    </div>
  </div>
</div>

<!-- Add Subject Modal -->
<div class="modal fade" id="addSubjectModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Add Subject</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <form id="addSubjectForm">
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Code</label><input name="code" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Title</label><input name="title" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Class</label><select name="class_id" id="subjectClassSelect" class="form-select"><option value="">Select class</option></select></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control"></textarea></div>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Add Subject</button></div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Subject Modal -->
<div class="modal fade" id="editSubjectModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Subject</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="editSubjectForm">
        <input type="hidden" name="id" id="editSubjectId">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Subject Code</label>
            <input name="code" id="editSubjectCode" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Subject Title</label>
            <input name="title" id="editSubjectTitle" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Class</label>
            <select name="class_id" id="editSubjectClassSelect" class="form-select">
              <option value="">Select class (optional)</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" id="editSubjectDescription" class="form-control" rows="3"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
$page_js = 'assets/js/admin.js';
$extra_footer = '<script>
document.addEventListener("DOMContentLoaded", function() {
  // Sidebar toggle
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

  var tableBody = document.querySelector("#subjectsTable tbody");
  var pager = document.getElementById("subjectsPager");
  var search = document.getElementById("subjectsSearch");
  var addForm = document.getElementById("addSubjectForm");
  var editForm = document.getElementById("editSubjectForm");
  var classSelect = document.getElementById("subjectClassSelect");
  var editClassSelect = document.getElementById("editSubjectClassSelect");
  var perPage = 10;
  var currentPage = 1;

  async function fetchClasses() {
    try {
      var r = await fetch("admin_api/classes.php?per_page=100", {credentials: "same-origin"});
      if (!r.ok) return [];
      var j = await r.json();
      return j.data || [];
    } catch(e) { return []; }
  }

  async function populateClasses() {
    var classes = await fetchClasses();
    var html = "<option value=\"\">Select class (optional)</option>" + classes.map(function(c) { return "<option value=\"" + c.id + "\">" + c.name + "</option>"; }).join("");
    if (classSelect) classSelect.innerHTML = html;
    if (editClassSelect) editClassSelect.innerHTML = html;
  }

  async function load(page) {
    if (!page) page = 1;
    currentPage = page;
    var q = encodeURIComponent(search.value || "");
    try {
      var res = await fetch("admin_api/subjects.php?page=" + page + "&per_page=" + perPage + "&q=" + q, {credentials: "same-origin"});
      if (!res.ok) return;
      var json = await res.json();
      tableBody.innerHTML = "";
      if (json.data && json.data.length > 0) {
        json.data.forEach(function(s) {
          var tr = document.createElement("tr");
          tr.innerHTML = "<td>" + (s.code || "") + "</td><td>" + (s.title || "") + "</td><td>" + (s.class_name || "<span class=\"text-muted\">Not assigned</span>") + "</td><td><button class=\"btn btn-sm btn-outline-primary edit-subject\" data-id=\"" + s.id + "\">Edit</button> <button class=\"btn btn-sm btn-danger delete-subject\" data-id=\"" + s.id + "\">Delete</button></td>";
          tableBody.appendChild(tr);
        });
      } else {
        tableBody.innerHTML = "<tr><td colspan=\"4\" class=\"text-center\">No subjects found</td></tr>";
      }
      pager.innerHTML = "";
      var total = json.total || 0;
      var pages = Math.max(1, Math.ceil(total / perPage));
      for (var i = 1; i <= pages; i++) {
        var li = document.createElement("li");
        li.className = "page-item" + (i === page ? " active" : "");
        li.innerHTML = "<a class=\"page-link\" href=\"#\">" + i + "</a>";
        (function(p) { li.addEventListener("click", function(e) { e.preventDefault(); load(p); }); })(i);
        pager.appendChild(li);
      }
    } catch(error) { console.error("Load error:", error); }
  }

  if (search) search.addEventListener("input", function() { load(1); });
  populateClasses();
  load(1);

  // Add Subject
  if (addForm) {
    addForm.addEventListener("submit", async function(e) {
      e.preventDefault();
      var codeInput = this.querySelector("input[name=\"code\"]");
      var titleInput = this.querySelector("input[name=\"title\"]");
      var clsSelect = this.querySelector("select[name=\"class_id\"]");
      var descInput = this.querySelector("textarea[name=\"description\"]");
      var code = codeInput ? codeInput.value.trim().toUpperCase() : "";
      var title = titleInput ? titleInput.value.trim() : "";
      var class_id = clsSelect && clsSelect.value ? parseInt(clsSelect.value, 10) : null;
      var description = descInput ? descInput.value.trim() : "";
      if (!code) { alert("Subject code is required"); return; }
      if (!title) { alert("Subject title is required"); return; }
      
      try {
        var r = await fetch("admin_api/subjects.php", { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ action: "create", code: code, title: title, class_id: class_id, description: description }) });
        var j = null;
        try { j = await r.json(); } catch(e) {}
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        if (r.ok && j && j.success) {
          bootstrap.Modal.getInstance(document.getElementById("addSubjectModal")).hide();
          this.reset();
          load(1);
          alert("Subject added successfully");
        } else {
          var err = "Create failed: ";
          if (j && j.error) err += j.error;
          if (j && j.msg) err += "\\n" + j.msg;
          alert(err);
        }
      } catch(error) { alert("Network error: " + error.message); }
    });
  }

  // Edit Subject
  if (editForm) {
    editForm.addEventListener("submit", async function(e) {
      e.preventDefault();
      var id = document.getElementById("editSubjectId").value;
      var code = document.getElementById("editSubjectCode").value.trim().toUpperCase();
      var title = document.getElementById("editSubjectTitle").value.trim();
      var class_id = editClassSelect && editClassSelect.value ? parseInt(editClassSelect.value, 10) : null;
      var description = document.getElementById("editSubjectDescription").value.trim();
      if (!code || !title) { alert("Code and title are required"); return; }
      
      try {
        var r = await fetch("admin_api/subjects.php", { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ action: "update", id: parseInt(id), code: code, title: title, class_id: class_id, description: description }) });
        var j = null;
        try { j = await r.json(); } catch(e) {}
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        if (r.ok && j && j.success) {
          bootstrap.Modal.getInstance(document.getElementById("editSubjectModal")).hide();
          load(currentPage);
          alert("Subject updated successfully");
        } else {
          alert("Update failed: " + (j && j.error ? j.error : "Server error"));
        }
      } catch(error) { alert("Error: " + error.message); }
    });
  }

  // Edit/Delete buttons
  document.addEventListener("click", async function(e) {
    if (e.target.matches(".edit-subject")) {
      var id = e.target.dataset.id;
      try {
        var r = await fetch("admin_api/subjects.php?id=" + encodeURIComponent(id), { credentials: "same-origin" });
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        var j = await r.json();
        var s = j.data;
        if (!s) { alert("Subject not found"); return; }
        document.getElementById("editSubjectId").value = s.id;
        document.getElementById("editSubjectCode").value = s.code || "";
        document.getElementById("editSubjectTitle").value = s.title || "";
        document.getElementById("editSubjectDescription").value = s.description || "";
        if (editClassSelect) {
          if (editClassSelect.options.length <= 1) await populateClasses();
          editClassSelect.value = s.class_id || "";
        }
        new bootstrap.Modal(document.getElementById("editSubjectModal")).show();
      } catch(error) { alert("Error: " + error.message); }
    }
    
    if (e.target.matches(".delete-subject")) {
      if (!confirm("Delete this subject?")) return;
      var id = e.target.dataset.id;
      try {
        var r = await fetch("admin_api/subjects.php", { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ action: "delete", id: id }) });
        var j = null;
        try { j = await r.json(); } catch(e) {}
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        if (r.ok && j && j.success) { load(currentPage); alert("Subject deleted"); }
        else { alert("Delete failed"); }
      } catch(error) { alert("Error: " + error.message); }
    }
  });
});
</script>';

include __DIR__ . '/includes/footer.php';
?>