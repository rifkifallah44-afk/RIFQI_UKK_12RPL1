<?php
session_start();
include 'db/koneksi.php';
// Cek login petugas/admin
if (!isset($_SESSION['username'])) { header("location:login.php"); exit; }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM alat WHERE id_alat='$id'");
}

if ($_SESSION['role'] == 'petugas') {
    header("location:alat_data_petugas.php");
} else {
    header("location:alat_data.php");
}
?>
