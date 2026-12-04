<?php
session_start();

// Membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
        alert('Login dulu dong');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// Membatasi hak akses tambah barang
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 2) {
    echo "<script>
        alert('Anda tidak memiliki hak akses!');
        document.location.href = 'siswa.php';
    </script>";
    exit;
}

// Memanggil controller dan database
require_once 'config/controller.php';

// Proses tambah barang
if (isset($_POST['submit'])) {
    if (create_barang($_POST) > 0) {
        echo "<script>
            alert('Data barang berhasil ditambahkan!');
            document.location.href = 'index2.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Data barang gagal ditambahkan!');
        </script>";
    }
}

include 'layout/header.php';
?>

<!-- Content Wrapper -->
<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah Data Barang</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="index2.php">Data Barang</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Tambah Barang
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">

                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Form Tambah Barang</h3>
                        </div>

                        <form method="POST" action="">
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Nama Barang</label>
                                    <input
                                        type="text"
                                        name="nama"
                                        class="form-control"
                                        placeholder="Masukkan nama barang"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Jumlah</label>
                                    <input
                                        type="number"
                                        name="jumlah"
                                        class="form-control"
                                        placeholder="Masukkan jumlah barang"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Harga Barang</label>
                                    <input
                                        type="number"
                                        name="harga"
                                        class="form-control"
                                        placeholder="Masukkan harga barang"
                                        required
                                    >
                                </div>

                            </div>

                            <div class="card-footer">
                                <button
                                    type="submit"
                                    name="submit"
                                    class="btn btn-primary"
                                >
                                    <i class="fas fa-save"></i> Tambah
                                </button>

                                <a
                                    href="index2.php"
                                    class="btn btn-secondary"
                                >
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>

</div>

<?php
include "layout/footer.php";
?>
</body>
</html>