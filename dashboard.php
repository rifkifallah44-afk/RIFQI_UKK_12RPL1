<?php 
session_start();
include 'db/koneksi.php';

// Proteksi Halaman: Jika belum login, lempar ke login.php
if(!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// Ambil Data Statistik dari Database
$res_alat    = mysqli_query($conn, "SELECT COUNT(*) AS total FROM alat");
$data_alat   = mysqli_fetch_assoc($res_alat);

$res_pinjam  = mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE status='pinjam'");
$data_pinjam = mysqli_fetch_assoc($res_pinjam);

$res_kembali = mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE status='kembali'");
$data_kembali = mysqli_fetch_assoc($res_kembali);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistem Peminjaman</title>
    <style>
        /* CSS UTAMA */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; background-color: #f4f7f9; min-height: 100vh; }

        /* SIDEBAR BIRU TUA */
        .sidebar { width: 260px; background: #1a237e; color: white; position: fixed; height: 100%; padding-top: 20px; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; font-size: 20px; letter-spacing: 1px; }
        .sidebar a { display: block; padding: 15px 25px; color: #cfd8dc; text-decoration: none; transition: 0.3s; font-size: 14px; }
        .sidebar a:hover { background: #283593; color: white; padding-left: 35px; }
        .sidebar a.active { background: #283593; color: white; border-left: 5px solid #ffffff; }

        /* KONTEN UTAMA */
        .main-content { margin-left: 260px; width: 100%; padding: 40px; }
        
        /* TOP BAR */
        .top-bar { background: white; padding: 20px 30px; border-radius: 12px; margin-bottom: 30px; display: flex; justify-content: space-between; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .user-info { color: #1a237e; font-weight: 600; }

        /* GRID STATISTIK */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-bottom: 5px solid #1a237e; position: relative; }
        .card h4 { color: #94a3b8; font-size: 13px; text-transform: uppercase; margin-bottom: 10px; }
        .card .value { font-size: 32px; font-weight: 700; color: #1e293b; }

        /* TABEL MONITORING */
        .table-container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .table-container h3 { color: #1a237e; margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #f8fafc; color: #1a237e; border-bottom: 2px solid #edf2f7; font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: #475569; font-size: 14px; }
        
        /* STATUS PILL */
        .status { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .status-pinjam { background: #fff7ed; color: #c2410c; }
        .status-kembali { background: #f0fdf4; color: #15803d; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="user_data.php">Data User</a>
        <a href="alat_data.php">Data Alat</a>
        <a href="kategori_data.php">Kategori Alat</a>
        <a href="peminjaman_data.php">Peminjaman</a>
        <a href="pengembalian_data.php">Pengembalian</a>
        <a href="laporan.php">Laporan</a>
        <a href="logout.php" style="color: #ff8a80; margin-top: 50px;">Logout</a>
    </div>

    <div class="main-content">
        
        <div class="top-bar">
            <div class="user-info">Selamat Datang, <?= $_SESSION['nama_lengkap']; ?></div>
            <div style="font-size: 12px; color: #64748b;">Role: <b><?= strtoupper($_SESSION['role']); ?></b></div>
        </div>

        <div class="stats-grid">
            <div class="card">
                <h4>Koleksi Alat</h4>
                <div class="value"><?= $data_alat['total']; ?> <small style="font-size: 14px; color: #94a3b8;">Unit</small></div>
            </div>
            <div class="card" style="border-color: #f59e0b;">
                <h4>Dalam Peminjaman</h4>
                <div class="value"><?= $data_pinjam['total']; ?> <small style="font-size: 14px; color: #94a3b8;">Item</small></div>
            </div>
            <div class="card" style="border-color: #10b981;">
                <h4>Transaksi Selesai</h4>
                <div class="value"><?= $data_kembali['total']; ?> <small style="font-size: 14px; color: #94a3b8;">Data</small></div>
            </div>
        </div>

        <div class="table-container">
            <h3>Monitoring Aktivitas Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = mysqli_query($conn, "SELECT p.*, u.nama_lengkap, a.nama_alat 
                                             FROM peminjaman p 
                                             JOIN users u ON p.id_user = u.id_user 
                                             JOIN alat a ON p.id_alat = a.id_alat 
                                             ORDER BY p.id_peminjaman DESC LIMIT 10");
                    
                    while($row = mysqli_fetch_array($q)): 
                        $status_class = ($row['status'] == 'pinjam') ? 'status-pinjam' : 'status-kembali';
                    ?>
                    <tr>
                        <td style="font-weight: 600; color: #1e293b;"><?= $row['nama_lengkap']; ?></td>
                        <td><?= $row['nama_alat']; ?></td>
                        <td><?= date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                        <td>
                            <span class="status <?= $status_class; ?>">
                                <?= $row['status']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>