<?php
/**
 * RA AL-MUNAWWAROH OS — TUGAS OTOMATIS (CRON) FASE 8
 * -------------------------------------------------------------
 * Dipanggil cPanel Cron Jobs sekali sehari (lihat PANDUAN bagian Backup):
 *   0 2 * * *  curl -s "https://almunawwaroh.web.id/cron.php?token=SAMA_SEPERTI_DI_CONFIG"
 *
 * Tugas: backup harian terkompresi, potret kesehatan layanan,
 * dan pembersihan tabel bantu (pembatas rate & jejak audit tua).
 * Token WAJIB sama dengan $CRON_TOKEN di config.php.
 */

declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/keamanan.php';
require __DIR__ . '/includes/schema.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$token = (string)($_GET['token'] ?? '');
$tokenConfig = trim((string)($CRON_TOKEN ?? ''));

if ($tokenConfig === '') {
    http_response_code(503);
    echo json_encode(['ok' => false, 'pesan' => 'Tugas otomatis belum dikonfigurasi: isi $CRON_TOKEN di config.php.'], JSON_UNESCAPED_UNICODE);
    exit;
}
if ($token === '' || !hash_equals($tokenConfig, $token)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'pesan' => 'Token tugas otomatis tidak sah.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$hasil = ['ok' => true, 'waktu' => zona_wib()->format('Y-m-d H:i:s')];

try {
    $pdo = db();

    // migrasi ringan utk instalasi lama (idempoten)
    if (tabel_ada('pengaturan')) {
        try { pastikan_fase8(); pastikan_fase9(); } catch (Throwable $e) { /* dilewati */ }
    }

    // 1) backup harian (utama)
    $hasil['backup'] = backup_buat($pdo, 'cron');

    // 2) potret kesehatan layanan
    $hasil['kesehatan'] = kesehatan_catat($pdo);

    // 3) bersih-bersih: pembatas rate > 2 hari, jejak audit > 180 hari
    $bersih = 0;
    try {
        $bersih += $pdo->exec('DELETE FROM pembatas_rate WHERE waktu < ' . (time() - 172800));
    } catch (Throwable $e) {
    }
    try {
        $q = $pdo->prepare('DELETE FROM jejak_audit WHERE waktu < ?');
        $q->execute([zona_wib()->modify('-180 day')->format('Y-m-d H:i:s')]);
        $bersih += $q->rowCount();
    } catch (Throwable $e) {
    }
    $hasil['dibersihkan'] = $bersih;
} catch (Throwable $e) {
    $hasil['ok'] = false;
    $hasil['pesan'] = 'Tugas gagal: ' . $e->getMessage();
    http_response_code(500);
}

echo json_encode($hasil, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
