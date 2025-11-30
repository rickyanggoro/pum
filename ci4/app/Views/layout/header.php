<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>EVENTNELA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css?v=2.0'); ?>">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light shadow-sm sticky-top">
  <div class="container">

    <a class="navbar-brand d-flex align-items-center" href="<?= base_url(); ?>">
      <img src="<?= base_url('assets/images/logo eventnela.png'); ?>" alt="Logo EventNela">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        
          <li class="nav-item"><a href="#events" class="nav-link">Event</a></li>
          <li class="nav-item"><a href="<?= site_url('tentang'); ?>" class="nav-link">Tentang</a></li>
          <li class="nav-item"><a href="#calendar" class="nav-link">Kalender</a></li>
          <li class="nav-item"><a href="#panduan" class="nav-link">Panduan</a></li>

        <!-- Login Logout -->
        <li class="nav-item ms-lg-3">
          <?php if (session()->get('username')) : ?>
            <a href="<?= base_url('logout'); ?>" class="btn btn-danger">
              <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
          <?php else : ?>
            <a href="<?= base_url('login'); ?>" class="btn btn-login">
              <i class="bi bi-box-arrow-in-right me-1"></i> Login
            </a>
          <?php endif; ?>
        </li>

      </ul>
    </div>

  </div>
</nav>
