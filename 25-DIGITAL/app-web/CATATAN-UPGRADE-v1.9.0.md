# CATATAN UPGRADE v1.9.0 — Re-Brand Omnibrand v3 "Seal Emerald-Gold"
## RA AL-MUNAWWAROH · TK Islam Berwawasan Internasional · Tasikmalaya

Tanggal: 27 Desember 2026
Basis: v1.8.0 (ra-almunawwaroh-web-id) + Brand Standards v1.0 & LOGO-MASTER-PHILOSOPHY v1.0
(ra-al-munawaroh-os)

---

## 1. Ringkasan

Upgrade desain menyeluruh (full re-skin) tanpa mengubah satu pun alur bisnis, endpoint
API, skema database, maupun jalur aset resmi. Seluruh selector CSS lama dipertahankan,
sehingga `app.js` dan `api.php` bekerja tanpa modifikasi fungsional.

## 2. Logo — rekonstruksi master seal

File PNG logo pada kedua repo ternyata **korup/terpotong** (header PNG mendeklarasikan
IDAT 14.661 byte, file hanya berisi ±5.250 byte — gambar tak pernah utuh). Karena itu
master seal **direkonstruksi sebagai SVG vektor presisi**:

- Sumber komposisi: LOGO-MASTER-PHILOSOPHY v1.0 (komposisi terkunci, tidak diubah):
  1) badge bundar cincin luar Emerald + cincin dalam Gold, 2) wordmark busur atas
  "RA AL MUNAWWAROH" (double-W, tanpa hyphen), 3) buku terbuka di pusat, 4) sepasang
  ornamen botanical/flame hijau-emas simetris, 5) wording bawah "TUNAS ISLAMI".
- Palet: Brand Standards v1.0 — Forest Emerald #034C35, Deep Botanical Green #075B3F,
  Living Leaf Green #519A42, Warm Gold #E3A31D, Highlight Gold #F2B62C, White,
  Ivory Cream #F7F3E9.
- Bonus: sekarang tersedia **master vektor editable** (`assets/img/logo-master.svg`) —
  menjawab catatan §10 Brand Standards ("editable vector master still required").
- Varian baru `logo-putih.png` (reversed, emas + ivory) untuk footer emerald — sesuai
  §5 Brand Standards tentang reversed derivative pada latar gelap.
- Ekspor PNG pada **jalur yang sama** dengan sebelumnya (§7 Brand Standards):
  logo-resmi.png (latar putih), logo-resmi-transparan.png, logo-mark.png,
  logo-mark-transparan.png, favicon-32.png, favicon-192.png, apple-touch-icon-180.png.

## 3. Sistem desain — omnibrand.css v3 "Taman Terang"

