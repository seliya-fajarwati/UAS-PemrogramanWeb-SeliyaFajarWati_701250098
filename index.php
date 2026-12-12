
<?php
require_once 'koneksi.php';
require_once 'barang.php';

$dataBarang = new Barang($koneksi);
$data = $dataBarang->tampilBarang();
$jumlahBarang = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seliya Inventory</title>
</head>
<body>

<h1>Seliya Inventory</h1>
<h3>Sistem Pengelolaan Inventaris Barang</h3>
<p>Jumlah Seluruh Barang: <?= $jumlahBarang; ?> Barang</p>

<hr>

<h2>Daftar Inventaris Barang</h2>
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
    if (mysqli_num_rows($data) > 0) {
        while ($barang = mysqli_fetch_assoc($data)) {
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $barang['kode_barang']; ?></td>
        <td><?= $barang['nama_barang']; ?></td>
        <td><?= $barang['kategori']; ?></td>
        <td><?= $barang['stok']; ?></td>
        <td><?= $barang['harga']; ?></td>
        <td><?= $barang['kondisi']; ?></td>
        <td>
            <a href="edit.php?id=<?= $barang['id']; ?>">Edit</a>
            <a href="hapus.php?id=<?= $barang['id']; ?>"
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

</body>
</html>
