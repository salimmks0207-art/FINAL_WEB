<?php 
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$role_asal = isset($_POST['role_login']) ? $_POST['role_login'] : 'penyewa';

// Cari user di database
$query = mysqli_query($koneksi, "SELECT * FROM tb_pengguna WHERE nama_penyewa='$username' AND role='$role_asal'");
$cek = mysqli_num_rows($query);

if($cek > 0){
    $data = mysqli_fetch_assoc($query);

    // Cek password
    if($data['password'] == $password){
        $_SESSION['nama_penyewa'] = $username;
        $_SESSION['role'] = $data['role'];

        if($data['role'] == "pemilik"){
            header("location: dashboard_pemilik.php");
        } else {
            $telp_db = $data['no_telp'];
            $asal_db = $data['asal_daerah'];
            header("location: tampildepan.php?login=true&namapenyewa=$username&telppenyewa=$telp_db&asalpenyewa=$asal_db");
        }
    } else {
        // Jika password SALAH
        header("location: login_" . $role_asal . ".html?pesan=gagal");
    }
} else {
    // Jika Username TIDAK DITEMUKAN
    header("location: login_" . $role_asal . ".html?pesan=gagal");
}
?>