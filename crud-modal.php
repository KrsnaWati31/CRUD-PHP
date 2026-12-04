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

// Membatasi halaman Modal khusus Admin
if (!isset($_SESSION['level']) || $_SESSION['level'] != 1) {
    echo "<script>
        alert('Halaman ini khusus Admin!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

include 'config/database.php';

// Fungsi menampilkan data akun
function select_akun()
{
    global $db;

    $result = mysqli_query($db, "SELECT * FROM akun ORDER BY id_akun ASC");

    if (!$result) {
        die("Query gagal: " . mysqli_error($db));
    }

    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

// Proses tambah akun
if (isset($_POST['tambah_akun'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $level = (int) $_POST['level'];

    $query = "INSERT INTO akun (nama, username, email, password, level)
              VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $query);
    mysqli_stmt_bind_param($stmt, "ssssi", $nama, $username, $email, $password, $level);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: crud-modal.php");
        exit;
    } else {
        echo "Gagal menambahkan akun: " . mysqli_error($db);
    }
}

// Proses ubah akun
if (isset($_POST['ubah_akun'])) {
    $id_akun = (int) $_POST['id_akun'];
    $nama = htmlspecialchars($_POST['nama']);
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);

    $query = "UPDATE akun SET nama = ?, username = ?, email = ?
              WHERE id_akun = ?";

    $stmt = mysqli_prepare($db, $query);
    mysqli_stmt_bind_param($stmt, "sssi", $nama, $username, $email, $id_akun);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: crud-modal.php");
        exit;
    } else {
        echo "Gagal mengubah akun: " . mysqli_error($db);
    }
}

// Proses hapus akun
if (isset($_POST['hapus_akun'])) {
    $id_akun = (int) $_POST['id_akun'];

    $stmt = mysqli_prepare($db, "DELETE FROM akun WHERE id_akun = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_akun);
    mysqli_stmt_execute($stmt);

    header("Location: crud-modal.php");
    exit;
}

$data_akun = select_akun();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Akun</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <img src="image/logo-smk-1.png" width="50" alt="Logo">

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="index2.php">Barang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="siswa.php">Siswa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link disabled" href="#">Modal</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Konten -->
<div class="container mt-4 shadow p-4 rounded bg-white">

    <h2 class="text-center mb-4">Data Akun</h2>

    <!-- Tombol Tambah -->
    <button type="button"
            class="btn btn-primary mb-3"
            data-bs-toggle="modal"
            data-bs-target="#exampleModal">
        <i class="fas fa-plus"></i> Tambah
    </button>

    <!-- Tabel Data Akun -->
    <table id="tabel" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Password</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;
            foreach ($data_akun as $akun) :
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($akun['nama']); ?></td>
                <td><?= htmlspecialchars($akun['username']); ?></td>
                <td><?= htmlspecialchars($akun['email']); ?></td>
                <td>••••••••</td>
                <td>

                    <!-- Tombol Ubah -->
                    <button type="button"
                            class="btn btn-success btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#modalUbah<?= $akun['id_akun']; ?>">
                        <i class="fas fa-edit"></i> Ubah
                    </button>

                    <!-- Tombol Hapus -->
                    <form method="POST" action="" style="display:inline;"
                          onsubmit="return confirm('Yakin ingin menghapus akun ini?')">

                        <input type="hidden" name="id_akun"
                               value="<?= $akun['id_akun']; ?>">

                        <button type="submit" name="hapus_akun"
                                class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>

                </td>
            </tr>

            <!-- Modal Ubah Akun -->
            <div class="modal fade" id="modalUbah<?= $akun['id_akun']; ?>"
                 tabindex="-1" aria-hidden="true">

                <div class="modal-dialog">
                    <form method="POST" action="">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">Ubah Akun</h5>

                                <button type="button" class="btn-close"
                                        data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <input type="hidden" name="id_akun"
                                       value="<?= $akun['id_akun']; ?>">

                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input type="text" name="nama"
                                           class="form-control"
                                           value="<?= htmlspecialchars($akun['nama']); ?>"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username"
                                           class="form-control"
                                           value="<?= htmlspecialchars($akun['username']); ?>"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email"
                                           class="form-control"
                                           value="<?= htmlspecialchars($akun['email']); ?>"
                                           required>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </button>

                                <button type="submit" name="ubah_akun"
                                        class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <?php endforeach; ?>
        </tbody>
    </table>

</div>

<!-- Modal Tambah Akun -->
<div class="modal fade" id="exampleModal" tabindex="-1"
     aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog">
        <form method="POST" action="">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        Tambah Akun
                    </h5>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                               class="form-control" required>
                    </div>

                    <!-- Pilihan Level -->
                    <div class="mb-3">
                        <label class="form-label">Level</label>
                        <select name="level" class="form-control" required>
                            <option value="1">Admin</option>
                            <option value="2">Operator Barang</option>
                            <option value="3">Operator Siswa</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </button>

                    <button type="submit" name="tambah_akun"
                            class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#tabel').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50]
    });
});
</script>

</body>
</html>