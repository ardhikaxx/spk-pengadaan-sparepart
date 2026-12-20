# 📋 Changelog

Semua perubahan penting dan riwayat pengembangan proyek **SPK Prioritas Pengadaan Sparepart (MOORA & SAP)** didokumentasikan dalam file ini.

Format pencatatan mengacu pada [Keep a Changelog](https://keepachangelog.com/id/1.0.0/) dan mematuhi [Semantic Versioning (SemVer)](https://semver.org/).

---

## [1.1.0] - 2026-12-20
### ✨ Added & Changed (Penyesuaian Operasional Divisi)
- **Autentikasi Tunggal Divisi**:
  - Menyederhanakan login menjadi satu peran/user per divisi (*Staf Pengadaan Divisi*) karena keputusan pengadaan sparepart dilakukan langsung oleh masing-masing divisi.
- **Menu Terpisah Pemakaian Sparepart**:
  - Memisahkan formulir pencatatan pemakaian dan riwayat lengkap pemakaian sparepart ke menu tersendiri (`/usage-logs`) dengan 3 kartu ringkasan statistik dan filter per sparepart.
  - Menyederhanakan **Dashboard** agar fokus menampilkan ringkasan pemakaian 12 bulan terakhir, prioritas teratas, dan pratinjau 5 catatan pemakaian terbaru.
- **Keterangan Kriteria C1–C5**:
  - Menambahkan kolom keterangan & sumber data C1–C5 serta sub-label nama kriteria pada seluruh header tabel Langkah 1–4 di halaman **Perhitungan MOORA**.
  - Menambahkan kotak legenda **Keterangan Kriteria (C1–C5)** lengkap dengan jenis Benefit/Cost dan bobot pada halaman **Hasil Prioritas** serta pada lembar kerja ekspor Excel.
- **Dokumentasi Proyek**:
  - Penambahan dokumentasi lengkap (`README.md`, `CHANGELOG.md`, `CITATION.md`, `CODE_OF_CONDUCT.md`, `CONTRIBUTING.md`, `SECURITY.md`, `SUPPORT.md`, `LICENSE`) beserta dukungan donasi QRIS.

---

## [1.0.0] - 2026-12-19
### 🚀 Rilis Perdana (Full-Stack Backend & Frontend MOORA)
Dikembangkan oleh **Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**.

### ✨ Added (Fitur Baru)
- **Skema Database & Model Eloquent**:
  - Migrasi, model, factory, enum (`UserRole`, `CriterionType`, `PriorityLevel`), dan seeder untuk `users`, `spareparts`, `criteria`, `usage_logs`, `moora_calculations`, dan `moora_calculation_items`.
- **Manajemen Data Sparepart (SAP)**:
  - CRUD lengkap untuk No. Material, Deskripsi Material, Stok, ROP, Lead Time (hari), Riwayat Pemakaian (12 bulan), dan Harga Satuan (Rp).
  - Perhitungan otomatis **Selisih Stok terhadap ROP (`max(0, ROP - stok)`)** di backend dan pratinjau real-time di form.
- **Kriteria, Bobot & Kritikalitas**:
  - Pengaturan jenis kriteria (*Benefit* / *Cost*) dan bobot C1–C5 dengan validasi ketat total tepat **100%** di frontend dan backend.
  - Input nilai kritikalitas skala **1–5** per sparepart hasil wawancara divisi dengan kontrol titik interaktif.
- **Mesin Perhitungan MOORA (`MooraCalculator`)**:
  - Perhitungan presisi penuh untuk Matriks Keputusan, Pembagi Normalisasi ($\Sigma x^2$ & $\sqrt{\Sigma x^2}$), Matriks Ternormalisasi ($x^*$), Matriks Terbobot ($w \times x^*$), Nilai Optimasi ($Y_i$), peringkat, dan klasifikasi **Tinggi / Sedang / Rendah**.
  - Penyimpanan snapshot riwayat perhitungan permanen per tanggal.
- **Ekspor Laporan Excel & PDF**:
  - `MooraXlsxExporter` (OOXML `.xlsx` multi-sheet) dan `MooraPdfExporter` / `SimplePdfBuilder` (PDF 1.4 landscape A4) tanpa dependensi eksternal tambahan, dengan opsi pilih tabel peringkat dan/atau rincian perhitungan.
- **Pengujian Otomatis (Pest)**:
  - Pengujian unit matematis MOORA serta pengujian fitur autentikasi, CRUD sparepart, validasi bobot 100%, pencatatan pemakaian, riwayat perhitungan, dan validasi file ekspor Excel/PDF (44 pengujian, 236 assertions).

### 🔐 Security
- Proteksi CSRF penuh, Eloquent ORM (anti SQL Injection), escaping Blade (anti XSS), hashing kata sandi bcrypt, rate limiting login, dan transaksi database atomik.

---

[1.1.0]: https://github.com/ardhikaxx/spk-pengadaan-sparepart/releases/tag/v1.1.0
[1.0.0]: https://github.com/ardhikaxx/spk-pengadaan-sparepart/releases/tag/v1.0.0
