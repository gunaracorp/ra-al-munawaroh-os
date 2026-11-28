# CHANGELOG — RA AL-MUNAWAROH OS

Format: versi aplikasi web di `25-DIGITAL/app-web/`.
Roadmap 99 langkah tetap menjadi sumber kebenaran penjadwalan penyempurnaan
(1 langkah setiap 2 hari, dimulai 28 November 2026).

## [1.1.0] — 28 November 2026 (Fase 2: Zona Anak Cerdas)

### Ditambahkan
- **Portofolio Karya anak** (Roadmap #21): tabel `karya`, anak kirim karya
  (judul + emoji + cerita) dari Zona Anak, guru/kepala meninjau
  (terbitkan = lencana 🎨 + 5 bintang; anjurkan ulang = sopan tanpa menghapus).
- **Sertifikat digital** (Roadmap #22): 6 gelar level bintang
  (Sahabat Baru 0 · Penjelajah Cilik 25 · Pemburu Bintang 75 · Ksatria Adab 150 ·
  Bintang Kelas 250 · Legenda Munawwaroh 400). Naik gelar → prestasi 🎓 otomatis
  + sertifikat siap cetak/PDF dengan mode cetak khusus.
- **Kuis Cerdas** (Roadmap #23): penilaian mini tanpa tekanan — 18 soal bank
  (warna, bentuk, berhitung, hijaiyah, adab), 8 ronde per sesi, hasil = bintang.
- **Tab Karya di Zona Guru** + kartu persetujuan cepat di beranda Kepala Sekolah.
- **Rekap kehadiran 7 hari per kelas** di tab Presensi guru.
- **Tab Akun (ganti sandi)** untuk guru & kepala sekolah + panel praktik aman.
- KPI Zona Kepala: jumlah karya terbit & menunggu; tren kehadiran diperluas 10 hari.

### Diperbaiki
- `data_anak`: kolom `isi` materi kini ikut diambil — cerita/lagu sebelumnya
  tampil kosong saat dibuka.
- Gaya kutip SQL konsisten (string memakai kutip tunggal) — aman untuk
  MySQL dengan mode ANSI_QUOTES.
- Logika status roadmap di landing kini konsisten dengan `status_tampil()`
  di api.php (TERTINGGAL / BERJALAN / TERJADWAL).
- Tanggal prestasi anak diformat Indonesia (sebelumnya ISO mentah).
- `simpan_observasi` memvalidasi keberadaan siswa.
- Pengaman null pada `renderRoadmapKepala` bila sesi berakhir di tengah muat.

### Keamanan
- Rate-limit bintang bermain per sesi dipertahankan; batas 2 karya menunggu
  per anak agar antrean tinjauan guru tetap sehat.

## [1.0.0] — 27 November 2026 (Fase 1: Fondasi & Identitas Digital)

- Peluncuran situs publik futuristik ringan + shell aplikasi.
- Zona Anak (login tanpa sandi, 3 permainan, doa harian, cerita, timer layar sehat).
- Zona Guru (presensi, observasi STPPA, materi, pengumuman).
- Zona Kepala Sekolah (KPI, grafik SVG vanilla, roadmap 99, audit).
- Wizard instalasi cPanel 1 klik + 13 tabel MySQL + data awal lengkap.
- Sistem desain omnibrand: spektrum penuh, nol dependensi, GPU-ringan.
