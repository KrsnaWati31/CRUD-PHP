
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

// Membatasi hak akses tambah barang
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 2) {
    echo "<script>
        alert('Anda tidak memiliki hak akses!');
        document.location.href = 'siswa.php';
    </script>";
    exit;
}

// Memanggil controller dan database
require_once 'config/controller.php';

// Proses tambah barang
if (isset($_POST['submit'])) {

    if (create_barang($_POST) > 0) {
        echo "<script>
            alert('Data barang berhasil ditambahkan!');
            document.location.href = 'index2.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Data barang gagal ditambahkan!');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tambah Data Barang</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f3f5;
        }

        .form-container {
            max-width: 650px;
            margin: 40px auto;
        }

        .form-title {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
            font-weight: 600;
        }

        .form-card {
            background-color: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #ced4da;
            border-radius: 7px;
            font-size: 15px;
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
        }

        .button-area {
            margin-top: 25px;
            display: flex;
            gap: 10px;
        }

        .btn-tambah {
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-tambah:hover {
            background-color: #0b5ed7;
        }

        .btn-kembali {
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 7px;
            font-size: 15px;
        }

        .btn-kembali:hover {
            background-color: #5c636a;
            color: white;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container form-container">

    <div class="form-card">

        <h2 class="form-title">Tambah Data Barang</h2>

        <hr>

        <form action="" method="POST">

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       placeholder="Nama Barang..."
                       required>
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input type="number"
                       name="jumlah"
                       class="form-control"
                       placeholder="Jumlah Barang..."
                       required>
            </div>

            <div class="form-group">
                <label>Harga Barang</label>
                <input type="number"
                       name="harga"
                       class="form-control"
                       placeholder="Harga Barang..."
                       required>
            </div>

            <div class="button-area">

                <button type="submit"
                        name="submit"
                        class="btn-tambah">
                    Tambah
                </button>

                <a href="index2.php" class="btn-kembali">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>
