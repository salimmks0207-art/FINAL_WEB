// =========================================================
// 1. FUNGSI UPDATE UI (NAVBAR LOGIN/LOGOUT)
// =========================================================
function updateNavbarUI(namaUser) {
    const navBrand = document.querySelector('.nav-brand');
    if (navBrand) {
        navBrand.innerHTML = `<img src="profil.jpg" alt="Logo" class="nav-logo"/> ${namaUser}`;
    }
    
    const btnLogin = document.querySelector('.btn-login');
    if (btnLogin) {
        btnLogin.innerText = "Logout";
        btnLogin.style.backgroundColor = "#d32f2f"; 
        
        // Timpa fungsi klik tombol login menjadi fungsi logout
        btnLogin.onclick = function(e) {
            e.preventDefault(); 
            localStorage.removeItem('namaPenyewaAktif');
            localStorage.removeItem('telpPenyewaAktif');
            localStorage.removeItem('asalPenyewaAktif');
            window.location.reload(); // Refresh halaman agar kembali jadi Guest
        };
    }
}

// =========================================================
// 2. CEK STATUS LOGIN SAAT HALAMAN DIBUKA
// =========================================================
const urlParams = new URLSearchParams(window.location.search);

// Tangkap peringatan salah password
if(urlParams.get('pesan') === 'gagal') {
    alert("Username atau Password salah! Silakan cek kembali.");
}

// Jika user baru saja login dari login_penyewa.html
if (urlParams.get('login') === 'true') {
    localStorage.setItem('namaPenyewaAktif', urlParams.get('namapenyewa'));
    localStorage.setItem('telpPenyewaAktif', urlParams.get('telppenyewa'));
    localStorage.setItem('asalPenyewaAktif', urlParams.get('asalpenyewa'));
    
    // Bersihkan URL dari parameter agar rapi
    window.history.replaceState(null, null, window.location.pathname);
}

// Cek apakah ada user yang sedang aktif di memori
let activeUser = localStorage.getItem('namaPenyewaAktif');
if (activeUser) {
    updateNavbarUI(activeUser);
}


// =========================================================
// 3. FUNGSI MODAL & FORM PEMESANAN (SKENARIO CERDAS)
// =========================================================
const modalPesan = document.getElementById("modalPesan");
const step1 = document.getElementById("step1");
const step2 = document.getElementById("step2");
const formPesan = document.getElementById("formPemesanan");

function bukaDetailKamar(id, nama, tipe, fasilitas) {
    // 1. Ubah Judul dan Tipe Kamar
    document.getElementById('judulDetail').innerText = "Detail " + nama;
    document.getElementById('dtl-tipe-kamar').innerText = tipe;
    
    // 2. Olah Fasilitas
    let arrayFasilitas = fasilitas.split(',');
    let gridHtml = '';
    
    // 3. Looping Fasilitas
    arrayFasilitas.forEach(function(item) {
        if(item.trim() !== "") {
            gridHtml += '<div><i class="fas fa-check-circle" style="width:25px; color:#27ae60;"></i> ' + item.trim() + '</div>';
        }
    });
    
    // 4. Masukkan ke HTML dan Tampilkan Modal
    document.getElementById('dtl-fasilitas-grid').innerHTML = gridHtml;
    document.getElementById('modalDetail').style.display = 'block';
}

function tutupDetailKamar() {
    document.getElementById('modalDetail').style.display = 'none';
}

// Fungsi untuk memindahkan user dari Detail Kamar ke Form Pemesanan
function lanjutKePemesanan() {
    // 1. Tutup modal detail kamar
    document.getElementById('modalDetail').style.display = 'none';
    
    // 2. Buka modal form pemesanan
    // PENTING: Ganti 'modalPemesanan' dengan ID asli dari modal form pesanan milikmu!
    // (Misalnya id="modalForm" atau id="formDaftar")
    let modalForm = document.getElementById('modalPesan'); 
    
    if(modalForm) {
        modalForm.style.display = 'flex'; // atau 'block'
    } else {
        alert("Peringatan: ID Modal Form Pemesanan tidak ditemukan!");
    }
}

