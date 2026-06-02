<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:../login.php");
    exit;
}

include '../config/connection.php';

$judul = trim($_POST['judul']);
$deskripsi = trim($_POST['deskripsi']);
$kategori_id = $_POST['kategori_id'];
$status = $_POST['status'];

if(empty($judul) || empty($deskripsi) || empty($kategori_id)){
    header("location:../views/tambah.php");
    exit;
}

$sql = "INSERT INTO todo (judul, deskripsi, status, kategori_id) VALUES (?, ?, ?, ?)";
$stmt = $db_conn->prepare($sql);
$stmt->execute([$judul, $deskripsi, $status, $kategori_id]);

header("location:../index.php");
exit;
?>