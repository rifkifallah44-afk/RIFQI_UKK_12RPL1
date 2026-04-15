<?php
session_start();
include 'db/koneksi.php';
if (!isset($_SESSION['username'])) { header("location:login.php"); exit; }

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM alat WHERE id_alat='$id'");
$data = mysqli_fetch_array($query);

if(isset($_POST['submit'])){
    $kat = $_POST['id_kategori'];
    $nama = $_POST['nama_alat'];
    $merk = $_POST['merk'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "UPDATE alat SET id_kategori='$kat', nama_alat='$nama', merk='$merk', stok='$stok' WHERE id_alat='$id'");
    
    if($_SESSION['role'] == 'petugas'){
        header("location:alat_data_petugas.php");
    } else {
        header("location:alat_data.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Alat</title>
<style> body { font-family: sans-serif; background: #f4f7f9; } .container { width: 50%; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; } input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; } .btn { background: <?= $_SESSION['role'] == 'petugas' ? '#004d40' : '#1a237e' ?>; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px;} </style>
</head>
<body>
<div class="container">
    <h2>Edit Alat</h2>
    <form method="POST">
        <label>Kategori</label>
        <select name="id_kategori">
            <?php 
            $q = mysqli_query($conn,"SELECT * FROM kategori");
            while($k = mysqli_fetch_array($q)){
                $sel = ($k['id_kategori'] == $data['id_kategori']) ? 'selected' : '';
                echo "<option value='".$k['id_kategori']."' $sel>".$k['nama_kategori']."</option>";
            }
            ?>
        </select>
        <label>Nama Alat</label><input type="text" name="nama_alat" value="<?= $data['nama_alat'] ?>" required>
        <label>Merk</label><input type="text" name="merk" value="<?= $data['merk'] ?>" required>
        <label>Stok</label><input type="number" name="stok" value="<?= $data['stok'] ?>" required>
        <br><br>
        <button type="submit" name="submit" class="btn">Simpan</button>
        <a href="<?= $_SESSION['role'] == 'petugas' ? 'alat_data_petugas.php' : 'alat_data.php' ?>" style="margin-left:10px; text-decoration:none; color:red;">Batal</a>
    </form>
</div>
</body>
</html>
