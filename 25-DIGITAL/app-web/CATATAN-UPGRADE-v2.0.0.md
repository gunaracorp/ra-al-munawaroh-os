# CATATAN UPGRADE v2.0.0 — Fase 9: Warisan & Replikasi

Tanggal: 27 Desember 2026
Roadmap: #89–#99 (Fase 9 selesai — seluruh 99 langkah kini berkode)

## Yang baru

Sebelas modul penjaga warisan hidup di **Zona Kepala Sekolah → tab 🏛 Warisan**:

1. **#89 Ekspor & Portabilitas Data** — unduh seluruh data sekolah (JSON 36
   tabel inti / CSV per tabel). Data milik sekolah, bukan milik penyedia.
2. **#90 Arsip Institusi Digital** — garis waktu memori 100 tahun; momen
   berlabel publik tayang di halaman depan.
3. **#91 Piagam Warisan Digital** — 7 pasal nilai lintas generasi; dapat
   disunting kepala sekolah dan dicetak.
4. **#92 Mode Replikasi Sekolah** — paket JSON untuk RA lain yang ingin
   meniru: konten terkurasi + piagam + petunjuk, **tanpa data anak/staf**.
5. **#93 Laporan Dampak Tahunan** — snapshot statistik otomatis per tahun
   ajaran/semester + narasi jujur; tersimpan dan siap cetak.
6. **#94 Jejaring Alumni** — alumni mendaftar sendiri dari halaman publik;
   kontak wali terenkripsi AES-256; hanya nama+tahun terverifikasi yang
   tampil publik.
7. **#95 Open API Mitra** — token integrasi (hash SHA-256, tampil sekali,
   rate limit 120/jam) untuk mitra terpilih membaca statistik agregat publik.
8. **#96 Sertifikasi Mutu Digital** — penilaian mandiri 8 kriteria per
   kuartal + skor keamanan otomatis (bobot 80:20).
9. **#97 Benchmark Internasional** — 10 kartu rujukan selektif (ID, FI, JP,
   NZ, SE, SG, KR, EE, CA, MY) + catatan temuan & tindak lanjut nyata.
10. **#98 Dewan Penasihat Digital** — anggota pakar + notulen rapat
    ber-rekomendasi.
11. **#99 Tinjauan Strategis & v2.0** — refleksi tahunan dan arah generasi
    kedua supra-sistem.

Landing publik mendapat seksi **"Warisan & Replikasi"** (piagam ringkas,
memori institusi, alumni terverifikasi, keterbukaan replikasi & amanah data)
dengan tombol pendaftaran alumni.

## Cara upgrade dari v1.2.0–v1.9.3

1. **Backup dulu** (tab Keamanan → Backup, atau cron harian yang sudah jalan).
2. Timpa seluruh isi `app-web/` dengan paket v2.0.0 — **kecuali** `config.php`
   dan folder `data/`.
3. Buka situs. Migrasi `pastikan_fase9()` berjalan otomatis:
   - 11 tabel baru dibuat bila belum ada (aditif, idempoten);
   - piagam, benchmark, dan arsip faktual terisi bila masih kosong;
   - status Roadmap 99 #1–#88 dinaikkan ke SELESAI (fitur memang hidup),
     #89 ke BERJALAN — status SELESAI yang ditandai manual tidak pernah turun;
   - versi aplikasi tersinkron ke 2.0.0.
4. Hapus `install.php` bila masih ada (aturan lama tetap berlaku).
5. Pasca-upgrade, cek **tab 🏛 Warisan**: sunting Piagam sesuai keputusan
   yayasan, tambahkan anggota Dewan Penasihat yang nyata, lalu jalankan
   penilaian Mutu Digital kuartal pertama.

## Keamanan & privasi (poin pemeriksaan)

- Ekspor/CSV/Replikasi hanya untuk peran **kepala** dan tiap unduhan tercatat
  di jejak audit (periksa: tab Keamanan → Jejak Audit).
- Whitelist ekspor tidak menyertakan tabel `guru` (kredensial tidak pernah
  ikut diekspor).
- Kontak alumni disimpan terenkripsi; hanya terbaca lewat ekspor resmi.
- API mitra tidak pernah mengirim data pribadi anak — hanya statistik
  agregat dan arsip publik.

## Catatan dokumentasi

- `CHANGELOG.md` → entri [2.0.0] lengkap.
- `25-DIGITAL/app-web/README.md` → tabel modul Fase 9 + dokumentasi endpoint
  mitra.
- README akar repo → sorotan zona diperbarui (46 tabel, Fase 1–9).

---
*v2.0.0 — supra-sistem generasi kedua. Perawatan, verifikasi berkala, dan
pengisian konten nyata kini menjadi tugas bersama; sistem membantu, manusia
memutuskan.*
