<?php
include 'koneksi.php';

// 1. Tangkap data dari JavaScript (Form Data)
$nama = $_POST['nama'];
$telp = $_POST['telp'];
$asal = $_POST['asal'];
$kamar = $_POST['kamar'];
$metode = $_POST['metode']; // 'tunai' atau 'transfer'

// 2. LOGIKA USER: Cari id_user di database
$query_user = mysqli_query($koneksi, "SELECT id_user FROM tb_pengguna WHERE nama_penyewa='$nama'");
if(mysqli_num_rows($query_user) > 0) {
    $data_user = mysqli_fetch_assoc($query_user);
    $id_user = $data_user['id_user'];
} else {
    // Jika belum punya akun, buatkan otomatis
    mysqli_query($koneksi, "INSERT INTO tb_pengguna (nama_penyewa, password, no_telp, asal_daerah, role) 
                            VALUES ('$nama', '12345', '$telp', '$asal', 'penyewa')");
    $id_user = mysqli_insert_id($koneksi); // Ambil ID yang baru saja dibuat
}

// 3. LOGIKA KAMAR: Cari id_kamar berdasarkan nama kamar
$query_kamar = mysqli_query($koneksi, "SELECT id_kamar FROM tb_kamar WHERE nama_kamar='$kamar'");
$id_kamar = 0;
if(mysqli_num_rows($query_kamar) > 0) {
    $data_kamar = mysqli_fetch_assoc($query_kamar);
    $id_kamar = $data_kamar['id_kamar'];
}

// 4. LOGIKA UPLOAD BUKTI TRANSFER
$nama_file_bukti = "";
if($metode == 'transfer' && isset($_FILES['bukti'])) {
    $nama_file_asli = $_FILES['bukti']['name'];
    $tmp_file = $_FILES['bukti']['tmp_name'];
    
    // Buat nama file unik agar tidak bentrok
    $nama_file_bukti = time() . "_" . $nama_file_asli; 
    
    // Pastikan kamu punya folder bernama 'uploads' di dalam folder FINAL_WEB
    move_uploaded_file($tmp_file, "uploads/" . $nama_file_bukti); 
}

// 5. LOGIKA SIMPAN PESANAN
$tanggal_sekarang = date('Y-m-d');
$query_pesan = "INSERT INTO tb_pemesanan 
               (id_user, id_kamar, metode_bayar, bukti_transfer, tanggal_masuk, status_pesanan, status_pembayaran) 
               VALUES 
               ('$id_user', '$id_kamar', '$metode', '$nama_file_bukti', '$tanggal_sekarang', 'menunggu', 'belum lunas')";

if(mysqli_query($koneksi, $query_pesan)) {
    echo "Pesanan Berhasil Disimpan!";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>