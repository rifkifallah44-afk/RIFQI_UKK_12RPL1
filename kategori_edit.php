<?php
session_start();
include 'db/koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') { header("location:login.php"); exit; }

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori='$id'");
$data = mysqli_fetch_array($query);

if(isset($_POST['submit'])){
    $nama = $_POST['nama_kategori'];
    mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori='$id'");
    header("location:kategori_data.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Kategori</title>
<style> body { font-family: sans-serif; background: #f4f7f9; } .container { width: 50%; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; } input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; } .btn { background: #1a237e; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px; } </style>
</head>
<body>
<div class="container">
    <h2>Edit Kategori</h2>
    <form method="POST">
        <label>Nama Kategori</label><input type="text" name="nama_kategori" value="<?= $data['nama_kategori'] ?>" required>
        <br><br>
        <button type="submit" name="submit" class="btn">Simpan</button>
        <a href="kategori_data.php" style="margin-left:10px; text-decoration:none; color:red;">Batal</a>
    </form>
</div>
</body>
</html>
