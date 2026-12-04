<?php
include_once __DIR__ . '/config/app.php';

$level = $_SESSION['level'] ?? 0;
$nama_user = $_SESSION['nama'] ?? 'Pengguna';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CRUD PHP | Dashboard</title>

  <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.css">
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">

  <style>
    .brand-logo-custom {
      width: 35px;
      height: 35px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: #ffffff;
      color: #343a40;
      border-radius: 50%;
      margin-right: 8px;
      font-size: 19px;
      vertical-align: middle;
    }

    .user-panel .image img {
      width: 35px;
      height: 35px;
      object-fit: cover;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">

  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars"></i>
      </a>
    </li>

    <li class="nav-item d-none d-sm-inline-block">
      <a href="index2.php" class="nav-link">Home</a>
    </li>

    <li class="nav-item d-none d-sm-inline-block">
      <a href="#" class="nav-link">Contact</a>
    </li>
  </ul>

  <ul class="navbar-nav ml-auto">

    <li class="nav-item">
      <a class="nav-link" data-widget="navbar-search" href="#" role="button">
        <i class="fas fa-search"></i>
      </a>

      <div class="navbar-search-block">
        <form class="form-inline">
          <div class="input-group input-group-sm">
            <input class="form-control form-control-navbar"
                   type="search"
                   placeholder="Search"
                   aria-label="Search">

            <div class="input-group-append">
              <button class="btn btn-navbar" type="submit">
                <i class="fas fa-search"></i>
              </button>

              <button class="btn btn-navbar" type="button"
                      data-widget="navbar-search">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
        </form>
      </div>
    </li>

    <li class="nav-item">
      <a class="nav-link" data-widget="fullscreen" href="#" role="button">
        <i class="fas fa-expand-arrows-alt"></i>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" data-widget="control-sidebar"
         data-controlsidebar-slide="true" href="#" role="button">
        <i class="fas fa-th-large"></i>
      </a>
    </li>

  </ul>
</nav>
<!-- /.navbar -->


<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">

  <!-- Brand Logo -->
  <a href="index2.php" class="brand-link">

    <span class="brand-logo-custom">
      <i class="fas fa-database"></i>
    </span>

    <span class="brand-text font-weight-light">
      CRUD PHP
    </span>

  </a>

  <!-- Sidebar -->
  <div class="sidebar">

    <!-- Sidebar User Panel -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">

      <img src="image/foto-profil.jpeg"
     class="img-circle elevation-2"
     alt="Foto Profil"
     style="width: 35px; height: 35px; object-fit: cover;">

      <div class="info">
        <a href="#" class="d-block">
          <?= htmlspecialchars($nama_user); ?>
        </a>
      </div>

    </div>

    <!-- Sidebar Search -->
    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">

        <input class="form-control form-control-sidebar"
               type="search"
               placeholder="Search"
               aria-label="Search">

        <div class="input-group-append">
          <button class="btn btn-sidebar">
            <i class="fas fa-search fa-fw"></i>
          </button>
        </div>

      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">

      <ul class="nav nav-pills nav-sidebar flex-column"
          data-widget="treeview"
          role="menu"
          data-accordion="false">

        <li class="nav-header">DAFTAR MENU</li>

        <!-- Menu Data Barang -->
        <?php if ($level == 1 || $level == 2) : ?>
        <li class="nav-item">
          <a href="index2.php" class="nav-link">
            <i class="nav-icon fas fa-box-open"></i>
            <p>Data Barang</p>
          </a>
        </li>
        <?php endif; ?>

        <!-- Menu Data Siswa -->
        <?php if ($level == 1 || $level == 3) : ?>
        <li class="nav-item">
          <a href="siswa.php" class="nav-link">
            <i class="nav-icon fas fa-user"></i>
            <p>Data Siswa</p>
          </a>
        </li>
        <?php endif; ?>

        <!-- Menu Modal -->
        <?php if ($level == 1) : ?>
        <li class="nav-item">
          <a href="crud-modal.php" class="nav-link">
            <i class="nav-icon fas fa-user-cog"></i>
            <p>Data Akun</p>
          </a>
        </li>
        <?php endif; ?>

        <!-- Logout -->
        <li class="nav-item">
          <a href="logout.php" class="nav-link"
             onclick="return confirm('Yakin ingin keluar?')">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Keluar</p>
          </a>
        </li>

      </ul>
    </nav>

  </div>
  <!-- /.sidebar -->

</aside>

<div class="content-wrapper">