# 🤝 Panduan Kontribusi (Contributing Guidelines)

Terima kasih atas minat Anda pada proyek **SPK Prioritas Pengadaan Sparepart (MOORA & SAP)**!

Aplikasi ini dikelola dan dirancang oleh **Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**. Karena proyek berlisensi **Proprietary (All Rights Reserved)**, kontribusi berlangsung dengan ketentuan sebagai berikut.

---

## 📌 Prinsip & Kebijakan Hak Cipta

1. **Kepemilikan Kode**: Proyek ini dilindungi hak cipta atas nama **Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**.
2. **Larangan Plagiarisme**: Dilarang keras menghapus watermark, metadata hak cipta, atau mengubah *author attribution* yang tertanam dalam sistem (lihat [LICENSE](./LICENSE)).
3. Setiap kontribusi kode yang diterima menjadi bagian dari basis kode proyek berlisensi resmi, dan hak ciptanya melekat pada pemilik proyek.
4. Kontribusi dilakukan melalui *pull request*; dengan mengirimkan kontribusi, Anda menyatakan bahwa kode tersebut adalah karya Anda sendiri dan Anda memberikannya kepada pemilik proyek.

---

## 🛠️ Standar Pengembangan Kode (Code Standards)

* **Bahasa & Framework**: PHP 8.4+ dan Laravel 13.x.
* **Standar Kode PHP**: Mematuhi **PSR-12** — jalankan `vendor/bin/pint --dirty --format agent` sebelum finalisasi perubahan.
* **Struktur**: Ikuti struktur direktori dan konvensi yang sudah ada (`Controller` → `FormRequest` → `Service` → `Model`). Logika perhitungan MOORA dan ekspor wajib berada di `app/Services/`, bukan di controller atau Blade view.
* **Keamanan & Validasi**:
  * Seluruh halaman dan aksi aplikasi wajib dilindungi middleware `auth` dan gate `manage-procurement`.
  * Validasi form menggunakan FormRequest dengan pesan berbahasa Indonesia (termasuk validasi total bobot kriteria tepat 100%).
  * Jangan menyimpan kredensial dalam bentuk plaintext; kata sandi selalu melalui hashing bcrypt.
  * Pembaruan pemakaian sparepart dan penyimpanan snapshot perhitungan MOORA wajib dijalankan dalam transaksi database atomik.
* **Bahasa Antarmuka**: Seluruh label UI, keterangan kriteria C1–C5, laporan ekspor, dan pesan validasi menggunakan **Bahasa Indonesia**.
* **Frontend**: Pertahankan sistem desain CSS kustom pada `public/assets/css/app.css` beserta Lucide Icons & SweetAlert2. Dilarang memakai `alert()`, `confirm()`, atau `prompt()` bawaan browser.
* **Testing**: Setiap fitur baru wajib disertai test Pest (`php artisan make:test --pest`). Pastikan seluruh test suite lolos: `php artisan test --compact`.

---

## 🌿 Alur Kerja Git (Git Workflow)

1. **Fork & Clone Repository**:
   ```bash
   git clone https://github.com/ardhikaxx/spk-pengadaan-sparepart.git
   cd spk-pengadaan-sparepart
   ```

2. **Buat Branch Fitur / Perbaikan**:
   * `feat/nama-fitur` (untuk fitur baru)
   * `fix/nama-bug` (untuk perbaikan bug)
   * `docs/nama-dokumentasi` (untuk dokumentasi)

   ```bash
   git checkout -b feat/modul-baru
   ```

3. **Format Commit Message**:
   Gunakan konvensi [Conventional Commits](https://www.conventionalcommits.org/) dengan deskripsi berbahasa Indonesia:
   * `feat: penambahan fitur impor data sparepart dari CSV SAP`
   * `fix: perbaikan perhitungan selisih ROP pada modal ubah sparepart`
   * `docs: pembaruan panduan instalasi dan penggunaan`

4. **Kirim Pull Request**:
   * Satu PR berfokus pada satu perubahan logis.
   * Sertakan deskripsi perubahan, alasan, dan bukti verifikasi test lolos.
   * PR akan ditinjau oleh maintainer sebelum digabungkan.

---

## 🐞 Melaporkan Bug

* Gunakan [GitHub Issues](https://github.com/ardhikaxx/spk-pengadaan-sparepart/issues) dengan deskripsi yang jelas.
* Sertakan versi PHP/Laravel, langkah reproduksi, dan perilaku yang diharapkan.
* Untuk celah keamanan, **jangan** gunakan Issues — ikuti [SECURITY.md](./SECURITY.md).

---

Terima kasih telah membantu proyek ini berkembang!

**Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**
