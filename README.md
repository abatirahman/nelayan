<div align="center">

# 🚤 SIM-NELAYAN
**Sistem Informasi Manajemen & Pencatatan Penerima Bantuan Nelayan**  
*Studi Kasus: Dinas Kelautan dan Perikanan Kabupaten Bengkalis*

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)

[🌐 Live Demo (Arenhost)](https://simnelayan.weare3b.biz.id) • [📸 Tangkapan Layar](#-antarmuka-sistem) • [⚙️ Instalasi Lokal](#-instalasi-lokal)

</div>

---

## 📋 Deskripsi & Latar Belakang

**SIM-NELAYAN** adalah aplikasi web internal yang dikembangkan untuk mendigitalisasi proses pendataan nelayan serta pencatatan penyaluran bantuan perikanan di **Dinas Kelautan dan Perikanan (DKP) Kabupaten Bengkalis**. 

Spesifikasi dan alur kerja sistem ini disusun berdasarkan hasil observasi dan wawancara langsung dengan Kepala Bidang (Kabid), Kepala Subbagian (Kasubag), serta penyuluh lapangan di DKP Kabupaten Bengkalis guna menggantikan pencatatan manual yang rentan terhadap duplikasi data dan keterlambatan rekapitulasi.

> **Ruang Lingkup Sistem:** Aplikasi ini difokuskan sepenuhnya sebagai **sistem operasional internal petugas dinas** untuk verifikasi, pencatatan, dan pelaporan data bantuan (bukan portal registrasi mandiri untuk masyarakat umum).

---

## ✨ Fitur Utama

- **Manajemen Data Nelayan & Kelompok (KUB):** Pencatatan terstruktur profil nelayan, wilayah tangkap, serta kelompok usaha bersama dengan validasi integritas data di tingkat *database* untuk mencegah entri ganda.
- **Pencatatan Penyaluran Bantuan:** Tracking jenis bantuan sarana/prasarana perikanan, status verifikasi lapangan, dan riwayat penerimaan bantuan per periode.
- **Dashboard & Rekapitulasi Laporan:** Ringkasan statistik penerima bantuan per kecamatan/desa untuk mempermudah evaluasi pejabat struktural dan penyuluh lapangan.
- **Manajemen Akun Internal Terpusat:** Pembuatan dan pengelolaan akun petugas dilakukan secara internal oleh administrator tanpa fitur registrasi publik.

---

## 🛡️ Implementasi Keamanan Aplikasi

Sebagai bagian dari implementasi standar keamanan sistem informasi, aplikasi ini menerapkan beberapa lapisan proteksi:

1. **Role-Based Access Control (RBAC):** Pembatasan hak akses ketat berdasarkan peran petugas internal menggunakan *middleware* otorisasi.
2. **Autentikasi Terproteksi & Rate Limiting:** Pembatasan percobaan *login* berulang untuk memitigasi serangan *brute-force*, didukung *hashing* kredensial standar Laravel.
3. **Proteksi Serangan Web Umum:** Perlindungan otomatis terhadap **CSRF** (*Cross-Site Request Forgery*), **XSS** (*Cross-Site Scripting*) melalui *escaping* Blade template, serta pencegahan **SQL Injection** melalui Eloquent ORM / *prepared statements*.
4. **Integritas & Jejak Audit Data:** Pencatatan riwayat perubahan data penting (*audit trail*) dan *constraint* relasi *database* untuk menjaga akurasi laporan dinas.

---

## 📸 Antarmuka Sistem

<div align="center">
  <img width="1600" height="765" alt="Tampilan Antarmuka SIM-NELAYAN" src="https://github.com/user-attachments/assets/47ca93bd-f788-4a93-bfb6-e9460b216c5f" />
</div>

<!-- Jika ingin menambahkan screenshot halaman lain dalam format tabel 2 kolom, hapus tanda komentar ini dan isi link gambarnya:
| Dashboard Petugas | Manajemen Data Nelayan |
| :---: | :---: |
| ![Dashboard](LINK_GAMBAR_2) | ![Data Nelayan](LINK_GAMBAR_3) |
-->

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP 13.x, Laravel Framework
- **Database:** MySQL / MariaDB
- **Frontend:** Blade Templating, Tailwind CSS, Vite, JavaScript
- **Deployment:** Arenhost (Shared/Cloud Hosting)

---

## ⚙️ Instalasi Lokal

Untuk menjalankan proyek ini di lingkungan lokal (*development*):

```bash
# 1. Clone repositori
git clone [https://github.com/abatirahman/nelayan.git](https://github.com/abatirahman/nelayan.git)
cd nelayan

# 2. Instal dependensi PHP & aset frontend
composer install
npm install && npm run build

# 3. Salin konfigurasi environment & generate app key
cp .env.example .env
php artisan key:generate

# 4. Atur koneksi database pada file .env, lalu jalankan migrasi
php artisan migrate --seed

# 5. Jalankan server lokal
php artisan serve
```

---

## 👨‍💻 Kontributor & Konteks Akademik

Dikembangkan untuk memenuhi proyek mata kuliah di Program Studi **D4 Keamanan Sistem Informasi — Jurusan Teknik Informatika, Politeknik Negeri Bengkalis**.

- **Ikhwanul Fahmy** (`@abatirahman`)
- **Akmaluddin**
- Berkolaborasi dengan repo **Affan** | [affaan-m/ecc](https://github.com/affaan-m/ecc)
