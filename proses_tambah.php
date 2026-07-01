<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_pelanggan'];
    $tagihan = $_POST['tagihan'];
    $status = $_POST['status'];

    $nama_foto = $_FILES['foto']['name'];
    $temp_foto = $_FILES['foto']['tmp_name'];
    
    if($nama_foto != "") {
        move_uploaded_file($temp_foto, 'img/' . $nama_foto);
    }

    $query = "INSERT INTO tb_pembayaran (nama_pelanggan, tagihan, status, foto) 
              VALUES ('$nama', '$tagihan', '$status', '$nama_foto')";
    
    if (mysqli_query($conn, $query)) {
        header("location:pembayaran_listrik.php");
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>