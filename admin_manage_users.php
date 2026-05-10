<?php
$page_title = 'Manage Users - Apex Admin';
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
    <h5 style="margin-left: 60px;">Manage Users</h5>
</div>

<div class="admin-content">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="search-filter">
        <input id="usersSearch" class="form-control" placeholder="Search users..." style="min-width:220px">
        <select id="roleFilter" class="form-select">
          <option value="">All Roles</option>
        </select>
      </div>
      <div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">Add User</button>
        <button id="toggleDebug" onclick="(function(){var p=document.getElementById('apiDebug'); if(!p) return; p.style.display = (p.style.display==='block' ? 'none' : 'block');})()" class="btn btn-outline-secondary ms-2">Debug</button>
      </div>
    </div>

    <pre id="apiDebug" style="display:none; white-space:pre-wrap; max-height:200px; overflow:auto; border:1px solid #eee; padding:8px; margin:12px 0; background:#fff;"></pre>

    <div class="card-compact bg-white">
      <div class="table-responsive">
        <table id="usersTable" class="table datatable align-middle">
          <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th></tr></thead>
          <tbody>
          </tbody>
        </table>
        <nav><ul id="usersPager" class="pagination mt-3"></ul></nav>
      </div>
    </div>
  </div>
</div>

      <!-- Edit User Modal -->
      <!-- <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form id="editUserForm">
            <input type="hidden" name="id" id="editUserId">
            <div class="modal-body">
              <div class="mb-3"><label class="form-label">Name</label><input name="name" id="editName" class="form-control" required></div>
              <div class="mb-3"><label class="form-label">Email</label><input name="email" id="editEmail" type="email" class="form-control" required></div>
              <div class="mb-3"><label class="form-label">Role</label><select name="role" id="editRoleSelect" class="form-select"><option value="">Select role</option></select></div>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Save Changes</button></div>
            </form>
          </div>
        </div>
      </div> -->

      <!-- Edit User Modal -->
<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="editUserForm">
        <input type="hidden" name="id" id="editUserId">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input name="name" id="editName" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" id="editEmail" type="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">New Password</label>
            <input name="password" id="editPassword" type="password" class="form-control" 
                   placeholder="Leave blank to keep current password" minlength="6">
            <small class="text-muted">Only fill if you want to change password</small>
          </div>
          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input name="confirm_password" id="editConfirmPassword" type="password" class="form-control" 
                   placeholder="Confirm new password">
          </div>
          <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" id="editRoleSelect" class="form-select" required>
              <option value="">Select role</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button class="btn btn-primary" type="submit">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

  <!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Add User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <form id="addUserForm">
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Full Name</label><input name="name" id="addName" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Email</label><input name="email" id="addEmail" type="email" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Password</label><input name="password" id="addPassword" type="password" class="form-control" required minlength="6"></div>
        <div class="mb-3"><label class="form-label">Role</label><select name="role_id" id="addRoleSelect" class="form-select" required><option value="">Select role</option></select></div>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Add User</button></div>
      </form>
    </div>
  </div>
</div>

<!-- Add User Modal -->
<!-- <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Add User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <form id="addUserForm">
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Role</label><select name="role" id="addRoleSelect" class="form-select"><option value="">Select role</option></select></div>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Add User</button></div>
      </form>
    </div>
  </div>
