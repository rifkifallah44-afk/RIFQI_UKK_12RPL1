<?php
session_start();
include 'db/koneksi.php';

// 1. PROTEKSI AKSES
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama_siswa = $_SESSION['nama_lengkap'];

// 2. LOGIKA PROSES PINJAM (Jika Siswa klik tombol Pinjam)
if (isset($_GET['aksi']) && $_GET['aksi'] == 'ajukan_pinjam') {
    $id_alat = $_GET['id_alat'];
    $tgl_pinjam = date('Y-m-d');
    
    // Status awal adalah 'proses' (menunggu persetujuan petugas)
    $input = mysqli_query($conn, "INSERT INTO peminjaman (id_user, id_alat, tanggal_pinjam, jumlah_pinjam, status) 
                                 VALUES ('$id_user', '$id_alat', '$tgl_pinjam', '1', 'proses')");
    
    if ($input) {
        header("location:dashboard_siswa.php?pesan=diajukan");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Siswa Panel | E-BORROW</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f0f9ff; padding: 20px; }
        
        .container { max-width: 1100px; margin: auto; }
        .header { background: #0284c7; color: white; padding: 30px; border-radius: 15px; margin-bottom: 25px; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2); }
        
        .grid { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 25px; }
        h3 { color: #0369a1; margin-bottom: 15px; border-bottom: 2px solid #f0f9ff; padding-bottom: 10px; }

        /* Tabel Style */
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; padding: 12px; background: #f8fafc; color: #64748b; }
        td { padding: 12px; border-bottom: 1px solid #f1f5f9; }

        /* Tombol & Badge */
        .btn-pinjam { background: #0284c7; color: white; text-decoration: none; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: bold; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .bg-proses { background: #fef3c7; color: #92400e; }
        .bg-pinjam { background: #dcfce7; color: #166534; }
        .bg-kembali { background: #f1f5f9; color: #475569; }

        .logout { float: right; color: white; text-decoration: none; font-size: 14px; border: 1px solid white; padding: 5px 15px; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <a href="logout.php" class="logout">Keluar</a>
        <h1>Halo, <?php echo $nama_siswa; ?>!</h1>
        <p>Gunakan alat sekolah dengan bijak dan jangan lupa dikembalikan ya.</p>
    </div>

    <?php if(isset($_GET['pesan'])) echo "<p style='color:green; margin-bottom:15px;'><b>✔ Permintaan pinjam berhasil dikirim ke petugas!</b></p>"; ?>

    <div class="grid">
        <div class="left-col">
            <div class="card">
                <h3>Katalog Alat Tersedia</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Alat</th>
                            <th>Merk</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $alat = mysqli_query($conn, "SELECT * FROM alat WHERE stok > 0");
                        while($a = mysqli_fetch_array($alat)){
                        ?>
                        <tr>
                            <td><b><?php echo $a['nama_alat']; ?></b></td>
                            <td><?php echo $a['merk']; ?></td>
                            <td><?php echo $a['stok']; ?></td>
                            <td>
                                <a href="dashboard_siswa.php?aksi=ajukan_pinjam&id_alat=<?php echo $a['id_alat']; ?>" 
                                   class="btn-pinjam" onclick="return confirm('Ajukan pinjam alat ini?')">Pinjam</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="right-col">
            <div class="card">
                <h3>Pinjaman Saya</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Alat</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $pinjam = mysqli_query($conn, "SELECT p.*, a.nama_alat FROM peminjaman p 
                                                      JOIN alat a ON p.id_alat = a.id_alat 
                                                      WHERE p.id_user = '$id_user' 
                                                      ORDER BY p.id_peminjaman DESC LIMIT 10");
                        
                        if(mysqli_num_rows($pinjam) == 0) echo "<tr><td colspan='2' style='color:#ccc; text-align:center;'>Belum ada data.</td></tr>";

                        while($p = mysqli_fetch_array($pinjam)){
                            $status = $p['status'];
                            $class = ($status == 'proses') ? 'bg-proses' : (($status == 'pinjam') ? 'bg-pinjam' : 'bg-kembali');
                        ?>
                        <tr>
                            <td><?php echo $p['nama_alat']; ?></td>
                            <td><span class="badge <?php echo $class; ?>"><?php echo strtoupper($status); ?></span></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>