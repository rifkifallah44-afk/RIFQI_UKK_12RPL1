<?php
session_start();
include 'db/koneksi.php';

// 1. PROTEKSI AKSES
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'petugas') {
    header("location:login.php");
    exit;
}

// 2. MESIN PROSES PENGEMBALIAN (Update Status jadi 'kembali')
if (isset($_GET['aksi']) && $_GET['aksi'] == 'proses_kembali') {
    $id = $_GET['id'];
    $tgl_kembali = date('Y-m-d'); // Tanggal hari ini

    // Update status dan simpan tanggal kembalinya
    $update = mysqli_query($conn, "UPDATE peminjaman SET 
                                   status='kembali', 
                                   tanggal_kembali='$tgl_kembali' 
                                   WHERE id_peminjaman='$id'");
    
    if ($update) {
        header("location:pengembalian_petugas.php?pesan=berhasil");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pantau Pengembalian | Petugas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #f4f7f6; min-height: 100vh; }
        
        /* Sidebar Hijau Petugas */
        .sidebar { width: 260px; background: #004d40; color: white; position: fixed; height: 100%; padding-top: 20px; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; color: #4db6ac; }
        .sidebar a { display: block; padding: 15px 25px; color: #b2dfdb; text-decoration: none; font-size: 14px; }
        .sidebar a:hover, .sidebar a.active { background: #00695c; border-left: 5px solid #4db6ac; color: white; }

        .main { margin-left: 260px; width: calc(100% - 260px); padding: 40px; }
        .box { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 15px; background: #e8f5e9; color: #1b5e20; border-bottom: 2px solid #c8e6c9; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; font-size: 14px; }

        /* Tombol Kembalikan */
        .btn-kembali { background: #1b5e20; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; font-size: 12px; font-weight: bold; }
        .btn-kembali:hover { background: #2e7d32; }
        
        .status-badge { background: #fff3e0; color: #e65100; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .alert { padding: 10px; background: #e8f5e9; color: #2e7d32; border-radius: 5px; margin-bottom: 20px; font-size: 14px; border: 1px solid #c8e6c9; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard_petugas.php">Dashboard Petugas</a>
        <a href="alat_data_petugas.php">Data Alat</a>
        <a href="persetujuan_petugas.php">Persetujuan Pinjam</a>
        <a href="pengembalian_petugas.php" class="active">Pantau Kembali</a>
        <a href="logout.php" style="color: #ffab91; margin-top: 50px;">Logout</a>
    </div>

    <div class="main">
        <div class="box">
            <h2>Monitoring Pengembalian Alat</h2>
            <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Daftar alat yang saat ini masih dibawa oleh peminjam.</p>

            <?php if(isset($_GET['pesan'])) echo "<div class='alert'>Barang berhasil dikembalikan ke gudang!</div>"; ?>

            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat & Merk</th>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Ambil hanya data yang statusnya 'pinjam'
                    $query = mysqli_query($conn, "SELECT p.*, u.nama_lengkap, a.nama_alat, a.merk 
                                                FROM peminjaman p 
                                                JOIN users u ON p.id_user=u.id_user 
                                                JOIN alat a ON p.id_alat=a.id_alat 
                                                WHERE p.status='pinjam'
                                                ORDER BY p.tanggal_pinjam ASC");
                    
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='5' align='center' style='padding:40px; color:#aaa;'>Semua alat sudah kembali di gudang.</td></tr>";
                    }

                    while($row = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><b><?php echo $row['nama_lengkap']; ?></b></td>
                        <td><?php echo $row['nama_alat']; ?> <br><small style="color:#888;"><?php echo $row['merk']; ?></small></td>
                        <td><?php echo date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                        <td><span class="status-badge">DIPINJAM</span></td>
                        <td>
                            <a href="pengembalian_petugas.php?aksi=proses_kembali&id=<?php echo $row['id_peminjaman']; ?>" 
                               class="btn-kembali" onclick="return confirm('Apakah barang sudah diterima dalam kondisi baik?')">
                               Konfirmasi Kembali
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>