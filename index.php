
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
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Seliya Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body  class="bg-light">

<nav class="navbar navbar-dark" style="background-color:#198754">
    <div class="container">
        <span class="navbar-brand fw-bold">Seliya Inventory</span>
    </div>
</nav>
<div class="container py-4">
    <div class="bg-white rounded p-4 shadow-sm mb-4">
        <h2 class="text-success">Sistem Pengelolaan Inventaris Barang</h2>
    </div>
<p>Jumlah Seluruh Barang: <?= $jumlahBarang; ?> Barang</p>

<hr>

<h2>Daftar Inventaris Barang</h2>
<p>Dibuat oleh: Seliya Fajar Wati</p>
<a href="tambah.php" class="btn btn-success mb-3">+ Tambah Barang</a>
<br><br>

<table class="table table-hover table-bordered align-middle">
    <thead class="table-success">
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
    </thead>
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

<footer class="text-center text-secondary mt-4">
    <small>Seliya Inventory | Dibuat oleh Seliya Fajar Wati</small>
</footer>
</div>
</body>
</html>
