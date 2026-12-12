
<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "inventaris_db"
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>
