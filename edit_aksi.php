
<?php
require_once 'koneksi.php';
require_once 'barang.php';

$dataBarang = new Barang($koneksi);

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

    if ($kondisi != "Baik" && $kondisi != "Rusak") {
        die("Kondisi barang tidak valid!");
    }

    if ($dataBarang->editBarang(
        $id, $kode, $nama, $kategori, $stok, $harga, $kondisi
    )) {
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