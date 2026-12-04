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

// Membatasi hak akses tambah siswa
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3) {
    echo "<script>
        alert('Anda tidak memiliki akses!');
        document.location.href = 'index2.php';
    </script>";
    exit;
}

include 'config/database.php';

// Proses tambah siswa
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($db, $_POST['nama']);
    $jurusan = mysqli_real_escape_string($db, $_POST['jurusan']);
    $jk = mysqli_real_escape_string($db, $_POST['jk']);
    $telpon = mysqli_real_escape_string($db, $_POST['telpon']);
    $alamat = mysqli_real_escape_string($db, $_POST['alamat']);
    $email = mysqli_real_escape_string($db, $_POST['email']);

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    if (move_uploaded_file($tmp, 'image/' . $foto)) {
        $query = "INSERT INTO siswa
        (nama, jurusan, jk, telpon, alamat, email, foto)
        VALUES
        ('$nama', '$jurusan', '$jk', '$telpon', '$alamat', '$email', '$foto')";

        if (mysqli_query($db, $query)) {
            echo "<script>
                alert('Data siswa berhasil ditambahkan!');
                document.location.href = 'siswa.php';
            </script>";
            exit;
        } else {
            echo "Data gagal ditambahkan: " . mysqli_error($db);
        }
    } else {
        echo "Foto gagal diunggah. Periksa folder image.";
    }
}

$title = 'Tambah Siswa';
include 'layout/header.php';
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Tambah Siswa</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-body">

                    <form action="" method="POST"
                        enctype="multipart/form-data"
                        id="form-tambah-siswa">

                        <!-- Nama Siswa -->
                        <div class="form-group">
                            <label>Nama Siswa</label>
                            <input type="text"
                                name="nama"
                                class="form-control"
                                required>
                        </div>

                        <!-- Jurusan -->
                        <div class="form-group">
                            <label>Jurusan</label>
                            <input type="text"
                                name="jurusan"
                                class="form-control"
                                required>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jk"
                                class="form-control"
                                required>

                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>

                            </select>
                        </div>

                        <!-- Telepon -->
                        <div class="form-group">
                            <label>Telepon</label>
                            <input type="text"
                                name="telpon"
                                class="form-control"
                                required>
                        </div>

                        <!-- Alamat dengan CKEditor -->
                        <div class="form-group">
                            <label>Alamat</label>

                            <div id="alamat-editor"></div>

                            <textarea
                                name="alamat"
                                id="alamat"
                                hidden
                            ></textarea>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email"
                                name="email"
                                class="form-control"
                                required>
                        </div>

                        <!-- Foto -->
                        <div class="form-group">
                            <label>Foto</label>

                            <input type="file"
                                name="foto"
                                class="form-control"
                                accept="image/*"
                                onchange="previewImage(event)"
                                required>

                            <img id="preview"
                                width="150"
                                style="margin-top: 10px; display: none;">
                        </div>

                        <!-- Tombol -->
                        <button type="submit"
                            name="tambah"
                            class="btn btn-primary">
                            Tambah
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

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');

    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
}
</script>