</div> -->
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

  // User management code
  var tableBody = document.querySelector("#usersTable tbody");
  var pager = document.getElementById("usersPager");
  var search = document.getElementById("usersSearch");
  var roleFilter = document.getElementById("roleFilter");
  var addRoleSelect = document.getElementById("addRoleSelect");
  var perPage = 8;
  var currentPage = 1;

  function debugShow(obj) {
    var pre = document.getElementById("apiDebug");
    if (!pre) return;
    pre.textContent = typeof obj === "string" ? obj : JSON.stringify(obj, null, 2);
  }
  
  function apiDebug(label, res, json) {
    try {
      var entry = {label: label, status: res ? res.status : null, body: json};
      debugShow(entry);
      console.log("API Debug:", entry);
    } catch(e) {}
  }

  async function fetchRoles() {
    try {
      var r = await fetch("admin_api/roles.php", {credentials: "same-origin"});
      if (!r.ok) return [];
      var j = await r.json();
      return j.data || [];
    } catch(e) { return []; }
  }

  async function populateRoles() {
    var roles = await fetchRoles();
    roleFilter.innerHTML = "<option value=\"\">All Roles</option>" + roles.map(function(r) { return "<option value=\"" + r.id + "\">" + r.name + "</option>"; }).join("");
    if (addRoleSelect) addRoleSelect.innerHTML = "<option value=\"\">Select role</option>" + roles.map(function(r) { return "<option value=\"" + r.id + "\">" + r.name + "</option>"; }).join("");
    var editRole = document.getElementById("editRoleSelect");
    if (editRole) editRole.innerHTML = "<option value=\"\">Select role</option>" + roles.map(function(r) { return "<option value=\"" + r.id + "\">" + r.name + "</option>"; }).join("");
  }

  async function load(page) {
    if (!page) page = 1;
    currentPage = page;
    var q = encodeURIComponent(search.value || "");
    var role = encodeURIComponent(roleFilter.value || "");
    var res = await fetch("admin_api/users.php?page=" + page + "&per_page=" + perPage + "&q=" + q + "&role=" + role, {credentials: "same-origin"});
    if (!res.ok) return;
    var json = await res.json();
    tableBody.innerHTML = "";
    json.data.forEach(function(u) {
      var tr = document.createElement("tr");
      tr.innerHTML = "<td>" + u.name + "</td><td>" + u.email + "</td><td>" + (u.role_name || "") + "</td><td>" + (u.created_at || "") + "</td><td class=\"table-actions\"><button class=\"btn btn-sm btn-outline-secondary edit-user\" data-id=\"" + u.id + "\">Edit</button> <button class=\"btn btn-sm btn-danger delete-user\" data-id=\"" + u.id + "\">Delete</button></td>";
      tableBody.appendChild(tr);
    });
    pager.innerHTML = "";
    var total = json.total;
    var pages = Math.max(1, Math.ceil(total / perPage));
    for (var i = 1; i <= pages; i++) {
      var li = document.createElement("li");
      li.className = "page-item" + (i === page ? " active" : "");
      li.innerHTML = "<a class=\"page-link\" href=\"#\">" + i + "</a>";
      (function(p) { li.addEventListener("click", function(e) { e.preventDefault(); load(p); }); })(i);
      pager.appendChild(li);
    }
  }

  populateRoles();
  load(1);
  
  [search, roleFilter].forEach(function(el) { if (el) el.addEventListener("input", function() { load(1); }); });

  // Add User
  var addUserForm = document.getElementById("addUserForm");
  if (addUserForm) {
    addUserForm.addEventListener("submit", async function(e) {
      e.preventDefault();
      var nameInput = this.querySelector("input[name=\"name\"]");
      var emailInput = this.querySelector("input[name=\"email\"]");
      var passwordInput = this.querySelector("input[name=\"password\"]");
      var roleSelect = this.querySelector("select[name=\"role_id\"]");
      var name = nameInput ? nameInput.value.trim() : "";
      var email = emailInput ? emailInput.value.trim() : "";
      var password = passwordInput ? passwordInput.value : "";
      var role_id = roleSelect ? parseInt(roleSelect.value, 10) : 0;
      
      var payload = { action: "create", name: name, email: email, password: password, role_id: role_id };
      
      try {
        var r = await fetch("admin_api/users.php", { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json" }, body: JSON.stringify(payload) });
        var j = null;
        try { j = await r.json(); } catch(e) { j = { error: "parse_error" }; }
        
        if (r.status === 401 || (j && j.error === "login_required")) { alert("Please log in again"); window.location = "login.php"; return; }
        if (r.status === 403 || (j && j.error === "forbidden")) { alert("Permission denied"); return; }
        
        if (r.ok && j && j.success) {
          bootstrap.Modal.getInstance(document.getElementById("addUserModal")).hide();
          this.reset();
          load(1);
        } else {
          var errMsg = "Create failed: " + (j && j.error ? j.error : "server error");
          if (j && j.fields) errMsg += "\\nMissing: " + Object.keys(j.fields).join(", ");
          alert(errMsg);
        }
      } catch(error) { alert("Network error: " + error.message); }
    });
  }

  // Edit User
  document.addEventListener("click", async function(e) {
    if (e.target.classList.contains("edit-user") || e.target.closest(".edit-user")) {
      var button = e.target.classList.contains("edit-user") ? e.target : e.target.closest(".edit-user");
      var id = button.dataset.id;
      button.disabled = true;
      button.textContent = "Loading...";
      
      try {
        var r = await fetch("admin_api/users.php?id=" + encodeURIComponent(id), { credentials: "same-origin" });
        if (r.status === 401) { alert("Please log in again"); window.location = "login.php"; return; }
        var j = await r.json();
        var u = j.data;
        if (!u) { alert("User not found"); return; }
        
        document.getElementById("editUserId").value = u.id;
        document.getElementById("editName").value = u.name || "";
        document.getElementById("editEmail").value = u.email || "";
        document.getElementById("editPassword").value = "";
        document.getElementById("editConfirmPassword").value = "";
        
        var editRole = document.getElementById("editRoleSelect");
        if (editRole) {
          if (editRole.options.length <= 1) await populateRoles();
          editRole.value = u.role_id || "";
        }
        new bootstrap.Modal(document.getElementById("editUserModal")).show();
      } catch(error) { alert("Error: " + error.message); }
      finally { button.disabled = false; button.textContent = "Edit"; }
    }

    // Delete User
    if (e.target.matches(".delete-user")) {
      if (!confirm("Delete this user?")) return;
      var id = e.target.dataset.id;
      var r = await fetch("admin_api/users.php", { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ action: "delete", id: id }) });
      var j = null;
      try { j = await r.json(); } catch(e) {}
      if (r.status === 401 || (j && j.error === "login_required")) { alert("Please log in again"); window.location = "login.php"; return; }
      if (r.ok && j && j.success) load(currentPage);
      else alert("Delete failed");
    }
  });

  // Edit form submit
  var editUserForm = document.getElementById("editUserForm");
  if (editUserForm) {
    editUserForm.addEventListener("submit", async function(e) {
      e.preventDefault();
      var id = document.getElementById("editUserId").value;
      var name = document.getElementById("editName").value.trim();
      var email = document.getElementById("editEmail").value.trim();
      var password = document.getElementById("editPassword").value;
      var confirmPassword = document.getElementById("editConfirmPassword").value;
      var role_id = parseInt(document.getElementById("editRoleSelect").value, 10);
      
      if (!name || !email || !role_id) { alert("Please fill all fields"); return; }
      if (password && password.length < 6) { alert("Password must be at least 6 characters"); return; }
      if (password && password !== confirmPassword) { alert("Passwords do not match"); return; }
      
      var payload = { action: "update", id: parseInt(id), name: name, email: email, role_id: role_id };
      if (password) payload.password = password;
      
      var r = await fetch("admin_api/users.php", { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json" }, body: JSON.stringify(payload) });
      var j = await r.json().catch(function() { return null; });
      
      if (r.ok && j && j.success) {
        bootstrap.Modal.getInstance(document.getElementById("editUserModal")).hide();
        document.getElementById("editPassword").value = "";
        document.getElementById("editConfirmPassword").value = "";
        load(currentPage);
        alert("User updated successfully");
      } else if (j && j.error === "email_exists") {
        alert("Email already used by another user");
      } else {
        alert("Update failed");
      }
    });
  }
});
</script>';

include __DIR__ . '/includes/footer.php';
?>