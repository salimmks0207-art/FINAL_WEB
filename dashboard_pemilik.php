<?php
session_start();
include 'koneksi.php';

// Cek Keamanan Sesi
if (!isset($_SESSION['nama_penyewa']) || $_SESSION['role'] != 'pemilik') {
    header("Location: login_pemilik.html?pesan=gagal");
    exit();
}

// ==========================================
// 1. LOGIKA STATISTIK OVERVIEW
// ==========================================

// Menghitung Total Kamar
$q_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_kamar");
$total_kamar = mysqli_fetch_assoc($q_total)['total'];

// Menghitung Kamar Terisi
$q_terisi = mysqli_query($koneksi, "SELECT COUNT(*) as terisi FROM tb_kamar WHERE status_kamar='terisi'");
$kamar_terisi = mysqli_fetch_assoc($q_terisi)['terisi'];

// Menghitung Kamar Kosong
$kamar_kosong = $total_kamar - $kamar_terisi;

// Menghitung Pendapatan (Total harga dari kamar yang statusnya terisi)
$q_pendapatan = mysqli_query($koneksi, "SELECT SUM(harga) as total_uang FROM tb_kamar WHERE status_kamar='terisi'");
$data_pendapatan = mysqli_fetch_assoc($q_pendapatan);
$pendapatan = $data_pendapatan['total_uang'] ? $data_pendapatan['total_uang'] : 0;


