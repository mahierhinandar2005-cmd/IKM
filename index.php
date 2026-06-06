<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    // Jika BELUM login, tendang ke login.php
    header("Location: login.php");
    exit;
}

// Jika SUDAH login, tampilkan isi Dashboard kamu di sini
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard Utama</title>
    </head>
<body>
    <h1>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h1>
    <p>Ini adalah halaman utama setelah login.</p>
    <a href="logout.php">Logout</a>
</body>
</html>