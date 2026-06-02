<?php
include '../config/connection.php';
require_once '../layout/header.php';

$id = $_GET['id'];
$sql = "SELECT * FROM todo WHERE id = ?";
$stmt = $db_conn->prepare($sql);
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<h2>Edit Tugas</h2>

<form method="post" action="../action/update.php">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    
    Judul:
    <input type="text" name="judul" value="<?= htmlspecialchars($row['judul']) ?>" required>
    
    Deskripsi:
    <textarea name="deskripsi" required><?= htmlspecialchars($row['deskripsi']) ?></textarea>
    
    Kategori:
    <select name="kategori_id" required>
        <?php
        $cat_query = $db_conn->query("SELECT * FROM kategori");
        while($cat = $cat_query->fetch(PDO::FETCH_ASSOC)) {
            $selected = ($cat['id'] == $row['kategori_id']) ? "selected" : "";
            echo "<option value='".$cat['id']."' $selected>".$cat['nama_kategori']."</option>";
        }
        ?>
    </select>
    
    Status:
    <select name="status">
        <option value="Pending" <?= $row['status']=="Pending"?"selected":"" ?>>Pending</option>
        <option value="Selesai" <?= $row['status']=="Selesai"?"selected":"" ?>>Selesai</option>
    </select>
    
    <br><br>
    <button type="submit">Update</button>
    <a href="../index.php" style="background-color: gray; display: inline-block;" class="btn">Batal</a>
</form>

<?php require_once '../layout/footer.php'; ?>