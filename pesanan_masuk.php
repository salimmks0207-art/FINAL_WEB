<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama_penyewa']) || $_SESSION['role'] != 'pemilik') {
    header("Location: login_pemilik.html");
    exit();
}

// Ambil SEMUA riwayat pesanan, urutkan dari yang paling baru
$query_riwayat = mysqli_query($koneksi, "
    SELECT p.*, u.nama_penyewa, u.no_telp, k.nama_kamar, k.harga 
    FROM tb_pemesanan p 
    JOIN tb_pengguna u ON p.id_user = u.id_user 
    JOIN tb_kamar k ON p.id_kamar = k.id_kamar 
    ORDER BY p.tanggal_masuk DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Masuk - Bulopa Kos</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Menggunakan CSS yang sama persis dengan Dashboard agar konsisten */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f7f9f6; display: flex; min-height: 100vh; overflow-x: hidden; }

        .sidebar { width: 260px; background: linear-gradient(160deg, #3b5e2b 0%, #2a471e 100%); color: #fff; display: flex; flex-direction: column; position: fixed; top: 20px; bottom: 20px; left: 20px; border-radius: 24px; box-shadow: 0 15px 35px rgba(59, 94, 43, 0.2); overflow: hidden; z-index: 10; }
        .sidebar-brand { padding: 30px 24px; font-family: 'Oswald', sans-serif; font-size: 1.8rem; color: #fff; letter-spacing: 1px; display: flex; align-items: center; gap: 12px; }
        .sidebar-brand i { background: rgba(255,255,255,0.1); padding: 10px; border-radius: 12px; color: #f5b041; }
        .sidebar-menu { list-style: none; padding: 10px 15px; flex: 1; }
        .sidebar-menu li { margin-bottom: 8px; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 14px 20px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.95rem; font-weight: 500; border-radius: 16px; transition: all 0.3s ease; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background-color: rgba(255,255,255,0.1); color: #fff; transform: translateX(5px); }
        .sidebar-menu li a.active i { color: #f5b041; }

        .main-content { margin-left: 300px; flex: 1; padding: 30px 40px 40px 10px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-text h1 { font-size: 1.8rem; color: #2f3640; font-weight: 700; letter-spacing: -0.5px; }

        .data-box { background-color: #fff; padding: 35px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid rgba(0,0,0,0.03); }
        table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
        th { color: #a4b0be; padding: 0 20px 10px 20px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; text-align: left; }
        tr.table-row { background-color: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.03); transition: 0.2s; }
        tr.table-row:hover { transform: scale(1.01); box-shadow: 0 8px 25px rgba(0,0,0,0.06); }
        td { padding: 18px 20px; font-size: 0.9rem; color: #2f3640; font-weight: 500; border-top: 1px solid #f1f2f6; border-bottom: 1px solid #f1f2f6; vertical-align: middle; }
        td:first-child { border-left: 1px solid #f1f2f6; border-radius: 16px 0 0 16px; }
        td:last-child { border-right: 1px solid #f1f2f6; border-radius: 0 16px 16px 0; }
        
        .badge { padding: 6px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
        .badge-success { background-color: #e8f5e9; color: #2e7d32; }
        .badge-warning { background-color: #fff3e0; color: #e65100; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-cube"></i> Bulopa</div>
        <ul class="sidebar-menu">
            <li><a href="dashboard_pemilik.php"><i class="fas fa-home"></i> Overview</a></li>
            <li><a href="kelola_kamar.php"><i class="fas fa-bed"></i> Kelola Kamar</a></li>
            <li><a href="pesanan_masuk.php" class="active"><i class="fas fa-receipt"></i> Pesanan Masuk</a></li>
            <li><a href="data_penyewa.php"><i class="fas fa-user-friends"></i> Data Penyewa</a></li>
        </ul>
        <ul class="sidebar-menu" style="margin-top: auto; margin-bottom: 20px;">
            <li><a href="tampildepan.php" style="color: #ffb8b8;"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="header-text">
                <h1>Riwayat Pesanan Masuk</h1>
            </div>
        </div>

        <div class="data-box">
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Tgl Masuk</th>
                            <th>Penyewa</th>
                            <th>Kamar</th>
                            <th>Harga</th>
                            <th>Metode Bayar</th>
                            <th>Status Pesanan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($query_riwayat) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($query_riwayat)): ?>
                            <tr class="table-row">
                                <td><?= date('d M Y', strtotime($row['tanggal_masuk'])) ?></td>
                                <td>
                                    <div style="font-weight: 700; color: #2f3640;"><?= $row['nama_penyewa'] ?></div>
                                    <div style="font-size: 0.75rem; color: #7f8fa6;"><?= $row['no_telp'] ?></div>
                                </td>
                                <td><strong style="color: #3b5e2b;"><?= $row['nama_kamar'] ?></strong></td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                <td><span style="text-transform: capitalize;"><?= $row['metode_bayar'] ?></span></td>
                                <td>
                                    <?php if($row['status_pesanan'] == 'dikonfirmasi'): ?>
                                        <span class="badge badge-success"><i class="fas fa-check-circle"></i> Disetujui</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning"><i class="fas fa-clock"></i> Menunggu</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: #7f8fa6; font-style: italic;">
                                    Belum ada riwayat pesanan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>