
<?php

require_once 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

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

    $query = "INSERT INTO barang
    (kode_barang, nama_barang, kategori, stok, harga, kondisi)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssids",
        $kode,
        $nama,
        $kategori,
        $stok,
        $harga,
        $kondisi
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambahkan barang: " . mysqli_error($koneksi);
    }
}
?>
