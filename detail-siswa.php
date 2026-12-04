<?php
session_start();

if (!isset($_SESSION['level'])) {
    header("Location: login.php");
    exit;
}

// Hanya Admin dan Operator Siswa yang boleh membuka
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3) {
    echo "<script>
        alert('Anda tidak memiliki akses ke halaman ini!');
        document.location.href = 'index2.php';
    </script>";
    exit;
}

include 'config/database.php';

if (!isset($_GET['id_siswa'])) {
    die("ID siswa tidak ditemukan");
}

$id_siswa = (int) $_GET['id_siswa'];

$query = "SELECT * FROM siswa WHERE id_siswa = $id_siswa";
$result = mysqli_query($db, $query);

if (!$result) {
    die(mysqli_error($db));
}

$siswa = mysqli_fetch_assoc($result);

if (!$siswa) {
    die("Data siswa tidak ditemukan");
}

// Bersihkan HTML alamat agar tag yang tidak diizinkan dibuang
$alamat = strip_tags(
    $siswa['alamat'],
    '<p><br><b><strong><i><em><u><ul><ol><li><figure><img><a>'
);

// Tambahkan keamanan untuk gambar dan tautan
$alamat = preg_replace_callback(
    '/<(img|a)\b([^>]*)>/i',
    function ($matches) {
        $tag = strtolower($matches[1]);
        $attrs = $matches[2];

        if ($tag === 'img') {
            preg_match('/src=["\']([^"\']*)["\']/i', $attrs, $src);

            if (empty($src[1])) {
                return '';
            }

            $url = $src[1];

            // Izinkan gambar dari folder uploads
            if (
                strpos($url, 'uploads/') !== 0 ||
                strpos($url, '..') !== false
            ) {
                return '';
            }

            return '<img src="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') .
                   '" style="max-width:100%;height:auto;" alt="Gambar alamat">';
        }

        preg_match('/href=["\']([^"\']*)["\']/i', $attrs, $href);

        if (empty($href[1])) {
            return '<a>';
        }

        $url = $href[1];

        if (
            !preg_match('/^(https?:\/\/|mailto:)/i', $url)
        ) {
            return '<a>';
        }

        return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') .
               '" target="_blank" rel="noopener noreferrer">';
    },
    $alamat
);

$title = 'Detail Siswa';
include 'layout/header.php';
?>

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid pt-4">

            <h2 class="font-weight-bold mb-3">
                DATA <?= htmlspecialchars($siswa['nama']); ?>
            </h2>

            <hr>

            <table class="table table-striped table-borderless">
                <tbody>
                    <tr>
                        <td width="50%">Nama</td>
                        <td>: <?= htmlspecialchars($siswa['nama']); ?></td>
                    </tr>

                    <tr>
                        <td>Jurusan</td>
                        <td>: <?= htmlspecialchars($siswa['jurusan']); ?></td>
                    </tr>

                    <tr>
                        <td>Jenis Kelamin</td>
                        <td>: <?= htmlspecialchars($siswa['jk']); ?></td>
                    </tr>

                    <tr>
                        <td>Telepon</td>
                        <td>: <?= htmlspecialchars($siswa['telpon']); ?></td>
                    </tr>

                    <tr>
                        <td>Alamat</td>
                        <td>
                            <div class="alamat-detail">
                                <?= $alamat; ?>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td>Email</td>
                        <td>: <?= htmlspecialchars($siswa['email']); ?></td>
                    </tr>

                    <tr>
                        <td>Foto</td>
                        <td>
                            <?php if (!empty($siswa['foto']) && file_exists('image/' . $siswa['foto'])) : ?>
                                <a href="image/<?= htmlspecialchars($siswa['foto']); ?>" target="_blank">
                                    <img
                                        src="image/<?= htmlspecialchars($siswa['foto']); ?>"
                                        width="200"
                                        alt="Foto Siswa"
                                        style="object-fit: contain; max-width:100%;"
                                    >
                                </a>
                            <?php else : ?>
                                Foto tidak tersedia
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="text-right mt-4">
                <a href="siswa.php" class="btn btn-secondary btn-sm">
                    Kembali
                </a>
            </div>

        </div>
    </section>
</div>

<?php include 'layout/footer.php'; ?>