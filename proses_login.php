<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$data = mysqli_fetch_assoc($query);
$cek = mysqli_num_rows($query);

if($cek > 0 && password_verify($password, $data['password'])) {
    $_SESSION['username'] = $username;
    $_SESSION['status'] = "login";
    header("location: pembayaran_listrik.php");
} else {
    header("location: login.php?pesan=gagal");
}
?>