<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM tb_pembayaran WHERE id='$id'");
echo "<script>alert('Data berhasil dihapus!'); window.location='pembayaran_listrik.php';</script>";
?>