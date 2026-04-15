<?php
$host = "sql100.infinityfree.com";
$user = "if0_41630253";
$pass = "andichan123";
$db   = "if0_41630253_db_peminjaman";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>