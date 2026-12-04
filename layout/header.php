<?php
include_once __DIR__ . '/../config/app.php';

$level = $_SESSION['level'] ?? 0;
$nama_user = $_SESSION['nama'] ?? 'Pengguna';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>CRUD PHP | Dashboard</title>

    <!-- Google Font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="plugins/fontawesome-free/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet"
        href="dist/css/adminlte.css">

    <!-- Plugin AdminLTE -->
    <link rel="stylesheet"
        href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

    <!-- DataTables -->
    <link rel="stylesheet"
        href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css">

    <!-- CKEditor 5 CSS -->
    <link rel="stylesheet"
        href="https://cdn.ckeditor.com/ckeditor5/49.1.0/ckeditor5.css">

    <!-- Custom CSS -->
    <style>
        /* Foto profil */
        .user-panel .image img {
            width: 35px;
            height: 35px;
            object-fit: cover;
        }

        /* Logo CRUD PHP */
        .brand-link {
            display: flex;
            align-items: center;
            min-height: 57px;
        }

        .brand-link .brand-image {
            float: none;
            margin-left: 0.8rem;
            margin-right: 0.6rem;
            margin-top: 0;
            opacity: 1;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #ffffff;
            color: #343a40;
            font-size: 19px;
        }

        .brand-link .brand-text {
            font-size: 1.25rem;
            font-weight: 400 !important;
        }

        /* CKEditor */
        .ck-editor {
            width: 100%;
        }

        .ck.ck-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 3px;
        }

        .ck-editor__editable {
            min-height: 150px;
            max-height: 300px;
            overflow-y: auto;
        }

        .ck-editor__main {
            width: 100%;
        }
    </style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

        <ul class="navbar-nav">

            <li class="nav-item">
                <a class="nav-link"
                    data-widget="pushmenu"
                    href="#"
                    role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>

            <li class="nav-item d-none d-sm-inline-block">
                <a href="index2.php" class="nav-link">
                    Home
                </a>
            </li>

            <li class="nav-item d-none d-sm-inline-block">
                <a href="#" class="nav-link">
                    Contact
                </a>
            </li>

        </ul>

        <ul class="navbar-nav ml-auto">

            <li class="nav-item">
                <a class="nav-link"
                    data-widget="navbar-search"
                    href="#"
                    role="button">
                    <i class="fas fa-search"></i>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link"
                    data-widget="fullscreen"
                    href="#"
                    role="button">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link"
                    data-widget="control-sidebar"
                    href="#"
                    role="button">
                    <i class="fas fa-th-large"></i>
                </a>
            </li>

        </ul>

    </nav>
    <!-- /.navbar -->


    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <!-- Logo CRUD PHP -->
        <a href="index2.php" class="brand-link">

            <span class="brand-image img-circle elevation-3">
                <i class="fas fa-database"></i>
            </span>

            <span class="brand-text font-weight-light">
                CRUD PHP
            </span>

        </a>


        <div class="sidebar">

            <!-- User Profile -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">

                <div class="image">
                    <img src="image/foto-profil.jpeg"
                        class="img-circle elevation-2"
                        alt="Foto Profil">
                </div>

                <div class="info">
                    <a href="#" class="d-block">
                        <?= htmlspecialchars($nama_user); ?>
                    </a>
                </div>

            </div>


            <!-- Search -->
            <div class="form-inline">

                <div class="input-group"
                    data-widget="sidebar-search">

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


            <!-- Menu -->
            <nav class="mt-2">

                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu"
                    data-accordion="false">

                    <li class="nav-header">
                        DAFTAR MENU
                    </li>


                    <?php if ($level == 1 || $level == 2) : ?>

                    <li class="nav-item">
                        <a href="index2.php" class="nav-link">

                            <i class="nav-icon fas fa-box-open"></i>

                            <p>Data Barang</p>

                        </a>
                    </li>

                    <?php endif; ?>


                    <?php if ($level == 1 || $level == 3) : ?>

                    <li class="nav-item">
                        <a href="siswa.php" class="nav-link">

                            <i class="nav-icon fas fa-user"></i>

                            <p>Data Siswa</p>

                        </a>
                    </li>

                    <?php endif; ?>


                    <?php if ($level == 1) : ?>

                    <li class="nav-item">
                        <a href="crud-modal.php" class="nav-link">

                            <i class="nav-icon fas fa-user-cog"></i>

                            <p>Data Akun</p>

                        </a>
                    </li>

                    <?php endif; ?>


                    <!-- Keluar -->
                    <li class="nav-item">
                        <a href="logout.php"
                            class="nav-link"
                            onclick="return confirm('Yakin ingin keluar?')">

                            <i class="nav-icon fas fa-sign-out-alt"></i>

                            <p>Keluar</p>

                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    </aside>
    <!-- /.sidebar -->

</div>