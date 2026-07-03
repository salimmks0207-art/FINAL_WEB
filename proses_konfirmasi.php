<?php
session_start();
include 'koneksi.php';

// Cek keamanan
if (!isset($_SESSION['nama_penyewa']) || $_SESSION['role'] != 'pemilik') {
    header("Location: login_pemilik.html");
    exit();
}

$aksi = $_GET['aksi'];
$id_pesan = $_GET['id_pesan'];
$id_kamar = isset($_GET['id_kamar']) ? $_GET['id_kamar'] : '';

if ($aksi == 'terima') {
    // 1. Ubah status pesanan 
    mysqli_query($koneksi, "UPDATE tb_pemesanan SET status_pesanan='dikonfirmasi', status_pembayaran='lunas' WHERE id_pesanan='$id_pesan'");
    
    // 2. Ubah status kamar jadi terisi
    mysqli_query($koneksi, "UPDATE tb_kamar SET status_kamar='terisi' WHERE id_kamar='$id_kamar'");

} else if ($aksi == 'tolak') {
    // Hapus pesanan jika ditolak
    mysqli_query($koneksi, "DELETE FROM tb_pemesanan WHERE id_pesanan='$id_pesan'");
}

// Kembali ke dashboard setelah selesai
header("Location: dashboard_pemilik.php");
?>