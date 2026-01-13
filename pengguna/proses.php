<?php
require('../koneksi.php');

$tampil = $koneksi->query("SELECT * FROM pengguna");
$no = 1;
?>
<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($data = mysqli_fetch_assoc($tampil)) { ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $data['nama_lengkap']; ?></td>
                <td><?= $data['email']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $data['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="hapus.php?id=<?= $data['id']; ?>" class="btn btn-sm btn-danger"
                        onclick="return confirm('Yakin ingin menghapus user ini?');">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>