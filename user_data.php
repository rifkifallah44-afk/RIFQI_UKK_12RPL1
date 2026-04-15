<?php
ob_start();
session_start();
include 'db/koneksi.php';

// Proteksi Halaman: Hanya Admin yang boleh masuk
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("location:login.php");
    exit;
}

// Logika Hapus User
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id_user='$id'");
    header("location:user_data.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen User | E-Inventory</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #f4f7f9; }

        /* Sidebar Biru Tua */
        .sidebar { width: 260px; background: #1a237e; color: white; position: fixed; height: 100%; padding-top: 20px; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; font-size: 20px; }
        .sidebar a { display: block; padding: 15px 25px; color: #cfd8dc; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .sidebar a:hover { background: #283593; color: white; }
        .sidebar a.active { background: #283593; border-left: 5px solid white; color: white; }

        /* Konten */
        .main-content { margin-left: 260px; width: 100%; padding: 40px; }
        .header-box { background: white; padding: 20px 30px; border-radius: 12px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        
        /* Tabel CSS */
        .table-container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #f8fafc; color: #1a237e; border-bottom: 2px solid #edf2f7; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: #475569; font-size: 14px; }
        
        /* Tombol */
        .btn { padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-block; }
        .btn-add { background: #1a237e; color: white; margin-bottom: 20px; }
        .btn-edit { background: #e8eaf6; color: #1a237e; margin-right: 5px; }
        .btn-delete { background: #ffebee; color: #c62828; }
        
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .badge-admin { background: #e1f5fe; color: #0288d1; }
        .badge-petugas { background: #ede7f6; color: #5e35b1; }
        .badge-peminjam { background: #f1f8e9; color: #558b2f; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="user_data.php" class="active">Data User</a>
        <a href="alat_data.php">Data Alat</a>
        <a href="kategori_data.php">Kategori Alat</a>
        <a href="peminjaman_data.php">Peminjaman</a>
        <a href="pengembalian_data.php">Pengembalian</a>
        <a href="logout.php" style="color: #ff8a80; margin-top: 50px;">Logout</a>
    </div>

    <div class="main-content">
        <div class="header-box">
            <h3 style="color: #1a237e;">Manajemen Data Pengguna</h3>
            <div style="font-size: 14px;">Login sebagai: <b><?= $_SESSION['nama_lengkap']; ?></b></div>
        </div>

        <div class="table-container">
            <a href="user_tambah.php" class="btn btn-add">+ Tambah User Baru</a>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>No. Telp</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM users ORDER BY id_user DESC");
                    while ($row = mysqli_fetch_array($query)) {
                        // Tentukan warna badge berdasarkan role
                        $role_class = "badge-" . $row['role'];
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><b><?= $row['username']; ?></b></td>
                        <td><?= $row['nama_lengkap']; ?></td>
                        <td><?= $row['no_telepon']; ?></td>
                        <td>
                            <span class="badge <?= $role_class; ?>">
                                <?= strtoupper($row['role']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="user_edit.php?id=<?= $row['id_user']; ?>" class="btn btn-edit">Edit</a>
                            <a href="user_data.php?hapus=<?= $row['id_user']; ?>" 
                               class="btn btn-delete" 
                               onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>