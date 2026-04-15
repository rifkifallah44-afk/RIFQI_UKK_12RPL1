<?php
session_start();
include 'db/koneksi.php';

// Proteksi Akses
if (!isset($_SESSION['username'])) { header("location:login.php"); exit; }
$role = $_SESSION['role'];

// Tangkap tanggal dari form jika ada
$tgl_mulai   = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman | E-BORROW</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #f4f7f6; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: <?php echo ($role == 'admin') ? '#1a237e' : '#004d40'; ?>; color: white; position: fixed; height: 100%; padding-top: 20px; }
        .sidebar a { display: block; padding: 15px 25px; color: #cfd8dc; text-decoration: none; font-size: 14px; }
        .sidebar a.active { background: rgba(255,255,255,0.1); border-left: 5px solid white; }

        .main { margin-left: 260px; width: calc(100% - 260px); padding: 40px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        
        /* Form Inline */
        .filter-form { display: flex; gap: 15px; align-items: flex-end; }
        .form-group { flex: 1; }
        label { display: block; font-size: 12px; font-weight: bold; margin-bottom: 5px; color: #64748b; }
        input[type="date"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; }
        
        .btn { padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; font-weight: bold; font-size: 14px; text-decoration: none; }
        .btn-filter { background: #1a237e; color: white; }
        .btn-print { background: #c62828; color: white; }

        /* Tabel Laporan */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 12px; background: #f8fafc; border-bottom: 2px solid #edf2f7; font-size: 13px; }
        td { padding: 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }

        /* CSS khusus saat Print */
        @media print {
            .sidebar, .filter-form, .btn-print, .no-print { display: none !important; }
            .main { margin-left: 0; width: 100%; padding: 0; }
            .card { box-shadow: none; border: none; }
            body { background: white; }
        }
    </style>
</head>
<body>

    <div class="sidebar no-print">
        <h2 style="text-align:center; margin-bottom:20px;">E-BORROW</h2>
        <a href="<?php echo ($role == 'admin') ? 'dashboard.php' : 'dashboard_petugas.php'; ?>">Dashboard</a>
        <a href="alat_data_petugas.php">Data Alat</a>
        <a href="laporan.php" class="active">Cetak Laporan</a>
        <a href="logout.php" style="color: #ffab91; margin-top: 50px;">Logout</a>
    </div>

    <div class="main">
        <div class="card no-print">
            <h3>Filter Laporan</h3>
            <form action="" method="GET" class="filter-form">
                <div class="form-group">
                    <label>Dari Tanggal</label>
                    <input type="date" name="tgl_mulai" value="<?php echo $tgl_mulai; ?>" required>
                </div>
                <div class="form-group">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="tgl_selesai" value="<?php echo $tgl_selesai; ?>" required>
                </div>
                <button type="submit" class="btn btn-filter">Tampilkan</button>
                <?php if ($tgl_mulai && $tgl_selesai): ?>
                    <button type="button" onclick="window.print()" class="btn btn-print">Print / PDF</button>
                <?php endif; ?>
            </form>
        </div>

        <?php if ($tgl_mulai && $tgl_selesai): ?>
        <div class="card">
            <center>
                <h2>LAPORAN PEMINJAMAN ALAT</h2>
                <p>Periode: <?php echo date('d/m/Y', strtotime($tgl_mulai)); ?> s/d <?php echo date('d/m/Y', strtotime($tgl_selesai)); ?></p>
            </center>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Nama Alat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = mysqli_query($conn, "SELECT p.*, u.nama_lengkap, a.nama_alat 
                                               FROM peminjaman p 
                                               JOIN users u ON p.id_user = u.id_user 
                                               JOIN alat a ON p.id_alat = a.id_alat 
                                               WHERE p.tanggal_pinjam BETWEEN '$tgl_mulai' AND '$tgl_selesai'
                                               ORDER BY p.tanggal_pinjam ASC");
                    
                    if(mysqli_num_rows($sql) == 0) echo "<tr><td colspan='5' align='center'>Data tidak ditemukan.</td></tr>";

                    while($d = mysqli_fetch_array($sql)){
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($d['tanggal_pinjam'])); ?></td>
                        <td><?php echo $d['nama_lengkap']; ?></td>
                        <td><?php echo $d['nama_alat']; ?></td>
                        <td><b><?php echo strtoupper($d['status']); ?></b></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            
            <div style="margin-top: 30px; text-align: right;" class="only-print">
                <p>Cimahi, <?php echo date('d F Y'); ?></p>
                <br><br><br>
                <p><b>( Petugas Inventaris )</b></p>
            </div>
        </div>
        <?php else: ?>
            <div class="card"><p style="text-align:center; color:#999;">Pilih rentang tanggal untuk melihat laporan.</p></div>
        <?php endif; ?>
    </div>

</body>
</html>