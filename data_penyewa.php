<?php
session_start();
include 'koneksi.php';

// Cek keamanan
if (!isset($_SESSION['nama_penyewa']) || $_SESSION['role'] != 'pemilik') {
    header("Location: login_pemilik.html");
    exit();
}

// ==========================================
// LOGIKA PENCARIAN & AMBIL DATA PENYEWA AKTIF
// ==========================================
$keyword = "";
$kondisi_pencarian = "";

// Jika admin mengetik sesuatu di kolom pencarian
if (isset($_GET['cari']) && $_GET['cari'] != '') {
    $keyword = $_GET['cari'];
    // Filter nama penyewa yang mengandung kata kunci yang diketik
    $kondisi_pencarian = " AND u.nama_penyewa LIKE '%$keyword%' ";
}

// Ambil data dari 3 tabel (JOIN) HANYA untuk pesanan yang sudah 'dikonfirmasi'
$query_penyewa = mysqli_query($koneksi, "
    SELECT p.*, u.nama_penyewa, u.no_telp, u.asal_daerah, k.nama_kamar 
    FROM tb_pemesanan p 
    JOIN tb_pengguna u ON p.id_user = u.id_user 
    JOIN tb_kamar k ON p.id_kamar = k.id_kamar 
    WHERE p.status_pesanan = 'dikonfirmasi' 
    $kondisi_pencarian
    ORDER BY p.tanggal_masuk DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyewa - Bulopa Kos</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Desain konsisten dengan Dashboard sebelumnya */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f7f9f6; display: flex; min-height: 100vh; overflow-x: hidden; }

        .sidebar { width: 260px; background: linear-gradient(160deg, #3b5e2b 0%, #2a471e 100%); color: #fff; display: flex; flex-direction: column; position: fixed; top: 20px; bottom: 20px; left: 20px; border-radius: 24px; box-shadow: 0 15px 35px rgba(59, 94, 43, 0.2); overflow: hidden; z-index: 10; }
        .sidebar-brand { padding: 30px 24px; font-family: 'Oswald', sans-serif; font-size: 1.8rem; color: #fff; letter-spacing: 1px; display: flex; align-items: center; gap: 12px; }
        .sidebar-menu { list-style: none; padding: 10px 15px; flex: 1; }
        .sidebar-menu li { margin-bottom: 8px; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 14px 20px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.95rem; font-weight: 500; border-radius: 16px; transition: all 0.3s ease; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background-color: rgba(255,255,255,0.1); color: #fff; transform: translateX(5px); }
        .sidebar-menu li a.active i { color: #f5b041; }

        .main-content { margin-left: 300px; flex: 1; padding: 30px 40px 40px 10px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-text h1 { font-size: 1.5rem; color: #2f3640; font-weight: 700; }
        
        .admin-profile { display: flex; align-items: center; gap: 10px; font-weight: 600; color: #2f3640; }
        .admin-profile i { color: #3b5e2b; font-size: 1.2rem; }

        .data-box { background-color: #fff; padding: 35px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid rgba(0,0,0,0.03); }
        
        .box-toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .box-toolbar h2 { font-size: 1.1rem; color: #2f3640; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        .box-toolbar h2 i { color: #3b5e2b; }
        
        /* Desain Form Pencarian */
        .search-bar { display: flex; align-items: center; background: #f1f2f6; border-radius: 50px; padding: 5px 15px; width: 300px; border: 1px solid #eaeaea; }
        .search-bar input { border: none; background: transparent; outline: none; padding: 8px; width: 100%; font-size: 0.85rem; font-family: 'Poppins', sans-serif; }
        .search-bar button { background: transparent; border: none; color: #a4b0be; cursor: pointer; padding: 5px; }
        
        table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
        th { color: #a4b0be; padding: 0 20px 10px 20px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; text-align: left; }
        tr.table-row { background-color: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.03); transition: 0.2s; }
        tr.table-row:hover { transform: scale(1.01); box-shadow: 0 8px 25px rgba(0,0,0,0.06); }
        td { padding: 18px 20px; font-size: 0.9rem; color: #2f3640; font-weight: 500; border-top: 1px solid #f1f2f6; border-bottom: 1px solid #f1f2f6; vertical-align: middle; }
        td:first-child { border-left: 1px solid #f1f2f6; border-radius: 16px 0 0 16px; }
        td:last-child { border-right: 1px solid #f1f2f6; border-radius: 0 16px 16px 0; }
        
        .badge-aktif { background-color: #e8f5e9; color: #2e7d32; padding: 6px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
        
        .btn-icon { width: 35px; height: 35px; border: none; border-radius: 8px; color: white; cursor: pointer; font-size: 0.8rem; transition: 0.2s; display: inline-flex; justify-content: center; align-items: center; margin-right: 5px; }
        .btn-view { background-color: #4a69bd; }
        .btn-view:hover { background-color: #3b5598; }
        .btn-delete { background-color: #e55039; }
        .btn-delete:hover { background-color: #b71540; }

        .modal-overlay { 
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center; 
            backdrop-filter: blur(4px); 
        }
        .modal-card { 
            background: #fff; width: 90%; max-width: 420px; border-radius: 24px; padding: 30px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.2); position: relative; 
            animation: slideDown 0.3s ease-out; 
        }
        @keyframes slideDown { 
            from { transform: translateY(-30px); opacity: 0; } 
            to { transform: translateY(0); opacity: 1; } 
        }
        .modal-close { 
            position: absolute; top: 20px; right: 25px; font-size: 1.5rem; color: #a4b0be; 
            cursor: pointer; transition: 0.2s; 
        }
        .modal-close:hover { color: #e55039; }
        .modal-header { 
            display: flex; align-items: center; gap: 15px; border-bottom: 1px solid #f1f2f6; 
            padding-bottom: 20px; margin-bottom: 20px; 
        }
        .modal-avatar { 
            width: 55px; height: 55px; background: #3b5e2b; color: #fff; border-radius: 50%; 
            display: flex; justify-content: center; align-items: center; font-size: 1.6rem; font-weight: bold; 
        }
        .modal-title h3 { color: #2f3640; font-size: 1.3rem; margin-bottom: 2px; }
        .modal-title p { color: #7f8fa6; font-size: 0.85rem; font-weight: 500;}
        .modal-body .detail-row { 
            display: flex; justify-content: space-between; margin-bottom: 15px; 
            padding-bottom: 10px; border-bottom: 1px dashed #f1f2f6; 
        }
        .modal-body .detail-row:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .modal-body .detail-label { color: #7f8fa6; font-size: 0.9rem; font-weight: 500; }
        .modal-body .detail-value { color: #2f3640; font-size: 0.95rem; font-weight: 600; text-align: right; }
    </style>

    
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-cube"></i> Bulopa</div>
        <ul class="sidebar-menu">
            <li><a href="dashboard_pemilik.php"><i class="fas fa-home"></i> Overview</a></li>
            <li><a href="kelola_kamar.php"><i class="fas fa-bed"></i> Kelola Kamar</a></li>
            <li><a href="pesanan_masuk.php"><i class="fas fa-receipt"></i> Pesanan Masuk</a></li>
            <li><a href="data_penyewa.php" class="active"><i class="fas fa-user-friends"></i> Data Penyewa</a></li>
        </ul>
        <ul class="sidebar-menu" style="margin-top: auto; margin-bottom: 20px;">
            <li><a href="tampildepan.php" style="color: #ffb8b8;"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="header-text">
                <h1>Laporan Data Penyewa</h1>
            </div>
            <div class="admin-profile">
                <i class="fas fa-user-circle"></i> Halo, Pemilik Kos
            </div>
        </div>

        <div class="data-box">
            <div class="box-toolbar">
                <h2><i class="fas fa-address-book"></i> Penghuni Kos Aktif</h2>
                
                <form action="data_penyewa.php" method="GET" class="search-bar">
                    <input type="text" name="cari" placeholder="Cari nama penyewa..." value="<?= htmlspecialchars($keyword) ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Penyewa</th>
                            <th>No. WhatsApp</th>
                            <th>Kamar</th>
                            <th>Tanggal Masuk</th>
                            <th>Durasi Sewa</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <?php if(mysqli_num_rows($query_penyewa) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($query_penyewa)): 
                                // Menghitung tanggal selesai otomatis (ditambah 30 hari dari tanggal masuk)
                                $tgl_masuk = date('d M Y', strtotime($row['tanggal_masuk']));
                                $tgl_selesai = date('d M Y', strtotime($row['tanggal_masuk'] . ' + 30 days'));
                            ?>
                            <tr class="table-row">
                                <td>
                                    <div style="font-weight: 700; color: #2f3640;"><?= $row['nama_penyewa'] ?></div>
                                    <div style="font-size: 0.75rem; color: #7f8fa6;"><?= $row['asal_daerah'] ?></div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 6px; color: #7f8fa6;">
                                        <i class="fab fa-whatsapp" style="color: #2ecc71;"></i> <?= $row['no_telp'] ?>
                                    </div>
                                </td>
                                <td><strong style="color: #3b5e2b;"><?= $row['nama_kamar'] ?></strong></td>
                                <td><?= $tgl_masuk ?></td>
                                <td>
                                    <div style="color: #2f3640; font-weight: 500;">1 Bulan</div>
                                    <div style="font-size: 0.75rem; color: #7f8fa6;">(Selesai <?= $tgl_selesai ?>)</div>
                                </td>
                                <td><span class="badge-aktif">Aktif</span></td>
                                <td>
    <button class="btn-icon btn-view" title="Lihat Detail" 
        onclick="bukaDetailPenyewa('<?= addslashes($row['nama_penyewa']) ?>', '<?= addslashes($row['nama_kamar']) ?>', '<?= addslashes($row['no_telp']) ?>', '<?= addslashes($row['asal_daerah']) ?>', '<?= $tgl_masuk ?>')">
        <i class="fas fa-eye"></i>
    </button>
    
    <a href="proses_hapus_penyewa.php?id_pesan=<?= $row['id_pesanan'] ?>&id_kamar=<?= $row['id_kamar'] ?>" 
        class="btn-icon btn-delete" title="Keluarkan Penyewa" style="text-decoration: none;"
        onclick="return confirm('Yakin ingin mengeluarkan <?= $row['nama_penyewa'] ?> dari <?= $row['nama_kamar'] ?>? \nKamar akan otomatis menjadi TERSEDIA kembali.')">
        <i class="fas fa-trash"></i>
    </a>
</td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px; color: #7f8fa6; font-style: italic;">
                                    <?php if($keyword != ""): ?>
                                        Tidak ada penyewa aktif dengan nama "<strong><?= htmlspecialchars($keyword) ?></strong>".
                                        <br><a href="data_penyewa.php" style="color: #3b5e2b; text-decoration: none; margin-top: 10px; display: inline-block;">Lihat semua penyewa</a>
                                    <?php else: ?>
                                        Belum ada data penyewa kos yang aktif saat ini.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
<div id="modalDetailPenyewa" class="modal-overlay">
        <div class="modal-card">
            <i class="fas fa-times modal-close" onclick="tutupDetailPenyewa()"></i>
            
            <div class="modal-header">
                <div class="modal-avatar" id="mdl-avatar">A</div>
                <div class="modal-title">
                    <h3 id="mdl-nama">Nama Penyewa</h3>
                    <p id="mdl-kamar" style="color: #3b5e2b; font-weight: 600;">Kamar</p>
                </div>
            </div>
            
            <div class="modal-body">
                <div class="detail-row">
                    <span class="detail-label"><i class="fab fa-whatsapp" style="color:#2ecc71; margin-right:5px;"></i> No. WhatsApp</span>
                    <span class="detail-value" id="mdl-telp">08xx</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-map-marker-alt" style="color:#e55039; margin-right:5px;"></i> Asal Daerah</span>
                    <span class="detail-value" id="mdl-asal">Kota</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-calendar-alt" style="color:#4a69bd; margin-right:5px;"></i> Tanggal Masuk</span>
                    <span class="detail-value" id="mdl-tgl">01 Jan</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-hourglass-half" style="color:#f5b041; margin-right:5px;"></i> Status Sewa</span>
                    <span class="detail-value" style="color: #2e7d32;">Aktif (1 Bulan)</span>
                </div>
            </div>
        </div>
    </div>
<div id="modalDetailPenyewa" class="modal-overlay">
        <div class="modal-card">
            <i class="fas fa-times modal-close" onclick="tutupDetailPenyewa()"></i>
            
            <div class="modal-header">
                <div class="modal-avatar" id="mdl-avatar">A</div>
                <div class="modal-title">
                    <h3 id="mdl-nama">Nama Penyewa</h3>
                    <p id="mdl-kamar" style="color: #3b5e2b; font-weight: 600;">Kamar</p>
                </div>
            </div>
            
            <div class="modal-body">
                <div class="detail-row">
                    <span class="detail-label"><i class="fab fa-whatsapp" style="color:#2ecc71; margin-right:5px;"></i> No. WhatsApp</span>
                    <span class="detail-value" id="mdl-telp">08xx</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-map-marker-alt" style="color:#e55039; margin-right:5px;"></i> Asal Daerah</span>
                    <span class="detail-value" id="mdl-asal">Kota</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-calendar-alt" style="color:#4a69bd; margin-right:5px;"></i> Tanggal Masuk</span>
                    <span class="detail-value" id="mdl-tgl">01 Jan</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-hourglass-half" style="color:#f5b041; margin-right:5px;"></i> Status Sewa</span>
                    <span class="detail-value" style="color: #2e7d32;">Aktif (1 Bulan)</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function bukaDetailPenyewa(nama, kamar, telp, asal, tgl) {
            // Mengambil huruf pertama nama
            document.getElementById('mdl-avatar').innerText = nama.charAt(0).toUpperCase();
            
            // Memasukkan data ke modal
            document.getElementById('mdl-nama').innerText = nama;
            document.getElementById('mdl-kamar').innerText = kamar;
            document.getElementById('mdl-telp').innerText = telp;
            document.getElementById('mdl-asal').innerText = asal;
            document.getElementById('mdl-tgl').innerText = tgl;
            
            // Memunculkan pop-up
            document.getElementById('modalDetailPenyewa').style.display = 'flex';
        }

        function tutupDetailPenyewa() {
            document.getElementById('modalDetailPenyewa').style.display = 'none';
        }
        
        // Tutup modal jika area luar diklik
        window.addEventListener('click', function(event) {
            let modal = document.getElementById('modalDetailPenyewa');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        });
    </script>
</body>
</html>