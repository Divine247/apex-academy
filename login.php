<?php
// Simple login page for Apex Academy Project
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Apex Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container">
  <div class="row justify-content-center align-items-center" style="min-height:80vh;">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h4 class="card-title mb-3 text-center">Apex Academy — Login</h4>
          <?php if (!empty($_GET['error'])): ?>
            <div class="alert alert-danger" role="alert">
              <?php
              $err = $_GET['error'];
              if ($err === 'invalid') echo 'Invalid email or password.';
              elseif ($err === 'invalid_input') echo 'Please provide a valid email and password.';
              else echo 'Login error, please try again.';
              ?>
            </div>
          <?php endif; ?>

          <form id="loginForm" method="post" action="auth/login.php" novalidate>
            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <div class="input-group">
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                <button type="button" class="btn btn-outline-secondary" id="togglePassword">Show</button>
              </div>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Login</button>
            </div>
          </form>

          <hr>
          <small class="text-muted">Contact the administrator to create an account.</small>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
  const pwd = document.getElementById('password');
  if (pwd.type === 'password') { pwd.type = 'text'; this.textContent = 'Hide'; }
  else { pwd.type = 'password'; this.textContent = 'Show'; }
});
document.getElementById('loginForm').addEventListener('submit', function (e) {
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value;
  if (!email || !password) {
    e.preventDefault();
    alert('Please enter both email and password.');
  }
});
</script>
</body>
</html>
