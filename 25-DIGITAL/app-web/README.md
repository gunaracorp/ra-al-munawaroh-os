<!-- Aplikasi Web RA AL-MUNAWWAROH OS v2.0.1 | Design by digiman.id (PT Digital Bisnis Manajemen) | Licensing by PT Top Konsultan Internasional (pusatperizinan.com) | Hosting & domain by juraganwebsite.web.id -->

![Logo resmi RA AL-MUNAWWAROH](assets/img/logo-resmi-transparan.png)

# Aplikasi Web RA AL-MUNAWWAROH OS — v2.0.1

Aplikasi PHP + MySQL murni (tanpa composer, tanpa build step) yang menjalankan
situs publik dan supra-sistem internal RA AL-MUNAWWAROH:
**Zona Anak**, **Zona Guru**, **Zona Keluarga**, dan **Zona Kepala Sekolah** —
dirancang khusus agar hidup di **shared hosting cPanel** dan mudah dikelola sekolah.

> Domain resmi: **almunawwaroh.web.id** · Nama resmi lembaga: **RA ALMUNAWWAROH**
> Kampung Gunung Guntur, Desa Padasuka, Kec. Sukarame, Kab. Tasikmalaya, Jawa Barat.

## Fase 9 — Warisan & Replikasi (v2.0.0, Roadmap #89–#99)

**Sebelas modul penjaga warisan** kini hidup di tab 🏛 **Warisan** Zona Kepala Sekolah:

| # | Modul | Pintu |
| --- | --- | --- |
| #89 | 📦 **Ekspor & Portabilitas Data** — JSON 36 tabel inti + CSV per tabel, tanpa kredensial, tiap unduhan teraudit | Tab Warisan |
| #90 | 🏛 **Arsip Institusi Digital** — garis waktu memori 100 tahun; momen publik tayang di landing | Tab Warisan |
| #91 | 📜 **Piagam Warisan Digital** — 7 pasal lintas generasi, bisa disunting & dicetak | Tab Warisan + landing |
| #92 | 🧳 **Mode Replikasi Sekolah** — paket installer JSON untuk RA lain, nol data anak/staf | Tab Warisan |
| #93 | 📈 **Laporan Dampak Tahunan** — snapshot statistik otomatis + narasi jujur, siap cetak | Tab Warisan |
| #94 | 🎓 **Jejaring Alumni** — daftar publik, kontak terenkripsi AES-256, verifikasi kepala | Landing + Tab Warisan |
| #95 | 🔌 **Open API Mitra** — token hash SHA-256 (tampil sekali), rate limit 120/jam, tanpa PII anak | Tab Warisan |
| #96 | 🏅 **Sertifikasi Mutu Digital** — 8 kriteria + skor keamanan otomatis (80:20), riwayat kuartal | Tab Warisan |
| #97 | 🌍 **Benchmark Internasional** — 10 kartu rujukan selektif + catatan temuan/tindak lanjut | Tab Warisan |
| #98 | 🧠 **Dewan Penasihat Digital** — anggota + notulen rapat ber-rekomendasi | Tab Warisan |
| #99 | 🎯 **Tinjauan Strategis & v2.0** — refleksi tahunan menuju generasi kedua | Tab Warisan |

Endpoint mitra (baca-publik, tanpa data pribadi):
~~~
GET api.php?aksi=mitra_publik
Header: X-Mitra-Token: <token dari Zona Kepala → tab Warisan → API Mitra>
~~~

## Ringkasan fitur (v1.9.0 — Re-Brand Omnibrand v3 "Seal Emerald-Gold")

