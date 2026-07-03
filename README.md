# 💸 Sistem Informasi Penggajian Karyawan (Payroll) - PT MANU

Sistem Informasi Penggajian Karyawan Berbasis Web ini dikembangkan sebagai proyek Tugas Akhir / UAS Pemrograman Web. Aplikasi ini dirancang menggunakan arsitektur berkode modular (**Separation of Concerns**) untuk memisahkan logika pemrosesan database (*backend*) dengan komponen antarmuka pengguna (*frontend*).

Aplikasi ini dilengkapi dengan fitur kalkulasi otomatis berbasis **AJAX** serta modul cetak laporan bulanan dan slip gaji yang ramah printer/PDF.

---

## 🚀 Fitur Utama

* **Autentikasi & Keamanan Sesi (`Session`):** Membatasi hak akses sistem hanya untuk pengguna (admin) yang sah dan mengamankan input dari celah *SQL Injection*.
* **Manajemen Data Master Karyawan:** Operasi CRUD (Create, Read, Update, Delete) karyawan terisolasi pada modul eksekusi khusus.
* **Kalkulasi Gaji Otomatis (AJAX Fetch API):** Menarik data Pendidikan dan Jenis Kelamin secara *real-time* tanpa memuat ulang (*reload*) halaman.
    * *Tunjangan Keluarga:* Dihitung dinamis (Laki-laki 20%, Perempuan 10% dari Gaji Pokok).
    * *Gaji Bersih:* Akumulasi instan dari Gaji Pokok + Tunjangan Keluarga.
* **Validasi Transaksi Ganda:** Mencegah terjadinya penggajian ganda untuk karyawan yang sama dalam satu periode bulan.
* **Modul Cetak Laporan & Slip Gaji (Ramah PDF):** Menggunakan **SQL View** untuk optimalisasi performa relasi data, serta dilengkapi fungsi cetak otomatis `window.print()` dan integrasi CSS `@media print` untuk menghasilkan output dokumen yang bersih dan formal.

---

## 📂 Struktur Arsitektur File Program

Proyek ini disusun secara modular dengan pembagian fungsi berkas sebagai berikut:

```text
metamedia_sistem_gaji/
│
├── 📄 koneksi.php           # Konfigurasi jembatan database MySQL (MySQLi)
├── 📄 login.php             # Tampilan halaman masuk sistem
├── 📄 proses_login.php      # Backend validasi akun & manajemen Session
├── 📄 logout.php            # Menghapus Session dan keluar sistem
├── 📄 index.php             # Dashboard Ringkasan Utama
├── 📄 style.css             # Desain Layout (Termasuk Media Print CSS)
│
├── 📅 Modul Karyawan/
│   ├── 📄 karyawan.php      # Frontend form input & tabel master karyawan
│   └── 📄 proses_karyawan.php # Backend eksekusi CRUD (Insert, Update, Delete)
│
├── 💰 Modul Transaksi Gaji/
│   ├── 📄 penggajian.php    # Frontend transaksi & kalkulasi JavaScript
│   ├── 📄 get_karyawan.php  # API penghubung AJAX (Mengembalikan JSON)
│   └── 📄 proses_gaji.php   # Backend validasi & penyimpanan data transaksi
│
└── 🖨️ Modul Pelaporan & Cetak/
    ├── 📄 laporan.php       # Menu preview & filter periode bulanan
    ├── 📄 cetak_bulanan.php # Dokumen khusus cetak laporan bulanan (Tab Baru)
    └── 📄 cetak_slip.php    # Dokumen khusus cetak slip gaji per karyawan

🛠️ Spesifikasi Teknologi
Bahasa Pemrograman: PHP 7.x / 8.x
  Basis Data: MySQL (Ekstensi mysqli)
  Antarmuka: HTML5, CSS3 (Custom Clean Design)
  Teknologi Sinkronisasi: JavaScript Async/Await (Fetch API)

💾 Struktur Database & SQL View
Aplikasi ini menggunakan 3 tabel fisik utama (user, karyawan, penggajian) serta 1 tabel virtual (SQL View) untuk kebutuhan pelaporan:

-- Membuat SQL View untuk integrasi data laporan tanpa redundansi
CREATE VIEW v_laporan_gaji AS
SELECT 
    p.id_penggajian,
    p.periode,
    p.nik,
    k.nama_karyawan,
    k.pendidikan,
    k.jenis_kelamin,
    p.gaji_pokok,
    p.tunjangan_keluarga,
    p.gaji_bersih
FROM penggajian p
JOIN karyawan k ON p.nik = k.nik;

🔧 Petunjuk Instalasi
1. Unduh atau klon repositori ini ke folder server lokal Anda (xampp/htdocs/).
2. Aktifkan modul Apache dan MySQL pada XAMPP Control Panel.
3. Buka phpMyAdmin (http://localhost/phpmyadmin/), buat database baru bernama metamedia_sistem_gaji, lalu impor file .sql proyek.
4. Sesuaikan kredensial database Anda pada berkas koneksi.php.
5. Akses aplikasi melalui browser dengan alamat http://localhost/metamedia_sistem_gaji/.

Proyek ini dikembangkan secara mandiri guna memenuhi standarisasi koding web yang bersih, dinamis, dan terstruktur.
