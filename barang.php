

<?php

class Barang {

    private $koneksi;

    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }

    // Menampilkan data barang
    public function tampilBarang() {
        $query = "SELECT * FROM barang ORDER BY id DESC";
        return mysqli_query($this->koneksi, $query);
    }

    // Menambahkan barang
    public function tambahBarang($kode, $nama, $kategori, $stok, $harga, $kondisi) {
        $query = "INSERT INTO barang
        (kode_barang, nama_barang, kategori, stok, harga, kondisi)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->koneksi, $query);

        mysqli_stmt_bind_param(
            $stmt, "sssids",
            $kode, $nama, $kategori, $stok, $harga, $kondisi
        );

        return mysqli_stmt_execute($stmt);
    }

    // Mengedit barang
    public function editBarang($id, $kode, $nama, $kategori, $stok, $harga, $kondisi) {
        $query = "UPDATE barang SET
        kode_barang = ?, nama_barang = ?, kategori = ?,
        stok = ?, harga = ?, kondisi = ?
        WHERE id = ?";

        $stmt = mysqli_prepare($this->koneksi, $query);

        mysqli_stmt_bind_param(
            $stmt, "sssidsi",
            $kode, $nama, $kategori, $stok, $harga, $kondisi, $id
        );

        return mysqli_stmt_execute($stmt);
    }

    // Menghapus barang
    public function hapusBarang($id) {
        $query = "DELETE FROM barang WHERE id = ?";
        $stmt = mysqli_prepare($this->koneksi, $query);

        mysqli_stmt_bind_param($stmt, "i", $id);

        return mysqli_stmt_execute($stmt);
    }

}
?>
