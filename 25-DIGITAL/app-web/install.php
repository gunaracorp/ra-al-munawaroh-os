<?php
/**
 * RA AL-MUNAWWAROH OS — WIZARD INSTALASI SEKALI KLIK
 * -------------------------------------------------------------
 * CARA PAKAI (buka di browser):
 *   https://almunawwaroh.web.id/install.php
 *
 * Sebelum membuka wizard ini, pastikan:
 *   1. Anda sudah membuat database MySQL di cPanel
 *      (menu "MySQL Databases" > Create New Database).
 *   2. Data database sudah diisi di file config.php.
 *
 * Setelah instalasi selesai, HAPUS file install.php ini.
 */

declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/schema.php';
require __DIR__ . '/includes/seed.php';

// ═══════════════════════════════════════════════════════════
// MODE CLI (v2.0.1) — dipakai deploy.sh autodeploy cPanel:
//   php install.php --pasang
// Menginstal skema + data awal tanpa browser; idempoten dan
// aman dijalankan berulang (cek tabel `pengaturan` → `terpasang`).
// ═══════════════════════════════════════════════════════════
$isCli  = PHP_SAPI === 'cli';
$argPasang = $isCli && in_array('--pasang', $_SERVER['argv'] ?? [], true);
if ($isCli && !$argPasang) {
    echo "RA AL-MUNAWWAROH OS installer (v" . versi_aplikasi() . ")\n";
    echo "Pakai: php install.php --pasang\n";
    exit(0);
}

$langkah_selesai = [];
$error = null;
$sukses_pesan = null;
$sudah_terpasang = false;

// Cek apakah sudah pernah terpasang
try {
    if (tabel_ada('pengaturan')) {
        $v = db()->query("SELECT nilai FROM pengaturan WHERE kunci='terpasang'")->fetch(PDO::FETCH_COLUMN);
        if ($v) {
            $sudah_terpasang = true;
        }
    }
} catch (Throwable $e) {
    // abaikan — belum terpasang
}

