<?php
include 'koneksi.php';
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_pelanggan'];
    $tagihan = $_POST['tagihan'];
    $status = $_POST['status'];

    $query = "UPDATE tb_pembayaran SET nama_pelanggan='$nama', tagihan='$tagihan', status='$status' WHERE id='$id'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='pembayaran_listrik.php';</script>";
    }
}
?>