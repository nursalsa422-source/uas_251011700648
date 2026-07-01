<?php 
include 'header.php'; 
include 'koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM tb_pembayaran WHERE id='$id'");
$data = mysqli_fetch_array($query);
?>

<div class="p-4 w-100">
    <h3>Edit Data Pembayaran</h3>
    <br>
    <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <div class="mb-3">
            <label class="form-label">Foto Pelanggan:</label><br>
            <?php if($data['foto'] != ""): ?>
                <img src="img/<?= $data['foto']; ?>" width="100" class="mb-2">
            <?php else: ?>
                <p>Belum ada foto</p>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Ganti Foto (Opsional):</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Pelanggan:</label>
            <input type="text" name="nama_pelanggan" class="form-control" value="<?= $data['nama_pelanggan']; ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Jumlah Tagihan:</label>
            <input type="number" name="tagihan" class="form-control" value="<?= $data['tagihan']; ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Status:</label>
            <select name="status" class="form-select">
                <option value="Belum Lunas" <?= $data['status'] == 'Belum Lunas' ? 'selected' : ''; ?>>Belum Lunas</option>
                <option value="Lunas" <?= $data['status'] == 'Lunas' ? 'selected' : ''; ?>>Lunas</option>
            </select>
        </div>
        
        <button type="submit" name="update" class="btn btn-primary">Update Data</button>
        <a href="pembayaran_listrik.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include 'footer.php'; ?>