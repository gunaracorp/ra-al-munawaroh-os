# CHANGELOG — RA AL-MUNAWAROH OS

Format: versi aplikasi web di `25-DIGITAL/app-web/`.
Roadmap 99 langkah tetap menjadi sumber kebenaran penjadwalan penyempurnaan
(1 langkah setiap 2 hari, dimulai 28 November 2026).

## [2.0.1] — 27 Desember 2026 (Konfigurasi produksi & instalasi otomatis cPanel)

### Ditambahkan
- **`config.php` produksi terisi penuh**: database cPanel
  (`almunawwarohweb_database` / `almunawwarohweb_user`), kunci enkripsi
  AES-256 `$RA_KUNCI` (64 hex, dibuat acak & tercatat), dan `$CRON_TOKEN`
  backup harian — tidak ada lagi placeholder; situs siap hidup tanpa
  penyuntingan manual.
- **Instalasi otomatis di hosting**: `install.php` kini punya mode CLI
  (`php install.php --pasang`) — memasang 46 tabel + seluruh data awal
  tanpa browser, idempoten, menulis penanda `data/.terpasang`.
- **`deploy.sh` v2**: setelah rsync, deploy otomatis (a) memasang
  `config.php` produksi bila config server masih template placeholder
  (penanda `passwordDatabaseAnda`) atau hilang — config hasil editan
  pemilik tidak pernah ditimpa; (b) menjalankan `php install.php --pasang`
  sekali bila basis data belum terpasang; (c) menghapus `install.php`
  dari server setelah sukses. Alur push → deploy → import data kini
  berjalan **tanpa sentuhan manusia** (TIER 1/2/3 tetap sama).
- **`AKUN-DEFAULT.txt`** — register kredensial lengkap (database, 4 akun
  staf, kode keluarga seluruh 14 murid demo, kunci enkripsi, token cron,
  token GitHub, panduan instalasi otomatis, checklist keamanan). Berkas
  `.txt` tidak ikut ter-deploy ke public_html (rsync excludes + blokir
  `.htaccess`) — hanya ada di repo privat.

### Diperbaiki
- Diagnosa `db:false` pada almunawwaroh.web.id: penyebabnya config server
  masih template placeholder (deploy v1 tidak pernah menyalin config.php).
  v2.0.1 menutup akar masalah tersebut dengan pasangan config produksi +
  auto-fix di deploy.sh.
- **Bug data lama `sistem_dunia`**: seed sejak v1.0.0 kehilangan kolom
  `kekuatan` (teks adaptasi tertukar dengan emoji → kartu "10 Sistem Dunia"
  menampilkan emoji di baris adaptasi). Seed diperbaiki dengan 10 teks
  kekuatan baru + migrasi `fasen9_perbaiki_sistem_dunia()` mengisi ulang
  data rusak secara otomatis di instalasi lama (data yang benar tak disentuh).

## [2.0.0] — 27 Desember 2026 (Fase 9: Warisan & Replikasi — Roadmap #89–#99)

Fase terakhir Roadmap 99 selesai dibangun: supra-sistem generasi kedua (v2.0).
Sebelas modul penjaga warisan hidup di **tab 🏛 Warisan Zona Kepala Sekolah**,
dengan satu pintu publik baru di landing (seksi Warisan & Replikasi).
Lulus 42/42 uji integrasi baru + seluruh uji lama; migrasi aditif & idempoten
aman untuk instalasi v1.2.0–v1.9.3.

