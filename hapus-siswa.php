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

// Membatasi hak akses hapus siswa
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3) {
    echo "<script>
        alert('Anda tidak memiliki hak akses!');
        document.location.href = 'index2.php';
    </script>";
    exit;
}

include 'config/database.php';

// Mengecek ID siswa
if (!isset($_GET['id_siswa'])) {
    echo "<script>
        alert('ID siswa tidak ditemukan!');
        document.location.href = 'siswa.php';
    </script>";
    exit;
}

$id_siswa = (int) $_GET['id_siswa'];

// Ambil nama foto siswa
$query = mysqli_query($db, "SELECT foto FROM siswa WHERE id_siswa = $id_siswa");
$siswa = mysqli_fetch_assoc($query);

if (!$siswa) {
    echo "<script>
        alert('Data siswa tidak ditemukan!');
        document.location.href = 'siswa.php';
    </script>";
    exit;
}

// Hapus data siswa
$hapus = mysqli_query($db, "DELETE FROM siswa WHERE id_siswa = $id_siswa");

if ($hapus) {
    // Hapus file foto jika ada
    if (!empty($siswa['foto'])) {
        $foto = 'image/' . $siswa['foto'];

        if (file_exists($foto)) {
            unlink($foto);
        }
    }

    echo "<script>
        alert('Data siswa berhasil dihapus!');
        document.location.href = 'siswa.php';
    </script>";
    exit;
} else {
    echo "Gagal menghapus data siswa: " . mysqli_error($db);
}