<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$telp = $_POST['telepon'];
$asal = $_POST['asal'];

// 1. Cek apakah username sudah pernah dipakai orang lain
$cek_user = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE nama_penyewa='$username'");

if(mysqli_num_rows($cek_user) > 0){
    // Jika username sudah ada, lempar kembali ke form daftar dengan pesan error
    header("location: daftar_penyewa.html?pesan=ada");
} else {
    // 2. Jika aman, simpan data ke database
    $insert = mysqli_query($koneksi, "INSERT INTO tb_pengguna (nama_penyewa, password, no_telp, asal_daerah, role) 
                                      VALUES ('$username', '$password', '$telp', '$asal', 'penyewa')");
    
    if($insert){
        // 3. Pendaftaran berhasil, langsung Auto-Login ke Beranda
        $_SESSION['nama_penyewa'] = $username;
        $_SESSION['role'] = 'penyewa';
        header("location: tampildepan.php?login=true&namapenyewa=$username&telppenyewa=$telp&asalpenyewa=$asal");
    } else {
        header("location: daftar_penyewa.html?pesan=gagal");
    }
}
?>