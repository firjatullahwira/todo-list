<?php
session_start();
include '../config/connection.php';

$username = trim($_POST['username']);
$password = $_POST['password'];

if(empty($username) || empty($password)) {
    $_SESSION['error'] = "Username dan password harus diisi!";
    header("location:../login.php");
    exit;
}

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $db_conn->prepare($sql);
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($password, $user['password'])) {
    $_SESSION['username'] = $user['username'];
    header("location:../index.php");
    exit;
} else {
    $_SESSION['error'] = "Username atau password salah!";
    header("location:../login.php");
    exit;
}
?>