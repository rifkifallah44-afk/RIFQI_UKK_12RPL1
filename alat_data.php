<?php
ob_start();
session_start();

// Memanggil koneksi dari folder db
include 'db/koneksi.php'; 

// Proteksi: Harus login untuk melihat halaman ini
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// Fitur Hapus: Hanya untuk Admin
if (isset($_GET['hapus']) && $_SESSION['role'] == 'admin') {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM alat WHERE id_alat='$id'");
    header("location:alat_data.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Inventaris Alat | E-BORROW</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #f4f7f9; min-height: 100vh; }

        /* Sidebar Biru Tua Elegan */
        .sidebar { width: 260px; background: #1a237e; color: white; position: fixed; height: 100%; padding-top: 20px; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .sidebar h2 { text-align: center; margin-bottom: 30px; font-size: 20px; letter-spacing: 1px; }
        .sidebar a { display: block; padding: 15px 25px; color: #cfd8dc; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .sidebar a:hover { background: #283593; color: white; padding-left: 30px; }
        .sidebar a.active { background: #283593; border-left: 5px solid white; color: white; }

        /* Konten Utama */
        .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 40px; }
        .header-box { background: white; padding: 20px 30px; border-radius: 12px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        
        /* Tabel Alat */
        .table-container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; padding: 15px; background: #f8fafc; color: #1a237e; border-bottom: 2px solid #edf2f7; font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: #475569; font-size: 14px; }
        tr:hover { background-color: #fcfcfc; }
        
        /* Tombol Aksi */
        .btn { padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-block; transition: 0.2s; }
        .btn-add { background: #1a237e; color: white; margin-bottom: 20px; }
        .btn-add:hover { background: #0d47a1; }
        .btn-edit { background: #e8eaf6; color: #1a237e; margin-right: 5px; }
        .btn-delete { background: #ffebee; color: #c62828; }
        
        .badge { background: #f1f5f9; padding: 4px 10px; border-radius: 6px; font-weight: bold; color: #1a237e; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="user_data.php">Data User</a>
        <a href="alat_data.php" class="active">Data Alat</a>
        <a href="kategori_data.php">Kategori Alat</a>
        <a href="peminjaman_data.php">Peminjaman</a>
        <a href="pengembalian_data.php">Pengembalian</a>
        <a href="logout.php" style="color: #ff8a80; margin-top: 50px;">Logout</a>
    </div>

    <div class="main-content">
        <div class="header-box">
            <h3 style="color: #1a237e;">Daftar Inventaris Alat</h3>
            <div style="font-size: 14px;">User: <b><?= $_SESSION['nama_lengkap']; ?></b> (<?= strtoupper($_SESSION['role']); ?>)</div>
        </div>

        <div class="table-container">
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="alat_tambah.php" class="btn btn-add">+ Tambah Alat Baru</a>
            <?php endif; ?>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kategori</th>
                        <th>Nama Alat</th>
                        <th>Merk</th>
                        <th>Stok</th>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Query JOIN untuk mengambil Nama Kategori dari tabel kategori
                    $sql = "SELECT alat.*, kategori.nama_kategori 
                            FROM alat 
                            LEFT JOIN kategori ON alat.id_kategori = kategori.id_kategori 
                            ORDER BY id_alat DESC";
                    
                    $query = mysqli_query($conn, $sql);
                    
                    // Loop Data
                    while ($row = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><small style="color: #64748b;"><?= $row['nama_kategori'] ?? 'Umum'; ?></small></td>
                        <td><b><?= $row['nama_alat']; ?></b></td>
                        <td><?= $row['merk']; ?></td>
                        <td><span class="badge"><?= $row['stok']; ?> Unit</span></td>
                        
                        <?php if($_SESSION['role'] == 'admin'): ?>
                        <td>
                            <a href="alat_edit.php?id=<?= $row['id_alat']; ?>" class="btn btn-edit">Edit</a>
                            <a href="alat_data.php?hapus=<?= $row['id_alat']; ?>" 
                               class="btn btn-delete" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus alat ini?')">Hapus</a>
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