
<?php

class Barang {

    private $koneksi;

    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }

    public function tampilBarang() {
        $query = "SELECT * FROM barang ORDER BY id DESC";
        return mysqli_query($this->koneksi, $query);
    }

}
?>
