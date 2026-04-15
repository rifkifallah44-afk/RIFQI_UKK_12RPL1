<?php
session_start();
include 'db/koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') { header("location:login.php"); exit; }

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user='$id'");
$data = mysqli_fetch_array($query);

if(isset($_POST['submit'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $nama = $_POST['nama_lengkap'];
    $telp = $_POST['no_telepon'];
    $alamat = $_POST['alamat'];
    $role = $_POST['role'];

    if($pass == "") {
        mysqli_query($conn, "UPDATE users SET username='$user', nama_lengkap='$nama', no_telepon='$telp', alamat='$alamat', role='$role' WHERE id_user='$id'");
    } else {
        mysqli_query($conn, "UPDATE users SET username='$user', password='$pass', nama_lengkap='$nama', no_telepon='$telp', alamat='$alamat', role='$role' WHERE id_user='$id'");
    }
    header("location:user_data.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit User</title>
<style> body { font-family: sans-serif; background: #f4f7f9; } .container { width: 50%; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; } input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px;} .btn { background: #1a237e; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px; } </style>
</head>
<body>
<div class="container">
    <h2>Edit User</h2>
    <form method="POST">
        <label>Username</label><input type="text" name="username" value="<?= $data['username'] ?>" required>
        <label>Password (Kosongkan jika tidak diubah)</label><input type="password" name="password">
        <label>Nama Lengkap</label><input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap'] ?>" required>
        <label>No Telepon</label><input type="text" name="no_telepon" value="<?= $data['no_telepon'] ?>" required>
        <label>Alamat</label><input type="text" name="alamat" value="<?= $data['alamat'] ?>" required>
        <label>Role</label>
        <select name="role">
            <option value="admin" <?= $data['role']=='admin'?'selected':'' ?>>Admin</option>
            <option value="petugas" <?= $data['role']=='petugas'?'selected':'' ?>>Petugas</option>
            <option value="peminjam" <?= $data['role']=='peminjam'?'selected':'' ?>>Peminjam</option>
        </select>
        <br><br>
        <button type="submit" name="submit" class="btn">Simpan</button>
        <a href="user_data.php" style="margin-left:10px; text-decoration:none; color:red;">Batal</a>
    </form>
</div>
</body>
</html>
