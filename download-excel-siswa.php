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

require 'vendor/autoload.php';
include 'config/database.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Mengambil data siswa
$query = mysqli_query(
    $db,
    "SELECT * FROM siswa ORDER BY id_siswa DESC"
);

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($db));
}

// Membuat file Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Judul kolom
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Nama');
$sheet->setCellValue('C1', 'Jurusan');
$sheet->setCellValue('D1', 'Jenis Kelamin');
$sheet->setCellValue('E1', 'Telepon');
$sheet->setCellValue('F1', 'Alamat');
$sheet->setCellValue('G1', 'Email');

// Mengisi data siswa
$no = 1;
$baris = 2;

while ($siswa = mysqli_fetch_assoc($query)) {

    $sheet->setCellValue('A' . $baris, $no++);

    $sheet->setCellValue(
        'B' . $baris,
        $siswa['nama']
    );

    $sheet->setCellValue(
        'C' . $baris,
        $siswa['jurusan']
    );

    $sheet->setCellValue(
        'D' . $baris,
        $siswa['jk']
    );

    $sheet->setCellValue(
        'E' . $baris,
        $siswa['telpon']
    );

    // Menghilangkan tag HTML pada alamat
    $alamat = strip_tags($siswa['alamat']);

    $sheet->setCellValue(
        'F' . $baris,
        trim($alamat)
    );

    $sheet->setCellValue(
        'G' . $baris,
        $siswa['email']
    );

    $baris++;
}

// Menebalkan judul kolom
$sheet->getStyle('A1:G1')
      ->getFont()
      ->setBold(true);

// Mengatur lebar kolom otomatis
foreach (range('A', 'G') as $kolom) {
    $sheet->getColumnDimension($kolom)
          ->setAutoSize(true);
}

// Mengunduh file Excel
$writer = new Xlsx($spreadsheet);

$nama_file = 'Laporan_Data_Siswa.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

header(
    'Content-Disposition: attachment;filename="' .
    $nama_file . '"'
);

header('Cache-Control: max-age=0');

$writer->save('php://output');

exit;