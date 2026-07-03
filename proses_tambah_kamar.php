<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama_penyewa']) || $_SESSION['role'] != 'pemilik') {
    header("Location: login_pemilik.html");
    exit();
}

$nama_kamar = $_POST['nama_kamar'];
$harga = $_POST['harga'];

// Masukkan data ke tabel, status otomatis diset 'tersedia'
mysqli_query($koneksi, "INSERT INTO tb_kamar (nama_kamar, harga, status_kamar) VALUES ('$nama_kamar', '$harga', 'tersedia')");

// Langsung kembali ke halaman kelola kamar
header("Location: kelola_kamar.php");
?>