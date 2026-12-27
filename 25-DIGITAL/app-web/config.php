<?php
/**
 * RA AL-MUNAWWAROH OS — PENGATURAN UTAMA
 * -------------------------------------------------------------
 * FILE INI SATU-SATUNYA YANG PERLU ANDA EDIT.
 * Cara mengedit: cPanel > File Manager > klik kanan file ini > Edit.
 *
 * Data database Anda ada di cPanel > menu "MySQL Databases".
 * Biasanya bentuknya seperti: cpaneluser_almunawwaroh
 * (nama depan otomatis pakai username hosting Anda).
 */

// ====== 1. PILIH MODE DATABASE ======
// 'mysql'  = untuk shared hosting cPanel (PALING DIREKOMENDASIKAN)
// 'sqlite' = mode instan tanpa setup apa pun (untuk uji coba lokal)
$DB_DRIVER = 'sqlite';

// ====== 2. DATA DATABASE MySQL (terisi produksi 27 Des 2026 — almunawwarohweb) ======
$DB_HOST = 'localhost';                // cPanel: hampir selalu "localhost"
$DB_NAME = 'almunawwarohweb_database';
$DB_USER = 'almunawwarohweb_user';
$DB_PASS = 'B3rk@h165165';

// ====== 3. IDENTITAS SEKOLAH ======
$SEKOLAH = [
  'nama'      => 'RA AL-MUNAWWAROH',
  'alamat'    => 'Kampung Gunung Guntur, Desa Padasuka, Kecamatan Sukarame, Kabupaten Tasikmalaya, Jawa Barat',
  'domain'    => 'almunawwaroh.web.id',
  'telepon'   => '(silakan dilengkapi melalui File Manager)',
  'jam'       => 'Senin–Jumat · 07.30–11.30 WIB',
  'email'     => '(silakan dilengkapi melalui File Manager)',
];

// ====== 4. MODE DEMO ======
// true  = tampilkan label "Mode Demo" (sebelum data resmi dipakai)
// false = sembunyikan label demo (setelah sekolah berjalan resmi)
$MODE_DEMO = true;

// ====== 5. KADENSI ROADMAP 99 ======
// 1 langkah peningkatan setiap N hari, dimulai 28 November 2026.
$ROADMAP_MULAI  = '2026-11-28';
$ROADMAP_KADENSI_HARI = 2;

// ====== 6. KEAMANAN (Fase 8 — opsional tapi sangat disarankan) ======
// A) KUNCI ENKRIPSI data sensitif (kontak PPDB & alumni) — TERISI produksi.
//    PENTING: jangan diganti lagi setelah ada data terenkripsi ( kontak lama
//    tak akan terbaca). Salinan kunci tercatat di AKUN-DEFAULT.txt (repo privat).
$RA_KUNCI = 'f4ff7e567efaee1960c8896d5509cbdffb263f6e10ad0f63a84a417d550b2084';

// B) TOKEN TUGAS OTOMATIS (cron) — TERISI produksi. Cron cPanel (harian 02:00):
//      curl -s "https://almunawwaroh.web.id/cron.php?token=Wp8VHoNdbSMviw6xm87rpsmTMLGaHweQ"
$CRON_TOKEN = 'Wp8VHoNdbSMviw6xm87rpsmTMLGaHweQ';
