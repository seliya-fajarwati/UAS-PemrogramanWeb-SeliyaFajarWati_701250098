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
<html>
<head>
    <title>Edit Barang - Seliya Inventory</title>
</head>
<body>

    <h1>Edit Barang</h1>

    <form action="edit_aksi.php" method="POST">

        <input type="hidden" name="id"
               value="<?= $barang['id']; ?>">

        Kode Barang:<br>
        <input type="text" name="kode_barang"
               value="<?= htmlspecialchars($barang['kode_barang']); ?>" required>
        <br><br>

        Nama Barang:<br>
        <input type="text" name="nama_barang"
               value="<?= htmlspecialchars($barang['nama_barang']); ?>" required>
        <br><br>

        Kategori:<br>
        <input type="text" name="kategori"
               value="<?= htmlspecialchars($barang['kategori']); ?>" required>
        <br><br>

        Stok:<br>
        <input type="number" name="stok"
               value="<?= $barang['stok']; ?>" min="0" required>
        <br><br>

        Harga:<br>
        <input type="number" name="harga"
               value="<?= $barang['harga']; ?>" min="0" required>
        <br><br>

        Kondisi:<br>
        <select name="kondisi" required>
            <option value="Baik" <?= $barang['kondisi'] == 'Baik' ? 'selected' : ''; ?>>Baik</option>
            <option value="Rusak" <?= $barang['kondisi'] == 'Rusak' ? 'selected' : ''; ?>>Rusak</option>
        </select>
        <br><br>

        <button type="submit">Simpan Perubahan</button>

    </form>

    <br>
    <a href="index.php">Kembali</a>

</body>
</html>