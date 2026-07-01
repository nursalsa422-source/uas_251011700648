<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'header.php'; ?>

<div class="p-4 w-100">
    <h2>Tambah Data Pembayaran</h2>
    <br>
    
<form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Nama Pelanggan:</label>
        <input type="text" name="nama_pelanggan" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Jumlah Tagihan:</label>
        <input type="number" name="tagihan" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Status:</label>
        <select name="status" class="form-select">
            <option value="Belum Lunas">Belum Lunas</option>
            <option value="Lunas">Lunas</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Upload Foto:</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
    </div>
    
    <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
    <a href="pembayaran_listrik.php" class="btn btn-secondary">Kembali</a>
</form>
</div>

<?php include 'footer.php'; ?>

</body>
</html>