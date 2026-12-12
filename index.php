
<?php

require_once 'koneksi.php';
require_once 'barang.php';

$dataBarang = new Barang($koneksi);
$hasil = $dataBarang->tampilBarang();
$jumlahBarang = mysqli_num_rows($hasil);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Seliya Inventory</title>
</head>
<body>

    <h1>Seliya Inventory</h1>
    <h3>Sistem Pengelolaan Inventaris Barang</h3>
    <p>Aplikasi untuk mengelola data inventaris barang.</p>
    <p>Dibuat oleh: Seliya Fajar Wati</p>
    <hr>

    <h2>Daftar Inventaris Barang</h2>
    <p>Jumlah seluruh barang: <?= $jumlahBarang; ?> barang</p>
    <a href="tambah.php">+ Tambah Barang</a>
<br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Kondisi</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        if (mysqli_num_rows($hasil) > 0) {
            while ($row = mysqli_fetch_assoc($hasil)) {
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['kode_barang']); ?></td>
            <td><?= htmlspecialchars($row['nama_barang']); ?></td>
            <td><?= htmlspecialchars($row['kategori']); ?></td>
            <td>
    <?= $row['stok']; ?>

    <?php
    switch (true) {
        case ($row['stok'] == 0):
            echo "(Stok Habis)";
            break;

        case ($row['stok'] <= 5):
            echo "(Stok Menipis)";
            break;

        default:
            echo "(Stok Aman)";
            break;
    }
    ?>
</td>
            <td><?= $row['harga']; ?></td>
            <td><?= htmlspecialchars($row['kondisi']); ?></td>
            <td>
    <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
    <a href="hapus.php?id=<?= $row['id']; ?>"
       onclick="return confirm('Yakin ingin menghapus barang ini?')">
       Hapus
    </a>
</td>
        </tr>

        <?php
            }
        } else {
            echo "<tr><td colspan='8'>Belum ada data barang</td></tr>";
        }
        ?>

    </table>
    <p style="text-align:center;">
       Seliya Inventory
    </P>
</body>
</html>

