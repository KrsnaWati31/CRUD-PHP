<?php
session_start();

include 'config/database.php';

$pesan = "";

// Proses login
if (isset($_POST['login'])) {

    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];

    // Mencari akun berdasarkan username
    $query = "SELECT * FROM akun WHERE username = ?";

    $stmt = mysqli_prepare($db, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $akun = mysqli_fetch_assoc($result);

    // Memeriksa password
    if ($akun && password_verify($password, $akun['password'])) {

       $_SESSION["login"] = true;
        $_SESSION["id_akun"] = $akun['id_akun'];
        $_SESSION["nama"] = $akun['nama'];
        $_SESSION["username"] = $akun['username'];
        $_SESSION["level"] = $akun['level'];

        // Mengarahkan pengguna sesuai level akun
if ($akun['level'] == 1) {
    header("Location: index2.php");
} elseif ($akun['level'] == 2) {
    header("Location: index2.php");
} elseif ($akun['level'] == 3) {
    header("Location: siswa.php");
} else {
    header("Location: login.php");
}

exit;

    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html,
        body {
            height: 100%;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f5f5f5;
        }

        .form-login {
            width: 100%;
            max-width: 350px;
            padding: 15px;
            text-align: center;
        }

        .form-login .form-control {
            padding: 12px;
            margin-bottom: 10px;
        }

        .form-login button {
            margin-top: 15px;
            padding: 12px;
        }

        .logo {
            width: 72px;
            height: 57px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<main class="form-login">

    <form action="" method="POST">

        <!-- Logo -->
        <img src="https://getbootstrap.com/docs/5.2/assets/brand/bootstrap-logo.svg"
             class="logo"
             alt="Logo">

        <h2 class="h3 mb-3 fw-normal">Admin Login</h2>

        <!-- Pesan Kesalahan -->
        <?php if ($pesan != "") : ?>
            <div class="alert alert-danger">
                <?= $pesan; ?>
            </div>
        <?php endif; ?>

        <!-- Username -->
        <div class="form-floating">
            <input type="text"
                   class="form-control"
                   id="username"
                   name="username"
                   placeholder="Username"
                   required>

            <label for="username">Username</label>
        </div>

        <!-- Password -->
        <div class="form-floating">
            <input type="password"
                   class="form-control"
                   id="password"
                   name="password"
                   placeholder="Password"
                   required>

            <label for="password">Password</label>
        </div>

        <!-- Remember Me -->
        <div class="checkbox mb-3">
            <label>
                <input type="checkbox" value="remember-me">
                Remember me
            </label>
        </div>

        <!-- Tombol Login -->
        <button class="w-100 btn btn-lg btn-primary"
                type="submit"
                name="login">
            Login
        </button>

        <p class="mt-5 mb-3 text-muted">
            &copy; 2017–2022
        </p>

    </form>

</main>

</body>
</html>