function bukaFormPesanan(idKamar, namaKamar) {
    localStorage.setItem('nomorKamarDipesan', namaKamar);
    
    // Cek memori, apakah user sudah terdaftar/login?
    let cekUserAktif = localStorage.getItem('namaPenyewaAktif');

    if (cekUserAktif) {
        // SKENARIO A: Sudah Login -> Langsung ke Pembayaran
        step1.style.display = "none";
        step2.style.display = "block";
        document.getElementById("username").required = false;
        document.getElementById("password").required = false;
        document.getElementById("telepon").required = false;
        document.getElementById("asal").required = false;
    } else {
        // SKENARIO B: Belum Login -> Munculkan Form Register (Step 1)
        if(formPesan) formPesan.reset(); 
        step1.style.display = "block";
        step2.style.display = "none";
        document.getElementById("username").required = true;
        document.getElementById("password").required = true;
        document.getElementById("telepon").required = true;
        document.getElementById("asal").required = true;
    }
    modalPesan.style.display = "flex";
}

// Tombol Lanjut ke Pembayaran di Step 1
const btnLanjutBayar = document.getElementById("btnLanjutBayar");
if(btnLanjutBayar) {
    btnLanjutBayar.addEventListener("click", function() {
        const inputUsername = document.getElementById("username");
        const inputTelp = document.getElementById("telepon");
        const inputAsal = document.getElementById("asal");
        
        if(formPesan && formPesan.checkValidity()) {
            // Simpan data pendaftaran ke memori
            localStorage.setItem('namaPenyewaAktif', inputUsername.value);
            localStorage.setItem('telpPenyewaAktif', inputTelp.value);
            localStorage.setItem('asalPenyewaAktif', inputAsal.value);

            // LANGSUNG UPDATE NAVBAR TANPA REFRESH
            updateNavbarUI(inputUsername.value);

            // Meluncur ke Step 2
            step1.style.display = "none";
            step2.style.display = "block";
        } else if (formPesan) {
            formPesan.reportValidity();
        }
    });
}

// Tombol Kembali dari Step 2 ke Step 1
const btnKembaliForm = document.getElementById("btnKembaliForm");
if(btnKembaliForm) {
    btnKembaliForm.addEventListener("click", function() {
        step2.style.display = "none";
        step1.style.display = "block";
    });
}


// =========================================================
// 4. LOGIKA TAMBAHAN (MATA PASSWORD, RESET MODAL, DLL)
// =========================================================
function tutupDanReset() {
    modalPesan.style.display = "none";
    setTimeout(() => {
        if(formPesan) formPesan.reset();
        const areaUpload = document.getElementById('area-upload');
        const areaTunai = document.getElementById('area-tunai');
        if(areaUpload) areaUpload.style.display = 'none';
        if(areaTunai) areaTunai.style.display = 'none';
        document.querySelectorAll('.bank-item').forEach(i => i.style.borderColor = "#e0e0e0");
    }, 300);
}

function pilihMetode(metode, elemen) {
    const areaUpload = document.getElementById('area-upload');
    const areaTunai = document.getElementById('area-tunai');
    const inputBukti = document.getElementById('bukti');

    document.querySelectorAll('.bank-item').forEach(i => i.style.borderColor = "#e0e0e0");
    if(elemen) { elemen.style.borderColor = "#b75011"; }

    if (metode === 'tunai') {
        areaUpload.style.display = 'none';
        areaTunai.style.display = 'block';
        if(inputBukti) inputBukti.removeAttribute('required'); 
    } else {
        areaUpload.style.display = 'block';
        areaTunai.style.display = 'none';
        if(inputBukti) inputBukti.setAttribute('required', 'true'); 
    }
}

const togglePassword = document.getElementById("togglePassword");
const passwordInput = document.getElementById("password");
if(togglePassword && passwordInput) {
    togglePassword.addEventListener("click", function () {
        const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
        passwordInput.setAttribute("type", type);
        this.classList.toggle("fa-eye");
        this.classList.toggle("fa-eye-slash");
    });
}

window.onclick = function(event) {
    let modalD = document.getElementById('modalDetail');
    if (event.target == modalD) {
        modalD.style.display = "none";
    }
}


