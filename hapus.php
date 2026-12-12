<?php

require_once 'koneksi.php';
require_once 'barang.php';

$dataBarang = new Barang($koneksi);

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    if ($dataBarang->hapusBarang($id)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menghapus barang.";
    }

} else {
    header("Location: index.php");
    exit;
}

?>