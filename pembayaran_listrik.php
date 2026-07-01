<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pembayaran Listrik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php
 include 'header.php'; 
 include 'koneksi.php';
?>

<div class="p-4 w-100">
    <h2>Data Pembayaran Listrik</h2>
    <br>
    
    <!-- Bagian Tombol dan Search -->
    <div class="d-flex justify-content-between mb-3">
        <div>
            <a href="tambah.php" class="btn btn-primary">Add Data</a>
            <a href="report.php" target="_blank" class="btn btn-warning">Report Data</a>
        </div>
        
        <!-- Form Pencarian -->
        <form action="pembayaran_listrik.php" method="GET" class="d-flex">
            <input type="text" name="cari" class="form-control me-2" placeholder="Cari nama..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">
            <button type="submit" class="btn btn-outline-secondary">Cari</button>
            <a href="pembayaran_listrik.php" class="btn btn-outline-danger ms-1">Reset</a>
        </form>
    </div>

    <table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Foto</th> 
            <th>Nama Pelanggan</th>
            <th>Jumlah Tagihan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Logika Pencarian
        $sql = "SELECT * FROM tb_pembayaran";
        if (isset($_GET['cari']) && $_GET['cari'] != "") {
            $cari = $_GET['cari'];
            $sql .= " WHERE nama_pelanggan LIKE '%$cari%'";
        }
        
        $query = mysqli_query($conn, $sql);
        $no = 1;
        
        // Cek jika data ditemukan
        if (mysqli_num_rows($query) > 0) {
            while($row = mysqli_fetch_array($query)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td>
                <?php if($row['foto'] != ""): ?>
                    <img src="img/<?= $row['foto']; ?>" width="50" height="50" style="object-fit:cover;">
                <?php else: ?>
                    <span>No Image</span>
                <?php endif; ?>
            </td>
            <td><?= $row['nama_pelanggan']; ?></td>
            <td><?= $row['tagihan']; ?></td>
            <td><?= $row['status']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Delete</a>
            </td>
        </tr>
        <?php 
            } 
        } else {
            echo "<tr><td colspan='6' class='text-center'>Data tidak ditemukan</td></tr>";
        }
        ?>
    </tbody>
</table>
</div>

<?php include 'footer.php'; ?>

</body>
</html>