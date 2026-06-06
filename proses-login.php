<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validasi manual
    if ($username === "admin" && $password === "123") {
        $_SESSION['login'] = true;
        $_SESSION['username'] = "admin";

        // Berhasil login, arahkan ke index.php
        header("Location: home.php"); 
        exit;
    } else {
        // Gagal login
        echo "<script>
                alert('Username atau Password Salah!');
                window.location.href='login.php';
              </script>";
        exit;
    }
}
?>