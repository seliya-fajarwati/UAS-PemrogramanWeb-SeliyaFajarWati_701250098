
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang - Seliya Inventory</title>
</head>
<body>

    <h1>Seliya Inventory</h1>
    <h3>Tambah Data Barang</h3>

    <form action="input_aksi.php" method="POST">

        <p>
            Kode Barang:<br>
            <input type="text" name="kode_barang" required>
        </p>

        <p>
            Nama Barang:<br>
            <input type="text" name="nama_barang" required>
        </p>

        <p>
            Kategori:<br>
            <input type="text" name="kategori" required>
        </p>

        <p>
            Stok:<br>
            <input type="number" name="stok" min="0" required>
        </p>

        <p>
            Harga:<br>
            <input type="number" name="harga" min="0" required>
        </p>

        <p>
            Kondisi:<br>
            <select name="kondisi" required>
                <option value="">Pilih Kondisi</option>
                <option value="Baik">Baik</option>
                <option value="Rusak">Rusak</option>
            </select>
        </p>

        <button type="submit">Simpan Barang</button>

    </form>

    <br>
    <a href="index.php">Kembali ke Daftar Barang</a>

</body>
</html>
