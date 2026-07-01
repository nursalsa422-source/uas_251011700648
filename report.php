<?php
include 'koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM tb_pembayaran");
?>

<html>
<head>
    <title>Laporan Data Pembayaran</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
    </style>
</head>
<body onload="window.print()"> <h2>Laporan Data Pembayaran Listrik</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>Tagihan</th>
            <th>Status</th>
        </tr>
        <?php while($data = mysqli_fetch_array($query)) { ?>
        <tr>
            <td><?= $data['id']; ?></td>
            <td><?= $data['nama_pelanggan']; ?></td>
            <td><?= $data['tagihan']; ?></td>
            <td><?= $data['status']; ?></td>
        </tr>
        <?php } ?>
    </table>
<a href="pembayaran_listrik.php" class="btn btn-secondary">Kembali</a>
</body>
</html>