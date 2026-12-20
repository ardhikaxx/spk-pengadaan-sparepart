# ⚙️ SPK Prioritas Pengadaan Sparepart (MOORA & SAP)

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![SQLite](https://img.shields.io/badge/Database-SQLite%20%2F%20MySQL-4479A1?style=for-the-badge&logo=sqlite&logoColor=white)](https://www.sqlite.org)
[![Pest](https://img.shields.io/badge/Tested%20with-Pest-EB4432?style=for-the-badge&logo=pest&logoColor=white)](https://pestphp.com)
[![License](https://img.shields.io/badge/License-Proprietary-red?style=for-the-badge)](./LICENSE)
[![Author](https://img.shields.io/badge/Author-Yanuar%20Ardhika%20Rahmadhani%20Ubaidillah-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/ardhikaxx)

Aplikasi **SPK Prioritas Pengadaan Sparepart** adalah Sistem Pendukung Keputusan berbasis web untuk menentukan urutan prioritas pengadaan sparepart secara objektif menggunakan metode **MOORA (*Multi-Objective Optimization on the Basis of Ratio Analysis*)** berbasis data SAP dan penilaian kritikalitas hasil wawancara divisi. Mencakup seluruh alur kerja pengadaan divisi: manajemen data sparepart SAP dengan perhitungan selisih ROP otomatis, pencatatan pemakaian sparepart 12 bulan terakhir, pengaturan kriteria & bobot (total tepat 100%), nilai kritikalitas 1–5, rincian 5 langkah perhitungan MOORA transparan untuk pencocokan manual, hasil prioritas (*Tinggi / Sedang / Rendah*), riwayat perhitungan tersimpan per tanggal, hingga ekspor laporan ke **Excel (`.xlsx`)** dan **PDF (`.pdf`)** untuk lampiran *Purchase Request* (PR).

---

## ✨ Fitur Utama

### 1. 🔑 Autentikasi Tunggal Divisi
- Login berbasis session menggunakan **username atau email** (tanpa starter kit Breeze/Jetstream), dilindungi rate limiter (`throttle:login`), session regeneration, dan logout aman via POST + CSRF.
- Dirancang dengan **satu peran divisi (*Staf Pengadaan Divisi*)** karena setiap keputusan pengadaan sparepart dikelola langsung oleh masing-masing divisi.
- Toggle **tampilkan/sembunyikan kata sandi** pada halaman login.

### 2. 📊 Dashboard Ringkasan
- Menampilkan **ringkasan pemakaian sparepart 12 bulan terakhir** dalam bentuk grafik batang horizontal beserta total unit terpakai.
- Menampilkan daftar **Prioritas Teratas** dari perhitungan MOORA terakhir dan **5 catatan pemakaian terbaru** lengkap dengan tombol pintas ke menu **Pemakaian Sparepart** dan eksekusi hitung prioritas.

### 3. 🗄️ Input, Ubah & Hapus Data Sparepart (Data SAP)
- Formulir dan tabel manajemen data sparepart yang mencakup seluruh input penting dari SAP:
  1. **No. Material** (kode material SAP unik)
  2. **Deskripsi Material** (nama sparepart)
  3. **Stok saat ini** (satuan unit)
  4. **ROP / Batas Bawah Limit PO** (*Reorder Point*)
  5. **Lead Time** (lama pengiriman barang dalam hari)
  6. **Riwayat / Frekuensi Pemakaian** (12 bulan terakhir)
  7. **Harga Satuan (Rp)**
- **Selisih stok terhadap ROP** (`max(0, ROP − stok)`) dihitung secara otomatis (live preview di form dan komputasi otoritatif di backend) untuk menjadi nilai kriteria **C3**.
- Fitur pencarian berdasarkan nomor material/deskripsi, modal ubah data, serta hapus data dengan konfirmasi SweetAlert2 tanpa merusak riwayat perhitungan lama.

### 4. 📝 Pencatatan Pemakaian Sparepart (Menu Terpisah)
- Menu khusus **Pemakaian Sparepart** (`/usage-logs`) berisi kartu statistik ringkasan (total pemakaian 12 bulan, jumlah catatan, sparepart terbanyak dipakai), formulir catat pemakaian (sparepart, tanggal, jumlah terpakai, keterangan opsional), filter riwayat per sparepart, dan aksi hapus catatan.
- Pemakaian dalam rentang 12 bulan terakhir otomatis menambah nilai `annual_usage` (kriteria **C4**), dan penghapusan catatan secara atomik menyesuaikan kembali totalnya.

### 5. ⚖️ Pengaturan Kriteria, Bobot (100%) & Nilai Kritikalitas (1–5)
- Pengaturan lima kriteria penilaian (**C1–C5**) meliputi jenis atribut (**Benefit** atau **Cost**) dan bobot persentase dengan validasi real-time di UI serta validasi ketat di backend agar **total bobot tepat 100%**.
- Input **nilai kritikalitas skala 1–5** per sparepart (hasil wawancara divisi terkait) menggunakan kontrol titik interaktif.
- Mendukung tombol **Simpan** maupun **Simpan & Hitung MOORA** dalam satu aksi.

### 6. 🧮 Perhitungan MOORA Otomatis & Rincian 5 Langkah
- Mesin hitung presisi penuh ([`MooraCalculator.php`](./app/Services/MooraCalculator.php)) menampilkan seluruh tahapan secara berurutan dengan 4 angka desimal untuk pencocokan manual dan lampiran laporan Tugas Akhir:
  1. **Keterangan Kriteria (C1–C5) & Bobot yang Dipakai** (lengkap dengan kode, nama, keterangan, sumber data, Benefit/Cost, dan bobot)
  2. **Langkah 1 — Matriks Keputusan ($x$)**
  3. **Langkah 2 — Pembagi Normalisasi ($\Sigma x^2$ dan $\sqrt{\Sigma x^2}$)**
  4. **Langkah 3 — Matriks Ternormalisasi ($x^* = x / \sqrt{\Sigma x^2}$)**
  5. **Langkah 4 — Matriks Ternormalisasi Terbobot ($w \times x^*$)**
  6. **Langkah 5 — Nilai Optimasi ($Y_i = \Sigma\text{benefit} - \Sigma\text{cost}$) & Peringkat**
- Setiap header kolom `C1`–`C5` dilengkapi sub-label nama kriteria dan tooltip keterangan.

### 7. 🏆 Hasil Prioritas Pengadaan
- Menampilkan urutan peringkat prioritas sparepart dengan label klasifikasi **Tinggi**, **Sedang**, atau **Rendah** beserta filter prioritas.
- Panel kanan menyajikan **rincian matriks interaktif** (Matriks Keputusan, Normalisasi, Pembobotan, Benefit − Cost) lengkap dengan **kotak legenda Keterangan Kriteria (C1–C5)**.

### 8. 🕘 Riwayat Perhitungan & Ekspor Excel / PDF
- Setiap eksekusi perhitungan tersimpan sebagai **snapshot permanen per tanggal** (`moora_calculations` & `moora_calculation_items`), sehingga histori perhitungan lama tetap utuh walau data stok/harga sparepart berubah di kemudian hari.
- Ekspor langsung ke **Excel (`.xlsx`)** multi-sheet dan **PDF (`.pdf`)** landscape A4 (tanpa dependensi eksternal tambahan), dengan pilihan isi: **Tabel peringkat** dan/atau **Rincian normalisasi & pembobotan**.

---

## 📋 Kriteria Penilaian MOORA (C1–C5)

| Kode | Nama Kriteria | Keterangan | Sumber Data | Jenis | Bobot Default |
| :--- | :--- | :--- | :--- | :---: | :---: |
| **C1** | Kritikalitas | Skala 1–5, makin kritis makin tinggi | Wawancara divisi | Benefit | 30% |
| **C2** | Lead time | Makin lama datang, makin cepat harus dipesan | SAP | Benefit | 20% |
| **C3** | Selisih stok terhadap ROP | ROP dikurangi stok saat ini (otomatis) | SAP | Benefit | 20% |
| **C4** | Riwayat pemakaian | Jumlah pakai 12 bulan terakhir | SAP / Pencatatan | Benefit | 20% |
| **C5** | Harga satuan | Makin mahal, makin menurunkan skor | SAP | Cost | 10% |

---

## 🛠️ Tech Stack & Dependensi

* **Backend**: Laravel 13.x (PHP 8.4+)
* **Database**: SQLite (default lokal) / MySQL 8.0+
* **Frontend**: Blade Templates, Custom Enterprise CSS3 Design System, Lucide Icons, SweetAlert2, Vite
* **Ekspor Dokumen**: Pure-PHP OOXML `.xlsx` (`ZipArchive`) & PDF 1.4 Generator (`MooraXlsxExporter`, `MooraPdfExporter`, `SimplePdfBuilder`)
* **Testing**: Pest PHP (44 pengujian unit & fitur, 236 assertions)
* **Code Style**: Laravel Pint (PSR-12)

---

## ⚙️ Panduan Instalasi & Menjalankan Aplikasi

### 1. Kloning Repositori
```bash
git clone https://github.com/ardhikaxx/spk-pengadaan-sparepart.git
cd spk-pengadaan-sparepart
```

### 2. Install Dependensi PHP & Build Asset Frontend
```bash
composer install
npm install
npm run build
```

### 3. Konfigurasi Environment (`.env`)
Salin file konfigurasi dan buat application key:
```bash
cp .env.example .env
php artisan key:generate
```
Secara default aplikasi menggunakan SQLite (`database/database.sqlite`). Jika ingin memakai MySQL, sesuaikan di `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spk_pengadaan_sparepart
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Eksekusi Migrasi & Seeding Data
Aplikasi dilengkapi seeder data awal (1 akun divisi, 5 kriteria C1–C5, 6 sparepart contoh SAP, 5 catatan pemakaian, dan 1 riwayat perhitungan MOORA awal).

Untuk lokal / development:
```bash
php artisan migrate:fresh --seed
```

Untuk deployment / production (tanpa menghapus data yang sudah ada):
```bash
php artisan migrate --force
```

### 5. Jalankan Web Server Lokal
```bash
php artisan serve
```
Buka browser dan akses: `http://127.0.0.1:8000`

### Akun Default (Seeder)
| Username | Email | Kata Sandi | Peran |
| :--- | :--- | :--- | :--- |
| `staf` | `staf@procurement.co.id` | `staf1234` | Staf Pengadaan Divisi |

### 6. Menjalankan Pengujian Otomatis
```bash
php artisan test --compact
```

---

## 📚 Dokumentasi Sistem

* [⚖️ **LICENSE**](./LICENSE) — Lisensi resmi **Proprietary Software License (All Rights Reserved)**.
* [🛡️ **SECURITY.md**](./SECURITY.md) — Kebijakan keamanan & pelaporan celah (*Responsible Disclosure*).
* [🤝 **CONTRIBUTING.md**](./CONTRIBUTING.md) — Pedoman kontribusi kode & standar PSR-12.
* [📜 **CODE_OF_CONDUCT.md**](./CODE_OF_CONDUCT.md) — Pedoman perilaku komunitas pengembang.
* [💬 **SUPPORT.md**](./SUPPORT.md) — Kanal bantuan teknis & komunikasi resmi pengembang.
* [📋 **CHANGELOG.md**](./CHANGELOG.md) — Riwayat rilis fitur terstruktur (*Keep a Changelog* & SemVer).
* [📚 **CITATION.md**](./CITATION.md) — Format sitasi karya untuk keperluan akademik / Tugas Akhir.

---

## 💖 Dukungan & Donasi

Jika proyek **SPK Prioritas Pengadaan Sparepart (MOORA)** ini bermanfaat bagi Anda dan telah menghemat banyak jam kerja Anda, Anda dapat menunjukkan apresiasi dengan memberikan traktiran kopi (donasi) melalui pemindaian kode QRIS di bawah ini:

<p align="center">
  <img src="./qris.png" alt="QRIS Donasi" width="300"/>
</p>

> Donasi sepenuhnya bersifat sukarela dan tidak mengikat. Aplikasi tetap dapat digunakan secara utuh tanpa donasi.

---

## ⚠️ Ketentuan Penggunaan

Proyek ini dilindungi lisensi **Proprietary Software License (All Rights Reserved)**. Anda **dilarang** menyalin, memodifikasi, mendistribusikan ulang, atau menjual kode ini tanpa izin tertulis dari pemilik hak cipta. Lihat [LICENSE](./LICENSE) untuk detail lengkap.

---

## 👨‍💻 Pengembang & Hak Cipta

Dirancang dan dikembangkan dengan penuh dedikasi oleh:
**[Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)](https://github.com/ardhikaxx)**
*Lead Software Architect & Maintainer*

> **Copyright (c) 2024 - 2026 Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx). All Rights Reserved.**
