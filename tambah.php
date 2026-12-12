
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Barang - Seliya Inventory</title>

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

                <h3 class="text-success fw-bold mb-2">Tambah Data Barang</h3>
                <p class="text-secondary mb-4">
                    Silakan isi formulir berikut untuk menambahkan barang baru.
                </p>

                <form action="input_aksi.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang"
                               class="form-control" placeholder="Contoh: BRG007" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang"
                               class="form-control" placeholder="Masukkan nama barang" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori"
                               class="form-control" placeholder="Contoh: Elektronik" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok"
                               class="form-control" min="0" placeholder="Masukkan jumlah stok" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga"
                               class="form-control" min="0" placeholder="Masukkan harga barang" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Kondisi Barang</label>
                        <select name="kondisi" class="form-select" required>
                            <option value="">Pilih Kondisi</option>
                            <option value="Baik">Baik</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            Simpan Barang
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
