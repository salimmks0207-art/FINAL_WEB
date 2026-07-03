<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama_penyewa']) || $_SESSION['role'] != 'pemilik') {
    header("Location: login_pemilik.html");
    exit();
}

// Ambil semua data kamar diurutkan berdasarkan nama (abjad)
$query_kamar = mysqli_query($koneksi, "SELECT * FROM tb_kamar ORDER BY nama_kamar ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kamar - Bulopa Kos</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f7f9f6; display: flex; min-height: 100vh; overflow-x: hidden; }

        .sidebar { width: 260px; background: linear-gradient(160deg, #3b5e2b 0%, #2a471e 100%); color: #fff; display: flex; flex-direction: column; position: fixed; top: 20px; bottom: 20px; left: 20px; border-radius: 24px; box-shadow: 0 15px 35px rgba(59, 94, 43, 0.2); z-index: 10; }
        .sidebar-brand { padding: 30px 24px; font-family: 'Oswald', sans-serif; font-size: 1.8rem; color: #fff; display: flex; align-items: center; gap: 12px; }
        .sidebar-menu { list-style: none; padding: 10px 15px; flex: 1; }
        .sidebar-menu li { margin-bottom: 8px; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 14px 20px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.95rem; font-weight: 500; border-radius: 16px; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background-color: rgba(255,255,255,0.1); color: #fff; transform: translateX(5px); }
        .sidebar-menu li a.active i { color: #f5b041; }

        .main-content { margin-left: 300px; flex: 1; padding: 30px 40px 40px 10px; }
        .header { margin-bottom: 30px; }
        .header h1 { font-size: 1.8rem; color: #2f3640; font-weight: 700; }

        .data-box { background-color: #fff; padding: 35px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .box-toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .box-toolbar h2 { font-size: 1.2rem; color: #2f3640; display: flex; align-items: center; gap: 10px; }
        
        .btn-tambah { background-color: #3b5e2b; color: #fff; border: none; padding: 12px 20px; border-radius: 12px; font-weight: 600; cursor: pointer; transition: 0.2s; display: flex; align-items: center; gap: 8px; }
        .btn-tambah:hover { background-color: #2a471e; }

        table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
        th { color: #a4b0be; padding: 0 20px 10px 20px; font-size: 0.85rem; font-weight: 600; text-align: left; }
        tr.table-row { background-color: #fff; box-shadow: 0 3px 10px rgba(0,0,0,0.02); border: 1px solid #f1f2f6; }
        td { padding: 18px 20px; font-size: 0.9rem; color: #2f3640; font-weight: 500; border-top: 1px solid #f1f2f6; border-bottom: 1px solid #f1f2f6; vertical-align: middle; }
        td:first-child { border-left: 1px solid #f1f2f6; border-radius: 12px 0 0 12px; font-weight: 700;}
        td:last-child { border-right: 1px solid #f1f2f6; border-radius: 0 12px 12px 0; }

        .badge-status { padding: 6px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; }
        .tersedia { background-color: #e8f5e9; color: #2e7d32; }
        .terisi { background-color: #fff3e0; color: #e65100; }

        .btn-action { width: 35px; height: 35px; border: none; border-radius: 8px; color: white; cursor: pointer; display: inline-flex; justify-content: center; align-items: center; margin-right: 5px; }
        .btn-edit { background-color: #4a69bd; }
        .btn-edit:hover { background-color: #3b5598; }
        .btn-delete { background-color: #e55039; }
        .btn-delete:hover { background-color: #b71540; }

        /* Modal Custom Styling */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center; backdrop-filter: blur(4px); }
        .modal-card { background: #fff; width: 420px; border-radius: 20px; padding: 30px; position: relative; animation: slideDown 0.3s ease-out; }
        @keyframes slideDown { from { transform: translateY(-30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 0.85rem; color: #7f8fa6; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px 15px; border: 1px solid #eaeaea; border-radius: 8px; outline: none; font-family: 'Poppins'; font-size: 0.9rem; }
        .form-group textarea { resize: none; height: 80px; }
        .btn-submit { width: 100%; background: #3b5e2b; color: white; padding: 12px; border: none; border-radius: 8px; font-weight: 600; margin-top: 10px; cursor: pointer; transition: 0.2s; }
        .btn-submit:hover { background: #2a471e; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-cube"></i> Bulopa</div>
        <ul class="sidebar-menu">
            <li><a href="dashboard_pemilik.php"><i class="fas fa-home"></i> Overview</a></li>
            <li><a href="kelola_kamar.php" class="active"><i class="fas fa-bed"></i> Kelola Kamar</a></li>
            <li><a href="pesanan_masuk.php"><i class="fas fa-receipt"></i> Pesanan Masuk</a></li>
            <li><a href="data_penyewa.php"><i class="fas fa-user-friends"></i> Data Penyewa</a></li>
        </ul>
        <ul class="sidebar-menu" style="margin-top: auto; margin-bottom: 20px;">
            <li><a href="tampildepan.php" style="color: #ffb8b8;"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Daftar Manajemen Kamar</h1>
        </div>

        <div class="data-box">
            <div class="box-toolbar">
                <h2><i class="fas fa-list-ul"></i> Seluruh Data Kamar Kos</h2>
                <button class="btn-tambah" onclick="bukaModalTambah()"><i class="fas fa-plus"></i> Tambah Kamar Baru</button>
            </div>

            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No. Kamar</th>
                            <th>Tipe Kamar</th>
                            <th>Fasilitas</th>
                            <th>Harga / Bulan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($query_kamar)): ?>
                        <tr class="table-row">
                            <td><?= $row['nama_kamar'] ?></td>
                            <td><span style="color: #2f3640; font-weight:600;"><?= $row['tipe_kamar'] ?></span></td>
                            <td style="color: #7f8fa6; font-size: 0.85rem; max-width: 250px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">
                                <?= $row['fasilitas'] ?>
                            </td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge-status <?= $row['status_kamar'] == 'tersedia' ? 'tersedia' : 'terisi' ?>">
                                    <?= ucfirst($row['status_kamar']) ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn-action btn-edit" title="Edit Kamar" 
                                    onclick="bukaModalEdit('<?= $row['id_kamar'] ?>', '<?= addslashes($row['nama_kamar']) ?>', '<?= addslashes($row['tipe_kamar']) ?>', '<?= addslashes($row['fasilitas']) ?>', '<?= $row['harga'] ?>')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                <a href="proses_hapus_kamar.php?id_kamar=<?= $row['id_kamar'] ?>" 
                                   class="btn-action btn-delete" title="Hapus Kamar" style="text-decoration: none;"
                                   onclick="return confirm('Yakin ingin menghapus <?= addslashes($row['nama_kamar']) ?>?\nKamar akan otomatis terhapus permanen dari Halaman Depan.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="modalTambahKamar" class="modal-overlay">
        <div class="modal-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="color: #2f3640;">Tambah Kamar Baru</h3>
                <i class="fas fa-times" style="cursor: pointer; color: #a4b0be; font-size: 1.2rem;" onclick="tutupModalTambah()"></i>
            </div>
            <form action="proses_tambah_kamar.php" method="POST">
                <div class="form-group">
                    <label>Nama Kamar (Contoh: Kamar Pria 7)</label>
                    <input type="text" name="nama_kamar" placeholder="Masukkan nama kamar" required>
                </div>
                <div class="form-group">
                    <label>Tipe Kamar</label>
                    <input type="text" name="tipe_kamar" value="Standar" required>
                </div>
                <div class="form-group">
                    <label>Fasilitas</label>
                    <textarea name="fasilitas" required>Kamar Mandi Dalam, Kasur, Lemari</textarea>
                </div>
                <div class="form-group">
                    <label>Harga Per Bulan (Rp)</label>
                    <input type="number" name="harga" value="500000" required>
                </div>
                <button type="submit" class="btn-submit">Simpan Kamar</button>
            </form>
        </div>
    </div>

    <div id="modalEditKamar" class="modal-overlay">
        <div class="modal-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="color: #2f3640;">Edit Informasi Kamar</h3>
                <i class="fas fa-times" style="cursor: pointer; color: #a4b0be; font-size: 1.2rem;" onclick="tutupModalEdit()"></i>
            </div>
            <form action="proses_edit_kamar.php" method="POST">
                <input type="hidden" name="id_kamar" id="edit-id">
                
                <div class="form-group">
                    <label>Nama Kamar</label>
                    <input type="text" name="nama_kamar" id="edit-nama" required>
                </div>
                <div class="form-group">
                    <label>Tipe Kamar</label>
                    <input type="text" name="tipe_kamar" id="edit-tipe" required>
                </div>
                <div class="form-group">
                    <label>Fasilitas</label>
                    <textarea name="fasilitas" id="edit-fasilitas" required></textarea>
                </div>
                <div class="form-group">
                    <label>Harga Per Bulan (Rp)</label>
                    <input type="number" name="harga" id="edit-harga" required>
                </div>
                <button type="submit" class="btn-submit" style="background:#4a69bd;">Update Informasi</button>
            </form>
        </div>
    </div>

    <script src="script.js?v=<?= time(); ?>"></script>
</body>
</html>