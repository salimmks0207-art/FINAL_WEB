<?php
session_start();
include 'koneksi.php';

// Cek keamanan
if (!isset($_SESSION['nama_penyewa']) || $_SESSION['role'] != 'pemilik') {
    header("Location: login_pemilik.html");
    exit();
}

$id_pesan = $_GET['id_pesan'];
$id_kamar = $_GET['id_kamar'];

// 1. Kosongkan kamar (Ubah statusnya kembali menjadi 'tersedia')
mysqli_query($koneksi, "UPDATE tb_kamar SET status_kamar='tersedia' WHERE id_kamar='$id_kamar'");

// 2. Hapus riwayat sewa aktif tersebut dari daftar
mysqli_query($koneksi, "DELETE FROM tb_pemesanan WHERE id_pesanan='$id_pesan'");

// Setelah selesai, langsung kembalikan ke halaman Data Penyewa
header("Location: data_penyewa.php");
?>