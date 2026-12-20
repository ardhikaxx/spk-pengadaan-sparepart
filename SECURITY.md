# 🛡️ Kebijakan Keamanan (Security Policy)

Keamanan informasi dan integritas data material SAP, riwayat pemakaian sparepart, serta hasil perhitungan prioritas pengadaan merupakan prioritas utama dalam pengembangan **SPK Prioritas Pengadaan Sparepart (MOORA & SAP)**.

Aplikasi ini dirancang dengan mematuhi prinsip pengembangan aman (*secure development*) serta standar perlindungan aplikasi web modern.

---

## 📦 Versi yang Didukung

Pembaruan keamanan dan perbaikan celah (*security patches*) aktif diberikan untuk versi berikut:

| Versi | Status Keamanan |
| :--- | :--- |
| **v1.1.x** | ✅ Didukung Penuh (*Active Security Support*) |
| **v1.0.x** | ✅ Didukung Penuh (*Active Security Support*) |
| < 1.0.0 | ❌ Tidak Didukung |

---

## 🔒 Lapisan Keamanan Bawaan (Built-in Security Layers)

1. **Autentikasi & Perlindungan Sesi**:
   * Proteksi seluruh rute aplikasi dengan middleware `auth` dan gate `manage-procurement`.
   * Pembatasan percobaan login (*rate limiting* `throttle:login`) untuk mencegah *brute-force*.
   * Session regeneration setelah login dan invalidasi sesi + regenerasi token CSRF saat logout (`POST /logout`).
   * Kata sandi disimpan dengan hashing bcrypt dan tidak pernah ditampilkan kembali.
2. **Perlindungan Injeksi & Serangan Web**:
   * Proteksi penuh dari serangan **CSRF** pada seluruh formulir pengubah data.
   * Perlindungan **SQL Injection** menggunakan PDO Prepared Statements melalui Eloquent ORM dan query binding.
   * Sanitasi dan escaping output Blade (`{{ }}`) dari serangan **XSS**; validasi ketat di FormRequest tanpa membocorkan detail error SQL mentah.
3. **Integritas Data & Perhitungan MOORA**:
   * Validasi sisi server memastikan total bobot kriteria selalu tepat 100%, nilai kritikalitas 1–5, serta nilai stok/ROP/harga valid.
   * Penyimpanan snapshot riwayat perhitungan MOORA dan sinkronisasi catatan pemakaian berjalan dalam transaksi database atomik (`DB::transaction`).
   * Ekspor Excel (`.xlsx`) dan PDF (`.pdf`) meng-escape seluruh konten string sebelum dimasukkan ke XML/stream dokumen.

---

## 🚨 Melaporkan Celah Keamanan (Reporting a Vulnerability)

Jika Anda menemukan kerentanan atau celah keamanan (*security vulnerability*) dalam sistem ini:

> [!CAUTION]
> **JANGAN** membuat laporan publik melalui GitHub Issues terbuka demi melindungi pengguna sistem.

Silakan kirimkan laporan celah keamanan secara privat dan bertanggung jawab (*Responsible Disclosure*) melalui:

* **Email Penanggung Jawab Keamanan**: `ardhikayanuar58@gmail.com`
* **Subjek Email**: `[SECURITY VULNERABILITY] - SPK Pengadaan Sparepart MOORA`

### Informasi yang Wajib Disertakan:
1. Deskripsi mendalam mengenai celah keamanan yang ditemukan.
2. Langkah-langkah detail atau *proof-of-concept (PoC)* untuk mereproduksi masalah.
3. Estimasi potensi dampak terhadap data sparepart SAP, hasil perhitungan, atau akun pengguna.

Tim pengembang akan merespons laporan dalam waktu **1x24 jam** dan segera merilis perbaikan (*patch*).

---

Terima kasih atas kerja sama Anda dalam menjaga keamanan sistem.
**Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**
