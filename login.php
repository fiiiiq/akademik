<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = md5($_POST['password']);

    $ceklogin = $koneksi->query("SELECT * FROM pengguna WHERE email='$email' AND password='$pass'");

    if ($ceklogin && $ceklogin->num_rows == 1) {
        $data = $ceklogin->fetch_assoc();

        $_SESSION['login'] = true;
        $_SESSION['email'] = $data['email'];
        $_SESSION['nama']  = $data['nama_lengkap'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Email atau password salah";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-sm" style="width: 22rem;">
            <div class="card-body">
                <h5 class="text-center mb-4">Login</h5>

                <?php if (isset($error)) : ?>
                    <div class="alert alert-danger py-2 text-center">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>

                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        Login
                    </button>
                </form>
                <div class="mt-3 text-center">
                    <a href="../akademik/pengguna/create.php" class="btn btn-outline-secondary w-100">
                        Registrasi
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>

</html>