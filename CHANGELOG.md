# CHANGELOG — RA AL-MUNAWAROH OS

Format: versi aplikasi web di `25-DIGITAL/app-web/`.
Roadmap 99 langkah tetap menjadi sumber kebenaran penjadwalan penyempurnaan
(1 langkah setiap 2 hari, dimulai 28 November 2026).

## [1.5.0] — 8 Desember 2026 (Fase 6: Kurikulum & Konten, Roadmap #56–#66)

### Ditambahkan
- **Peta Kurikulum Tematik** (Roadmap #56): tabel `peta_tema` — 40 minggu efektif
  satu tahun ajaran (20 minggu per semester: Diriku, Keluargaku, Sekolahku,
  Kebiasaan Sehat, Lingkunganku, Profesi, Kendaraan, Alam Semesta, Binatang,
  Tanaman, Musik & Gerak, Kisah Para Nabi, Budaya Sunda, dst.), tiap minggu
  terhubung fokus dimensi STPPA + capaian pembelajaran + emoji. Minggu berjalan
  dihitung otomatis dari Senin pertama Juli (`minggu_kurikulum_aktif()`).
- **Bank 100+ Aktivitas** (Roadmap #57): tabel `aktivitas` — **108 aktivitas
  terkurasi** pada 9 kategori (Iman & Adab, Bahasa, Numerasi, Sains, Seni,
  Motorik Halus, Motorik Kasar, Alam & Lingkungan, Sosial & Emosi), berkelompok
  usia (A/B/semua), berdimensi STPPA, 60 di antaranya ber-tanda "di rumah"
  sehingga tampil di Zona Anak & Zona Keluarga.
- **Konten Iman & Adab** (Roadmap #58): tabel `konten_islami` — 6 kisah para
  nabi (Adam, Nuh, Ibrahim, Yusuf, Musa, Yunus) + 12 adab harian (makan, tidur,
  kamar mandi, bersin, bicara, orang tua, guru, salam, rumah, pamit, izin masuk,
  teman sakit) dengan hikmah dan bahasa lembut.
- **Sains Mini Aman** (Roadmap #59): tabel `sains_mini` — 12 eksperimen sederhana
  (pelangi dalam gelas, hujan dalam gelas, tenggelam/mengapung, magnet, listrik
  statis, bayangan senter, perahu kertas, es, kecambah botol, sikat gigi cangkang
  telur, telepon gelas, susu warna) selalu dengan kolom peringatan keamanan.
- **E-book Cerita Interaktif** (Roadmap #60): tabel `ebook_cerita` — 12 buku
  digital 6 halaman ([emoji, teks] JSON) berlatar kampung Sunda: Kancil Cerdik,
  Semut Suli, Titipan Tujuh Kurma, Bintang Kecil Takut Gelap, Ikan Emas, Pohon
  Mangga, Anak Kambing, Hujan Pertama, Mainan Kembali, Kicau Cilik, Hari Naik
  Kelas, Doa Si Kecil di Masjid. Pembaca halaman demi halaman + tombol **🔊
  Bacakan** (Web Speech API id-ID) + makna di halaman penutup.
- **Permainan Numerasi Konkret** (Roadmap #61): terwujud lewat kategori Numerasi
  (12 aktivitas konkret pola/bentuk/ukuran) di bank aktivitas + lagu "Berhitung
  Bintang Tujuh" di bank lagu.
- **Proyek Alam & Kebun** (Roadmap #62): tabel `kebun` per anak — pilih bibit
  (Bayam, Kangkung, Timun, Tomat Ceri, Cabai Kecil, Bunga Matahari), 5 tahap
  tumbuh (bibit → tunas → rimbun → siap panen → dipanen), siram 1× per hari
  (tahap naik tiap 2 siraman), panen +3⭐, doa syukur +2⭐, siklus tanam ulang.
- **Musik & Seni Digital** (Roadmap #63): tabel `bank_lagu` — 8 lagu asli ramah
  anak (Salam Pagi Ceria, Aku Anak Sholeh, Cuci Tangan Ceria, Tanam Sayur,
  Hujan Turun, Berhitung Bintang Tujuh, Nama-Nama Sahabatku, Sampai Jumpa)
  dengan lirik per baris + instruksi gerakan per baris.
- **Kurasi Pakar PAUD** (Roadmap #64): kolom kurasi (`kurasi`, `kurasi_oleh`,
  `kurasi_catatan`, `kurasi_tanggal`) di kelima tabel konten + tab ✅ Kurasi di
  Zona Kepala — antrean lintas jenis, keputusan **DIKURASI** (terbit untuk anak)
  atau **DITOLAK** (kembali perlu perbaikan ber-catatan). Alur dua mata RAM-014:
  tambahan guru masuk antrean; tambahan kepala langsung terkurasi. Konten belum
  dikurasi **tidak pernah tampil** di sisi anak (dijamin di tiap endpoint).
- **Capaian Otomatis dari Bermain** (Roadmap #65): tabel `capaian_bermain` —
  jejak bermain anak (EBOOK/KISAH/ADAB/SAINS/LAGU/AKTIVITAS/KEBUN) tercatat
  sendiri saat konten selesai, +1 bintang sekali per konten per hari (idempoten
  via `catat_capaian()`; capaian bebas dibatasi 6/hari). Jejak tampil di Zona
  Keluarga (Aktivitas Rumah) dan dihitung di Laporan Bulanan.
- **Diferensiasi Tahap** (Roadmap #66): kolom `tingkat` (1 Pemula 🌱, 2 Sesuai
  Usia ⭐, 3 Menantang 🚀) di seluruh konten + label pil warna di Zona Anak,
  Guru, Keluarga; aktivitas "di rumah" difilter otomatis sesuai kelompok usia anak.
- **Tab 🗺 Kurikulum di Zona Guru**: KPI minggu aktif & bank aktivitas, kartu
  tema minggu berjalan, modal **peta setahun 40 minggu** (2 semester, minggu
  berjalan disorot), daftar bank aktivitas dengan filter kategori & status, dan
  form **Tambah Aktivitas** (10 kolom tervalidasi) yang masuk antrean kurasi.
- **Tab 🏡 Aktivitas Rumah di Zona Keluarga**: jejak capaian bermain Ananda +
  daftar aktivitas "di rumah" sesuai kelompok usia, dengan modal langkah
  kegiatan, alat & bahan, capaian yang diharapkan, dan tips pengasuhan.
- **Tab ✅ Kurasi di Zona Kepala**: KPI antrean, filter per jenis (5 jenis),
  keputusan ber-catatan; beranda kepala menambah KPI 🧬 Menunggu Kurasi &
  🧩 Aktivitas Terkurasi + kartu peringatan antrean kurasi.
- **Zona Anak baru 5 tab**: 📖 Baca (e-book + koleksi materi sekolah), 🕌 Iman
  (kisah & adab), 🔬 Sains, 🎵 Lagu, 🌱 Kebun — beranda anak menambah kartu
  E-book & Kebun Ceria.
- **Laporan Bulanan** kini menyertakan bagian kurikulum: aktivitas terkurasi,
  konten menunggu kurasi, capaian bermain bulan itu, minggu peta tematik — dan
  narasi otomatis menambahkan kalimat kurikulum.
- 7 endpoint API baru: `data_kurikulum`, `simpan_aktivitas` (guru/kepala),
  `kurasi_konten` (kepala), `data_konten_anak`, `selesai_konten`, `aksi_kebun`
  (anak), `aktivitas_rumah` (keluarga). Total endpoint: 49 (label `case` unik).
- Helper baru: `KATEGORI_AKTIVITAS`, `label_tingkat()`, `STATUS_KURASI`,
  `TAHAP_KEBUN`, `TANAMAN_KEBUN`, `catat_capaian()`, `jejak_capaian()`,
  `minggu_kurikulum_aktif()`; payload `data_guru` menambah blok `kurikulum`,
  `data_kepala` menambah KPI kurasi + `tema_minggu`.

### Pemeliharaan
- **Migrasi otomatis** `pastikan_fase6()`: instalasi lama v1.2.0–v1.4.0 naik
  kelas tanpa sentuhan manual — 8 tabel Fase 6 dibuat bila belum ada (perintah
  CREATE TABLE + CREATE INDEX dipisah aman untuk PDO MySQL), konten statis
  (peta 40 minggu, 108 aktivitas, 18 konten islami, 12 sains, 12 e-book, 8
  lagu) diisi bila tabel masih kosong. Aditif & idempoten, data lama aman.
  Berjalan dari `index.php` dan `api.php` sekali per proses PHP.
- `install.php`: versi 1.5.0, 27 tabel; README & panduan instalasi disinkron.
- Perbaikan penomoran rujukan roadmap pada komentar Fase 6: Peta Kurikulum
  kini tepat #56 (semula #54), mengikuti penomoran `langkah_99()` yang sama
  dengan konvensi CHANGELOG (#41 PPDB, #51 Guru, #52 Laporan, #53 Risiko).

### Diuji
- Instalasi baru SQLite: 27 tabel, seed konten Fase 6 lengkap (40/108/18/12/
  12/8), semua konten MENUNGGU tidak pernah muncul di endpoint anak.
- Alur lengkap: anak selesai e-book (+1⭐, ulangan hari sama idempoten), tanam
  → siram (+1⭐) → siram ulang hari sama ditolak, guru mengajukan aktivitas
  (MENUNGGU), kepala mengurasi (DIKURASI), aktivitas muncul di Zona Anak &
  Zona Keluarga, keluarga membaca aktivitas rumah, laporan bulanan memuat
  bagian kurikulum.
- Simulasi upgrade: tabel Fase 6 dihapus dari basis data lama → dibuka lagi →
  seluruh tabel & konten pulih otomatis lewat migrasi.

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
