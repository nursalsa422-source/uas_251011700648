<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php");
}
include 'header.php'; 
?>

<div class="p-4">
    <h1>Selamat Datang, <?php echo $_SESSION['username']; ?></h1>
    <p>Ini adalah halaman dashboard Sistem Pembayaran Listrik.</p>
</div>

<?php include 'footer.php'; ?>