if (!$sudah_terpasang && ($argPasang || $_SERVER['REQUEST_METHOD'] === 'POST')) {
    try {
        // 1. Koneksi
        $pdo = db();
        $langkah_selesai[] = 'Koneksi database berhasil';

        // 2. Buat tabel
        global $DB_DRIVER;
        if ($DB_DRIVER === 'mysql') {
            $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        } else {
            $pdo->exec('PRAGMA foreign_keys = OFF');
        }
        foreach (skema_tabel() as $nama => $sql) {
            $pdo->exec("DROP TABLE IF EXISTS {$nama}");
            // satu entri bisa berisi beberapa perintah (tabel + indeks) — pisah aman
            foreach (array_filter(array_map('trim', explode(';', $sql))) as $perintah) {
                if ($perintah !== '') {
                    $pdo->exec($perintah);
                }
            }
            $langkah_selesai[] = "Tabel {$nama} dibuat";
        }
        if ($DB_DRIVER === 'mysql') {
            $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
        } else {
            $pdo->exec('PRAGMA foreign_keys = ON');
        }

        // 3. Isi data awal
        seed_semua($pdo, $ROADMAP_MULAI, $ROADMAP_KADENSI_HARI);
        $langkah_selesai[] = 'Data awal lengkap dimasukkan (guru, siswa, karya contoh, 99 roadmap, materi, doa, 10 sistem dunia, PPDB & risiko contoh, FAQ terkurasi, persetujuan privasi contoh)';

        $sukses_pesan = 'INSTALASI BERHASIL';
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

// ---------- KELUARAN CLI ----------
if ($isCli) {
    $marker = __DIR__ . '/data/.terpasang';
    if ($sudah_terpasang) {
        echo "SUDAH TERPASANG sebelumnya — tidak ada yang diubah.\n";
        @mkdir(__DIR__ . '/data', 0775, true);
        @file_put_contents($marker, zona_wib()->format('c') . " sudah-terpasang\n");
        exit(0);
    }
    if ($error) {
        echo "INSTALASI GAGAL: " . $error . "\n";
        echo "Cek config.php (driver/database/user/password) dan izin database di cPanel.\n";
        exit(1);
    }
    foreach ($langkah_selesai as $l) {
        echo "OK: " . $l . "\n";
    }
    echo "INSTALASI BERHASIL (v" . versi_aplikasi() . ") — akun resmi tercatat di AKUN-DEFAULT.txt.\n";
    @mkdir(__DIR__ . '/data', 0775, true);
    @file_put_contents($marker, zona_wib()->format('c') . " terpasang\n");
    echo "KEAMANAN: hapus install.php dari server bila masih ada.\n";
    exit(0);
}

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Instalasi — RA AL-MUNAWWAROH OS</title>
<style>
  :root { --bg:#f7f3e9; --panel:#fffdf6; --teks:#123f37; --redup:#5c7369; --utama:#07594f; --utama2:#0b6f60; --aksen:#8a6a1f; --emas:#d4b16a; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; background:
    radial-gradient(1200px 600px at 80% -10%, rgba(7,89,79,.08), transparent 60%),
    radial-gradient(900px 500px at 10% 110%, rgba(212,177,106,.14), transparent 60%), var(--bg);
    color:var(--teks); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; }
  .kartu { max-width:640px; width:100%; background:var(--panel); border:1px solid rgba(184,146,63,.4);
    border-radius:20px; padding:36px; box-shadow:0 30px 80px rgba(18,63,55,.18); }
  .logo img { width:210px; display:block; }
  h1 { font-size:24px; margin:10px 0 4px; letter-spacing:.5px; }
  h1 span { color:var(--utama2); }
  .sub { color:var(--redup); font-size:14px; margin-bottom:22px; }
  .baris { display:flex; gap:10px; align-items:flex-start; padding:10px 12px; border-radius:12px;
    background:rgba(7,89,79,.04); margin-bottom:8px; font-size:14px; }
  .baris b { color:var(--aksen); }
  .ok { color:var(--utama2); }
  .err { color:#b85446; }
  button { width:100%; margin-top:18px; padding:16px; font-size:16px; font-weight:700; color:#f7f3e9;
    background:linear-gradient(90deg,#0b6f60,#07594f); border:0; border-radius:14px; cursor:pointer;
    box-shadow:0 12px 30px rgba(7,89,79,.3); transition:transform .15s; }
  button:hover { transform:translateY(-2px); }
  .peringatan { margin-top:18px; padding:14px; border:1px dashed rgba(184,84,70,.5); border-radius:12px;
    color:#8a3a2e; font-size:13px; line-height:1.6; }
  .akun { margin-top:18px; padding:16px; background:rgba(212,177,106,.12); border:1px solid rgba(184,146,63,.35);
    border-radius:12px; font-size:14px; line-height:1.9; }
  .akun code { background:rgba(7,89,79,.08); padding:2px 8px; border-radius:6px; color:var(--utama); font-size:13px; }
</style>
</head>
<body>
<div class="kartu">
  <div class="logo"><img src="assets/img/logo-resmi.png" alt="Logo resmi RA AL-MUNAWWAROH"></div>
  <h1>Instalasi <span>RA AL-MUNAWWAROH OS</span></h1>
  <p class="sub">Wizard pemasangan supra-sistem pendidikan — v<?= htmlspecialchars(versi_aplikasi()) ?> · PHP <?= PHP_VERSION ?></p>

  <?php if ($error): ?>
    <div class="baris err"><b>✕ Gagal:</b> <?= htmlspecialchars($error) ?></div>
    <p class="sub" style="margin-top:12px">
      Cek kembali <code>config.php</code> — pastikan nama database, user, dan password sudah benar,
      dan database sudah dibuat di cPanel &gt; MySQL Databases.
    </p>
    <form method="post"><button type="submit">Coba Lagi</button></form>
  <?php elseif ($sukses_pesan): ?>
    <div class="baris ok"><b>✔ <?= $sukses_pesan ?></b></div>
    <?php foreach ($langkah_selesai as $l): ?><div class="baris"><span class="ok">✔</span> <?= htmlspecialchars($l) ?></div><?php endforeach; ?>
    <div class="akun">
      <b style="color:var(--utama)">AKUN DEMO YANG SUDAH DIBUAT</b><br>
      Kepala Sekolah — pengguna: <code>kepala</code> · sandi: <code>munawwaroh26</code><br>
      Guru Kelas A — pengguna: <code>rina</code> · sandi: <code>rina2026</code><br>
      Guru Kelas B — pengguna: <code>fitri</code> · sandi: <code>fitri2026</code><br>
      Guru Pendamping — pengguna: <code>dedi</code> · sandi: <code>dedi2026</code><br>
      <span style="color:var(--redup)">Zona Keluarga (pilih nama anak + kode):</span><br>
      Aisyah Putri — kode <code>MUNA26</code> · Maryam Azka — kode <code>AZKA63</code>
    </div>
    <div class="peringatan">
      <b>KEAMANAN — WAJIB:</b> sekarang buka cPanel &gt; File Manager &gt; <b>hapus file install.php</b>.
      Simpan nama pengguna &amp; sandi di tempat aman, lalu ubah sandi lewat browser setelah masuk.
      <br><br>
      <b>Keamanan lanjutan (Fase 8):</b> aktifkan 2FA lewat tab Akun di Zona Guru/Kepala,
      isi <code>$CRON_TOKEN</code> + pasang Cron Jobs harian untuk backup otomatis (caranya di
      PANDUAN-INSTALASI-CPANEL.txt bagian Backup Harian), dan hapus install.php ini.
      <br><br>
      <a href="index.php" style="color:var(--aksen)">→ Buka situs utama RA AL-MUNAWWAROH</a>
    </div>
  <?php elseif ($sudah_terpasang): ?>
    <div class="baris ok"><b>✔</b> Sistem sudah terpasang sebelumnya.</div>
    <div class="peringatan">Demikian keamanan, mohon <b>hapus file install.php</b> bila masih ada.</div>
    <a href="index.php" style="color:var(--aksen); display:block; margin-top:14px; text-decoration:none">→ Buka situs utama</a>
  <?php else: ?>
    <div class="baris"><b>1.</b> Mode database aktif: <b><?= strtoupper($DB_DRIVER) ?></b></div>
    <?php if ($DB_DRIVER === 'mysql'): ?>
      <div class="baris"><b>2.</b> Database tujuan: <b><?= htmlspecialchars($DB_NAME) ?></b></div>
      <div class="baris"><b>3.</b> Klik tombol di bawah — 46 tabel + data awal akan dibuat otomatis.</div>
    <?php else: ?>
      <div class="baris"><b>2.</b> File SQLite: <b>data/demo.sqlite</b> (mode uji coba instan)</div>
      <div class="baris"><b>3.</b> Klik tombol di bawah untuk memasang.</div>
    <?php endif; ?>
    <form method="post"><button type="submit">🚀 Pasang Sekarang</button></form>
  <?php endif; ?>
</div>
</body>
</html>
