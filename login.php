<?php
session_start();
include 'db/koneksi.php';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Mencocokkan username dan password langsung (tanpa MD5)
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // Simpan data ke Session
        $_SESSION['id_user']      = $data['id_user'];
        $_SESSION['username']     = $data['username'];
        $_SESSION['nama_lengkap']  = $data['nama_lengkap'];
        $_SESSION['role']          = $data['role'];

        // LOGIKA PENGALIHAN BERDASARKAN ROLE
        if ($data['role'] == 'admin') {
            header("location:dashboard.php");
            exit;
        } else if ($data['role'] == 'petugas') {
            header("location:dashboard_petugas.php");
            exit;
        } else if ($data['role'] == 'peminjam') {
            header("location:dashboard_siswa.php");
            exit;
        }
    } else {
        // Jika username/password tidak ditemukan di database
        echo "<script>alert('Username atau Password Salah!'); window.location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login E-BORROW</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f3; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); width: 320px; }
        .login-card h2 { text-align: center; color: #1a237e; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; color: #555; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-login { width: 100%; padding: 10px; background: #1a237e; border: none; color: white; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        .btn-login:hover { background: #283593; }
    </style>
</head>
<body>

<div class="login-card">
    <h2>LOGIN</h2>
    <form action="" method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required autofocus>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" name="login" class="btn-login">LOGIN</button>
    </form>
</div>

</body>
</html>