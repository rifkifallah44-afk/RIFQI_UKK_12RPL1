<?php
session_start();
include 'db/koneksi.php';

// 1. PROTEKSI AKSES
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'petugas') {
    header("location:login.php");
    exit;
}

// 2. MESIN PROSES (Logika Update Status)
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status_baru = ($_GET['aksi'] == 'setuju') ? 'pinjam' : 'ditolak';

    // Update status di tabel peminjaman
    $update = mysqli_query($conn, "UPDATE peminjaman SET status='$status_baru' WHERE id_peminjaman='$id'");
    
    if ($update) {
        // Refresh halaman agar data yang diproses hilang dari daftar
        header("location:persetujuan_petugas.php?pesan=sukses");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Persetujuan Pinjam | Petugas</title>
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
        th { text-align: left; padding: 15px; background: #f1f8f7; color: #004d40; border-bottom: 2px solid #e0eeed; }
        td { padding: 15px; border-bottom: 1px solid #f0f0f0; font-size: 14px; }

        .btn { padding: 8px 15px; border-radius: 5px; text-decoration: none; font-size: 12px; font-weight: bold; color: white; }
        .btn-setuju { background: #2e7d32; }
        .btn-tolak { background: #c62828; margin-left: 5px; }
        
        .alert { padding: 10px; background: #d4edda; color: #155724; border-radius: 5px; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard_petugas.php">Dashboard Petugas</a>
        <a href="alat_data_petugas.php">Data Alat</a>
        <a href="persetujuan_petugas.php" class="active">Persetujuan Pinjam</a>
        <a href="pengembalian_petugas.php">Pantau Kembali</a>
        <a href="logout.php" style="color: #ffab91; margin-top: 50px;">Logout</a>
    </div>

    <div class="main">
        <div class="box">
            <h2>Konfirmasi Peminjaman</h2>
            <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Klik setuju untuk mengizinkan siswa membawa alat.</p>

            <?php if(isset($_GET['pesan'])) echo "<div class='alert'>Data berhasil diperbarui!</div>"; ?>

            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Nama Alat</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Ambil hanya data yang statusnya 'proses'
                    $q = mysqli_query($conn, "SELECT p.*, u.nama_lengkap, a.nama_alat 
                                            FROM peminjaman p 
                                            JOIN users u ON p.id_user=u.id_user 
                                            JOIN alat a ON p.id_alat=a.id_alat 
                                            WHERE p.status='proses'
                                            ORDER BY p.id_peminjaman DESC");
                    
                    if(mysqli_num_rows($q) == 0) {
                        echo "<tr><td colspan='4' align='center' style='padding:30px; color:#999;'>Tidak ada permintaan pinjaman baru.</td></tr>";
                    }

                    while($row = mysqli_fetch_array($q)){
                    ?>
                    <tr>
                        <td><b><?php echo $row['nama_lengkap']; ?></b></td>
                        <td><?php echo $row['nama_alat']; ?></td>
                        <td><?php echo $row['jumlah_pinjam']; ?> Unit</td>
                        <td>
                            <a href="persetujuan_petugas.php?aksi=setuju&id=<?php echo $row['id_peminjaman']; ?>" 
                               class="btn btn-setuju" onclick="return confirm('Izinkan peminjaman ini?')">Setujui</a>
                            
                            <a href="persetujuan_petugas.php?aksi=tolak&id=<?php echo $row['id_peminjaman']; ?>" 
                               class="btn btn-tolak" onclick="return confirm('Tolak permintaan?')">Tolak</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>