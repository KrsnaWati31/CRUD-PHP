<?php
session_start();

require_once 'config/app.php';

// Membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
        alert('Login dulu dong');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// Membatasi hak akses Data Barang
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 2) {
    echo "<script>
        alert('Anda tidak memiliki hak akses!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// Menyiapkan filter tanggal
$tanggal_awal = $_GET['tanggal_awal'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';

$filter_aktif = isset($_GET['filter']) ||
                isset($_GET['tanggal_awal']) ||
                isset($_GET['tanggal_akhir']);

$data_barang = [];
$pesan_filter = '';
$total_data = 0;

// Pagination
$limit = 5;
$halaman = isset($_GET['halaman']) ? max(1, (int)$_GET['halaman']) : 1;

// Memeriksa format tanggal
function tanggalValid($tanggal) {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        return false;
    }

    $bagian = explode('-', $tanggal);

    return checkdate(
        (int)$bagian[1],
        (int)$bagian[2],
        (int)$bagian[0]
    );
}

// Menentukan kondisi filter
$filter_valid = false;

if ($tanggal_awal !== '' || $tanggal_akhir !== '') {

    if (
        $tanggal_awal !== '' &&
        $tanggal_akhir !== '' &&
        tanggalValid($tanggal_awal) &&
        tanggalValid($tanggal_akhir) &&
        $tanggal_awal <= $tanggal_akhir
    ) {
        $filter_valid = true;
    } else {
        $pesan_filter = "Tanggal tidak valid. Pastikan tanggal awal tidak melebihi tanggal akhir.";
    }
}

// Menghitung jumlah seluruh data
if ($pesan_filter === '') {

    if ($filter_valid) {

        $stmt = mysqli_prepare(
            $db,
            "SELECT COUNT(*) AS total FROM `data barang`
             WHERE DATE(tanggal) BETWEEN ? AND ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ss",
            $tanggal_awal,
            $tanggal_akhir
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $total_data);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

    } else {

        $query_total = mysqli_query(
            $db,
            "SELECT COUNT(*) AS total FROM `data barang`"
        );

        if (!$query_total) {
            die("Query gagal: " . mysqli_error($db));
        }

        $hasil_total = mysqli_fetch_assoc($query_total);
        $total_data = (int)$hasil_total['total'];
    }
}

// Menghitung jumlah halaman
$total_halaman = max(1, (int)ceil($total_data / $limit));

$halaman = min($halaman, $total_halaman);
$offset = ($halaman - 1) * $limit;

// Mengambil data sesuai halaman
if ($pesan_filter === '') {

    if ($filter_valid) {

        $stmt = mysqli_prepare(
            $db,
            "SELECT * FROM `data barang`
             WHERE DATE(tanggal) BETWEEN ? AND ?
             ORDER BY id_barang ASC
             LIMIT ? OFFSET ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssii",
            $tanggal_awal,
            $tanggal_akhir,
            $limit,
            $offset
        );

    } else {

        $stmt = mysqli_prepare(
            $db,
            "SELECT * FROM `data barang`
             ORDER BY id_barang ASC
             LIMIT ? OFFSET ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $limit,
            $offset
        );
    }

    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);

    if (!$query) {
        die("Query gagal: " . mysqli_error($db));
    }

    while ($row = mysqli_fetch_assoc($query)) {
        $data_barang[] = $row;
    }

    mysqli_stmt_close($stmt);
}

// Menyiapkan link pagination
$parameter_pagin = [];

if ($filter_aktif) {
    $parameter_pagin['filter'] = 1;
}

if ($filter_valid) {
    $parameter_pagin['tanggal_awal'] = $tanggal_awal;
    $parameter_pagin['tanggal_akhir'] = $tanggal_akhir;
}

// Memanggil header AdminLTE
include 'header-crud.php';
?>

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">

            <div class="col-sm-6">
                <h1 class="m-0">Dashboard</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="index.php">Home</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Data Barang
                    </li>
                </ol>
            </div>

        </div>
    </div>
</div>

<!-- Main Content -->
<section class="content">
    <div class="container-fluid">

        <!-- Kotak Dashboard -->
        <div class="row">

            <!-- Total Data Barang -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">

                    <div class="inner">
                        <h3><?= $total_data; ?></h3>
                        <p>Total Data Barang</p>
                    </div>

                    <div class="icon">
                        <i class="fas fa-box"></i>
                    </div>

                    <a href="index2.php" class="small-box-footer">
                        Lihat Data
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>

                </div>
            </div>

            <!-- Tambah Barang -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">

                    <div class="inner">
                        <h3><i class="fas fa-plus"></i></h3>
                        <p>Tambah Barang</p>
                    </div>

                    <div class="icon">
                        <i class="fas fa-cart-plus"></i>
                    </div>

                    <a href="tambah-barang.php" class="small-box-footer">
                        Tambah Sekarang
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>

                </div>
            </div>

            <!-- Data Siswa -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">

                    <div class="inner">
                        <h3><i class="fas fa-users"></i></h3>
                        <p>Data Siswa</p>
                    </div>

                    <div class="icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>

                    <a href="siswa.php" class="small-box-footer">
                        Lihat Siswa
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>

                </div>
            </div>

            <!-- Data Akun -->
            <?php if ($_SESSION['level'] == 1) : ?>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">

                    <div class="inner">
                        <h3><i class="fas fa-users-cog"></i></h3>
                        <p>Data Akun</p>
                    </div>

                    <div class="icon">
                        <i class="fas fa-user-shield"></i>
                    </div>

                    <a href="akun.php" class="small-box-footer">
                        Lihat Akun
                        <i class="fas fa-arrow-circle-right"></i>
                    </a>

                </div>
            </div>
            <?php endif; ?>

        </div>
        <!-- /.row -->

        <!-- Tabel Data Barang -->
        <div class="row">
            <div class="col-12">

                <div class="card">

                    <!-- Judul Tabel -->
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-box-open mr-2"></i>
                            Data Barang
                        </h3>
                    </div>

                    <!-- Isi Tabel -->
                    <div class="card-body">

                        <!-- Tombol Tambah -->
                        <a href="tambah-barang.php"
                           class="btn btn-primary mb-3">

                            <i class="fas fa-plus"></i>
                            Tambah

                        </a>

                        <!-- Tombol Filter Data -->
                        <button type="button"
                                class="btn btn-success mb-3"
                                data-bs-toggle="modal"
                                data-bs-target="#modalFilter">

                            <i class="fas fa-search"></i>
                            Filter Data

                        </button>

                        <!-- Pesan Kesalahan Filter -->
                        <?php if ($pesan_filter != '') : ?>

                            <div class="alert alert-danger">
                                <?= htmlspecialchars($pesan_filter); ?>
                            </div>

                        <?php endif; ?>

                        <!-- Modal Filter Data -->
                        <div class="modal fade"
                             id="modalFilter"
                             tabindex="-1"
                             aria-labelledby="modalFilterLabel"
                             aria-hidden="true">

                            <div class="modal-dialog modal-dialog-centered">

                                <div class="modal-content">

                                    <!-- Header Modal -->
                                    <div class="modal-header bg-success text-white">

                                        <h5 class="modal-title"
                                            id="modalFilterLabel">

                                            <i class="fas fa-search mr-2"></i>
                                            Filter Data

                                        </h5>

                                        <button type="button"
                                                class="close text-white"
                                                data-bs-dismiss="modal"
                                                aria-label="Close">

                                            <span aria-hidden="true">&times;</span>

                                        </button>

                                    </div>

                                    <!-- Form Filter -->
                                    <form method="GET" action="index2.php">

                                        <div class="modal-body">

                                            <!-- Tanggal Awal -->
                                            <div class="form-group mb-3">

                                                <label>Tanggal Awal</label>

                                                <input
                                                    type="date"
                                                    name="tanggal_awal"
                                                    class="form-control"
                                                    value="<?= htmlspecialchars($tanggal_awal); ?>"
                                                    required
                                                >

                                            </div>

                                            <!-- Tanggal Akhir -->
                                            <div class="form-group mb-3">

                                                <label>Tanggal Akhir</label>

                                                <input
                                                    type="date"
                                                    name="tanggal_akhir"
                                                    class="form-control"
                                                    value="<?= htmlspecialchars($tanggal_akhir); ?>"
                                                    required
                                                >

                                            </div>

                                            <input type="hidden"
                                                   name="filter"
                                                   value="1">

                                        </div>

                                        <!-- Footer Modal -->
                                        <div class="modal-footer">

                                            <button type="button"
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal">

                                                Close

                                            </button>

                                            <button type="submit"
                                                    class="btn btn-success">

                                                Submit

                                            </button>

                                        </div>

                                    </form>

                                </div>

                            </div>
                        </div>
                        <!-- /.modal -->

                        <!-- Tabel Data Barang -->
                        <div class="table-responsive">

                            <table id="tabel"
                                   class="table table-bordered table-striped">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Tanggal</th>
                                        <th>Barcode</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                <?php
                                $no = $offset + 1;

                                foreach ($data_barang as $barang) :
                                ?>

                                    <tr>

                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= htmlspecialchars($barang['nama']); ?>
                                        </td>

                                        <td>
                                            Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($barang['jumlah']); ?>
                                        </td>

                                        <td>
                                            <?= date('d-m-Y | H:i:s', strtotime($barang['tanggal'])); ?>
                                        </td>

                                        <td class="text-center">

                                            <img
                                                src="barcode.php?text=<?= urlencode($barang['bracode']); ?>"
                                                alt="Barcode"
                                                style="width:150px; height:50px;"
                                            >

                                        </td>

                                        <td width="15%" class="text-center">

                                            <!-- Tombol Ubah -->
                                            <a
                                                href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                                                class="btn btn-success btn-sm">

                                                <i class="fas fa-edit"></i>
                                                Ubah

                                            </a>

                                            <!-- Tombol Hapus -->
                                            <a
                                                href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus barang ini?')">

                                                <i class="fas fa-trash"></i>
                                                Hapus

                                            </a>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                                </tbody>

                            </table>

                            <?php if (
                                count($data_barang) == 0 &&
                                $tanggal_awal != '' &&
                                $tanggal_akhir != '' &&
                                $pesan_filter == ''
                            ) : ?>

                                <div class="alert alert-warning mt-3">

                                    <i class="fas fa-exclamation-triangle"></i>

                                    Tidak ada data barang pada rentang tanggal tersebut.

                                </div>

                            <?php endif; ?>

                        </div>
                        <!-- /.table-responsive -->

                        <!-- Pagination -->
                        <?php if ($total_halaman > 1) : ?>

                        <nav aria-label="Navigasi halaman">

                            <ul class="pagination justify-content-center mt-3">

                                <!-- Tombol Sebelumnya -->
                                <li class="page-item <?= ($halaman <= 1) ? 'disabled' : ''; ?>">

                                    <a class="page-link"
                                       href="?<?= http_build_query(array_merge($parameter_pagin, ['halaman' => max(1, $halaman - 1)])); ?>">

                                        <i class="fas fa-angle-left"></i>
                                        Sebelumnya

                                    </a>

                                </li>

                                <!-- Nomor Halaman -->
                                <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>

                                <li class="page-item <?= ($halaman == $i) ? 'active' : ''; ?>">

                                    <a class="page-link"
                                       href="?<?= http_build_query(array_merge($parameter_pagin, ['halaman' => $i])); ?>">

                                        <?= $i; ?>

                                    </a>

                                </li>

                                <?php endfor; ?>

                                <!-- Tombol Selanjutnya -->
                                <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : ''; ?>">

                                    <a class="page-link"
                                       href="?<?= http_build_query(array_merge($parameter_pagin, ['halaman' => min($total_halaman, $halaman + 1)])); ?>">

                                        Selanjutnya
                                        <i class="fas fa-angle-right"></i>

                                    </a>

                                </li>

                            </ul>

                        </nav>

                        <?php endif; ?>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

</div>
<!-- /.content-wrapper -->

<!-- Script jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE -->
<script src="dist/js/adminlte.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>

<!-- Menjalankan DataTables -->
<script>
$(document).ready(function () {
    $('#tabel').DataTable({
        paging: false,
        searching: false,
        info: false,
        ordering: false
    });
});
</script>

</body>
</html>