// ==========================================
// 2. LOGIKA DATA PESANAN BARU (MENUNGGU)
// ==========================================
// Menggabungkan (JOIN) 3 tabel untuk mendapat data lengkap
$query_pesanan = mysqli_query($koneksi, "
    SELECT p.*, u.nama_penyewa, u.no_telp, u.asal_daerah, k.nama_kamar 
    FROM tb_pemesanan p 
    JOIN tb_pengguna u ON p.id_user = u.id_user 
    JOIN tb_kamar k ON p.id_kamar = k.id_kamar 
    WHERE p.status_pesanan = 'menunggu'
    ORDER BY p.tanggal_masuk DESC
");
$jumlah_menunggu = mysqli_num_rows($query_pesanan);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik - Bulopa Kos</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { 
            margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; 
        }
        body { 
            background-color: #f7f9f6; display: flex; min-height: 100vh; overflow-x: hidden; 
        }

        .sidebar { 
            width: 260px; background: linear-gradient(160deg, #3b5e2b 0%, #2a471e 100%); color: #fff; display: flex; flex-direction: column; position: fixed; top: 20px; bottom: 20px; left: 20px; border-radius: 24px; box-shadow: 0 15px 35px rgba(59, 94, 43, 0.2); overflow: hidden; z-index: 10; 
    }
        .sidebar-brand { 
            padding: 30px 24px; font-family: 'Oswald', sans-serif; font-size: 1.8rem; color: #fff; letter-spacing: 1px; display: flex; align-items: center; gap: 12px; 
        }
        .sidebar-brand i { 
            background: rgba(255,255,255,0.1); padding: 10px; border-radius: 12px; color: #f5b041; 
        }
        .sidebar-menu { 
            list-style: none; padding: 10px 15px; flex: 1; 
        }
        .sidebar-menu li { 
            margin-bottom: 8px; 
        }
        .sidebar-menu li a { 
            display: flex; align-items: center; gap: 15px; padding: 14px 20px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.95rem; font-weight: 500; border-radius: 16px; transition: all 0.3s ease; 
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
             background-color: rgba(255,255,255,0.1); color: #fff; transform: translateX(5px); 
    }
        .sidebar-menu li a.active i { 
            color: #f5b041; 
        }

        .main-content { 
            margin-left: 300px; flex: 1; padding: 20px 40px 40px 10px; 
        }
        .header { 
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; padding-top: 15px;
         }
        .header-text p { 
            color: #7f8fa6; font-size: 0.9rem; font-weight: 500; margin-bottom: -5px;
         }
        .header-text h1 {
            font-size: 1.8rem; color: #2f3640; font-weight: 700; letter-spacing: -0.5px;
         }
        .admin-profile { 
            display: flex; align-items: center; gap: 15px; background: #fff; padding: 8px 15px 8px 8px; border-radius: 50px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); font-weight: 600; color: #2f3640; border: 1px solid #eaeaea; 
        }
        .admin-profile img { 
            width: 40px; height: 40px; border-radius: 50%; object-fit: cover; 
        }

        .stats-grid { 
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; margin-bottom: 40px;
         }
        .stat-card { 
            background-color: #fff; padding: 30px 25px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; transition: transform 0.3s;
         }
        .stat-card:hover { 
            transform: translateY(-5px); 
        }
        .stat-info h3 { 
            font-size: 2.2rem; color: #2f3640; margin-bottom: 2px; font-weight: 700; line-height: 1; 
        }
        .stat-info p {
             font-size: 0.85rem; color: #7f8fa6; font-weight: 500; 
            }
        .stat-icon { 
            width: 60px; height: 60px; border-radius: 18px; display: flex; justify-content: center; align-items: center; font-size: 1.8rem;
         }
        
        .icon-blue { 
            background: rgba(52, 152, 219, 0.1); color: #3498db; 
        }
        .icon-green { 
            background: rgba(46, 204, 113, 0.1); color: #2ecc71; 
        }
        .icon-orange { 
            background: rgba(243, 156, 18, 0.1); color: #f5b041;
        }
        .stat-card.highlight { 
            background: linear-gradient(135deg, #8d4004 0%, #6b2e10 100%); color: white; box-shadow: 0 15px 30px rgba(141, 64, 4, 0.2); border: none;
         }
        .stat-card.highlight .stat-info h3 {
             color: white; 
            }
        .stat-card.highlight .stat-info p { 
            color: rgba(255,255,255,0.8);
         }
        .stat-card.highlight .stat-icon { 
            background: rgba(255,255,255,0.1); color: white;
         }

        .data-box { 
            background-color: #fff; padding: 35px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid rgba(0,0,0,0.03);
         }
        .data-box-header {
             display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; 
            }
        .data-box-header h2 {
             font-size: 1.2rem; color: #2f3640; font-weight: 700;
             }
        table { 
            width: 100%; border-collapse: separate; border-spacing: 0 12px; 
        }
        th { 
            background-color: transparent; color: #a4b0be; padding: 0 20px 10px 20px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; border: none; text-align: left; 
        }
        tr.table-row { 
            background-color: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.03); transition: 0.2s;
         }
        tr.table-row:hover { 
            transform: scale(1.01); box-shadow: 0 8px 25px rgba(0,0,0,0.06); 
        }
        td {
             padding: 18px 20px; font-size: 0.9rem; color: #2f3640; font-weight: 500; border-top: 1px solid #f1f2f6; border-bottom: 1px solid #f1f2f6; vertical-align: middle; 
            }
        td:first-child {
             border-left: 1px solid #f1f2f6; border-radius: 16px 0 0 16px;
             }
        td:last-child { 
            border-right: 1px solid #f1f2f6; border-radius: 0 16px 16px 0;
         }
        
        .tenant-info { 
            display: flex; align-items: center; gap: 12px;
        }
        .tenant-avatar { 
            width: 35px; height: 35px; background: #f5b041; color: #fff; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-weight: bold;
         }
        .img-bukti { 
            width: 50px; height: 50px; object-fit: cover; border-radius: 8px; cursor: pointer; border: 2px solid #f1f2f6;
         }
        
        .action-buttons {
             display: flex; gap: 8px;
             }
        .btn-action { 
            padding: 8px 16px; border: none; border-radius: 50px; font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; gap: 6px; 
        }
        .btn-approve {
             background-color: #e8f5e9; color: #2e7d32;
             }
        .btn-approve:hover {
             background-color: #2e7d32; color: #fff;
             }
        .btn-reject {
             background-color: #ffebee; color: #c62828; 
            }
        .btn-reject:hover { 
            background-color: #c62828; color: #fff;
         }
        .badge-pending {
             background-color: #fff3e0; color: #e65100; padding: 6px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; 
            }
        .empty-state {
             text-align: center; padding: 40px; color: #7f8fa6; font-style: italic;
             }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-cube"></i> Bulopa
        </div>
       <ul class="sidebar-menu">
            <li><a href="dashboard_pemilik.php" class="active"><i class="fas fa-home"></i> Overview</a></li>
            <li><a href="kelola_kamar.php"><i class="fas fa-bed"></i> Kelola Kamar</a></li>
            <li><a href="pesanan_masuk.php"><i class="fas fa-receipt"></i> Pesanan Masuk</a></li>
            <li><a href="data_penyewa.php"><i class="fas fa-user-friends"></i> Data Penyewa</a></li>
        </ul>
        <ul class="sidebar-menu" style="margin-top: auto; margin-bottom: 20px;">
            <li><a href="tampildepan.php" style="color: #ffb8b8;"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        
        <div class="header">
            <div class="header-text">
                <p>Welcome back,</p>
                <h1>Mimin</h1>
            </div>
            <div class="admin-profile">
                <div style="width:35px; height:35px; border-radius:50%; background:#3b5e2b; color:white; display:flex; justify-content:center; align-items:center;">BK</div>
                <span>BOSSKA</span>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $total_kamar ?></h3>
                    <p>Total Kamar</p>
                </div>
                <div class="stat-icon icon-blue"><i class="fas fa-building"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $kamar_terisi ?></h3>
                    <p>Kamar Terisi</p>
                </div>
                <div class="stat-icon icon-green"><i class="fas fa-user-check"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $kamar_kosong ?></h3>
                    <p>Kamar Kosong</p>
                </div>
                <div class="stat-icon icon-orange"><i class="fas fa-door-open"></i></div>
            </div>
            <div class="stat-card highlight">
                <div class="stat-info">
                    <h3>Rp <?= number_format($pendapatan, 0, ',', '.') ?></h3>
                    <p>Total Pendapatan</p>
                </div>
                <div class="stat-icon"><i class="fas fa-wallet"></i></div>
            </div>
        </div>

        <div class="data-box">
            <div class="data-box-header">
                <h2>Persetujuan Pesanan Kamar Baru</h2>
                <span class="badge-pending"><?= $jumlah_menunggu ?> Menunggu</span>
            </div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Pemohon</th>
                            <th>No. WhatsApp</th>
                            <th>Kamar</th>
                            <th>Metode</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <?php if($jumlah_menunggu > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($query_pesanan)): ?>
                            <tr class="table-row">
                                <td>
                                    <div class="tenant-info">
                                        <div class="tenant-avatar"><?= substr($row['nama_penyewa'], 0, 1) ?></div>
                                        <div>
                                            <div style="font-weight: 700; color: #2f3640;"><?= $row['nama_penyewa'] ?></div>
                                            <div style="font-size: 0.75rem; color: #7f8fa6;"><?= $row['asal_daerah'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?= $row['no_telp'] ?></td>
                                <td><strong style="color: #3b5e2b;"><?= $row['nama_kamar'] ?></strong></td>
                                <td>
                                    <?php if($row['metode_bayar'] == 'transfer'): ?>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <i class="fas fa-university" style="color: #0066AE; font-size: 1.2rem;"></i> 
                                            <span style="text-transform: capitalize;"><?= $row['metode_bayar'] ?></span>
                                        </div>
                                    <?php else: ?>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <i class="fas fa-money-bill-wave" style="color: #2e7d32; font-size: 1.2rem;"></i> 
                                            <span style="text-transform: capitalize;"><?= $row['metode_bayar'] ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($row['metode_bayar'] == 'transfer' && $row['bukti_transfer'] != ""): ?>
                                        <a href="uploads/<?= $row['bukti_transfer'] ?>" target="_blank">
                                            <img src="uploads/<?= $row['bukti_transfer'] ?>" class="img-bukti" alt="Bukti">
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #999; font-style: italic;">Bayar di tempat</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                 <div class="action-buttons">
    <!-- Tombol Terima -->
    <a href="proses_konfirmasi.php?aksi=terima&id_pesan=<?= $row['id_pesanan'] ?>&id_kamar=<?= $row['id_kamar'] ?>" 
       class="btn-action btn-approve" style="text-decoration: none;">
       <i class="fas fa-check"></i> Terima
    </a>
    
    <!-- Tombol Tolak -->
    <a href="proses_konfirmasi.php?aksi=tolak&id_pesan=<?= $row['id_pesanan'] ?>" 
       class="btn-action btn-reject" style="text-decoration: none;" 
       onclick="return confirm('Yakin ingin menolak pesanan ini?');">
       <i class="fas fa-times"></i> Tolak
    </a>
</div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; color: #dcdde1; display:block;"></i>
                                    Belum ada pesanan kamar baru saat ini.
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