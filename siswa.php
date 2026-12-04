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

// Membatasi hak akses Data Siswa
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3) {
    echo "<script>
        alert('Anda tidak memiliki hak akses!');
        document.location.href = 'index2.php';
    </script>";
    exit;
}

include 'config/database.php';

// Fungsi mengambil data siswa
function select_siswa($query)
{
    global $db;
    $result = mysqli_query($db, $query);

    if (!$result) {
        die(mysqli_error($db));
    }

    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

$title = 'Daftar Siswa';
$data_siswa = select_siswa("SELECT * FROM siswa ORDER BY id_siswa DESC");

include 'layout/header.php';
?>

<style>
    .content-wrapper .content-header .container-fluid,
    .content-wrapper .content > .container-fluid {
        max-width: 1200px;
        margin-left: auto;
        margin-right: auto;
    }

    .content-header h1 {
        margin-left: 0;
    }

    .card {
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
    }

    #tabel {
        width: 100%;
        vertical-align: middle;
    }

    #tabel th {
        background-color: #f4f6f9;
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
    }

    #tabel td {
        vertical-align: middle;
    }

    .foto-siswa {
        width: 75px;
        height: 75px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    /* Tombol aksi berjajar ke samping */
    .aksi-siswa {
        display: flex;
        flex-direction: row;
        gap: 5px;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        min-width: 190px;
    }

    .aksi-siswa .btn {
        width: auto;
        margin: 0;
    }

    .table-responsive {
        overflow-x: auto;
    }
</style>

<div class="content-wrapper">

    <!-- Judul Halaman -->
    <section class="content-header">
        <div class="container-fluid">
            <h1>
                <i class="fas fa-users"></i> Data Siswa
            </h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- Tombol Tambah Data -->
            <a href="tambah-siswa.php" class="btn btn-primary mb-3">
                <i class="fas fa-plus-circle"></i> Tambah
            </a>

            <!-- Tombol Download Excel -->
            <a href="download-excel-siswa.php" class="btn btn-success mb-3">
                <i class="fas fa-file-excel"></i> Download Excel
            </a>

            <!-- Tombol Download PDF -->
            <a href="download-pdf-siswa.php" class="btn btn-danger mb-3">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>

            <div class="card">
                <div class="card-body">

                    <div class="table-responsive">
                        <table id="tabel" class="table table-bordered table-striped">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Jurusan</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Telepon</th>
                                    <th>Alamat</th>
                                    <th>Email</th>
                                    <th>Foto</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php $no = 1; ?>

                                <?php foreach ($data_siswa as $siswa) : ?>
                                    <tr>

                                        <td class="text-center">
                                            <?= $no++; ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($siswa['nama']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($siswa['jurusan']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($siswa['jk']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($siswa['telpon']); ?>
                                        </td>

                                        <!-- Alamat tanpa tag HTML -->
                                        <td>
                                            <?= nl2br(htmlspecialchars(strip_tags($siswa['alamat']))); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($siswa['email']); ?>
                                        </td>

                                        <!-- Foto Siswa -->
                                        <td class="text-center">

                                            <?php if (
                                                !empty($siswa['foto']) &&
                                                file_exists(__DIR__ . '/image/' . $siswa['foto'])
                                            ) : ?>

                                                <img
                                                    src="image/<?= rawurlencode($siswa['foto']); ?>"
                                                    class="foto-siswa"
                                                    alt="Foto Siswa">

                                            <?php else : ?>

                                                <span class="text-muted">
                                                    Foto tidak tersedia
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <!-- Tombol Aksi -->
                                        <td>
                                            <div class="aksi-siswa">

                                                <!-- Detail -->
                                                <a href="detail-siswa.php?id_siswa=<?= (int) $siswa['id_siswa']; ?>"
                                                   class="btn btn-secondary btn-sm">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>

                                                <!-- Ubah -->
                                                <a href="ubah-siswa.php?id_siswa=<?= (int) $siswa['id_siswa']; ?>"
                                                   class="btn btn-success btn-sm">
                                                    <i class="fas fa-edit"></i> Ubah
                                                </a>

                                                <!-- Hapus -->
                                                <a href="hapus-siswa.php?id_siswa=<?= (int) $siswa['id_siswa']; ?>"
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Yakin ingin menghapus data siswa ini?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>

                                            </div>
                                        </td>

                                    </tr>
                                <?php endforeach; ?>

                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </section>

</div>
<!-- /.content-wrapper -->

<?php include 'layout/footer.php'; ?>