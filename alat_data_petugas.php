<?php
ob_start();
session_start();
include 'db/koneksi.php';

// Proteksi Ketat: Cek apakah yang login beneran Petugas
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'petugas') {
    header("location:login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Alat | Petugas Panel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #f0f4f3; min-height: 100vh; }

        /* Sidebar Khusus Petugas (Hijau) */
        .sidebar { width: 260px; background: #004d40; color: white; position: fixed; height: 100%; padding-top: 20px; }
        .sidebar h2 { text-align: center; margin-bottom: 30px; color: #4db6ac; }
        .sidebar a { display: block; padding: 15px 25px; color: #b2dfdb; text-decoration: none; font-size: 14px; }
        .sidebar a:hover, .sidebar a.active { background: #00695c; border-left: 5px solid #4db6ac; color: white; }

        /* Konten */
        .main { margin-left: 260px; width: calc(100% - 260px); padding: 40px; }
        .header-box { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        
        /* Tabel */
        .box { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; background: #f1f8f7; color: #004d40; border-bottom: 2px solid #e0eeed; }
        td { padding: 12px; border-bottom: 1px solid #f0f0f0; }

        .stok-badge { padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 12px; }
        .tersedia { background: #e8f5e9; color: #2e7d32; }
        .kosong { background: #ffebee; color: #c62828; }

        .btn-tambah { background: #004d40; color: white; padding: 10px 15px; border-radius: 6px; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard_petugas.php">Dashboard Petugas</a>
        <a href="alat_data_petugas.php" class="active">Data Alat</a>
        <a href="persetujuan_petugas.php">Persetujuan Pinjam</a>
        <a href="pengembalian_data.php">Pantau Kembali</a>
        
        <div style="margin-top: 30px; padding: 10px 20px;">
            <p style="font-size: 10px; color: #80cbc4; margin-bottom: 5px;">LIHAT TAMPILAN</p>
            <a href="dashboard_siswa.php" style="background: rgba(255,255,255,0.1); text-align: center; border-radius: 5px;">Halaman Siswa</a>
        </div>

        <a href="logout.php" style="color: #ffab91; margin-top: 30px;">Logout</a>
    </div>

    <div class="main">
        <div class="header-box">
            <h1>Manajemen Alat (Petugas)</h1>
            <a href="alat_tambah.php" class="btn-tambah">+ Tambah Alat</a>
        </div>

        <div class="box">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Alat</th>
                        <th>Merk</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM alat ORDER BY id_alat DESC");
                    while($row = mysqli_fetch_array($query)) {
                        $stok_cls = ($row['stok'] > 0) ? 'tersedia' : 'kosong';
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><b><?php echo $row['nama_alat']; ?></b></td>
                        <td><?php echo $row['merk']; ?></td>
                        <td><span class="stok-badge <?php echo $stok_cls; ?>"><?php echo $row['stok']; ?></span></td>
                        <td>
                            <a href="alat_edit.php?id=<?php echo $row['id_alat']; ?>" style="color: #004d40; text-decoration: none;">Edit</a> |
                            <a href="alat_hapus.php?id=<?php echo $row['id_alat']; ?>" style="color: red; text-decoration: none;" onclick="return confirm('Hapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>