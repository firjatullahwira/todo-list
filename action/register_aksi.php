<?php
session_start();
include '../config/connection.php';

$username = trim($_POST['username']);
$password = $_POST['password'];

if (strlen($password) < 6) {
    $_SESSION['error'] = "Password minimal harus 6 karakter!";
    header("Location: ../views/register.php");
    exit;
}

$cek_sql = "SELECT * FROM users WHERE username = ?";
$cek_stmt = $db_conn->prepare($cek_sql);
$cek_stmt->execute([$username]);

if($cek_stmt->rowCount() > 0) {
    $_SESSION['error'] = "Username sudah terdaftar, silakan gunakan yang lain!";
    header("location:../views/register.php");
    exit;
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO users (username, password) VALUES (?, ?)";
$stmt = $db_conn->prepare($sql);

if($stmt->execute([$username, $hashed_password])) {
    $_SESSION['success'] = "Akun berhasil dibuat! Silakan login.";
    header("location:../login.php");
    exit;
} else {
    $_SESSION['error'] = "Terjadi kesalahan saat menyimpan data.";
    header("location:../views/register.php");
    exit;
}
?>