// =========================================================
// 5. KIRIM DATA KE DATABASE & LOAD STATUS KAMAR
// =========================================================
if(formPesan) {
    formPesan.addEventListener("submit", function(e) {
        e.preventDefault(); 
        
        const nama = localStorage.getItem('namaPenyewaAktif') || "Penyewa";
        const telp = localStorage.getItem('telpPenyewaAktif') || "-";
        const asal = localStorage.getItem('asalPenyewaAktif') || "-";
        const kamar = localStorage.getItem('nomorKamarDipesan') || "Kamar";

        const areaTunai = document.getElementById('area-tunai');
        const isTunai = areaTunai && areaTunai.style.display === 'block';
        const inputBukti = document.getElementById('bukti');

        let formData = new FormData();
        formData.append('nama', nama);
        formData.append('telp', telp);
        formData.append('asal', asal);
        formData.append('kamar', kamar);
        formData.append('metode', isTunai ? 'tunai' : 'transfer');

        if (!isTunai && inputBukti && inputBukti.files.length > 0) {
            formData.append('bukti', inputBukti.files[0]);
        }

        fetch('proses_pesanan.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            tutupDanReset(); 
            document.getElementById("modalSukses").style.display = "flex";
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Terjadi kesalahan saat mengirim pesanan ke server.");
        });
    });
}

// Load data kamar jika ada kartu
if(document.querySelector('.card')) {
    fetch('api_kamar.php')
    .then(response => response.json())
    .then(dataKamarDb => {
        const semuaKartu = document.querySelectorAll('.card');
        semuaKartu.forEach(card => {
            const judulKamar = card.querySelector('.card-title');
            if (judulKamar) {
                const namaKamarHtml = judulKamar.innerText.trim();
                const kamarCocok = dataKamarDb.find(k => k.nama_kamar === namaKamarHtml);

                if (kamarCocok && kamarCocok.status_kamar === 'terisi') {
                    const badge = card.querySelector('.badge');
                    const btn = card.querySelector('.btn-pesan');
                    if (badge && btn) {
                        badge.innerText = "Terisi";
                        badge.className = "badge badge-orange";
                        btn.innerText = "Kamar Terisi";
                        btn.style.backgroundColor = "#999"; 
                        btn.style.cursor = "not-allowed";
                        btn.replaceWith(btn.cloneNode(true));
                    }
                }
            }
        });
    })
    .catch(err => console.error("Gagal memuat status kamar: ", err));
}

// ================= SCRIPT PENGGERAK MODAL DATA PENYEWA =================

function bukaDetailPenyewa(nama, kamar, telp, asal, tgl) {
    // Mengambil huruf pertama dari nama untuk dijadikan Avatar bulat
    document.getElementById('mdl-avatar').innerText = nama.charAt(0).toUpperCase();
    
    // Memasukkan data dari PHP ke dalam HTML Modal
    document.getElementById('mdl-nama').innerText = nama;
    document.getElementById('mdl-kamar').innerText = kamar;
    document.getElementById('mdl-telp').innerText = telp;
    document.getElementById('mdl-asal').innerText = asal;
    document.getElementById('mdl-tgl').innerText = tgl;
    
    // Tampilkan Modalnya
    document.getElementById('modalDetailPenyewa').style.display = 'flex';
}

function tutupDetailPenyewa() {
    document.getElementById('modalDetailPenyewa').style.display = 'none';
}

// Menutup modal kalau area luar yang gelap di-klik
window.addEventListener('click', function(event) {
    let modal = document.getElementById('modalDetailPenyewa');
    if (event.target == modal) {
        modal.style.display = "none";
    }
});

// ================= SCRIPT INTERAKSI KELOLA KAMAR =================

function bukaModalTambah() {
    document.getElementById('modalTambahKamar').style.display = 'flex';
}
function tutupModalTambah() {
    document.getElementById('modalTambahKamar').style.display = 'none';
}

function bukaModalEdit(id, nama, tipe, fasilitas, harga) {
    // Tembakkan data kamar lama ke input form modal edit
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-nama').value = nama;
    document.getElementById('edit-tipe').value = tipe;
    document.getElementById('edit-fasilitas').value = fasilitas;
    document.getElementById('edit-harga').value = harga;
    
    // Tampilkan modal edit
    document.getElementById('modalEditKamar').style.display = 'flex';
}
function tutupModalEdit() {
    document.getElementById('modalEditKamar').style.display = 'none';
}

// Tutup modal otomatis jika area hitam di-klik
window.addEventListener('click', function(e) {
    let mTambah = document.getElementById('modalTambahKamar');
    let mEdit = document.getElementById('modalEditKamar');
    if (e.target == mTambah) tutupModalTambah();
    if (e.target == mEdit) tutupModalEdit();
});