<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>To-Do List</title>
    <link rel="stylesheet" href="/pemrogramanweb/project/asset/style.css">
</head>
<body>
    <div class="container">
        <div style="text-align: right; margin-bottom: 20px; font-size: 14px;">
            <span>Halo, <b><?= htmlspecialchars($_SESSION['username']) ?></b></span> | 
           <a href="/pemrogramanweb/project/action/logout.php" style="background-color: #dc3545; padding: 5px 10px; font-size: 12px; border-radius: 5px; color: white; text-decoration: none;">Logout</a>
        </div>