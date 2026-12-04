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

// Membatasi hak akses hapus barang
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 2) {
    echo "<script>
        alert('Anda tidak memiliki hak akses!');
        document.location.href = 'siswa.php';
    </script>";
    exit;
}

include 'config/database.php';

// Mengecek ID barang
if (!isset($_GET['id_barang'])) {
    echo "<script>
        alert('ID barang tidak ditemukan!');
        document.location.href = 'index2.php';
    </script>";
    exit;
}

$id_barang = (int)$_GET['id_barang'];

// Proses hapus barang
$query = mysqli_query($db, "DELETE FROM `data barang` WHERE id_barang='$id_barang'");

if ($query) {
    echo "<script>
        alert('Data barang berhasil dihapus!');
        document.location.href = 'index2.php';
    </script>";
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($db);
}
?>