### Ditambahkan
- **Ekspor & Portabilitas Data** (Roadmap #89): ekspor JSON seluruh tabel inti
  (36 tabel whitelist, tanpa kredensial staf) + ekspor CSV per tabel (BOM UTF-8,
  pembatas `;` siap Excel). Kontak terenkripsi PPDB/alumni didekripsi hanya untuk
  kepala sekolah. Pratinjau jumlah baris per tabel; setiap unduhan tercatat di
  jejak audit.
- **Arsip Institusi Digital** (Roadmap #90): tabel `arsip_kejadian` — garis
  waktu memori 100 tahun (jenis: Rilis/Keamanan/Brand/Prestasi/Acara/Keputusan).
  Momen berlabel publik tayang di landing. Seed awal berisi **5 momen FAKTUAL**
  dari riwayat rilis proyek (v1.0.0 27 Nov 2026, Fase 7 AI 8 Des, Fase 8
  keamanan 12 Des, artwork logo final 27 Des, v2.0.0 27 Des).
- **Piagam Warisan Digital** (Roadmap #91): tabel `piagam_pasal` — 7 pasal
  (Anak Utama, Iman-Adab-Ilmu-Ihsan-Rahmah, Bermain adalah belajar, Amanah
  data, Jujur kepada bukti, Kemitraan, Berbagi & mewariskan) — dapat disunting
  kepala sekolah, dicetak, dan terbawa dalam paket replikasi.
- **Mode Replikasi Sekolah** (Roadmap #92): aksi `replikasi_paket` menghasilkan
  paket JSON untuk RA lain — peta kurikulum 40 minggu, bank konten **terkurasi
  saja**, FAQ, doa, benchmark, piagam + petunjuk 6 langkah. **Nol data anak,
  staf, dan kredensial** — diuji otomatis.
- **Laporan Dampak Tahunan** (Roadmap #93): susun snapshot statistik per tahun
  ajaran/semester langsung dari basis data (kehadiran, observasi per dimensi,
  karya, prestasi, RPPH, pesan keluarga, PPDB, alumni) + narasi otomatis tanpa
  klaim yang tak bisa diperiksa; disimpan sebagai `dampak_tahunan` teraudit,
  siap cetak.
- **Jejaring Alumni** (Roadmap #94): tabel `alumni` — pendaftaran **publik**
  (rate limit 5/jam) dengan kontak wali **terenkripsi AES-256**; verifikasi
  kepala (MENUNGGU → TERKONFIRMASI/DITOLAK); hanya nama + tahun alumni
  terkonfirmasi yang tampil di landing; kontak hanya terbaca lewat ekspor
  resmi. Tanpa seed fiktif — landing tidak pernah menampilkan alumni karangan.
- **Open API Mitra** (Roadmap #95): tabel `mitra_api` + endpoint publik
  `api.php?aksi=mitra_publik` dengan header `X-Mitra-Token` (hash SHA-256,
  token hanya tampil sekali saat dibuat, rate limit 120/jam) — mengembalikan
  statistik agregat publik + roadmap + arsip publik, **tanpa data pribadi anak**.
- **Sertifikasi Mutu Digital** (Roadmap #96): tabel `mutu_kuartal` — penilaian
  mandiri 8 kriteria (backup, audit, privasi, kurasi, akses, sandi, ekspor,
  dampak) + skor keamanan otomatis (bobot 80:20), riwayat per kuartal.
- **Benchmark Internasional** (Roadmap #97): tabel `benchmark_negara` +
  `benchmark_catatan` — 10 kartu rujukan selektif (Indonesia/Kurikulum Merdeka
  & KMA, Finlandia, Jepang, Selandia Baru Te Whāriki, Swedia, Singapura NEL,
  Korea Nuri, Estonia, Kanada, Malaysia PERMATA/KSPK) dengan pertanyaan
  refleksi; kepala mencatat temuan + tindak lanjut nyata. Dilabeli rujukan
  selektif, bukan klaim ilmiah (Evidence-Aware RAM-001).
- **Dewan Penasihat Digital** (Roadmap #98): tabel `dewan_penasihat` +
  `dewan_notulen` — anggota (nama, keahlian, afiliasi, fokus, masa bakti) dan
  notulen rapat ber-rekomendasi. Tanpa seed fiktif.
- **Tinjauan Strategis & v2.0** (Roadmap #99): tabel `tinjauan_strategis` —
  refleksi tahunan (capaian, pelajaran, arah generasi kedua) sebagai keputusan
  terdokumentasi; modul ke-11 menandai hidupnya supra-sistem v2.0.
- **Landing publik** — seksi baru "Warisan & Replikasi": piagam ringkas,
  memori institusi publik, jejaring alumni (nama+tahun terverifikasi), keterbukaan
  replikasi & amanah data; navigasi atas + footer diperbarui; modal pendaftaran
  alumni.
- **Zona Kepala** — tab 🏛 Warisan (11 modul, menu loncat, form penuh) + KPI
  baru di beranda (alumni menunggu, arsip, dewan aktif, mitra aktif).

### Diperbaiki
- **Status pelacak Roadmap 99 kini jujur pada keadaan aplikasi**: migrasi
  `fasen9_sinkron_roadmap()` menaikkan langkah #1–#88 ke SELESAI (fitur benar
  hidup dalam kode) dan #89 ke BERJALAN — tidak pernah menurunkan status
  SELESAI yang ditandai manual. Instalasi baru menyimpan status yang sama.
- Sinkronisasi jumlah tabel di installer (35 → **46 tabel**) dan README.
- `.gitignore` baru di akar repo: `data/demo.sqlite*`, `data/backup/`, jejak
  runtime — pengaman governance agar data sekolah tak pernah ikut commit
  (mengikuti kebijakan "jangan commit data pribadi" di README).

### Keamanan
- Ekspor & paket replikasi hanya untuk peran **kepala**; tiap unduhan masuk
  jejak audit. Whitelist tabel ekspor menutup tabel `guru` (kredensial).
- Endpoint alumni publik di-rate-limit & kontak dienkripsi; API mitra
  berbasis token hash + rate limit + tanpa PII anak.

### Migrasi
- `pastikan_fase9()`: 11 tabel baru dibuat bila belum ada; konten statis
  (piagam, benchmark, arsip faktual) hanya diisi bila tabel masih kosong;
  data lama tak pernah diubah. Migrasi berjalan otomatis saat situs dibuka.

## [1.9.3] — 27 Desember 2026 (Audit god-mode: kebocoran berkas & pengeras rollback)

### Diperbaiki (bug fix)
- **Kebocoran berkas tanpa ekstensi dari browser** — `.htaccess` sebelumnya
  hanya memblokir berkas ber-ekstensi (`*.txt`, `*.sql`, dst.); `.cpanel.yml`
  (struktur stack deploy) dan `VERSION` bisa diunduh publik. Kini semua
  dotfile (`.git*`, `.env`, `.last-*`, dsb.), `.cpanel.yml`, dan `VERSION`
  diblokir `Require all denied`. ACME challenge Let's Encrypt tidak terganggu
  (nama tokennya bukan dotfile).
- **deploy.sh membawa `.cpanel.yml` ke public_html** — rsync mengecualikan
  folder `.cpanel/` tetapi bukan berkas `.cpanel.yml` di akar. Kini keduanya
  dikecualikan (blok arsip & blok deploy, rsync maupun cp-fallback).
- **Rollback jalur cp-fallback menimpa database produksi** — cabang fallback
  tanpa rsync menyalin `data/` utuh: `data/backup/*.sql.gz` dan
  `data/*.sqlite*` produksi bisa tertimpa arsip (cabang rsync sudah
  terlindungi `--exclude`, cabang cp tidak). Kini `data/` disalin per-anak
  dengan proteksi yang mirror persis excludes rsync: `backup`, `*.sqlite`,
  `*.sqlite-journal/wal/shm` dilewati; `config.php` dan `install.php` tetap
  tidak pernah disentuh.
- **Snapshot pre-rollback meleset bila rsync tidak ada** — sebelumnya hanya
  dibuat lewat rsync (diam-diam dilewati). Kini ada fallback `cp` eksplisit
  dengan pembuangan berkas terlindungi, identik dengan pola arsip deploy.sh.

### Diperbaiki (penyelarasan)
- Rentetan versi dirapikan ke **1.9.3** pada satu sumber kebenaran
  `versi_aplikasi()` (`includes/schema.php`), berkas `VERSION`, dan README.

## [1.9.2] — 27 Desember 2026 (Autodeploy cPanel — pola komprenusa, TIER 1-3)

### Diperbaiki (bug fix)
- **Versi aplikasi terkunci di 1.8.0** — `pengaturan.versi` tidak pernah
  dinaikkan oleh migrasi mana pun (seed menulis 1.8.0 statis; status.php
  membaca nilai itu; fallback status.php juga 1.8.0). Kini ada satu sumber
  kebenaran `versi_aplikasi()` (v1.9.2) di `includes/schema.php`:
  migrasi `pastikan_fase8()` menyinkronkan `pengaturan.versi` otomatis
  (upsert sadar-driver MySQL `ON DUPLICATE KEY` / SQLite `ON CONFLICT`),
  seed instalasi baru memakainya, fallback `status.php` dan judul
  installer ikut versi yang sama.

### Ditambahkan (infrastruktur)

Infrastruktur peluncuran otomatis tanpa upload zip, identik dengan pola
`gunaracorp/komprenusa`, diterapkan di AKAR REPO ini (dokumen OS tetap
tidak disentuh; hanya `25-DIGITAL/app-web/` yang tayang):

### Ditambahkan
- **`.cpanel.yml`** (TIER 1) — titik masuk cPanel Git Version Control;
  tanpa wildcard di tasks (peringatan resmi cPanel), semua logika di
  `.cpanel/deploy.sh`.
- **`.cpanel/deploy.sh`** — salin `25-DIGITAL/app-web/` → `$HOME/public_html`
  (rsync + fallback cp eksplisit tanpa wildcard). Aman produksi: `config.php`,
  `data/backup/`, `data/*.sqlite*` tidak pernah ditimpa; `install.php` yang
  sudah dihapus tidak dihidupkan kembali; sebelum deploy, public_html
  diarsipkan ke `~/ra-almunawwaroh-releases/<timestamp>` (retensi 5 rilis).
- **`.cpanel/autopull.sh`** (TIER 2) — cron cPanel 15 menit: cek origin →
  ada commit baru → hard reset → deploy; skip bila sudah sinkron.
- **`.cpanel/rollback.sh`** — rollback 1-klik: daftar arsip, restore rilis
  spesifik atau `--ya` ke terbaru; snapshot pre-rollback otomatis;
  config.php & database tidak pernah disentuh.
- **`.github/workflows/cpanel-deploy.yml`** (TIER 3) — push ke `main`
  memicu deploy cPanel via UAPI (`VersionControlDeployment/create`);
  skip aman bila secrets `CPANEL_*` kosong; non-fatal saat WAF menantang
  (cron TIER 2 tetap berjalan).
- **`PANDUAN-DEPLOY-cPanel.txt`** — panduan lengkap 3 TIER + rollback +
  verifikasi sehat (`status.php`, `.last-deploy.txt`).

### Diperbarui
- **`25-DIGITAL/app-web/`** disinkronkan penuh dengan repo
  `ra-almunawwaroh-web-id` v1.9.0/v1.9.1 (Re-Brand Omnibrand v3
  "Seal Emerald-Gold" + logo final resmi v1.9.1 + font self-hosted
  Fraunces & Plus Jakarta Sans) — sebelumnya masih v1.8.0.
- README app-web: bagian "Autodeploy cPanel" dengan penjelasan khusus
  konteks repo OS (sumber deploy = subfolder).

## [1.8.0] — 13 Desember 2026 (Fase 8: Keamanan & Skala, Roadmap #78–#88)

Rilis keamanan menyeluruh: 11 langkah perlindungan data anak — login
berlapis 2FA, enkripsi at-rest, jejak audit, backup harian, kebijakan
privasi anak, rate limiting lintas sesi, monitoring layanan, dan SOP
insiden. Diverifikasi: **49/49 uji integrasi** (instalasi bersih SQLite →
seluruh alur keamanan via HTTP) + **24/24 uji unit** (TOTP RFC 6238 test
vector, base32, AES-256 round-trip, kode cadangan) + uji visual browser.

### Ditambahkan
- **`includes/keamanan.php`** — satu berkas nol-dependensi: TOTP RFC 6238
  (2FA murni PHP + 10 kode cadangan sekali pakai ter-hash SHA-256),
  enkripsi AES-256-GCM (prefiks `enc1:`, IV acak, integritas terjaga),
  jejak audit siapa-kapan-apa, rate limiting lintas sesi per IP,
  backup harian .sql.gz, potret kesehatan layanan, skor uji keamanan
  0–100 (9 butir berbobot + rekomendasi), persetujuan privasi anak
  (FOTO/DATA) dan anonimisasi permanen.
- **`cron.php`** — tugas otomatis ter-token (`hash_equals`): backup harian
  + potret kesehatan + pembersihan (pembatas rate > 2 hari, jejak audit
  > 180 hari). Token rahasia dari `config.php` bagian 6B.
- **`status.php`** — titik status publik murah untuk layanan pemantau
  eksternal (UptimeRobot dsb.); `{"status":"ok"}` tanpa membocorkan data.
- **`SOP-INSIDEN-KEAMANAN.txt`** — runbook respons insiden 5 langkah
  (Amankan → Laporkan → Pulihkan → Beritahu → Pelajari) milik Kepala
  Sekolah; ringkasannya tayang di tab Keamanan Zona Kepala.
- **5 tabel baru** — `dua_faktor`, `jejak_audit`, `pembatas_rate`,
  `catatan_backup`, `persetujuan_privasi`; dibuat otomatis oleh
  `pastikan_fase8()` untuk instalasi lama (aditif & idempoten) tanpa
  mengubah data lama selain enkripsi kontak PPDB.
- **Seksi publik "Kebijakan Privasi & Perlindungan Data Anak"** di
  halaman utama (data yang disimpan, cara penjagaan, yang tidak kami
  lakukan, hak keluarga & retensi) + tautan "Kebijakan Privasi" di footer.
- **Checkbox persetujuan privasi wajib** pada form PPDB Online.
- **Tab 🔐 Keamanan di Zona Kepala**: skor uji keamanan otomatis (lingkaran
  skor + butir + tombol enkripsi ulang), status layanan (basis data, uptime
  dari riwayat cron, backup terakhir, ruang disk), manajer backup
  (buat/unduh/hapus, retensi 14 berkas), jejak audit dengan pencarian +
  paginasi + rekap aksi, persetujuan privasi per anak + form anonimisasi
  berkofirmasi nama, dan ringkasan SOP insiden.
- **Kartu 2FA di tab Akun** (Zona Guru & Kepala) + alur login dua langkah:
  sandi benar → kode 6 digit authenticator / kode cadangan → masuk.

### Diubah
- **`api.php`**: +15 endpoint keamanan; `login_staf` mendukung 2FA
  (`butuh_kode`, `tfa_tunggu` 5 menit, maks 5 percobaan); rate limiting
  lintas sesi pada login staf (15×/15 mnt), login keluarga (10×/15 mnt),
  dan PPDB (5/jam); kontak pendaftar PPDB (telepon & alamat) tersimpan
  **terenkripsi at-rest** dan didekripsi hanya untuk tampilan Zona Kepala;
  migrasi enkripsi kontak lama berjalan otomatis saat situs dibuka.
- **`.htaccess`**: HTTPS penuh (301), HSTS 6 bulan, CSP, nosniff,
  frame-deny, referrer-policy, permissions-policy; blokir unduhan berkas
  sensitif (+`txt`, +`json`-terlindungi lewat `data/.htaccess`) dan
  `config.php` dari browser.
- **`config.php`**: bagian 6 baru — `$RA_KUNCI` (kunci enkripsi opsional,
  fallback kunci turunan) & `$CRON_TOKEN` (token tugas otomatis).
- **`PANDUAN-INSTALASI-CPANEL.txt`**: bagian "Keamanan Lanjutan" untuk
  pemula — pasang 2FA (10 menit), cron backup harian (5 menit), kunci
  enkripsi mandiri, persetujuan privasi anak; catatan SSL/AutoSSL.
- **`install.php`**: 35 tabel; pesan penuntasan kini menyebut 2FA + cron
  + penghapusan installer.
- **`includes/seed.php`**: versi 1.8.0 + contoh persetujuan privasi demo.

### Catatan
- Skor uji keamanan instalasi bersih: 76/100 — naik seiring 2FA diaktifkan,
  `$CRON_TOKEN` terpasang, cron cPanel berjalan, dan `install.php` dihapus.
- CSP masih memuat `'unsafe-inline'` untuk skrip (atribut `onclick=`
  bawaan aplikasi) — penyempitan daftar dijadwalkan pada v2.0.
- `install.php` + PANDUAN final completion tetap menjadi agenda akhir
  sesuai rencana induk (ditunda ke fase penuntasan).

## [1.7.0] — 13 Desember 2026 (Re-Brand Total "Taman Terang Munawwaroh")

Rilis penyelarasan penuh dengan identitas resmi lembaga — palet dan logo
mengikuti **Brand Standards v0.1 (7 Des 2026)** yang kini terkomit di
`21-BRAND-COMMUNICATION/03-ASSETS/`.

### Diubah
- **Tema gelap futuristik → tema terang hangat "Taman Terang Munawwaroh".**
  Latar Ivory Cream #F7F3E9 (resmi), teks tinta-emerald #123F37, aksen
  Emerald #07594F, garis dan cahaya Champagne Gold #D4B16A/#B8923F, bidang
  pendukung Sage #91B5A6. Sesuai standar: Emerald–Ivory 7,43:1 (aman baca);
  emas tidak dipakai untuk teks kecil di atas ivory.
- **`assets/css/omnibrand.css` v2 (penulisan ulang penuh, struktur & animasi
  dipertahankan):** token inti + spektrum 7 warna mainan anak diganti ke
  keluarga warna alami selaras brand (emerald/teal/plum/emas/percakit/rose/daun);
  aurora jadi cahaya pagi taman; bintang jadi serpihan emas lembut; kartu
  kaca jadi putih-hangat berambut emas; footer jadi jangkar Emerald dengan
  garis emas dan teks ivory; gradien tombol/hero/relay/kpi jadi emerald→emas;
  status presensi & pil disesuaikan kontras tema terang.
- **Logo master transparan resmi** (`RA_AL-MUNAWWAROH_master_logo_transparent.png`,
  RGBA 1648×432) kini menjadi sumber semua aset UI: `logo-resmi-transparan.png`,
  `logo-mark-transparan.png` (navbar, orbit hero, gerbang portal, header 4 zona,
  kop + cap sertifikat — tanpa pelat, langsung di atas ivory), `logo-resmi.png`
  & `logo-mark.png` versi latar ivory (footer, favicon), favicon 32/192 px,
  apple-touch-icon 180 px dari lambang transparan.
- **`assets/js/app.js`:** 17 titik warna hardcoded + 3 grafik SVG (tren
  kehadiran, batang observasi, donat kelas) + 2 input pencarian + garis grid
  grafik disesuaikan tema terang; sumber logo diganti ke versi transparan.
- **`includes/functions.php`:** warna level risiko (Kritis/Tinggi/Sedang/Rendah)
  dan tingkat diferensiasi diganti ke palet alami (terracotta/oker/emas/emerald)
  agar tetap terbaca di tema terang.
- **`install.php`:** wizard pemasangan ikut bertema terang (kartu ivory,
  tombol emerald, aksen emas).
- **`index.php`:** panel alternasi seksi jadi cangkang emerald tipis;
  peringatan instalasi berbingkai emas.
- **Sertifikat & dokumen cetak:** tinta navy (#1d3148) diseragamkan ke
  tinta emerald (#123f37 dsb.) — selaras identitas, bingkai emas dipertahankan.
- **Dokumen:** README kedua repositori (banner logo transparan + ringkasan
  re-brand), PANDUAN versi, ASSET-REGISTER & RELEASE-INVENTORY diperbarui.

### Ditambahkan
- **Aset brand resmi dikomit** ke `21-BRAND-COMMUNICATION/03-ASSETS/logo/`:
  master transparan, master ivory, logo mark, app icon, brand board
  (RA-AL-MUNAWWAROH.png); serta `docs/`: Brand Standards v0.1 (PDF) dan
  Master Philosophy v0.2 (PDF) — melengkapi tata kelola "satu folder master"
  standar §08.

### Catatan
- Spektrum warna mainan anak sengaja tetap 7 warna berbeda (kebutuhan
  belajar warna & pembeda permainan), dikalibrasi agar selaras brand.
- Ejaan wordmark dua-W dipertahankan menunggu verifikasi akta yayasan.

## [1.6.1] — 13 Desember 2026 (Integrasi Logo Resmi — pratinjau label DJKI)

### Diubah
- **Logo resmi menggantikan seluruh placeholder emoji 🕌 di titik branding** —
  sumber: pratinjau label DJKI (JPEG 1024×512, latar krem resmi #F7F3E8) yang
  diterima dari yayasan dan dikomit di
  `21-BRAND-COMMUNICATION/03-ASSETS/logo/RA_AL-MUNAWWAROH_DJKI_label_preview.jpg`.
  Latar krem resmi dipertahankan di semua titik (ditempatkan sebagai pelat krem
  di atas UI gelap), tanpa rekolor/transparansi buatan.
- **Aset baru** di `assets/img/`: `logo-resmi.png` (banner penuh hasil trim),
  `logo-mark.png` (lambang persegi: kubah, tunas, bintang emas, kitab), favicon
  32/192 px, dan apple-touch-icon 180 px. Favicon generik lama (`favicon.svg`)
  dihapus.
- **`index.php`**: tautan favicon PNG + apple-touch-icon, meta `og:image` baru
  (logo resmi, URL absolut almunawwaroh.web.id), logo di navbar, logo di pusat
  orbit hero, dan banner logo resmi di kolom pertama footer.
- **`assets/js/app.js`**: logo di gerbang portal ("Masuk Portal Cerdas"),
  4 header zona (Anak/Guru/Keluarga/Kepala Sekolah), kop sertifikat anak
  (logo di atas basmalah) dan cap stempel sertifikat (menggantikan emoji).
- **`install.php`**: kepala halaman instalasi kini memakai banner logo resmi.
- **`assets/css/omnibrand.css`**: pelat logo `.merek .logo` krem, orbit bulat,
  `.kaki-logo`, `.logo-gerbang`, `.sert-logo`, `.sert-cap img`, denyut cahaya
  emas lembut (selaras aksen emas logo).
- **Dokumen**: README kedua repositori kini berbanner logo resmi + pohon berkas
  diperbarui; ASSET-REGISTER dan RELEASE-INVENTORY mencatat logo resmi terkomit;
  versi wizard & seed naik ke 1.6.1.
- Emoji 🕌 yang tersisa hanyalah **konten edukatif** (kisah nabi, adab, materi,
  permainan) dan sengaja dipertahankan — bukan identitas brand.

### Catatan
- Master vektor resmi (SVG/PDF) dari desainer masih menunggu; set raster ini
  memadai untuk web dan cetak kecil.

## [1.6.0] — 8 Desember 2026 (Fase 7: AI Pendamping, Roadmap #67–#77)

### Ditambahkan
- **Mesin Munawaroh AI** (`includes/ai.php`, baru): pendamping cerdas orang
  dewasa yang berjalan **100% lokal di server sekolah** — heuristik NLP ringan
  (normalisasi teks, tokenisasi dengan stopword Indonesia, skor kecocokan kata
  kunci berbatas-kata, komposisi narasi bertemplat dengan variasi deterministik).
  Tanpa API pihak ketiga, tanpa composer, tanpa data anak keluar sekolah —
  sesuai Piagam AI Etis (Roadmap #76) yang dijunjung di seluruh fitur.
- **Asisten Jurnal Guru** (Roadmap #67): poin kasar guru disusun menjadi draf
  narasi observasi utuh (pembuka bervariasi + penenunan poin + tindak lanjut
  per dimensi STPPA). Draf bisa disunting langsung di tempat dan disimpan
  sebagai observasi resmi lewat `simpan_observasi` — guru tetap satu-satunya
  pengambil keputusan. Endpoint `ai_draf_jurnal`; setiap generasi tercatat
  sebagai DRAF di `ai_keluaran` sebagai jejak audit.
- **Ringkasan Laporan Otomatis** (Roadmap #68): rangkuman kelas dalam TIGA
  kalimat dari data nyata 5 hari sekolah terakhir (kehadiran %, observasi,
  karya terbit, bintang bermain, aktivitas terpopuler). Endpoint `ai_ringkasan`.
- **FAQ Pintar Keluarga** (Roadmap #69): tabel `faq` + 14 entri terkurasi
  (5 PPDB, 4 Sekolah, 3 Keluarga, 2 Kesehatan) dengan kata kunci; matcher
  `ai_cocokkan_faq` menampilkan jawaban terbaik dengan persentase kecocokan
  (ambang skor, batas kata, tumpang-tindih token maksimum 3). Tab baru
  **💬 FAQ Pintar** di Zona Keluarga + chip pertanyaan populer.
- **Rekomendasi Aktivitas Personal** (Roadmap #70): analisis dimensi STPPA
  yang masih BB/MB atau belum teramati (60 hari) + minat bermain 30 hari →
  padanan aktivitas terkurasi sesuai kelompok usia dengan alasan naratif dan
  label tingkat diferensiasi. Endpoint `ai_rekomendasi`.
- **Sinyal Dini Lembut** (Roadmap #71): tiga pemeriksaan per anak — kehadiran
  15 hari (<75%), dua dimensi atau lebih BB/MB (45 hari), tanpa jejak bermain
  14 hari — dengan bahasa dukungan yang selalu lembut dan saran konkret;
  **tanpa melabeli anak** (kata terlarang dimonitor otomatis oleh audit).
  Endpoint `ai_sinyal`.
- **Chatbot PPDB Publik 24/7** (Roadmap #72): widget apung 🤖 di landing +
  tombol di seksi PPDB — 8 aturan maksud (cara daftar, usia, dokumen, jadwal,
  lacak, lokasi, program, kontak) → FAQ terkurasi → fallback sopan yang
  mengarahkan ke manusia. Chip pertanyaan populer via `chatbot_saran`;
  pelindung 20 tanya/10 menit per sesi. Tanpa akun, tanpa data anak.
- **Multi-bahasa Bertahap** (Roadmap #73): antarmuka Zona Anak kini tersedia
  dalam 4 bahasa — Indonesia, Sunda, Arab (RTL), Inggris — picker chip di
  zona-top, tersimpan di localStorage, diterapkan pada label tab + ucapan.
- **Review Keamanan Konten AI / Gerbang Manusia** (Roadmap #74): tabel
  `ai_keluaran` (jenis JURNAL/RINGKASAN/REKOMENDASI/SINYAL; status
  DRAF → MENUNGGU → DISETUJUI/DITOLAK + peninjau + catatan). Guru mengajukan
  draf (`ai_ajukan`), Kepala Sekolah memutuskan di tab baru **🤖 AI Pendamping**
  (`putuskan_ai` — menolak wajib ber-catatan). Ringkasan yang DISETUJUI tayang
  sebagai **Kabar Kelas Minggu Ini** di beranda Zona Keluarga — bukti gerbang
  manusia berjalan end-to-end. Draf bisa dihapus pemiliknya (`ai_hapus_draf`),
  keluaran disetujui dipertahankan sebagai jejak audit.
- **Prediksi Kehadiran** (Roadmap #75): pola kehadiran 28 hari per hari
  sekolah per kelas → persentase ekspektasi per hari + saran penjadwalan
  (hari sepat → kegiatan spesial/pendampingan personal). Ditampilkan di
  Pusat AI Zona Kepala dengan bar visual; eksplisit alat perencanaan,
  bukan penilaian anak.
- **Piagam AI Etis** (Roadmap #76): enam pasal (Manusia Pengambil Keputusan;
  Data Anak Tak Pernah Keluar Sekolah; Tanpa Label pada Anak; Digital
  Seimbang; Transparan & Dapat Ditinjau; Privasi & Minimisasi) — tampil di
  Pusat AI Zona Kepala dan dijunjung oleh seluruh endpoint AI.
- **Audit AI Berkala** (Roadmap #77): tabel `audit_ai` + `ai_audit_otomatis()`
  — enam gerbang pemeriksaan: (G1) kecerdasan 100% lokal tanpa panggilan
  jaringan, (G2) minimisasi data (tanpa pola nomor/email pada keluaran),
  (G3) tanpa label negatif anak, (G4) gerbang review manusia terjaga,
  (G5) FAQ terkurasi lengkap, (G6) audit kuartalan tercatat. Skor 0–100,
  satu audit per kuartal (idempoten), register + riwayat di Pusat AI;
  endpoint `simpan_audit_ai` & `data_ai`.
- **Pusat AI Zona Kepala**: KPI antrean (menunggu/disetujui/dikembalikan/draf/
  FAQ), antrean review ber-catatan, riwayat keputusan, prediksi per kelas,
  piagam, dan audit — satu tab lengkap.
- 3 tabel baru (`faq`, `ai_keluaran`, `audit_ai`) + migrasi idempoten
  `pastikan_fase7()` (aman untuk instalasi lama v1.2.0–v1.5.0; konten FAQ
  terisi otomatis bila masih kosong). Skema kini 30 tabel.
- 13 endpoint baru: `ai_draf_jurnal`, `ai_ringkasan`, `ai_rekomendasi`,
  `ai_sinyal`, `ai_draf_list`, `ai_ajukan`, `ai_hapus_draf`, `data_ai`,
  `putuskan_ai`, `simpan_audit_ai`, `tanya_faq`, `chatbot_ppdb`,
  `chatbot_saran` + field `kabar_kelas` pada `data_keluarga`.
- Gaya baru omnibrand: tombol apung chatbot, gelembung percakapan, chip
  bahasa, dan penataan antrean AI — tetap animasi transform/opacity ringan.

### Diubah
- `api.php` memuat `includes/ai.php` dan menjalankan `pastikan_fase7()`;
  `index.php` ikut menjalankan migrasi Fase 7.
- `install.php`: label versi v1.6.0, "30 tabel", data awal mencakup FAQ;
  `PANDUAN-INSTALASI-CPANEL.txt`: catatan upgrade v1.6.0.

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
