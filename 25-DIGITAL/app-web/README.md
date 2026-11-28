<!-- Aplikasi Web RA AL-MUNAWWAROH OS v1.2.0 | Design by digiman.id (PT Digital Bisnis Manajemen) | Licensing by PT Top Konsultan Internasional (pusatperizinan.com) | Hosting & domain by juraganwebsite.web.id -->

# Aplikasi Web RA AL-MUNAWWAROH OS — v1.2.0

Aplikasi PHP + MySQL murni (tanpa composer, tanpa build step) yang menjalankan
situs publik dan supra-sistem internal RA AL-MUNAWWAROH:
**Zona Anak**, **Zona Guru**, dan **Zona Kepala Sekolah** — dirancang khusus
agar hidup di **shared hosting cPanel** dan mudah dikelola sekolah.

> Domain resmi: **almunawwaroh.web.id** · Nama resmi lembaga: **RA ALMUNAWWAROH**
> Kampung Gunung Guntur, Desa Padasuka, Kec. Sukarame, Kab. Tasikmalaya, Jawa Barat.

## Ringkasan fitur (v1.2.0 — Fase 1 + Fase 2 + Fase 3 Roadmap 99)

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
- 🎨 **Tab Karya**: setujui / anjurkan ulang karya anak (gerbang dua mata).
- 📢 Pengumuman berprioritas & bertarget audiens.
- ⚙ **Tab Akun**: ganti sandi mandiri + praktik aman.

### Zona Kepala Sekolah
- 👑 Dashboard KPI real-time (murid, guru, hadir, bintang, karya, materi).
- 📈 Grafik SVG vanilla: tren kehadiran 10 hari, observasi per dimensi, sebaran kelas.
- 🗧 **Pelacak Roadmap 99** (9 fase, filter, pencarian, tandai selesai).
- 🎨 Persetujuan cepat karya menunggu di beranda.
- 🛡 Daftar periksa audit kepatuhan (RAM-017/020).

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
│   ├── schema.php             # 15 tabel + indeks (MySQL & SQLite)
│   ├── seed.php               # Data awal: guru, siswa, 99 roadmap, materi, doa, karya, RPPH, rapor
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

Panduan lengkap bahasa Indonesia: `PANDUAN-INSTALASI-CPANEL.txt`.

## Kredit

- **Design by** Digiman.id — PT Digital Bisnis Manajemen
- **Licensing by** PT Top Konsultan Internasional — [pusatperizinan.com](https://pusatperizinan.com)
- **Hosting & domain by** Juragan Website — [juraganwebsite.web.id](https://juraganwebsite.web.id)
