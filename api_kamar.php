<?php
include 'koneksi.php';

// Ambil semua data kamar dari database
$query = mysqli_query($koneksi, "SELECT * FROM tb_kamar");
$data_kamar = array();

while($row = mysqli_fetch_assoc($query)){
    $data_kamar[] = $row;
}

// Kirim data dalam format JSON agar bisa dibaca oleh JavaScript
header('Content-Type: application/json');
echo json_encode($data_kamar);
?>