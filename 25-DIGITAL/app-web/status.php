<?php
/**
 * RA AL-MUNAWWAROH OS — TITIK STATUS PUBLIK (Fase 8 — Monitoring Uptime)
 * -------------------------------------------------------------
 * Titik pemeriksaan murah bagi layanan pemantau (mis. UptimeRobot):
 *   https://almunawwaroh.web.id/status.php
 * Mengembalikan {"status":"ok"} tanpa membocorkan data apa pun.
 * Tidak perlu diedit.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$keluar = static function (array $d, int $kode = 200): never {
    http_response_code($kode);
    echo json_encode($d, JSON_UNESCAPED_SLASHES);
    exit;
};

// versi dari pengaturan bila terpasang; fallback dari satu sumber kebenaran
// (schema.php = file definisi murni, aman dimuat tanpa koneksi database)
require_once __DIR__ . '/includes/schema.php';
$versi = versi_aplikasi();
$dbOk = false;
try {
    require __DIR__ . '/config.php';
    require __DIR__ . '/includes/db.php';
    $pdo = db();
    $pdo->query('SELECT 1');
    $dbOk = true;
    try {
        $v = $pdo->query("SELECT nilai FROM pengaturan WHERE kunci = 'versi'")->fetchColumn();
        if (is_string($v) && $v !== '') $versi = $v;
    } catch (Throwable $e) {
        // pengaturan belum ada — pakai default
    }
} catch (Throwable $e) {
    // koneksi gagal — laporkan apa adanya
}

$keluar([
    'status' => $dbOk ? 'ok' : 'gangguan',
    'db'     => $dbOk,
    'versi'  => $versi,
    'waktu'  => gmdate('c'),
], $dbOk ? 200 : 503);
