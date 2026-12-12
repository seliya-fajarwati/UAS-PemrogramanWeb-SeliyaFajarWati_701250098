
<?php
require_once 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$query = "SELECT * FROM barang WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$barang = mysqli_fetch_assoc($hasil);

if (!$barang) {
    die("Data barang tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Barang - Seliya Inventory</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark" style="background-color: #198754;">
        <div class="container">
            <span class="navbar-brand fw-bold">🌿 Seliya Inventory</span>
        </div>
    </nav>

    <div class="container py-4">

        <div class="card border-0 shadow-sm mx-auto" style="max-width: 650px;">
            <div class="card-body p-4">

                <h3 class="text-success fw-bold mb-2">Edit Data Barang</h3>
                <p class="text-secondary mb-4">
                    Silakan ubah informasi barang yang ingin diperbarui.
                </p>

                <form action="edit_aksi.php" method="POST">

                    <input type="hidden" name="id"
                           value="<?= $barang['id']; ?>">

                    <div class="mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang"
                               class="form-control"
                               value="<?= htmlspecialchars($barang['kode_barang']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang"
                               class="form-control"
                               value="<?= htmlspecialchars($barang['nama_barang']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori"
                               class="form-control"
                               value="<?= htmlspecialchars($barang['kategori']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok"
                               class="form-control"
                               value="<?= $barang['stok']; ?>" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga"
                               class="form-control"
                               value="<?= $barang['harga']; ?>" min="0" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Kondisi Barang</label>
                        <select name="kondisi" class="form-select" required>
                            <option value="Baik" <?= $barang['kondisi'] == 'Baik' ? 'selected' : ''; ?>>Baik</option>
                            <option value="Rusak" <?= $barang['kondisi'] == 'Rusak' ? 'selected' : ''; ?>>Rusak</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            Simpan Perubahan
                        </button>

                        <a href="index.php" class="btn btn-outline-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

        <footer class="text-center text-secondary mt-4">
            <small> Seliya Inventory | Dibuat oleh Seliya Fajar Wati</small>
        </footer>

    </div>

</body>
</html>
