<?php
session_start();
include 'db/koneksi.php';
if (!isset($_SESSION['username'])) { header("location:login.php"); exit; }

if(isset($_POST['submit'])){
    $user = $_POST['id_user'];
    $alat = $_POST['id_alat'];
    $tgl_pinjam = $_POST['tanggal_pinjam'];
    $jumlah = $_POST['jumlah'];

    mysqli_query($conn, "INSERT INTO peminjaman (id_user, id_alat, tanggal_pinjam, jumlah_pinjam, status) VALUES ('$user', '$alat', '$tgl_pinjam', '$jumlah', 'pinjam')");
    // Kurangi stok
    mysqli_query($conn, "UPDATE alat SET stok = stok - $jumlah WHERE id_alat='$alat'");
    header("location:peminjaman_data.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah Peminjaman</title>
<style> body { font-family: sans-serif; background: #f4f7f9; } .container { width: 50%; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; } input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; } .btn { background: #1a237e; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px;} </style>
</head>
<body>
<div class="container">
    <h2>Tambah Peminjaman Baru</h2>
    <form method="POST">
        <label>Peminjam (Siswa)</label>
        <select name="id_user">
            <?php 
            $q = mysqli_query($conn,"SELECT * FROM users WHERE role='peminjam'");
            while($u = mysqli_fetch_array($q)){
                echo "<option value='".$u['id_user']."'>".$u['nama_lengkap']."</option>";
            }
            ?>
        </select>
        <label>Alat</label>
        <select name="id_alat">
            <?php 
            $q = mysqli_query($conn,"SELECT * FROM alat WHERE stok > 0");
            while($a = mysqli_fetch_array($q)){
                echo "<option value='".$a['id_alat']."'>".$a['nama_alat']." (Sisa: ".$a['stok'].")</option>";
            }
            ?>
        </select>
        <label>Tanggal Pinjam</label><input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required>
        <label>Jumlah</label><input type="number" name="jumlah" value="1" min="1" required>
        <br><br>
        <button type="submit" name="submit" class="btn">Simpan</button>
        <a href="peminjaman_data.php" style="margin-left:10px; text-decoration:none; color:red;">Batal</a>
    </form>
</div>
</body>
</html>
