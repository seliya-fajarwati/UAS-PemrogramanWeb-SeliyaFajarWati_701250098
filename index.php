
<?php

require_once 'koneksi.php';
require_once 'barang.php';

$dataBarang = new Barang($koneksi);
$hasil = $dataBarang->tampilBarang();
$jumlahBarang = mysqli_num_rows($hasil);

?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Seliya Inventory</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark" style="background-color: #198754;">
        <div class="container">
            <span class="navbar-brand fw-bold">🌿 Seliya Inventory</span>
        </div>
    </nav>

    <div class="container py-4">

        <div class="p-4 mb-4 bg-white rounded-3 shadow-sm">
            <h2 class="fw-bold text-success">Sistem Pengelolaan Inventaris Barang</h2>
            <p class="text-secondary mb-1">
                Aplikasi untuk mengelola data inventaris barang.
            </p>
            <p class="mb-0">Dibuat oleh: Seliya Fajar Wati</p>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <p class="text-secondary mb-1">Jumlah Seluruh Barang</p>
                <h2 class="text-success fw-bold mb-0">
                    <?= $jumlahBarang; ?> Barang
                </h2>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold mb-0">Daftar Inventaris Barang</h4>
                    <a href="tambah.php" class="btn btn-success">
                        + Tambah Barang
                    </a>
                </div>

                <div class="table-responsive">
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

                        <tbody>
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
                                            echo '<span class="badge text-bg-danger">Stok Habis</span>';
                                            break;

                                        case ($row['stok'] <= 5):
                                            echo '<span class="badge text-bg-warning">Stok Menipis</span>';
                                            break;

                                        default:
                                            echo '<span class="badge text-bg-success">Stok Aman</span>';
                                            break;
                                    }
                                    ?>
                                </td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><?= htmlspecialchars($row['kondisi']); ?></td>
                                <td>
                                    <a href="edit.php?id=<?= $row['id']; ?>"
                                       class="btn btn-sm btn-outline-success">Edit</a>

                                    <a href="hapus.php?id=<?= $row['id']; ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                       Hapus
                                    </a>
                                </td>
                            </tr>

                        <?php
                            }
                        } else {
                            echo '<tr><td colspan="8" class="text-center">Belum ada data barang</td></tr>';
                        }
                        ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <footer class="text-center text-secondary mt-4">
            <small> Seliya Inventory | Dibuat oleh Seliya Fajar Wati</small>
        </footer>

    </div>

</body>
</html>


