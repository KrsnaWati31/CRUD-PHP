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

// Membatasi hak akses ubah siswa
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

$query = mysqli_query($db, "SELECT * FROM siswa WHERE id_siswa = $id_siswa");
$siswa = mysqli_fetch_assoc($query);

if (!$siswa) {
    echo "<script>
        alert('Data siswa tidak ditemukan!');
        document.location.href = 'siswa.php';
    </script>";
    exit;
}

// Proses ubah siswa
if (isset($_POST['ubah'])) {
    $nama = mysqli_real_escape_string($db, $_POST['nama']);
    $jurusan = mysqli_real_escape_string($db, $_POST['jurusan']);
    $jk = mysqli_real_escape_string($db, $_POST['jk']);
    $telpon = mysqli_real_escape_string($db, $_POST['telpon']);
    $alamat = mysqli_real_escape_string($db, $_POST['alamat']);
    $email = mysqli_real_escape_string($db, $_POST['email']);

    // Menggunakan foto lama jika tidak mengganti foto
    $foto = $siswa['foto'];

    if (!empty($_FILES['foto']['name'])) {
        $nama_foto = basename($_FILES['foto']['name']);
        $tujuan = 'image/' . $nama_foto;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
            $foto = $nama_foto;
        }
    }

    $query = "UPDATE siswa SET
        nama = '$nama',
        jurusan = '$jurusan',
        jk = '$jk',
        telpon = '$telpon',
        alamat = '$alamat',
        email = '$email',
        foto = '$foto'
        WHERE id_siswa = $id_siswa";

    if (mysqli_query($db, $query)) {
        echo "<script>
            alert('Data siswa berhasil diubah!');
            document.location.href = 'siswa.php';
        </script>";
        exit;
    } else {
        echo "Data gagal diubah: " . mysqli_error($db);
    }
}

$title = 'Ubah Data Siswa';
include 'layout/header.php';
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Ubah Data Siswa</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">

                    <form method="POST"
                        enctype="multipart/form-data"
                        id="form-tambah-siswa">

                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="nama"
                                class="form-control"
                                value="<?= htmlspecialchars($siswa['nama']); ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Jurusan</label>
                            <input type="text" name="jurusan"
                                class="form-control"
                                value="<?= htmlspecialchars($siswa['jurusan']); ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <input type="text" name="jk"
                                class="form-control"
                                value="<?= htmlspecialchars($siswa['jk']); ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Telepon</label>
                            <input type="text" name="telpon"
                                class="form-control"
                                value="<?= htmlspecialchars($siswa['telpon']); ?>"
                                required>
                        </div>

                        <!-- Alamat menggunakan CKEditor 5 -->
                        <div class="form-group">
                            <label>Alamat</label>

                            <div
                                id="alamat-editor"
                                data-initial-data="<?= htmlspecialchars($siswa['alamat'], ENT_QUOTES, 'UTF-8'); ?>">
                            </div>

                            <textarea name="alamat"
                                id="alamat" hidden></textarea>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email"
                                class="form-control"
                                value="<?= htmlspecialchars($siswa['email']); ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Foto saat ini</label>
                            <br>

                            <?php if (!empty($siswa['foto'])) : ?>

                                <img
                                    src="image/<?= rawurlencode($siswa['foto']); ?>"
                                    width="120"
                                    alt="Foto Siswa">

                            <?php else : ?>

                                Belum ada foto

                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label>Ganti Foto (opsional)</label>

                            <input type="file" name="foto"
                                class="form-control"
                                accept="image/*">
                        </div>

                        <button type="submit" name="ubah"
                            class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="siswa.php"
                            class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>
        </div>
    </section>

</div>

<?php include 'layout/footer.php'; ?>