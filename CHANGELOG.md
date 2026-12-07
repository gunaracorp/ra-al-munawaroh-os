# CHANGELOG — RA AL-MUNAWAROH OS

Format: versi aplikasi web di `25-DIGITAL/app-web/`.
Roadmap 99 langkah tetap menjadi sumber kebenaran penjadwalan penyempurnaan
(1 langkah setiap 2 hari, dimulai 28 November 2026).

## [1.4.0] — 28 November 2026 (Fase 5: Kendali Kepala Sekolah)

### Ditambahkan
- **PPDB Online** (Roadmap #41): formulir pendaftaran peserta didik baru langsung
  dari situs publik — seksi Pendaftaran kini ber-tombol "Daftar Online" &
  "Lacak Status". Tabel `ppdb` (no_daftar unik PPDB-2026-00X, profil anak +
  wali, gelombang, status, catatan verifikasi, siswa_id). Validasi ketat
  (usia 3–7 tahun, telepon 9–15 digit, alamat >=10 karakter), honeypot
  anti-bot, batas 3 pendaftaran & 10 pelacakan per sesi.
- **Lacak status mandiri** (publik): pemohon melacak lewat nomor pendaftaran —
  lini masa Tercatat → Diproses → Hasil, catatan verifikasi sekolah, dan
  penanda "sudah menjadi murid". Tanpa akun: nomor pendaftaran = kunci.
- **Verifikasi PPDB di Zona Kepala**: tab baru 📝 PPDB — KPI
  (total/menunggu/diproses/diterima/calon A/B), filter status, kartu
  pendaftar lengkap, alur MENUNGGU → PROSES → DITERIMA/DITOLAK dengan
  catatan verifikasi. **"Diterima" otomatis menciptakan murid aktif** di
  kelas Anggur/Melon lengkap dengan kode keluarga 6 karakter unik (murid
  dengan nama+wali sama dipakai ulang, tanpa duplikasi).
- **Papan Risiko** (Roadmap #53): tabel `risiko` — kode R-01…, kategori
  RAM-020, skor = kemungkinan x dampak (level RENDAH/SEDANG/TINGGI/KRITIS),
  mitigasi, pemilik, tenggat dengan penanda LEWAT, status
  AKTIF/DIMITIGASI/TERTUTUP. Tab baru ⚠ Risiko: KPI, **matriks panas 5×5**
  hitung per sel, sebaran kategori, register lengkap
  (tambah/ubah/tutup/hapus), dan **cetak register risiko resmi** berkop.
- **Laporan Bulanan Otomatis** (Roadmap #52): endpoint menyusun seluruh
  statistik bulan pilihan (YYYY-MM) dari data hidup — kehadiran per hari &
  per kelas, observasi per dimensi STPPA & per guru, sebaran capaian
  BB/MB/BSH/BSB, karya, bintang, prestasi, RPPH, pesan keluarga, PPDB,
  pengumuman, risiko — plus **narasi ringkasan otomatis** dari angka.
  Tab baru 📊 Bulanan: pemilih bulan, KPI, grafik tren/batang, kontribusi
  guru, dan **dokumen cetak laporan bulanan resmi** (bagian A–E + TTD).
- 9 endpoint API baru: `daftar_ppdb`, `lacak_ppdb` (publik), `data_ppdb`,
  `putuskan_ppdb`, `data_risiko`, `simpan_risiko`, `status_risiko`,
  `hapus_risiko`, `laporan_bulanan` (kepala). Total endpoint: 42
  (label `case` unik di `api.php`, terverifikasi hitung ulang).
- Zona Kepala beranda: KPI PPDB (total/menunggu/diterima) & risiko
  (aktif/kritis/lewat tenggat) + kartu peringatan menuju tab terkait.
- Helper baru: `level_risiko()`, `no_daftar_baru()`, `usia_tahun()`,
  konstanta `KATEGORI_RISIKO` & `STATUS_PPDB`.
- Seed: 3 pendaftar PPDB contoh (Faiz menunggu, Naila diproses, Rizky
  diterima) + 5 risiko contoh lintas kategori (ISPA kritis, kebocoran
  data, arus kas SPP lewat tenggat, kaderisasi guru dimitigasi, atap aula).

### Pemeliharaan
- **Migrasi otomatis** `pastikan_fase5()`: instalasi lama v1.3.0 naik kelas
  tanpa sentuhan manual — tabel `ppdb` & `risiko` dibuat bila belum ada
  (aditif & idempoten, data lama tak tersentuh). Berjalan dari `index.php`
  dan `api.php` sekali per proses PHP.
- `install.php`: versi 1.4.0, 19 tabel; README & panduan instalasi disinkron.
- Perbaikan dokumen: rujukan roadmap "Manajemen Guru" diluruskan ke #51
  (semula tertulis #49 pada CHANGELOG 1.3.0).

## [1.3.0] — 28 November 2026 (Fase 4: Zona Keluarga Terhubung)

### Ditambahkan
- **Portal Keluarga** (Roadmap #34): pintu masuk keempat di Portal Cerdas —
  pilih nama anak + **kode keluarga** (kolom baru `siswa.kode_keluarga`,
  6 karakter). Percobaan salah dibatasi 5 kali dengan pembekuan 5 menit;
  satu sesi hanya satu peran (login keluarga menghapus sesi anak/staf).
- **Laporan Harian & Presensi Real-time** (Roadmap #35–#36): beranda keluarga
  menayangkan status kehadiran hari ini begitu guru menandai, riwayat
  10 hari sekolah terakhir, rekap semester (hadir/sakit/izin/alpa + persen),
  bintang & gelar dengan progres menuju level berikutnya.
- **Portofolio Keluarga** (Roadmap #37): catatan observasi guru terbaru
  lengkap dengan capaian BB/MB/BSH/BSB + tindak lanjut, karya (status
  terbit/menunggu/dianjurkan), prestasi, dan pengumuman bertarget keluarga.
- **Pesan Dua Arah** (Roadmap #38): tabel `pesan` — satu benang percakapan
  per anak antara keluarga dan guru; gelembung chat khas tiap sisi,
  lencana jumlah belum-dibaca di kedua zona, penanda "dibaca" otomatis saat
  kotak pesan dibuka, pelindung spam 40 pesan/sesi.
- **Kalender Akademik** (Roadmap #39): tema & sub-tema minggu ini tampil di
  beranda keluarga, ditarik dari RPPH kelompok anak yang sedang berjalan.
- **Akademi Keluarga** (Roadmap #40): 6 artikel pengasuhan terkurasi
  (adab pagi, bermain = belajar, mengelola amarah, jam tidur, bekal sehat,
  mengaji menyenangkan) — jenis materi baru `keluarga`.
- **Rapor Semester Digital** (Roadmap #44): keluarga membaca rapor yang
  **sudah TERBIT saja** — capaian 6 dimensi STPPA + narasi, kehadiran,
  bintang, karya, catatan guru untuk keluarga, dan **cetak rapor resmi**
  berkop sekolah.
- **Manajemen Guru** (Roadmap #51, Zona Kepala Sekolah): tab baru 👩‍🏫 Guru —
  daftar staf + rekap kontribusi 30 hari terakhir (observasi, presensi,
  RPPH, pesan keluarga) per staf.
- 5 endpoint API baru: `login_keluarga`, `data_keluarga`, `kirim_pesan`,
  `baca_pesan`, `pesan_benang`; `data_guru` & `data_kepala` diperluas
  (benang pesan + KPI rapor/pesan/keluarga + rekap staf).
- Zona Guru: tab baru **💬 Pesan** + KPI "Pesan Keluarga Baru" + aksi cepat
  balas pesan. Zona Kepala: KPI baru (Rapor Terbit, Benang Keluarga).
- Seed: kode keluarga tetap per murid (demo `MUNA26`/`AZKA63`), 3 pesan
  contoh dua arah, artikel akademi keluarga.

### Pemeliharaan
- **Migrasi otomatis** `pastikan_fase4()`: instalasi lama v1.2.0 ditingkatkan
  tanpa sentuhan manual — tabel `pesan` dibuat, kolom `kode_keluarga`
  ditambahkan (SQLite `PRAGMA` / MySQL `SHOW COLUMNS`), kode acak unik
  diisi untuk murid yang belum punya. Aditif & idempoten; berjalan sekali
  per proses PHP dari `index.php` dan `api.php`.
- `install.php`: versi 1.3.0, 17 tabel, kode demo keluarga ditampilkan.

## [1.2.0] — 28 November 2026 (Fase 3: Zona Guru Produktif)

### Ditambahkan
- **RPPH Mingguan** (Roadmap #27): tabel `rppm` + `rpph` — susun rencana
  kegiatan harian Senin–Jumat per tema (kelompok, semester, tema, sub-tema).
  Editor 5 hari dengan kegiatan inti dinamis (nama, dimensi STPPA, metode,
  media, menit), status DRAF/FINAL, **salin ke minggu berikutnya** (template
  siap salin), dan **dokumen cetak RPPH resmi** (kop sekolah, identitas,
  tabel per hari, ttd guru & kepala).
- **Portofolio Observasi** (Roadmap #30): satu layar per murid — rekap capaian
  STPPA per dimensi (mode + sebaran), jejak observasi lengkap, karya, prestasi,
  kehadiran semester, bintang; tombol tulis observasi & **cetak portofolio**.
- **Evaluasi Semester Otomatis / Rapor** (Roadmap #31): tabel `laporan` —
  draf disusun otomatis dari observasi (capaian per dimensi), presensi
  (rekap hadir/sakit/izin/alpa + persen), prestasi, karya, dan bintang;
  narasi ramah per dimensi bisa disunting guru; catatan guru untuk keluarga;
  status DRAF → TERBIT (bisa ditarik); **dokumen cetak rapor resmi**.
- Kolom `capaian` (BB/MB/BSH/BSB) + `tindak_lanjut` pada tabel `observasi` —
  form observasi guru kini mencatat tingkat capaian STPPA & rencana tindak
  lanjut (mengalir ke portofolio & rapor).
- 10 endpoint API baru: `simpan_rppm`, `detail_rppm`, `final_rppm`,
  `salin_rppm`, `hapus_rppm`, `portfolio_siswa`, `susun_laporan`,
  `simpan_laporan`, `detail_laporan`, `terbitkan_laporan`.
- Zona Guru: tab baru **🗓 RPPH**, **🗂 Portofolio**, **📊 Rapor**; KPI beranda
  (RPPH minggu ini, rapor tersusun) + aksi cepat baru.
- Seed contoh diperluas: 2 RPPH mingguan (FINAL & DRAF), observasi ber-capaian
  untuk seluruh murid, 2 laporan semester contoh.
- Indeks basis data pada `observasi` & `karya` untuk kueri portofolio cepat.

### Diperbaiki
- `simpan_rppm` hanya menyimpan hari yang berisi — penghitung "hari terisi"
  jujur menghitung hari berisi saja.
- `install.php` mengeksekusi skema multi-pernyataan (tabel + indeks) dengan
  aman untuk MySQL maupun SQLite.
- Fungsi bantu fase semester/tahun ajaran/Senin-minggu dipindah ke
  `includes/functions.php` (aman dari deklarasi kondisional dalam switch).

## [1.1.0] — 28 November 2026 (Fase 2: Zona Anak Cerdas)

### Ditambahkan
- **Portofolio Karya anak** (Roadmap #20): tabel `karya`, anak kirim karya
  (judul + emoji + cerita) dari Zona Anak, guru/kepala meninjau
  (terbitkan = lencana 🎨 + 5 bintang; anjurkan ulang = sopan tanpa menghapus).
- **Sertifikat digital** (Roadmap #21): 6 gelar level bintang
  (Sahabat Baru 0 · Penjelajah Cilik 25 · Pemburu Bintang 75 · Ksatria Adab 150 ·
  Bintang Kelas 250 · Legenda Munawwaroh 400). Naik gelar → prestasi 🎓 otomatis
  + sertifikat siap cetak/PDF dengan mode cetak khusus.
- **Kuis Cerdas** (Roadmap #22): penilaian mini tanpa tekanan — 18 soal bank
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