- Token warna diganti ke palet Brand Standards v1.0 (sebelumnya v0.1:
  Emerald #07594F / Champagne Gold #D4B16A / Sage #91B5A6).
- Emas tetap dekoratif; teks kecil selalu hijau tua (kontras aman).
- Tipografi premium **self-hosted** (nol CDN, tetap nyaman di 3G):
  Fraunces 600/700/900 untuk display/headline, Plus Jakarta Sans 400–800 untuk UI
  (woff2 ±120 KB total, `font-display: swap`).
- Aurora latar dirombak: radial glow hijau-emas lembut + bintang kelip halus.
- Kartu kaca (glass) dengan border emas saat hover; tombol dengan gradien
  emerald→gold animatif; orbit hero dengan seal resmi di pusat; footer emerald
  dengan seal reversed + garis emas; KPI, tabel, grafik, sertifikat, dokumen
  berkop, chat, matriks risiko, e-book — semuanya diselaraskan.
- Aksesibilitas: focus ring konsisten, `prefers-reduced-motion` dihormati,
  kontras teks ditingkatkan (teks inti #0E3328 di atas ivory #F7F3E9).

## 4. Perbaikan fungsional kecil (bugfix)

1. **Roadmap 99 — "Upgrade Berikutnya"**: langkah BERJALAN dengan jadwal lampau
   tertimpa status TERTINGGAL sehingga kartu salah menampilkan "Seluruh 99 langkah
   telah selesai" (padahal 1/99). Kini langkah non-SELESAI pertama selalu tampil,
   lengkap dengan status (TERTINGGAL/TERJADWAL/BERJALAN).
2. **Chip Siklus MUNAWAROH**: spasi antara kata Inggris dan terjemahannya
   (OBSERVE · Amati) via CSS, tanpa mengubah markup JS.
3. **Orbit mobile**: chip zona tidak lagi terpotong tepi layar pada ≤560px;
   brand navbar kini rapi di layar sempit.
4. **SEO & metadata**: judul (typo "Cerdek" → diperbaiki), deskripsi baru
   "TK Islam Berwawasan Internasional", `theme-color` #034C35, dan JSON-LD
   schema.org `School` (nama, slogan TUNAS ISLAMI, alamat, logo).

## 5. Grafik internal

17 warna hex pada grafik SVG vanilla (Zona Kepala & Guru: tren kehadiran,
observasi per dimensi, sebaran kelas) diselaraskan ke palet v1.0.

## 6. Instalasi & deployment

- **Tidak ada perubahan cara instalasi.** Ikuti `PANDUAN-INSTALASI-CPANEL.txt`.
- Produksi (cPanel): set `$DB_DRIVER = 'mysql'` di `config.php`, buat database,
  buka `install.php` sekali, lalu HAPUS file tersebut.
- Demo/uji lokal: `$DB_DRIVER = 'sqlite'` (dipakai di lingkungan uji sandbox ini).
- Akun demo seed: `kepala/munawwaroh26` · `rina/rina2026` · `fitri/fitri2026`;
  Zona Keluarga: Aisyah Putri + `MUNA26`, Maryam Azka + `AZKA63`.

## 7. Berkas yang berubah

- `assets/css/omnibrand.css`  — ditulis ulang penuh (v3), selector dipertahankan
- `assets/img/*`              — 7 PNG resmi dirender ulang + `logo-master.svg` + `logo-putih.png`
- `assets/fonts/*`            — BARU: 8 woff2 self-hosted
- `assets/js/app.js`          — hanya warna hex grafik (17 nilai)
- `index.php`                 — head/SEO/JSON-LD, subtitle navbar, footer logo reversed,
                                tint seksi, logika "Upgrade Berikutnya"
- `README.md`                 — versi & ringkasan re-brand v1.9.0

## 8. Disiplin brand yang tetap dijaga

- Komposisi seal tidak diubah, tidak ada tambahan simbol/teks di dalam master.
- Emas tidak dipakai sebagai warna teks kecil.
- Jalur aset tidak diubah agar tidak ada referensi rusak (§7 Brand Standards).
- Derivatif kecil (favicon) adalah aset teknis, bukan logo alternatif.

---

## 9. Pembaruan v1.9.1 — Logo Final Resmi dari Pemilik Brand

Artwork final yang disetujui pemilik (PNG 1254×1254, latar putih) kini menjadi
**satu-satunya logo resmi** di seluruh sistem, menggantikan seal hasil rekonstruksi:

- **Ekstraksi transparansi** dilakukan dengan flood-fill komponen dari tepi gambar
  (scipy label) sehingga hanya latar LUAR yang transparan — bidang putih di dalam
  seal tetap utuh sebagai bagian desain terkunci. Tepi dihaluskan tanpa halo.
- Turunan dirender ulang pada **seluruh jalur resmi yang sama** (Brand Standards §7):
  `logo-resmi.png`, `logo-resmi-transparan.png`, `logo-mark.png`,
  `logo-mark-transparan.png`, `favicon-32.png`, `favicon-192.png`,
  `apple-touch-icon-180.png` + `logo-putih.png` (koin putih untuk footer emerald) +
  `logo-resmi-transparan-1024.png` (master resolusi tinggi untuk arsip).
- `logo-master.svg` kini berupa **wrapper SVG dengan PNG 1024 embedded** — referensi
  digital master yang setia artwork. Percobaan vector trace otomatis (potrace per
  layer warna) **ditolak** karena hasil posterize tidak setia pada gradasi emas/daun;
  sesuai §10 Brand Standards, vector master sungguhan tetap menjadi pekerjaan
  produksi tersendiri.
- Perubahan yang sama diterapkan pada repo `ra-al-munawaroh-os`
  (21-BRAND-COMMUNICATION/03-ASSETS/logo + 25-DIGITAL/app-web/assets/img).
