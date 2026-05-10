<?php
$page_title = 'Manage Classes - Apex Admin';
$page_css = 'assets/css/admin.css';
$extra_head = '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">';
include __DIR__ . '/includes/header.php'; ?>
<style>.navbar.fixed-top{display:none!important}body{padding-top:0!important}</style>
<?php
include __DIR__ . '/includes/admin_sidebar.php';
?>
<div class="sidebar-overlay" data-toggle="sidebar"></div>
<div class="admin-topbar">
  <button class="btn btn-light d-lg-none me-2" data-toggle="sidebar"><i class="fa fa-bars"></i></button>
    <h5 style="margin-left: 60px;">Manage Classes</h5>
</div>

<div class="admin-content">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <input id="classesSearch" class="form-control" placeholder="Search classes..." style="min-width:240px">
      <div><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClassModal">Add Class</button></div>
    </div>

    <div class="card-compact bg-white mb-3 p-3">
      <h6>Classes Overview</h6>
      <div class="row">
        <div class="col"><strong>24</strong><div class="text-muted">Total Classes</div></div>
        <div class="col"><strong>78</strong><div class="text-muted">Assigned Teachers</div></div>
      </div>
    </div>

    <div class="card-compact bg-white">
      <div class="table-responsive">
        <table id="classesTable" class="table datatable">
          <thead><tr><th>Class Name</th><th>Description</th><th>Actions</th></tr></thead>
          <tbody>
          </tbody>
        </table>
        <nav><ul id="classesPager" class="pagination mt-3"></ul></nav>
      </div>
    </div>
  </div>
</div>

<!-- Add Class Modal -->
<div class="modal fade" id="addClassModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Add Class</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <form id="addClassForm">
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Class Name</label><input name="name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control"></textarea></div>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Add Class</button></div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Class Modal -->
<div class="modal fade" id="editClassModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Class</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="editClassForm">
        <input type="hidden" name="id" id="editClassId">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Class Name</label>
            <input name="name" id="editClassName" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" id="editClassDescription" class="form-control" rows="3"></textarea>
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

  var tableBody = document.querySelector("#classesTable tbody");
  var pager = document.getElementById("classesPager");
  var search = document.getElementById("classesSearch");
  var addForm = document.getElementById("addClassForm");
  var editForm = document.getElementById("editClassForm");
  var perPage = 10;
  var currentPage = 1;

  async function load(page) {
    if (!page) page = 1;
    currentPage = page;
    var q = encodeURIComponent(search.value || "");
    var res = await fetch("admin_api/classes.php?page=" + page + "&per_page=" + perPage + "&q=" + q, {credentials: "same-origin"});
    if (!res.ok) return;
    var json = await res.json();
    tableBody.innerHTML = "";
    if (json.data && json.data.length > 0) {
      json.data.forEach(function(c) {
        var tr = document.createElement("tr");
        tr.innerHTML = "<td>" + (c.name || "") + "</td><td>" + ((c.description || "").substring(0, 160)) + "</td><td><button class=\"btn btn-sm btn-outline-primary edit-class\" data-id=\"" + c.id + "\">Edit</button> <button class=\"btn btn-sm btn-danger delete-class\" data-id=\"" + c.id + "\">Delete</button></td>";
        tableBody.appendChild(tr);
      });
    } else {
      tableBody.innerHTML = "<tr><td colspan=\"3\" class=\"text-center\">No classes found</td></tr>";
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
  }

  if (search) search.addEventListener("input", function() { load(1); });

  // Add Class
  if (addForm) {
    addForm.addEventListener("submit", async function(e) {
      e.preventDefault();
      var nameInput = this.querySelector("input[name=\"name\"]");
      var descInput = this.querySelector("textarea[name=\"description\"]");
      var name = nameInput ? nameInput.value.trim() : "";
      var description = descInput ? descInput.value.trim() : "";
      if (!name) { alert("Class name is required"); return; }
      
      try {
        var r = await fetch("admin_api/classes.php", { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ action: "create", name: name, description: description }) });
        var j = null;
        try { j = await r.json(); } catch(e) {}
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        if (r.ok && j && j.success) {
          bootstrap.Modal.getInstance(document.getElementById("addClassModal")).hide();
          this.reset();
          load(1);
          alert("Class added successfully");
        } else {
          alert("Create failed: " + (j && j.error ? j.error : "Server error"));
        }
      } catch(error) { alert("Network error: " + error.message); }
    });
  }

  // Edit Class
  if (editForm) {
    editForm.addEventListener("submit", async function(e) {
      e.preventDefault();
      var id = document.getElementById("editClassId").value;
      var name = document.getElementById("editClassName").value.trim();
      var description = document.getElementById("editClassDescription").value.trim();
      if (!name) { alert("Class name is required"); return; }
      
      try {
        var r = await fetch("admin_api/classes.php", { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ action: "update", id: parseInt(id), name: name, description: description }) });
        var j = await r.json().catch(function() { return null; });
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        if (r.ok && j && j.success) {
          bootstrap.Modal.getInstance(document.getElementById("editClassModal")).hide();
          load(currentPage);
          alert("Class updated successfully");
        } else {
          alert("Update failed");
        }
      } catch(error) { alert("Error: " + error.message); }
    });
  }

  // Edit/Delete buttons
  document.addEventListener("click", async function(e) {
    if (e.target.matches(".edit-class")) {
      var id = e.target.dataset.id;
      try {
        var r = await fetch("admin_api/classes.php?id=" + encodeURIComponent(id), { credentials: "same-origin" });
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        var j = await r.json();
        var d = j.data;
        if (!d) { alert("Class not found"); return; }
        document.getElementById("editClassId").value = d.id;
        document.getElementById("editClassName").value = d.name || "";
        document.getElementById("editClassDescription").value = d.description || "";
        new bootstrap.Modal(document.getElementById("editClassModal")).show();
      } catch(error) { alert("Error: " + error.message); }
    }
    
    if (e.target.matches(".delete-class")) {
      if (!confirm("Delete this class?")) return;
      var id = e.target.dataset.id;
      try {
        var r = await fetch("admin_api/classes.php", { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ action: "delete", id: id }) });
        var j = null;
        try { j = await r.json(); } catch(e) {}
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        if (r.ok && j && j.success) { load(currentPage); alert("Class deleted"); }
        else { alert("Delete failed"); }
      } catch(error) { alert("Error: " + error.message); }
    }
  });

  load(1);
});
</script>';

include __DIR__ . '/includes/footer.php';
?>