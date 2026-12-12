
<?php
require_once 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) $_POST['id'];
    $kode = trim($_POST['kode_barang']);
    $nama = trim($_POST['nama_barang']);
    $kategori = trim($_POST['kategori']);
    $stok = (int) $_POST['stok'];
    $harga = (float) $_POST['harga'];
    $kondisi = $_POST['kondisi'];

    if ($kode == "" || $nama == "" || $kategori == "") {
        die("Data tidak boleh kosong!");
    }

    if ($stok < 0 || $harga < 0) {
        die("Stok dan harga tidak boleh negatif!");
    }

    $query = "UPDATE barang
              SET kode_barang = ?, nama_barang = ?,
                  kategori = ?, stok = ?, harga = ?, kondisi = ?
              WHERE id = ?";

    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssidsi",
        $kode,
        $nama,
        $kategori,
        $stok,
        $harga,
        $kondisi,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal mengubah data barang.";
    }

} else {
    header("Location: index.php");
    exit;
}
?>
