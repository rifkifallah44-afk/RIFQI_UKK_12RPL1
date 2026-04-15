<?php
ob_start();
session_start();
// Memanggil koneksi dari folder db
include 'db/koneksi.php';

// Proteksi: Harus login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// Fitur Hapus Riwayat Pengembalian (Hanya Admin)
if (isset($_GET['hapus'])) {
    if ($_SESSION['role'] == 'admin') {
        $id = mysqli_real_escape_string($conn, $_GET['hapus']);
        // Kita hanya menghapus riwayat, tidak mengubah stok karena barang dianggap sudah kembali
        mysqli_query($conn, "DELETE FROM peminjaman WHERE id_peminjaman='$id'");
        header("location:pengembalian_data.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengembalian | E-BORROW</title>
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
        th { text-align: left; padding: 15px; background: #f8fafc; color: #1a237e; border-bottom: 2px solid #edf2f7; font-size: 13px; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: #475569; font-size: 13px; }
        
        /* Status Badges */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .status-kembali { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }

        .btn { padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; display: inline-block; }
        .btn-delete { background: #ffebee; color: #c62828; }
        .info-text { font-size: 12px; color: #64748b; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="user_data.php">Data User</a>
        <a href="alat_data.php">Data Alat</a>
        <a href="kategori_data.php">Kategori Alat</a>
        <a href="peminjaman_data.php">Peminjaman</a>
        <a href="pengembalian_data.php" class="active">Pengembalian</a>
        <a href="logout.php" style="color: #ff8a80; margin-top: 50px;">Logout</a>
    </div>

    <div class="main-content">
        <div class="header-box">
            <h3 style="color: #1a237e;">Riwayat Pengembalian Alat</h3>
            <div style="font-size: 14px;">User: <b><?php echo $_SESSION['nama_lengkap']; ?></b></div>
        </div>

        <div class="table-container">
            <p class="info-text">Menampilkan semua transaksi dengan status <b>KEMBALI</b>.</p>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Nama Alat</th>
                        <th>Tgl Pinjam</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <?php if($_SESSION['role'] == 'admin') { ?>
                            <th>Aksi</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Query JOIN hanya untuk status 'kembali'
                    $sql = "SELECT p.*, u.nama_lengkap, a.nama_alat 
                            FROM peminjaman p
                            JOIN users u ON p.id_user = u.id_user
                            JOIN alat a ON p.id_alat = a.id_alat
                            WHERE p.status = 'kembali'
                            ORDER BY p.id_peminjaman DESC";
                    
                    $query = mysqli_query($conn, $sql);
                    
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data pengembalian.</td></tr>";
                    }

                    while ($row = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><b><?php echo $row['nama_lengkap']; ?></b></td>
                        <td><?php echo $row['nama_alat']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                        <td><?php echo $row['jumlah_pinjam']; ?> Unit</td>
                        <td>
                            <span class="badge status-kembali">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <?php if($_SESSION['role'] == 'admin') { ?>
                        <td>
                            <a href="pengembalian_data.php?hapus=<?php echo $row['id_peminjaman']; ?>" 
                               class="btn btn-delete" 
                               onclick="return confirm('Hapus permanen riwayat ini?')">Hapus</a>
                        </td>
                        <?php } ?>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>