**Re-Brand Total v1.9.0/v1.9.1 — Omnibrand Design System v3:** seluruh antarmuka kini mengikuti
**Brand Standards v1.0** — Forest Emerald `#034C35`, Deep Botanical Green `#075B3F`,
Living Leaf Green `#519A42`, Warm Gold `#E3A31D`, Highlight Gold `#F2B62C`, dan Ivory
Cream `#F7F3E9`. Logo resmi adalah **artwork final yang disetujui pemilik brand**
(v1.9.1; PNG 1254×1254 → ekstraksi transparansi flood-fill, turunan dirender ulang ke
seluruh jalur PNG resmi + varian koin putih untuk footer + master arsip 1024px;
`assets/img/logo-master.svg` = referensi digital master dalam wadah SVG). Tipografi premium **self-hosted**: Fraunces (display) +
Plus Jakarta Sans (UI) — tetap tanpa CDN pihak ketiga. Grafik SVG internal (Zona Kepala
& Guru) diselaraskan palet baru; perbaikan tampilan "Upgrade Berikutnya" Roadmap 99,
spasi chip Siklus MUNAWAROH, dan responsivitas orbit mobile.

**Fase 8 “Keamanan & Skala” (Roadmap #78–#88) — 11 langkah aktif melindungi data anak:**
🔐 **Login berlapis 2FA** (TOTP RFC 6238 murni PHP + 10 kode cadangan, tanpa API luar) ·
🧩 kontrol akses per peran hingga tingkat endpoint · 🔒 **enkripsi at-rest AES-256** kontak
pendaftar PPDB (migrasi lama otomatis) · 💾 **backup harian** .sql.gz terkompresi via
cron.php token + manajer backup manual · 🧾 **jejak audit** siapa-kapan-apa seluruh aksi
tulis · 🧪 **uji keamanan otomatis** dengan skor 0-100 + rekomendasi perbaikan ·
🤝 **kebijakan privasi anak** publik + persetujuan per anak (FOTO/DATA) + hak
anonimisasi · ⏳ rate limiting lintas sesi di login staf/keluarga/PPDB · 📡 monitoring
kesehatan + titik status publik `status.php` · 🚨 **SOP insiden** runbook · 🔒 HTTPS
penuh + header keamanan modern di `.htaccess`.

**Re-Brand Total "Taman Terang Munawwaroh" (v1.7.0):** seluruh antarmuka kini memakai palet resmi
Brand Standards v0.1 — Emerald #07594F, Champagne Gold #D4B16A, Sage #91B5A6,
Ivory #F7F3E9 — menggantikan tema gelap futuristik. Logo master transparan resmi
dipakai di semua titik (navbar, orbit, portal, 4 zona, sertifikat); footer menjadi
jangkar Emerald dengan aksen emas.

### Zona Anak (ramah anak, tanpa sandi — pilih nama + avatar)
- 🎮 4 permainan: Berhitung Ceria, Hijaiyah Match, Memori Cerdas, **Kuis Cerdas**
  (penilaian mini tanpa tekanan — warna, bentuk, adab, hitung, huruf).
- ⭐ Sistem bintang persisten + **6 gelar level** (Sahabat Baru → Legenda Munawwaroh).
- 🎓 **Sertifikat digital otomatis** saat gelar naik — bisa dicetak / disimpan PDF.
- 🤲 Misi doa harian (6 doa, centang = +1 bintang).
- 📖 **E-book Cerita Interaktif (Fase 6)**: 12 buku digital halaman demi halaman
  dengan tombol **🔊 Bacakan** (Web Speech API), makna di halaman penutup, dan
  +1 bintang per buku per hari.
- 🕌 **Konten Iman & Adab (Fase 6)**: 6 kisah para nabi + 12 adab harian dengan
  bahasa lembut — “Sudah dibaca” otomatis tercatat sebagai capaian.
- 🔬 **Sains Mini Aman (Fase 6)**: 12 eksperimen sederhana (pelangi dalam gelas,
  hujan dalam gelas, magnet, kecambah…) lengkap peringatan keamanan.
- 🎵 **Lagu & Gerak (Fase 6)**: 8 lagu asli + instruksi gerakan per baris.
- 🌱 **Kebun Ceria (Fase 6)**: tanam bibit pilihan, siram harian (1× per hari),
  5 tahap tumbuh, panen +3⭐, doa syukur +2⭐, lalu mulai siklus baru.
- 📔 **Capaian Otomatis dari Bermain (Fase 6)**: jejak bermain anak (e-book,
  kisah, sains, lagu, kebun) tersimpan sebagai capaian — sekali per konten per hari.
- 🎨 **Portofolio Karya**: anak kirim karya (judul + emoji + cerita), guru meninjau,
  karya terbit = lencana 🎨 + 5 bintang.
- ⏱ Timer layar sehat 20 menit.
- 🌐 **Multi-bahasa (Fase 7 — #73)**: antarmuka Zona Anak bertahap dalam
  4 bahasa — Indonesia, Sunda, Arab (mode RTL), dan Inggris — pilihan
  tersimpan per perangkat.

### Zona Guru (login aman)
- ✅ Presensi 1-sentuh per murid + **rekap kehadiran 7 hari per kelas**.
- 📓 Observasi 6 dimensi STPPA dengan bintang adab + **tingkat capaian
  BB/MB/BSH/BSB & tindak lanjut** (mengalir ke portofolio dan rapor).
- 🗓 **RPPH Mingguan (Fase 3)**: susun rencana harian Senin–Jumat per tema,
  kegiatan inti ber-dimensi STPPA, status DRAF/FINAL, salin ke minggu
  berikutnya, dan cetak dokumen RPPH resmi.
- 🗂 **Portofolio Observasi (Fase 3)**: rekap capaian per murid + jejak
  observasi, karya, prestasi, kehadiran — siap dicetak.
- 📊 **Rapor Semester (Fase 3)**: evaluasi 6 dimensi + kehadiran disusun
  otomatis, narasi bisa disunting, terbit/tarik, cetak rapor resmi.
- 💬 **Pesan Dua Arah (Fase 4)**: satu benang per anak — balas keluarga dari
  Zona Guru, lencana belum-dibaca, chat terjaga dalam sistem sekolah.
- 🎨 **Tab Karya**: setujui / anjurkan ulang karya anak (gerbang dua mata).
- 📢 Pengumuman berprioritas & bertarget audiens.
- ⚙ **Tab Akun**: ganti sandi mandiri + **aktifasi 2FA mandiri (Fase 8)** + praktik aman.
- 🗺 **Tab Kurikulum (Fase 6)**: peta tematik 40 minggu (minggu berjalan
  disorot, dua semester), **Bank 100+ Aktivitas** (108 aktivitas terkurasi,
  filter kategori & status), dan form **Tambah Aktivitas** yang masuk antrean
  kurasi pakar PAUD (alur dua mata RAM-014).
- 🤖 **Tab AI Pendamping (Fase 7)**: empat kartu pendamping — **Asisten Jurnal
  Guru (#67)**: poin kasar → draf narasi observasi yang bisa disunting dan
  langsung disimpan; **Ringkasan Mingguan (#68)**: tiga kalimat dari data nyata;
  **Sinyal Dini Lembut (#71)**: pola dukungan per kelas tanpa melabeli anak;
  **Rekomendasi Aktivitas Personal (#70)**: padanan dimensi perlu rangsangan +
  minat bermain dari bank aktivitas; plus **Draf AI Saya** — ajukan review /
  hapus dengan jejak status (DRAF → MENUNGGU → DISETUJUI/DITOLAK).

### Zona Kepala Sekolah
- 👑 Dashboard KPI real-time (murid, guru, hadir, bintang, karya, rapor terbit,
  benang keluarga, materi, PPDB, risiko, **kurasi menunggu**, **aktivitas terkurasi**).
- 📈 Grafik SVG vanilla: tren kehadiran 10 hari, observasi per dimensi, sebaran kelas.
- 📝 **PPDB Online (Fase 5 — #41)**: formulir pendaftaran publik di landing
  (nama anak, lahir, kelompok, wali, telepon, alamat) → nomor pendaftaran
  PPDB-2026-00X → **lacak status mandiri**; Zona Kepala memverifikasi
  (MENUNGGU → PROSES → DITERIMA/DITOLAK) dan pendaftar diterima
  **otomatis menjadi murid** dengan kode keluarga.
- 📊 **Laporan Bulanan Otomatis (Fase 5 — #52)**: satu klik menyusun statistik
  bulan pilihan — kehadiran per hari & per kelas, observasi per dimensi & guru,
  capaian BB/MB/BSH/BSB, karya, bintang, pesan keluarga, PPDB, risiko —
  lengkap dengan narasi otomatis dan **dokumen cetak berkop**.
- ⚠ **Papan Risiko (Fase 5 — #53)**: register risiko RAM-020 — matriks panas
  5×5 (kemungkinan × dampak), level RENDAH/SEDANG/TINGGI/KRITIS, pemilik &
  tenggat (penanda lewat), status AKTIF/DIMITIGASI/TERTUTUP, cetak register resmi.
- 👩‍🏫 **Manajemen Guru (Fase 4 — #51)**: data staf + rekap kontribusi 30 hari
  (observasi, presensi, RPPH, pesan keluarga) per staf.
- 🧬 **Kurasi Pakar PAUD (Fase 6 — #64)**: tab ✅ Kurasi — antrean lintas jenis
  (aktivitas, islami, sains, e-book, lagu), keputusan **Kurasi & Terbitkan** atau
  **Minta Perbaikan** ber-catatan; konten belum dikurasi tidak pernah tampil
  di Zona Anak. Laporan bulanan kini juga merangkum kurikulum & capaian bermain.
- 🗺 **Pelacak Roadmap 99** (9 fase, filter, pencarian, tandai selesai).
- 🎨 Persetujuan cepat karya menunggu di beranda.
- 🛡 Daftar periksa audit kepatuhan (RAM-017/020).
- 🔐 **Pusat Keamanan & Skala (Fase 8)**: tab khusus — skor uji keamanan otomatis
  (9 butir berbobot + perbaikan), status layanan (basis data, uptime dari riwayat
  cron, backup terakhir, ruang disk), manajer backup (buat/unduh/hapus, retensi 14
  berkas), **jejak audit** dengan pencarian + paginasi + rekap aksi, **persetujuan
  privasi per anak** (FOTO publik / DATA portal) + hak anonimisasi, dan ringkasan
  SOP insiden.
- 🤖 **Tab AI Pendamping (Fase 7)**: **Antrean Review Konten AI (#74)** —
  gerbang manusia: konten AI baru tayang di Zona Keluarga setelah disetujui
  (kembalikan ber-catatan bila perlu perbaikan); **Prediksi Kehadiran (#75)** —
  pola 28 hari per hari sekolah + saran penjadwalan; **Piagam AI Etis (#76)** —
  enam pasal berdampingan dengan datanya; **Audit AI Berkala (#77)** — enam
  gerbang pemeriksaan otomatis (lokal, minimisasi data, tanpa label, gerbang
  review, FAQ terkurasi, audit kuartalan) dengan skor 0–100 + register kuartal.

### Zona Keluarga (Fase 4 — kode keluarga dari sekolah)
- 👨‍👩‍👧 **Portal Keluarga**: pilih nama anak + kode keluarga 6 karakter
  (anti-brute-force 5x salah → beku 5 menit; satu sesi satu peran).
- 🏠 **Laporan Harian**: status kehadiran real-time saat guru menandai,
  riwayat 10 hari sekolah, rekap semester + persen, bintang & gelar.
- 🗓 **Tema Minggu Ini** ditarik otomatis dari RPPH kelompok anak.
- 🗂 **Portofolio keluarga**: catatan observasi guru + capaian BB/MB/BSH/BSB
  & tindak lanjut, karya, prestasi, pengumuman keluarga.
- 💬 **Pesan dengan guru**: chat dua arah dengan lencana belum-dibaca.
- 📊 **Rapor Semester Digital**: hanya rapor TERBIT — capaian 6 dimensi +
  narasi, catatan guru, dan cetak rapor resmi berkop sekolah.
- 📚 **Akademi Keluarga**: 6 artikel pengasuhan & adab di rumah.
- 🏡 **Aktivitas Rumah (Fase 6)**: aktivitas “di rumah” terkurasi sesuai kelompok
  usia Ananda (diferensiasi 3 tingkat — Pemula/Sesuai Usia/Menantang) + **jejak
  capaian bermain** yang tercatat otomatis dari Zona Anak.
- 💬 **FAQ Pintar (Fase 7 — #69)**: tanya-jawab 24/7 dari basis pengetahuan
  terkurasi sekolah (14 entri: PPDB, Sekolah, Keluarga, Kesehatan) — jawaban
  cocok ditampilkan dengan persentase, arahkan ke Pesan bila tak cocok.
- ✨ **Kabar Kelas Minggu Ini (Fase 7)**: ringkasan AI milik kelas Ananda yang
  SUDAH disetujui Kepala Sekolah tampil di beranda Zona Keluarga — bukti
  gerbang manusia berjalan end-to-end.

## Struktur file

```
app-web/
├── index.php                  # Shell + landing publik (SEO, server-rendered)
├── api.php                    # Seluruh endpoint AJAX (tidak perlu diedit)
├── config.php                 # SATU-SATUNYA file yang perlu Anda edit
├── install.php                # Wizard instalasi 1 klik (HAPUS setelah selesai)
├── cron.php                   # Tugas otomatis (token): backup harian + cek kesehatan
├── status.php                 # Titik status publik utk pemantau eksternal (UptimeRobot)
├── .htaccess                  # HTTPS + header keamanan + blokir file sensitif
├── PANDUAN-INSTALASI-CPANEL.txt  # Panduan bahasa Indonesia untuk pemula
├── SOP-INSIDEN-KEAMANAN.txt   # Runbook respons insiden keamanan (Fase 8)
├── includes/
│   ├── db.php                 # PDO dual-driver (MySQL / SQLite demo)
│   ├── schema.php             # 46 tabel + indeks + migrasi otomatis Fase 4-9 (MySQL & SQLite)
│   ├── seed.php               # Data awal: guru, siswa, 99 roadmap, materi, doa, karya, RPPH, rapor, pesan, PPDB, risiko, peta tema, 108 aktivitas, kisah & adab, sains, e-book, lagu, FAQ, persetujuan privasi
│   ├── functions.php          # Helper, level bintang, capaian STPPA, semester, laporan
│   ├── keamanan.php           # Fase 8: TOTP 2FA, enkripsi AES-256, jejak audit, rate limit, backup, kesehatan, skor keamanan, privasi anak
│   └── ai.php                 # Mesin Munawaroh AI — 100% lokal: draf jurnal, ringkasan, rekomendasi, sinyal dini, FAQ matcher, chatbot PPDB, prediksi, audit
│   # v2.0.0 (Fase 9): +11 tabel warisan & 20 endpoint — arsip, piagam, alumni,
│   # mitra, mutu, benchmark, dampak, dewan, tinjauan, ekspor, replikasi
└── assets/
    ├── css/omnibrand.css      # Sistem desain "Taman Terang" v3 — palet resmi Brand Standards v1.0
    │                          #   (Forest Emerald/Botanical/Leaf/Warm Gold/Ivory) + font self-hosted
    ├── js/app.js              # Logika zona (vanilla JS, nol dependensi)
    ├── fonts/                 # Fraunces 600/700/900 + Plus Jakarta Sans 400–800 (woff2, self-hosted)
    └── img/                   # Logo master SVG + seal PNG: transparan, print, reversed footer,
                               # favicon 32/192, apple-touch-icon 180
```

## Teknologi

- **PHP 8.3** (kompatibel 8.1+) · **MySQL/MariaDB** via cPanel · mode **SQLite** untuk uji coba.
- Keamanan: PDO prepared statements, `password_hash`, sesi HttpOnly+SameSite,
  escape semua output, validasi input ketat — diperkuat **Fase 8**: 2FA TOTP,
  enkripsi AES-256 at-rest, jejak audit penuh, rate limiting lintas sesi,
  backup harian, HTTPS + header keamanan (HSTS, CSP, nosniff, frame-deny).
- **AI Pendamping 100% lokal (Fase 7)**: heuristik NLP di server sekolah —
  tanpa API pihak ketiga, tanpa composer, tanpa data anak keluar sekolah.
- Performa: nol dependensi front-end, animasi CSS GPU-ringan, nyaman di 3G.

## Autodeploy cPanel (v1.9.3 — pola komprenusa, 3 TIER + rollback)

Setiap push ke `main` kini tayang otomatis di `almunawwaroh.web.id` tanpa
upload zip — infrastruktur identik dengan repo `gunaracorp/komprenusa`:

- **TIER 1** — `.cpanel.yml` di akar repo: cPanel → Git Version Control →
  "Deploy from HEAD" (menjalankan `.cpanel/deploy.sh`).
- **TIER 2** — cron cPanel 15 menit: `.cpanel/autopull.sh` menarik commit
  baru lalu deploy otomatis.
- **TIER 3** — GitHub Actions `.github/workflows/cpanel-deploy.yml`:
  memicu deploy cPanel (UAPI) saat push, non-fatal bila secrets kosong.
- **Rollback 1-klik** — `.cpanel/rollback.sh` memulihkan 1 dari 5 arsip
  rilis otomatis di `~/ra-almunawwaroh-releases/`.

deploy.sh v2 **tidak pernah** menimpa `config.php` yang sudah disunting pemilik,
`data/backup/`, `data/*.sqlite*`, dan tidak menghidupkan kembali `install.php`
yang sudah dihapus. Khusus config template placeholder (penanda
`passwordDatabaseAnda`) dipasang/diperbarui otomatis dari repo, dan bila basis
data belum terpasang, `php install.php --pasang` dijalankan sekali otomatis.
Panduan lengkap: `PANDUAN-DEPLOY-cPanel.txt`.

## Mulai cepat (ringkas)

> **Sejak v2.0.1, config.php sudah terisi produksi** (database cPanel
> almunawwarohweb_database, kunci enkripsi, token cron) dan autodeploy
> cPanel memasang konfigurasi + menginstal basis data otomatis
> (`deploy.sh` v2 + `php install.php --pasang`). Semua akun & kode tercatat
> di **`AKUN-DEFAULT.txt`** (repo privat — jangan dibuat publik).

Alur otomatis di hosting:
1. Push ke `main` → deploy cPanel (TIER 1/2/3) menarik rilis baru.
2. Bila config server masih template → config produksi dipasang otomatis.
3. Bila basis data belum terpasang → `php install.php --pasang` berjalan
   sekali (46 tabel + data awal), lalu `install.php` dihapus dari server.
4. Verifikasi: `https://almunawwaroh.web.id/status.php` →
   `{"status":"ok","db":true,"versi":"2.0.1"}`.
5. Masuk portal: `kepala / munawwaroh26` · `rina / rina2026` ·
   `fitri / fitri2026` · `dedi / dedi2026` (selengkapnya di
   `AKUN-DEFAULT.txt`; kode keluarga demo `MUNA26` / `AZKA63`).

Instalasi manual (bila diperlukan):
1. Buat database MySQL di cPanel → isi `config.php`.
2. Buka `https://almunawwaroh.web.id/install.php` sekali → hapus file tersebut.

> **Upgrade dari v1.2.0–v1.9.3?** Cukup timpa file — migrasi skema (tabel `pesan` +
> kolom `kode_keluarga` + tabel `ppdb` & `risiko` + 8 tabel Fase 6 + 3 tabel
> Fase 7: `faq`, `ai_keluaran`, `audit_ai` + 5 tabel Fase 8: `dua_faktor`,
> `jejak_audit`, `pembatas_rate`, `catatan_backup`, `persetujuan_privasi` +
> 11 tabel Fase 9 Warisan & Replikasi + sinkronisasi status Roadmap 99 #1–#88
> menjadi SELESAI + enkripsi otomatis kontak PPDB lama) berjalan otomatis saat
> situs dibuka, data lama aman. Lalu pasang 2FA + cron backup (PANDUAN bagian Keamanan Lanjutan).

Panduan lengkap bahasa Indonesia: `PANDUAN-INSTALASI-CPANEL.txt`.

## Kredit

- **Design by** Digiman.id — PT Digital Bisnis Manajemen
- **Licensing by** PT Top Konsultan Internasional — [pusatperizinan.com](https://pusatperizinan.com)
- **Hosting & domain by** Juragan Website — [juraganwebsite.web.id](https://juraganwebsite.web.id)
