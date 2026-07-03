<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama_penyewa']) || $_SESSION['role'] != 'pemilik') {
    header("Location: login_pemilik.html");
    exit();
}

$id_kamar = $_GET['id_kamar'];

// Eksekusi penghapusan kamar dari database
mysqli_query($koneksi, "DELETE FROM tb_kamar WHERE id_kamar='$id_kamar'");

// Lempar balik ke dashboard kelola kamar
header("Location: kelola_kamar.php");
?>