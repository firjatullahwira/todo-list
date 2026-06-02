<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:../login.php");
    exit;
}

include '../config/connection.php';

$id = $_POST['id'];
$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];
$kategori_id = $_POST['kategori_id'];
$status = $_POST['status'];

$sql = "UPDATE todo SET judul=?, deskripsi=?, status=?, kategori_id=? WHERE id=?";
$stmt = $db_conn->prepare($sql);
$stmt->execute([$judul, $deskripsi, $status, $kategori_id, $id]);

header("location:../index.php");
exit;
?>