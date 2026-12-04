<?php
session_start();

if (!isset($_SESSION["login"])) {
    echo "<script>
        alert('Login dulu dong');
        document.location.href = 'login.php';
    </script>";
    exit;
}

require_once 'config/controller.php';

$id_barang = (int)$_GET['id_barang'];
$barang = select($id_barang);

if (isset($_POST['ubah'])) {
    if (update_barang($_POST) >= 0) {
        echo "<script>
            alert('Data berhasil diubah!');
            document.location.href = 'index2.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Data gagal diubah!');
        </script>";
    }
}

include 'header-crud.php';
?>

<style>
    body {
        background-color: #f1f3f5;
    }

    .form-container {
        max-width: 650px;
        margin: 40px auto;
    }

    .form-title {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
        font-weight: 600;
    }

    .form-card {
        background-color: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }

    .form-control {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid #ced4da;
        border-radius: 7px;
        font-size: 15px;
        box-sizing: border-box;
    }

    .form-control:focus {
        outline: none;
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
    }

    .button-area {
        margin-top: 25px;
        display: flex;
        gap: 10px;
    }

    .btn-tambah {
        background-color: #0d6efd;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 15px;
    }

    .btn-tambah:hover {
        background-color: #0b5ed7;
    }

    .btn-kembali {
        background-color: #6c757d;
        color: white;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 7px;
        font-size: 15px;
    }

    .btn-kembali:hover {
        background-color: #5c636a;
        color: white;
        text-decoration: none;
    }
</style>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Ubah Data Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Ubah Barang</h2>
    <hr>

    <form action="" method="POST">

        <input type="hidden" name="id_barang" value="<?= htmlspecialchars($barang['id_barang']); ?>">

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Barang</label>
            <input type="text" class="form-control" id="nama" name="nama"
                value="<?= htmlspecialchars($barang['nama']); ?>"
                placeholder="Nama barang..." required>
        </div>

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="number" class="form-control" id="jumlah" name="jumlah"
                value="<?= htmlspecialchars($barang['jumlah']); ?>"
                placeholder="Jumlah barang..." required>
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="harga" name="harga"
                value="<?= htmlspecialchars($barang['harga']); ?>"
                placeholder="Harga barang..." required>
        </div>

        <button type="submit" name="ubah" class="btn btn-primary">
            Ubah
        </button>

        <a href="index2.php" class="btn btn-secondary">Kembali</a>

    </form>
</div>

</body>
</html>