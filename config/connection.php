<?php
$host = "localhost";
$port = "5432"; 
$dbname = "HR2";
$user = "postgres";
$password = "12345678";

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    // Ubah $pdo menjadi $db_conn agar sesuai dengan file lainnya
    $db_conn = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // Hapus echo agar tidak merusak tampilan/header redirect
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>