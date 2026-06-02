<?php 
include '../config/connection.php';
require_once '../layout/header.php'; 
?>

<h2>Tambah Tugas</h2>

<form method="post" action="../action/tambah_aksi.php">
    Judul:
    <input type="text" name="judul" required>
    
    Deskripsi:
    <textarea name="deskripsi" required></textarea>
    
    Kategori (Dinamis dari Tabel Master):
    <select name="kategori_id" required>
        <option value="">-- Pilih Kategori --</option>
        <?php
        $cat_query = $db_conn->query("SELECT * FROM kategori");
        while($cat = $cat_query->fetch(PDO::FETCH_ASSOC)) {
            echo "<option value='".$cat['id']."'>".$cat['nama_kategori']."</option>";
        }
        ?>
    </select>
    
    Status:
    <select name="status">
        <option value="Pending">Pending</option>
        <option value="Selesai">Selesai</option>
    </select>
    
    <br><br>
    <button type="submit">Simpan</button>
    <a href="../index.php" style="background-color: gray; display: inline-block;" class="btn">Batal</a>
</form>

<?php require_once '../layout/footer.php'; ?>