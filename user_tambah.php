<?php
session_start();
include 'db/koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("location:login.php"); exit;
}
if(isset($_POST['submit'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $nama = $_POST['nama_lengkap'];
    $telp = $_POST['no_telepon'];
    $alamat = $_POST['alamat'];
    $role = $_POST['role'];

    mysqli_query($conn, "INSERT INTO users VALUES(NULL, '$user', '$pass', '$nama', '$telp', '$alamat', '$role')");
    header("location:user_data.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah User</title>
<style> body { font-family: sans-serif; background: #f4f7f9; } .container { width: 50%; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; } input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; } .btn { background: #1a237e; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px; } </style>
</head>
<body>
<div class="container">
    <h2>Tambah User Baru</h2>
    <form method="POST">
        <label>Username</label><input type="text" name="username" required>
        <label>Password</label><input type="password" name="password" required>
        <label>Nama Lengkap</label><input type="text" name="nama_lengkap" required>
        <label>No Telepon</label><input type="text" name="no_telepon" required>
        <label>Alamat</label><input type="text" name="alamat" required>
        <label>Role</label>
        <select name="role">
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
            <option value="peminjam">Peminjam</option>
        </select>
        <br><br>
        <button type="submit" name="submit" class="btn">Simpan</button>
        <a href="user_data.php" style="margin-left:10px; text-decoration:none; color:red;">Batal</a>
    </form>
</div>
</body>
</html>
