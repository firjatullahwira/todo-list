<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:../login.php");
    exit;
}

include '../config/connection.php';

$id = $_GET['id'];

$sql = "DELETE FROM todo WHERE id = ?";
$stmt = $db_conn->prepare($sql);
$stmt->execute([$id]);

header("location:../index.php");
exit;
?>