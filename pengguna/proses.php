<?php
require '../koneksi.php';

if (isset($_POST['submit'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);


    $sql = "INSERT INTO pengguna(nama_lengkap,email,password)
            Values ('$nama_lengkap','$email','$password')";
    $query = $koneksi->query($sql);

    if ($query) {
        echo "<script>
                alert('Berhasil menyimpan data');
                window.location.href = '../index.php?p=data_mhs';
              </script>";
    } else {
        echo "Gagal menyimpan data";
    }
}
