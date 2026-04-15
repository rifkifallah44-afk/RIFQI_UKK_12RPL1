<?php
ob_start();
session_start();
include 'db/koneksi.php';

// Proteksi: Hanya Admin dan Petugas yang bisa mengelola kategori
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// Fitur Hapus Kategori
if (isset($_GET['hapus']) && $_SESSION['role'] == 'admin') {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori='$id'");
    header("location:kategori_data.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kategori Alat | E-BORROW</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #f4f7f9; min-height: 100vh; }

        /* Sidebar Biru Tua */
        .sidebar { width: 260px; background: #1a237e; color: white; position: fixed; height: 100%; padding-top: 20px; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; font-size: 20px; }
        .sidebar a { display: block; padding: 15px 25px; color: #cfd8dc; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .sidebar a:hover { background: #283593; color: white; }
        .sidebar a.active { background: #283593; border-left: 5px solid white; color: white; }

        /* Konten */
        .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 40px; }
        .header-box { background: white; padding: 20px 30px; border-radius: 12px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        
        .table-container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #f8fafc; color: #1a237e; border-bottom: 2px solid #edf2f7; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: #475569; font-size: 14px; }
        
        .btn { padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-block; }
        .btn-add { background: #1a237e; color: white; margin-bottom: 20px; }
        .btn-edit { background: #e8eaf6; color: #1a237e; margin-right: 5px; }
        .btn-delete { background: #ffebee; color: #c62828; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="user_data.php">Data User</a>
        <a href="alat_data.php">Data Alat</a>
        <a href="kategori_data.php" class="active">Kategori Alat</a>
        <a href="peminjaman_data.php">Peminjaman</a>
        <a href="pengembalian_data.php">Pengembalian</a>
        <a href="logout.php" style="color: #ff8a80; margin-top: 50px;">Logout</a>
    </div>

    <div class="main-content">
        <div class="header-box">
            <h3 style="color: #1a237e;">Kategori Alat</h3>
            <div style="font-size: 14px;">User: <b><?= $_SESSION['nama_lengkap']; ?></b></div>
        </div>

        <div class="table-container">
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="kategori_tambah.php" class="btn btn-add">+ Tambah Kategori</a>
            <?php endif; ?>
            
            <table>
                <thead>
                    <tr>
                        <th width="80">No</th>
                        <th>Nama Kategori</th>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <th width="200">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id_kategori DESC");
                    while ($row = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><b><?= $row['nama_kategori']; ?></b></td>
                        
                        <?php if($_SESSION['role'] == 'admin'): ?>
                        <td>
                            <a href="kategori_edit.php?id=<?= $row['id_kategori']; ?>" class="btn btn-edit">Edit</a>
                            <a href="kategori_data.php?hapus=<?= $row['id_kategori']; ?>" 
                               class="btn btn-delete" 
                               onclick="return confirm('Menghapus kategori akan berdampak pada data alat terkait. Lanjutkan?')">Hapus</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>