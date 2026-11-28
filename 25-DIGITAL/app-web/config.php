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
$DB_DRIVER = 'mysql';

// ====== 2. DATA DATABASE MySQL (isi sesuai cPanel Anda) ======
$DB_HOST = 'localhost';                // hampir selalu "localhost"
$DB_NAME = 'cpaneluser_almunawwaroh';  // ganti: usernamehosting_namadb
$DB_USER = 'cpaneluser_admin';         // ganti: usernamehosting_userdb
$DB_PASS = 'passwordDatabaseAnda';     // password user database Anda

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
