<?php
include 'koneksi.php';
// Panggil khusus Kamar Pria
$query_pria = mysqli_query($koneksi, "SELECT * FROM tb_kamar WHERE nama_kamar LIKE '%Pria%' ORDER BY id_kamar ASC");
// Panggil khusus Kamar Wanita
$query_wanita = mysqli_query($koneksi, "SELECT * FROM tb_kamar WHERE nama_kamar LIKE '%Wanita%' ORDER BY id_kamar ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Monitoring Kos-Kosan</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="tampilandepan.css"/>
  
</head>
<body>

  <nav>
    <a class="nav-brand" href="#">
      <img src="logo.png" alt="Logo" class="nav-logo"/>
      Guest
    </a>
    <ul class="nav-links">
      </ul>
  <div class="nav-auth">
 <button type="button" class="btn-login" onclick="document.getElementById('modalPilihRole').style.display='flex'">Login</button>
</div>
  </nav>

  <section class="hero">
    <img class="hero-bg" src="kos.jpeg" alt="Hero Background"/>
    <div class="hero-content">
      <h1 class="hero-title">
        Bulopa <br> Kost
      </h1>
      <p class="hero-subtitle">Jalan Daeng Tata 1 Blok 4A</p>
    </div>
  </section>

<section class="section">
    <h2 class="section-title">Kamar Pria Tersedia</h2>
    <div class="card-grid">

      <?php while($kamar = mysqli_fetch_assoc($query_pria)): 
          $badge_color = ($kamar['status_kamar'] == 'tersedia') ? 'badge-green' : 'badge-orange';
      ?>
      <div class="card">
        <img class="card-img" src="kamar.jpeg" alt="<?= $kamar['nama_kamar'] ?>"/>
        <div class="card-body">
          <div class="card-title"><?= $kamar['nama_kamar'] ?></div>
          <div class="card-meta">
            <span>Rp <?= number_format($kamar['harga'], 0, ',', '.') ?>/bln</span>
            <span class="badge <?= $badge_color ?>"><?= ucfirst($kamar['status_kamar']) ?></span>
          </div>
         <div class="card-action">
    <?php 
    if($kamar['status_kamar'] == 'tersedia'): 
        // TRIK RAHASIA: Bersihkan "Enter" dari database agar tidak merusak JavaScript
        $fasilitas_bersih = str_replace(array("\r", "\n"), ' ', $kamar['fasilitas']);
    ?>
        <button class="btn-pesan" onclick="bukaDetailKamar('<?= $kamar['id_kamar'] ?>', '<?= addslashes($kamar['nama_kamar']) ?>', '<?= addslashes($kamar['tipe_kamar']) ?>', '<?= addslashes($fasilitas_bersih) ?>')">Lihat Detail</button>
    <?php else: ?>
        <button class="btn-pesan" style="background-color:#ccc; cursor:not-allowed;" disabled>Penuh</button>
    <?php endif; ?>
</div>
        </div>
      </div>
      <?php endwhile; ?>

    </div>
  </section>

  <section class="section" style="padding-top: 0;">
    <h2 class="section-title">Kamar Wanita Tersedia</h2>
    <div class="card-grid">

      <?php while($kamar = mysqli_fetch_assoc($query_wanita)): 
          $badge_color = ($kamar['status_kamar'] == 'tersedia') ? 'badge-green' : 'badge-orange';
      ?>
      <div class="card">
        <img class="card-img" src="kamar.jpeg" alt="<?= $kamar['nama_kamar'] ?>"/>
        <div class="card-body">
          <div class="card-title"><?= $kamar['nama_kamar'] ?></div>
          <div class="card-meta">
            <span>Rp <?= number_format($kamar['harga'], 0, ',', '.') ?>/bln</span>
            <span class="badge <?= $badge_color ?>"><?= ucfirst($kamar['status_kamar']) ?></span>
          </div>
         <div class="card-action">
    <?php 
    if($kamar['status_kamar'] == 'tersedia'): 
        // TRIK RAHASIA: Bersihkan "Enter" dari database agar tidak merusak JavaScript
        $fasilitas_bersih = str_replace(array("\r", "\n"), ' ', $kamar['fasilitas']);
    ?>
        <button class="btn-pesan" onclick="bukaDetailKamar('<?= $kamar['id_kamar'] ?>', '<?= addslashes($kamar['nama_kamar']) ?>', '<?= addslashes($kamar['tipe_kamar']) ?>', '<?= addslashes($fasilitas_bersih) ?>')">Lihat Detail</button>
    <?php else: ?>
        <button class="btn-pesan" style="background-color:#ccc; cursor:not-allowed;" disabled>Penuh</button>
    <?php endif; ?>
</div>
        </div>
      </div>
      <?php endwhile; ?>

    </div>
  </section>

  <!-- ================= MODAL DETAIL KAMAR ================= -->
<div id="modalDetail" class="modal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5);">
    <div style="background-color:#fff; margin:5% auto; padding:30px; border-radius:10px; width:90%; max-width:500px; position:relative; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
        
        <span onclick="tutupDetailKamar()" style="position:absolute; right:20px; top:15px; font-size:28px; cursor:pointer; color:#777;">&times;</span>
        
        <h2 id="judulDetail" style="margin-top:0; color:#b75011; border-bottom:2px solid #eee; padding-bottom:10px;">Detail Kamar</h2>

        <h3 style="color:#333; margin-top:20px;">Spesifikasi tipe kamar</h3>
        <div style="color:#555; margin:8px 0; display:flex; flex-direction:column; gap:8px;">
            <div><i class="fas fa-tags" style="width:25px; color:#b75011;"></i> <span id="dtl-tipe-kamar" style="font-weight:bold;">Standar</span></div>
            <div><i class="fas fa-vector-square" style="width:25px; color:#555;"></i> 3 x 4 meter</div>
            <div><i class="fas fa-bolt" style="width:25px; color:#555;"></i> Termasuk listrik</div>
        </div>

        <h3 style="color:#333; margin-top:25px;">Fasilitas kamar & mandi</h3>
        
        <div id="dtl-fasilitas-grid" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; color:#555; margin-top:10px;">
            </div>

        <button onclick="lanjutKePemesanan()" style="width:100%; background-color:#27ae60; color:white; border:none; padding:15px; margin-top:30px; border-radius:8px; font-size:1.1rem; font-weight:bold; cursor:pointer;">
            Ajukan Sewa
        </button>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <h2 class="section-title">Lokasi Bulopa Kos</h2>
    <div style="width: 100%; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3973.5197789134736!2d119.42284117482325!3d-5.180639752283244!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dbee3002d61a5e1%3A0x9a5bddf41802502c!2sPondok%20bulopa!5e0!3m2!1sid!2sid!4v1780664220266!5m2!1sid!2sid" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </section>
  
  <footer>
    <p> &nbsp;&nbsp; <a href="#"></a>&nbsp;&nbsp;</p>
  </footer>

 <div id="modalPesan" class="modal">
    <div class="modal-content">
      <span class="close-btn" onclick="document.getElementById('modalPesan').style.display='none'; document.getElementById('formPemesanan').reset();">&times;</span>
      
      <form id="formPemesanan">
        
        <div id="step1">
          <h3>Form Pemesanan Kamar</h3>
          <p>Silakan lengkapi data berikut untuk melanjutkan pemesanan.</p>
          
          <div class="input-group">
            <label for="username">Buat Akun (Username/Email)</label>
            <input type="text" id="username" placeholder="Masukkan email atau username" required>
          </div>

          <div class="input-group" style="position: relative;">
            <label for="password">Password</label>
            <input type="password" id="password" placeholder="Buat password" required>
            <i class="toggle-password fas fa-eye-slash" id="togglePassword" style="position: absolute; right: 12px; top: 38px; cursor: pointer; color: #777;"></i>
          </div>

          <div class="input-group">
            <label for="telepon">Nomor Telepon / WA</label>
            <input type="tel" id="telepon" placeholder="08xxxxxxxxxx" required>
          </div>

          <div class="input-group">
            <label for="asal">Asal Daerah</label>
            <input type="text" id="asal" placeholder="Kota / Kabupaten asal" required>
          </div>

          <button type="button" id="btnLanjutBayar" class="btn-lanjut">Lanjut ke Pembayaran</button>
        </div>
        <div id="step2" style="display: none;">
          <h3>Penyelesaian Pembayaran</h3>
          <p>Transfer untuk mengamankan kamar Anda.</p>

          <div style="border: 1px dashed #ccc; padding: 15px; border-radius: 8px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;">
            <span style="font-size: 1rem; color: #333;">Total Tagihan:</span>
            <span style="font-weight: 700; color: #b75011; font-size: 1.1rem;">Rp 500.000</span>
          </div>

          <p style="font-weight: 600; margin-bottom: 10px; font-size: 0.9rem;">Pilihan bank:</p>

          <div class="bank-list">
            
            <div class="bank-item" onclick="pilihMetode('bca', this)">
              <img src="bca.png" alt="BCA" class="bank-logo-img">
              <div class="bank-rek">
                <p>Transfer BCA</p>
                <h5>1234-5678-9012</h5>
              </div>
            </div>

            <div class="bank-item" onclick="pilihMetode('mandiri', this)">
              <img src="mandiri.png" alt="Mandiri" class="bank-logo-img">
              <div class="bank-rek">
                <p>Transfer Mandiri</p>
                <h5>1370-0000-0000</h5>
              </div>
            </div>

            <div class="bank-item" onclick="pilihMetode('bri', this)">
              <img src="bri.png" alt="BRI" class="bank-logo-img" style="max-height: 20px;"> 
              <div class="bank-rek">
                <p>Transfer BRI</p>
                <h5>0000-0100-0000-500</h5>
              </div>
            </div>

            <div class="bank-item item-tunai" onclick="pilihMetode('tunai', this)">
              <div style="display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-money-bill-wave" style="color: #2e7d32; font-size: 1.5rem; margin-left: 5px;"></i>
                <div class="bank-rek">
                  <p>Bayar Tunai / Cash</p>
                  <h5 style="color: #2e7d32;">Bayar di Lokasi Kos</h5>
                </div>
              </div>
            </div>

          </div>

          <div id="area-upload" class="input-group" style="margin-top: 15px; display: none;">
            <label for="bukti">Upload Bukti Transfer</label>
            <input type="file" id="bukti" style="padding: 6px;" accept="image/*">
          </div>

          <div id="area-tunai" style="margin-top: 15px; display: none; background: #f1f8e9; padding: 12px; border-radius: 8px; border: 1px dashed #2e7d32;">
            <p style="font-size: 0.85rem; color: #2e7d32; margin-bottom: 0;">
              <i class="fas fa-info-circle"></i> Silakan konfirmasi pesanan, lalu temui pemilik kos dalam 1x24 jam untuk menyerahkan pembayaran.
            </p>
          </div>

          <div style="display: flex; gap: 10px; margin-top: 25px;">
            <button type="button" id="btnKembaliForm" class="btn-lanjut" style="background: #999; flex: 1;">Kembali</button>
            <button type="submit" class="btn-lanjut" style="flex: 2;">Konfirmasi Pesanan</button>
          </div>
        </div>
  </form>

   </div>
  </div> 
  <div id="modalSukses" class="modal" style="display: none;">
    <div class="modal-content" style="text-align: center; padding: 40px 20px;">
      <i class="fas fa-check-circle" style="color: #2e7d32; font-size: 4rem; margin-bottom: 15px;"></i>
      <h3 style="color: #333; margin-bottom: 10px;">Konfirmasi Berhasil!</h3>
      <p style="color: #666; margin-bottom: 25px; line-height: 1.5;">Pesanan Anda telah tercatat dan notifikasi telah dikirim ke Pemilik Kos.</p>
      <button type="button" id="btnTutupSukses" class="btn-lanjut" style="width: 100%; background-color: #2e7d32; cursor: pointer;" onclick="document.getElementById('modalSukses').style.display='none';">Selesai</button>
    </div>
  </div>

  <a href="https://wa.me/6282188044497?text=Halo%20Admin%20Bulopa%20Kos,%20saya%20mau%20tanya%20info%20kamar." class="float-wa" target="_blank">
    <i class="fab fa-whatsapp"></i>
  </a>

  <div id="modalPilihRole" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 450px; text-align: center; padding: 40px 30px; border-radius: 15px;">
      <span class="close-btn" onclick="document.getElementById('modalPilihRole').style.display='none'">&times;</span>
      
      <h3 style="margin-bottom: 5px; color: #333; font-size: 1.5rem;">Masuk ke Bulopa Kos</h3>
      <p style="color: #777; margin-bottom: 30px; font-size: 0.95rem;">Saya ingin masuk sebagai:</p>

      <div class="role-card" onclick="window.location.href='login_penyewa.html'">
        <i class="fas fa-door-open role-icon" style="color: #2e7d32;"></i>
        <div style="text-align: left;">
          <h4 style="margin: 0 0 5px 0; font-size: 1.1rem; color: #333;">Penyewa</h4>
          <p style="margin: 0; font-size: 0.85rem; color: #777;">Pencari kamar & bayar kos</p>
        </div>
      </div>

      <div class="role-card" onclick="window.location.href='login_pemilik.html'">
        <i class="fas fa-house-user role-icon" style="color: #8d4004;"></i>
        <div style="text-align: left;">
          <h4 style="margin: 0 0 5px 0; font-size: 1.1rem; color: #333;">Pemilik</h4>
          <p style="margin: 0; font-size: 0.85rem; color: #777;">Kelola kos & konfirmasi pesanan</p>
        </div>
      </div>

    </div>
  </div>

  <script src="script.js"></script>
</body>
 

</body>
</html>