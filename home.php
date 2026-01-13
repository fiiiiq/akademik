<?php
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Home</title>
</head>

<body>

    <h1>
        <?php
        if (isset($_SESSION['nama']) && !empty($_SESSION['nama'])) {
            echo "Selamat Datang, " . htmlspecialchars($_SESSION['nama']);
        } else {
            echo "Selamat Datang, Pengguna";
        }
        ?>
    </h1>

    <p>
        Ini adalah halaman utama Sistem Informasi Akademik.
    </p>

    <p>
        Silakan pilih menu di atas untuk mengelola data program studi, mahasiswa, dan lainnya.
    </p>

</body>

</html>