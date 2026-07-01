<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h3>Registrasi Akun Baru</h3>
    <form action="" method="POST">
        <div class="mb-3">
            <label>Username:</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="daftar" class="btn btn-primary">Daftar</button>
        <a href="login.php" class="btn btn-secondary">Kembali ke Login</a>
    </form>

    <?php
    if (isset($_POST['daftar'])) {
        include 'koneksi.php';
        
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password agar aman

        $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        
        if (mysqli_query($conn, $query)) {
            echo "<div class='alert alert-success mt-3'>Registrasi berhasil! Silakan login.</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>Gagal: " . mysqli_error($conn) . "</div>";
        }
    }
    ?>
</body>
</html>