<?php
$page_title = 'Manage News - Apex Admin';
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
  <h5 style="margin-left: 60px;">Manage News</h5>
</div>

<div class="admin-content">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <input id="newsSearch" class="form-control" placeholder="Search news..." style="min-width:240px">
      <div><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewsModal">Create News</button></div>
    </div>

    <div id="newsList" class="row g-3">
      <!-- news cards injected here -->
    </div>
    <nav class="mt-3"><ul id="newsPager" class="pagination"></ul></nav>
  </div>
</div>

<!-- Add News Modal -->
<div class="modal fade" id="addNewsModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Create News</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <form id="addNewsForm">
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Title</label><input name="title" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Image (optional)</label><input name="image" type="file" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" rows="6" class="form-control" required></textarea></div>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Publish</button></div>
      </form>
    </div>
  </div>
</div>

<!-- Edit News Modal -->
<div class="modal fade" id="editNewsModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit News</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="editNewsForm">
        <input type="hidden" name="id" id="editNewsId">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" id="editNewsTitle" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="body" id="editNewsBody" rows="8" class="form-control" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update News</button>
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

  var list = document.getElementById("newsList");
  var pager = document.getElementById("newsPager");
  var search = document.getElementById("newsSearch");
  var addForm = document.getElementById("addNewsForm");
  var editForm = document.getElementById("editNewsForm");
  var perPage = 6;
  var currentPage = 1;

  function esc(s) { if (!s) return ""; return s.toString().replace(/</g,"&lt;").replace(/>/g,"&gt;"); }
  
  function short(s, n) { if (!n) n = 200; if (!s) return ""; var e = esc(s); return e.slice(0, n) + (s.length > n ? "..." : ""); }
  
  function fmt(dt) { try { return new Date(dt).toLocaleString(); } catch(e) { return dt || ""; } }

  async function load(page) {
    if (!page) page = 1;
    currentPage = page;
    var q = encodeURIComponent(search.value || "");
    try {
      var res = await fetch("admin_api/news.php?page=" + page + "&per_page=" + perPage + "&q=" + q, {credentials: "same-origin"});
      if (!res.ok) return;
      var json = await res.json();
      list.innerHTML = "";
      if (json.data && json.data.length > 0) {
        json.data.forEach(function(n) {
          var col = document.createElement("div");
          col.className = "col-md-6 col-lg-4";
          var card = document.createElement("div");
          card.className = "card-compact bg-white p-3 h-100";
          card.innerHTML = "<h6>" + esc(n.title) + "</h6><p class=\"text-muted small mb-2\"><i class=\"fa fa-user me-1\"></i>" + esc(n.author || "Admin") + " | <i class=\"fa fa-calendar ms-2 me-1\"></i>" + fmt(n.published_at) + "</p><p class=\"mb-3\">" + short(n.body || "", 150) + "</p><div class=\"d-flex gap-2 mt-auto\"><button class=\"btn btn-sm btn-outline-primary edit-news\" data-id=\"" + n.id + "\"><i class=\"fa fa-edit me-1\"></i>Edit</button><button class=\"btn btn-sm btn-outline-danger delete-news\" data-id=\"" + n.id + "\"><i class=\"fa fa-trash me-1\"></i>Delete</button></div>";
          col.appendChild(card);
          list.appendChild(col);
        });
      } else {
        list.innerHTML = "<div class=\"col-12\"><div class=\"alert alert-info\">No news found.</div></div>";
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
    } catch(error) { list.innerHTML = "<div class=\"col-12\"><div class=\"alert alert-danger\">Error loading news</div></div>"; }
  }

  if (search) search.addEventListener("input", function() { load(1); });
  load(1);

  // Create News
  if (addForm) {
    addForm.addEventListener("submit", async function(e) {
      e.preventDefault();
      var titleInput = this.querySelector("input[name=\"title\"]");
      var descInput = this.querySelector("textarea[name=\"description\"]");
      var title = titleInput ? titleInput.value.trim() : "";
      var body = descInput ? descInput.value.trim() : "";
      if (!title || !body) { alert("Title and content are required"); return; }
      
      try {
        var r = await fetch("admin_api/news.php", { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ action: "create", title: title, body: body }) });
        var j = null;
        try { j = await r.json(); } catch(e) {}
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        if (r.ok && j && j.success) {
          bootstrap.Modal.getInstance(document.getElementById("addNewsModal")).hide();
          this.reset();
          load(1);
          alert("News published!");
        } else { alert("Create failed: " + (j && j.error ? j.error : "Server error")); }
      } catch(error) { alert("Error: " + error.message); }
    });
  }

  // Edit News
  if (editForm) {
    editForm.addEventListener("submit", async function(e) {
      e.preventDefault();
      var id = document.getElementById("editNewsId").value;
      var title = document.getElementById("editNewsTitle").value.trim();
      var body = document.getElementById("editNewsBody").value.trim();
      if (!title || !body) { alert("Title and content are required"); return; }
      
      try {
        var r = await fetch("admin_api/news.php", { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ action: "update", id: parseInt(id), title: title, body: body }) });
        var j = null;
        try { j = await r.json(); } catch(e) {}
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        if (r.ok && j && j.success) {
          bootstrap.Modal.getInstance(document.getElementById("editNewsModal")).hide();
          load(currentPage);
          alert("News updated!");
        } else { alert("Update failed"); }
      } catch(error) { alert("Error: " + error.message); }
    });
  }

  // Edit/Delete buttons
  document.addEventListener("click", async function(e) {
    var editBtn = e.target.matches(".edit-news") ? e.target : e.target.closest(".edit-news");
    if (editBtn) {
      var id = editBtn.dataset.id;
      try {
        var r = await fetch("admin_api/news.php?id=" + encodeURIComponent(id), { credentials: "same-origin" });
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        var j = await r.json();
        var n = j.data;
        if (!n) { alert("News not found"); return; }
        document.getElementById("editNewsId").value = n.id;
        document.getElementById("editNewsTitle").value = n.title || "";
        document.getElementById("editNewsBody").value = n.body || "";
        new bootstrap.Modal(document.getElementById("editNewsModal")).show();
      } catch(error) { alert("Error: " + error.message); }
    }
    
    var delBtn = e.target.matches(".delete-news") ? e.target : e.target.closest(".delete-news");
    if (delBtn) {
      if (!confirm("Delete this news?")) return;
      var id = delBtn.dataset.id;
      try {
        var r = await fetch("admin_api/news.php", { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ action: "delete", id: id }) });
        var j = null;
        try { j = await r.json(); } catch(e) {}
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        if (r.ok && j && j.success) { load(currentPage); alert("News deleted"); }
        else { alert("Delete failed"); }
      } catch(error) { alert("Error: " + error.message); }
    }
  });
});
</script>';

include __DIR__ . '/includes/footer.php';
?>
