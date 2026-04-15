<?php
ob_start();
session_start();
include 'db/koneksi.php';

// Proteksi: Hanya Petugas
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'petugas') {
    header("location:login.php");
    exit;
}

// Statistik Cepat untuk Petugas
$pinjam_aktif = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='pinjam'"));
$perlu_setuju = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='proses'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Kerja Petugas | E-BORROW</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #f4f7f6; min-height: 100vh; }

        /* Sidebar Hijau (Identitas Petugas) */
        .sidebar { width: 260px; background: #004d40; color: white; position: fixed; height: 100%; padding-top: 20px; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; font-size: 20px; color: #4db6ac; }
        .sidebar a { display: block; padding: 15px 25px; color: #b2dfdb; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #00695c; color: white; border-left: 5px solid #4db6ac; }

        /* Konten */
        .main { margin-left: 260px; width: calc(100% - 260px); padding: 40px; }
        .welcome { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 30px; border-left: 5px solid #004d40; }
        
        /* Tombol Aksi Cepat */
        .action-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .action-card { background: white; padding: 20px; border-radius: 12px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .action-card h3 { font-size: 13px; color: #64748b; margin-bottom: 10px; }
        .action-card .count { font-size: 28px; font-weight: bold; color: #004d40; }
        .btn-link { display: inline-block; margin-top: 10px; padding: 8px 15px; background: #004d40; color: white; text-decoration: none; border-radius: 5px; font-size: 12px; }

        /* Tabel Pantau */
        .table-box { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .table-box h4 { margin-bottom: 20px; color: #004d40; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; color: #64748b; font-size: 13px; border-bottom: 2px solid #f1f5f9; }
        td { padding: 12px; border-bottom: 1px solid #f8fafc; font-size: 14px; }
        .status { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; background: #fff3e0; color: #ef6c00; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard_petugas.php" class="active">Beranda Petugas</a>
        <a href="alat_data_petugas.php">Data Alat</a>
        <a href="persetujuan_petugas.php">Persetujuan Pinjam</a>
        <a href="pengembalian_petugas.php">Pantau Kembali</a>
        <a href="laporan.php">Cetak Laporan</a>
        <a href="logout.php" style="color: #ffab91; margin-top: 50px;">Logout</a>
    </div>

    <div class="main">
        <div class="welcome">
            <h2>Halo, <?php echo $_SESSION['nama_lengkap']; ?></h2>
            <p>Kelola persetujuan dan pantau pengembalian alat sekolah hari ini.</p>
        </div>

        <div class="action-grid">
            <div class="action-card">
                <h3>Perlu Disetujui</h3>
                <div class="count"><?php echo $perlu_setuju; ?></div>
                <a href="peminjaman_data.php" class="btn-link">Cek Permintaan</a>
            </div>
            <div class="action-card">
                <h3>Belum Kembali</h3>
                <div class="count"><?php echo $pinjam_aktif; ?></div>
                <a href="pengembalian_data.php" class="btn-link">Pantau Barang</a>
            </div>
            <div class="action-card">
                <h3>Laporan</h3>
                <div class="count">📄</div>
                <a href="laporan.php" class="btn-link">Siapkan Laporan</a>
            </div>
        </div>

        <div class="table-box">
            <h4>Monitoring Peminjaman Aktif</h4>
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
                    $res = mysqli_query($conn, "SELECT p.*, u.nama_lengkap, a.nama_alat 
                                              FROM peminjaman p 
                                              JOIN users u ON p.id_user=u.id_user 
                                              JOIN alat a ON p.id_alat=a.id_alat 
                                              WHERE p.status='pinjam' 
                                              ORDER BY p.id_peminjaman DESC LIMIT 5");
                    while($row = mysqli_fetch_array($res)) {
                    ?>
                    <tr>
                        <td><b><?php echo $row['nama_lengkap']; ?></b></td>
                        <td><?php echo $row['nama_alat']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                        <td><span class="status">DIPINJAM</span></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>