<?php 
include 'config/connection.php';
require_once 'layout/header.php'; 
?>

<h2>To-Do List</h2>
<a class="btn-tambah" href="views/tambah.php">+ Tambah</a>

<table>
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Kategori</th> 
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$sql = "SELECT todo.*, kategori.nama_kategori 
        FROM todo 
        LEFT JOIN kategori ON todo.kategori_id = kategori.id 
        ORDER BY todo.id DESC";
$result = $db_conn->query($sql);

while ($row = $result->fetch(PDO::FETCH_ASSOC)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($row['judul']) ?></td>
    <td><?= $row['nama_kategori'] ? htmlspecialchars($row['nama_kategori']) : '-' ?></td>
    <td><?= htmlspecialchars($row['status']) ?></td>
    <td>
        <a class="btn-edit" href="views/edit.php?id=<?= $row['id'] ?>">Edit</a>
        <a class="btn-hapus" href="action/delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus tugas ini?');">Hapus</a>
        <a class="btn-detail" href="views/detail.php?id=<?= $row['id'] ?>">Detail</a>
    </td>
</tr>
<?php } ?>
</table>

<?php require_once 'layout/footer.php'; ?>