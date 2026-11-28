<!-- Aplikasi Web RA AL-MUNAWWAROH OS v1.4.0 | Design by digiman.id (PT Digital Bisnis Manajemen) | Licensing by PT Top Konsultan Internasional (pusatperizinan.com) | Hosting & domain by juraganwebsite.web.id -->

# Aplikasi Web RA AL-MUNAWWAROH OS — v1.4.0

Aplikasi PHP + MySQL murni (tanpa composer, tanpa build step) yang menjalankan
situs publik dan supra-sistem internal RA AL-MUNAWWAROH:
**Zona Anak**, **Zona Guru**, **Zona Keluarga**, dan **Zona Kepala Sekolah** —
dirancang khusus agar hidup di **shared hosting cPanel** dan mudah dikelola sekolah.

> Domain resmi: **almunawwaroh.web.id** · Nama resmi lembaga: **RA ALMUNAWWAROH**
> Kampung Gunung Guntur, Desa Padasuka, Kec. Sukarame, Kab. Tasikmalaya, Jawa Barat.

## Ringkasan fitur (v1.4.0 — Fase 1 + 2 + 3 + 4 + 5 Roadmap 99)

### Zona Anak (ramah anak, tanpa sandi — pilih nama + avatar)
- 🎮 4 permainan: Berhitung Ceria, Hijaiyah Match, Memori Cerdas, **Kuis Cerdas**
  (penilaian mini tanpa tekanan — warna, bentuk, adab, hitung, huruf).
- ⭐ Sistem bintang persisten + **6 gelar level** (Sahabat Baru → Legenda Munawwaroh).
- 🎓 **Sertifikat digital otomatis** saat gelar naik — bisa dicetak / disimpan PDF.
- 🤲 Misi doa harian (6 doa, centang = +1 bintang).
- 📚 Pojok cerita & lagu bernilai.
- 🎨 **Portofolio Karya**: anak kirim karya (judul + emoji + cerita), guru meninjau,
  karya terbit = lencana 🎨 + 5 bintang.
- ⏱ Timer layar sehat 20 menit.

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
- ⚙ **Tab Akun**: ganti sandi mandiri + praktik aman.

### Zona Kepala Sekolah
- 👑 Dashboard KPI real-time (murid, guru, hadir, bintang, karya, rapor terbit,
  benang keluarga, materi, PPDB, risiko).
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
- 🗺 **Pelacak Roadmap 99** (9 fase, filter, pencarian, tandai selesai).
- 🎨 Persetujuan cepat karya menunggu di beranda.
- 🛡 Daftar periksa audit kepatuhan (RAM-017/020).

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

## Struktur file

```
app-web/
├── index.php                  # Shell + landing publik (SEO, server-rendered)
├── api.php                    # Seluruh endpoint AJAX (tidak perlu diedit)
├── config.php                 # SATU-SATUNYA file yang perlu Anda edit
├── install.php                # Wizard instalasi 1 klik (HAPUS setelah selesai)
├── .htaccess                  # Keamanan dasar + blokir file sensitif
├── PANDUAN-INSTALASI-CPANEL.txt  # Panduan bahasa Indonesia untuk pemula
├── includes/
│   ├── db.php                 # PDO dual-driver (MySQL / SQLite demo)
│   ├── schema.php             # 19 tabel + indeks + migrasi otomatis Fase 4 & 5 (MySQL & SQLite)
│   ├── seed.php               # Data awal: guru, siswa, 99 roadmap, materi, doa, karya, RPPH, rapor, pesan, PPDB, risiko
│   └── functions.php          # Helper, level bintang, capaian STPPA, semester, laporan
└── assets/
    ├── css/omnibrand.css      # Sistem desain omnibrand (spektrum penuh, ringan)
    ├── js/app.js              # Logika zona (vanilla JS, nol dependensi)
    └── img/favicon.svg
```

## Teknologi

- **PHP 8.3** (kompatibel 8.1+) · **MySQL/MariaDB** via cPanel · mode **SQLite** untuk uji coba.
- Keamanan: PDO prepared statements, `password_hash`, sesi HttpOnly+SameSite,
  escape semua output, anti-brute-force login, validasi input ketat.
- Performa: nol dependensi front-end, animasi CSS GPU-ringan, nyaman di 3G.

## Mulai cepat (ringkas)

1. Buat database MySQL di cPanel → isi `config.php`.
2. Buka `https://almunawwaroh.web.id/install.php` sekali → hapus file tersebut.
3. Masuk portal: `kepala / munawwaroh26` · `rina / rina2026` · `fitri / fitri2026`.
4. Zona Keluarga (demo): pilih **Aisyah Putri** + kode `MUNA26`, atau
   **Maryam Azka** + kode `AZKA63`.

> **Upgrade dari v1.2.0/v1.3.0?** Cukup timpa file — migrasi skema (tabel `pesan` +
> kolom `kode_keluarga` + tabel `ppdb` & `risiko`) berjalan otomatis saat situs
> dibuka, data lama aman.

Panduan lengkap bahasa Indonesia: `PANDUAN-INSTALASI-CPANEL.txt`.

## Kredit

- **Design by** Digiman.id — PT Digital Bisnis Manajemen
- **Licensing by** PT Top Konsultan Internasional — [pusatperizinan.com](https://pusatperizinan.com)
- **Hosting & domain by** Juragan Website — [juraganwebsite.web.id](https://juraganwebsite.web.id)
