<?php
session_start();

// Membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

// Membatasi hak akses Data Siswa
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3) {
    echo "Anda tidak memiliki hak akses!";
    exit;
}

require_once 'vendor/autoload.php';
include 'config/database.php';

use Spipu\Html2Pdf\Html2Pdf;

// Mengambil data siswa
$query = mysqli_query($db, "SELECT * FROM siswa ORDER BY id_siswa DESC");

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($db));
}

// Membuat isi laporan PDF
$html = '
<style>
    h2 {
        text-align: center;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th {
        background-color: #dddddd;
    }
    th, td {
        border: 1px solid black;
        padding: 5px;
        font-size: 10px;
    }
</style>

<h2>LAPORAN DATA SISWA</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Jenis Kelamin</th>
        <th>Telepon</th>
        <th>Alamat</th>
        <th>Email</th>
    </tr>
';

$no = 1;

while ($siswa = mysqli_fetch_assoc($query)) {
    $html .= '
    <tr>
        <td>' . $no++ . '</td>
        <td>' . htmlspecialchars($siswa['nama']) . '</td>
        <td>' . htmlspecialchars($siswa['jurusan']) . '</td>
        <td>' . htmlspecialchars($siswa['jk']) . '</td>
        <td>' . htmlspecialchars($siswa['telpon']) . '</td>
        <td>' . htmlspecialchars($siswa['alamat']) . '</td>
        <td>' . htmlspecialchars($siswa['email']) . '</td>
    </tr>
    ';
}

$html .= '</table>';

// Membuat PDF
$pdf = new Html2Pdf('L', 'A4', 'en');
$pdf->writeHTML($html);
$pdf->output('Laporan_Data_Siswa.pdf', 'D');