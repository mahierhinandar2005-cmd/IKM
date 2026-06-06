<?php
session_start();

// Jika tidak ada session login, kembalikan ke halaman login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>