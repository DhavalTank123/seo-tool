<?php
require_once 'config.php';

// Get current page
$page = $_GET['page'] ?? 'home';
$page = preg_replace('/[^a-z]/', '', $page); // Sanitize
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= APP_NAME ?> - SEO Analysis Tool</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- ═══ NAVBAR ═══ -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
  <div class="container-lg">
    <a class="navbar-brand fw-bold" href="?page=home">
      <i class="fas fa-search"></i> <?= APP_NAME ?>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-2">
        <li class="nav-item"><a class="nav-link <?= ($page === 'home' ? 'active' : '') ?>" href="?page=home">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= ($page === 'analyzer' ? 'active' : '') ?>" href="?page=analyzer">Analyzer</a></li>
        <li class="nav-item"><a class="nav-link <?= ($page === 'about' ? 'active' : '') ?>" href="?page=about">About Us</a></li>
        <li class="nav-item"><a class="nav-link <?= ($page === 'contact' ? 'active' : '') ?>" href="?page=contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ═══ PAGE CONTENT ═══ -->
<main>
  <?php
    $page_file = 'pages/' . $page . '.php';
    if (file_exists($page_file)) {
      include $page_file;
    } else {
      include 'pages/home.php';
    }
  ?>
</main>

<!-- ═══ FOOTER ═══ -->
<footer class="bg-light border-top mt-5 py-4">
  <div class="container-lg">
    <div class="row">
      <div class="col-md-4 mb-3 mb-md-0">
        <h6 class="fw-bold text-primary">About</h6>
        <p class="small text-muted">Professional SEO analysis tool to optimize your website for search engines.</p>
      </div>
      <div class="col-md-4 mb-3 mb-md-0">
        <h6 class="fw-bold text-primary">Quick Links</h6>
        <ul class="list-unstyled small">
          <li><a href="?page=home" class="text-decoration-none text-muted">Home</a></li>
          <li><a href="?page=analyzer" class="text-decoration-none text-muted">SEO Analyzer</a></li>
          <li><a href="?page=about" class="text-decoration-none text-muted">About</a></li>
          <li><a href="?page=contact" class="text-decoration-none text-muted">Contact</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h6 class="fw-bold text-primary">Info</h6>
        <p class="small text-muted">
          <strong><?= APP_NAME ?></strong><br>
          Powered by PHP • MySQL • Bootstrap 5
        </p>
      </div>
    </div>
    <hr class="my-3">
    <div class="text-center">
      <small class="text-muted">&copy; 2024-2026 <?= APP_NAME ?>. All rights reserved.</small>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="assets/script.js"></script>
</body>
</html>
