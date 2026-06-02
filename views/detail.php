<?php
include '../config/connection.php';
require_once '../layout/header.php';

$id = $_GET['id'];
$sql = "SELECT todo.*, kategori.nama_kategori 
        FROM todo 
        LEFT JOIN kategori ON todo.kategori_id = kategori.id 
        WHERE todo.id = ?";
$stmt = $db_conn->prepare($sql);
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<h2>Detail Tugas</h2>

<div style="margin: 0 30px 30px; padding: 25px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
    
    <p style="margin-bottom: 15px; font-size: 15px;">
        <strong style="display: inline-block; width: 120px; color: #475569;">Judul</strong> 
        : <span style="font-weight: 600; color: #0f172a; font-size: 16px;"><?= htmlspecialchars($row['judul']) ?></span>
    </p>
    
    <p style="margin-bottom: 15px; font-size: 15px;">
        <strong style="display: inline-block; width: 120px; color: #475569;">Kategori</strong> 
        : <span style="background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; letter-spacing: 0.5px;"><?= $row['nama_kategori'] ? htmlspecialchars($row['nama_kategori']) : 'Tidak ada' ?></span>
    </p>
    
    <p style="margin-bottom: 15px; font-size: 15px;">
        <strong style="display: inline-block; width: 120px; color: #475569;">Status</strong> 
        : <span style="background: <?= ($row['status'] == 'Selesai') ? '#10b981' : '#f59e0b' ?>; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; letter-spacing: 0.5px;"><?= htmlspecialchars($row['status']) ?></span>
    </p>
    
    <hr style="border: 0; border-top: 1px solid #cbd5e1; margin: 20px 0;">
    
    <p style="font-size: 15px; color: #475569; margin-bottom: 10px;"><strong>Deskripsi Lengkap:</strong></p>
    
    <div style="background: #ffffff; padding: 15px; border-radius: 6px; border: 1px solid #cbd5e1; line-height: 1.6; color: #334155; min-height: 80px;">
        <?= nl2br(htmlspecialchars($row['deskripsi'])) ?>
    </div>

</div>

<div style="margin: 0 30px 30px;">
    <a href="../index.php" style="background: #64748b; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 500; display: inline-block; transition: 0.2s;">&larr; Kembali ke Daftar</a>
</div>

<?php require_once '../layout/footer.php'; ?>