<?php
// Shared header include — require auth helpers and render site navigation.
require_once __DIR__ . '/../auth/check.php';

// Page vars supported: $page_title, $page_css, $extra_head
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($page_title ?? 'Apex Academy'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <?php if (!empty($page_css)): ?>
    <link rel="stylesheet" href="<?php echo app_url($page_css); ?>">
  <?php else: ?>
    <link rel="stylesheet" href="<?php echo app_url('assets/css/index.css'); ?>">
  <?php endif; ?>
  <?php if (!empty($extra_head)) echo $extra_head; ?>
  <style>
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}

body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.site-content {
    flex: 1 0 auto;
}
</style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: linear-gradient(135deg, #004080 0%, #0066cc 100%);">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="<?php echo app_url('index.php'); ?>">
        <div class="logo me-2">AC</div>
        <div>
          <span class="fw-bold">Apex Academy</span><br>
          <small class="fw-semibold">Excellence in Education</small>
        </div>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link fw-bold" href="<?php echo app_url('index.php'); ?>">🏫 Home</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="<?php echo app_url('about.php'); ?>">📖 About Us</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="<?php echo app_url('admissions.php'); ?>">📝 Admissions</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="<?php echo app_url('academics.php'); ?>">📚 Academics</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="<?php echo app_url('news.php'); ?>">📰 News & Announcements</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="<?php echo app_url('gallery.php'); ?>">📸 Gallery</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="<?php echo app_url('contact.php'); ?>">📞 Contact Us</a></li>
          <li class="nav-item"><a class="nav-link fw-bold" href="<?php echo app_url('login.php'); ?>">🔐 Portal/Login</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="site-content">