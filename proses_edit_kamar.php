<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama_penyewa']) || $_SESSION['role'] != 'pemilik') {
    header("Location: login_pemilik.html");
    exit();
}

// Tangkap kiriman form edit
$id_kamar = $_POST['id_kamar'];
$nama_kamar = $_POST['nama_kamar'];
$tipe_kamar = $_POST['tipe_kamar'];
$fasilitas = $_POST['fasilitas'];
$harga = $_POST['harga'];

// Update data terbaru ke tabel database
mysqli_query($koneksi, "UPDATE tb_kamar SET 
    nama_kamar='$nama_kamar', 
    tipe_kamar='$tipe_kamar', 
    fasilitas='$fasilitas', 
    harga='$harga' 
    WHERE id_kamar='$id_kamar'");

// Kembali ke dashboard kelola kamar setelah terupdate
header("Location: kelola_kamar.php");
?>