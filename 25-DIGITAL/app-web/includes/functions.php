<?php
/**
 * RA AL-MUNAWWAROH OS — FUNGSI BANTU
 * Tidak perlu diedit.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_name('raalmunawwaroh');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'path'     => '/',
    ]);
    session_start();
}

/** ID unik 24 karakter heksadesimal. */
function uid(): string
{
    return bin2hex(random_bytes(12));
}

/** Output JSON standar lalu berhenti. */
function json_out(array $data, int $kode = 200): never
{
    http_response_code($kode);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function sukses(array $data = []): never
{
    json_out(['ok' => true, 'data' => $data]);
}

function gagal(string $pesan, int $kode = 400): never
{
    json_out(['ok' => false, 'pesan' => $pesan], $kode);
}

/** Escape output HTML (anti-XSS). */
function e(?string $teks): string
{
    return htmlspecialchars((string)$teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Baca body JSON dari permintaan POST. */
function body_json(): array
{
    $mentah = file_get_contents('php://input') ?: '';
    $data = json_decode($mentah, true);
    return is_array($data) ? $data : [];
}

/** Pastikan permintaan berasal dari situs yang sama (anti-CSRF sederhana). */
function cek_asal(): void
{
    $asal  = $_SERVER['HTTP_ORIGIN'] ?? '';
    $host  = $_SERVER['HTTP_HOST'] ?? '';
    if ($asal === '' || $host === '') {
        return; // permintaan tanpa Origin (mis. curl) dibiarkan lolos ke lapisan berikutnya
    }
    $asalHost = parse_url($asal, PHP_URL_HOST);
    $hostHost = parse_url('http://' . $host, PHP_URL_HOST);
    $asalPort = parse_url($asal, PHP_URL_PORT);
    $hostPort = parse_url('http://' . $host, PHP_URL_PORT);
    if ($asalHost !== $hostHost) {
        gagal('Permintaan tidak sah.', 403);
    }
    if ($asalPort && $hostPort && $asalPort !== $hostPort) {
        gagal('Permintaan tidak sah.', 403);
    }
}

/** Waktu sekarang zona WIB (Asia/Jakarta). */
function zona_wib(): DateTimeImmutable
{
    try {
        return new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
    } catch (Exception) {
        return new DateTimeImmutable('now');
    }
}

function hari_ini(): string
{
    return zona_wib()->format('Y-m-d');
}

const NAMA_HARI = [
    'Sunday' => 'Ahad', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
];
const NAMA_BULAN = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
];

/** Format tanggal Indonesia: "Sabtu, 28 November 2026". */
function tanggal_indo(string $iso, bool $denganHari = true): string
{
    $t = DateTimeImmutable::createFromFormat('Y-m-d', $iso);
    if (!$t) return $iso;
    $hari = $denganHari ? NAMA_HARI[$t->format('l')] . ', ' : '';
    return $hari . (int)$t->format('j') . ' ' . NAMA_BULAN[(int)$t->format('n')] . ' ' . $t->format('Y');
}

/** Hitung selisih hari antara dua tanggal (a - b). */
function selisih_hari(string $a, string $b): int
{
    $ta = DateTimeImmutable::createFromFormat('Y-m-d', $a);
    $tb = DateTimeImmutable::createFromFormat('Y-m-d', $b);
    if (!$ta || !$tb) return 0;
    return (int)$ta->diff($tb)->format('%r%a');
}

/** Tambah hari ke tanggal ISO. */
function tambah_hari(string $iso, int $hari): string
{
    $t = DateTimeImmutable::createFromFormat('Y-m-d', $iso);
    if (!$t) return $iso;
    return $t->modify(sprintf('%+d day', $hari))->format('Y-m-d');
}

/** Daftar hari sekolah (Senin–Jumat) mundur sebanyak n hari dari hari ini. */
function hari_sekolah(int $n): array
{
    $hasil = [];
    $t = zona_wib();
    while (count($hasil) < $n) {
        if ((int)$t->format('N') <= 5) {
            $hasil[] = $t->format('Y-m-d');
        }
        $t = $t->modify('-1 day');
    }
    return array_reverse($hasil);
}

/**
 * Gelar level bintang Zona Anak (Fase 2 — Roadmap #16 "Sistem Bintang & Lencana").
 * Semakin banyak bintang baik dari doa, permainan, observasi guru, dan karya —
 * semakin tinggi gelar Ananda.
 */
function level_bintang(int $bintang): array
{
    $ambang = [
        [0,   'Sahabat Baru',       '🌱'],
        [25,  'Penjelajah Cilik',   '🐣'],
        [75,  'Pemburu Bintang',    '🐝'],
        [150, 'Ksatria Adab',       '🦁'],
        [250, 'Bintang Kelas',      '🌟'],
        [400, 'Legenda Munawwaroh', '👑'],
    ];
    $idx = 0;
    foreach ($ambang as $i => $a) {
        if ($bintang >= $a[0]) {
            $idx = $i;
        }
    }
    $now  = $ambang[$idx];
    $next = $ambang[$idx + 1] ?? null;
    $progres = $next
        ? (int)round(($bintang - $now[0]) * 100 / max(1, $next[0] - $now[0]))
        : 100;
    return [
        'no'           => $idx + 1,
        'gelar'        => $now[1],
        'emoji'        => $now[2],
        'ambang'       => $now[0],
        'total_level'  => count($ambang),
        'berikutnya'   => $next ? ['gelar' => $next[1], 'emoji' => $next[2], 'ambang' => $next[0]] : null,
        'sisa_bintang' => $next ? max(0, $next[0] - $bintang) : 0,
        'progres'      => max(0, min(100, $progres)),
    ];
}

/**
 * Tambah bintang seorang siswa + deteksi kenaikan gelar (Fase 2 — Roadmap #22
 * "Sertifikat Bermain"). Saat gelar naik, prestasi "Sertifikat …" otomatis
 * tercatat dan sertifikat digital siap dicetak dari Zona Anak.
 *
 * @return array{bintang:int,level:array,level_naik:bool,sertifikat:?array}
 */
function tambah_bintang_siswa(PDO $pdo, string $siswaId, int $jumlah): array
{
    $q = $pdo->prepare('SELECT id, nama, kelas, bintang FROM siswa WHERE id = ?');
    $q->execute([$siswaId]);
    $s = $q->fetch(PDO::FETCH_ASSOC);
    if (!$s) {
        gagal('Siswa tidak ditemukan.');
    }
    $sebelum = (int)$s['bintang'];
    $sesudah = max(0, $sebelum + $jumlah);
    $pdo->prepare('UPDATE siswa SET bintang = ? WHERE id = ?')->execute([$sesudah, $siswaId]);

    $lvlSebelum = level_bintang($sebelum);
    $lvl        = level_bintang($sesudah);
    $naik       = $lvl['no'] > $lvlSebelum['no'];
    $sertifikat = null;
    if ($naik) {
        $judul = 'Sertifikat ' . $lvl['gelar'];
        $pdo->prepare('INSERT INTO prestasi (id, siswa_id, judul, emoji, tanggal) VALUES (?,?,?,?,?)')
            ->execute([uid(), $siswaId, $judul, '🎓', hari_ini()]);
        $sertifikat = [
            'judul'       => $judul,
            'emoji'       => '🎓',
            'tanggal'     => hari_ini(),
            'nama'        => $s['nama'],
            'kelas'       => $s['kelas'],
            'bintang'     => $sesudah,
            'gelar'       => $lvl['gelar'],
            'level_emoji' => $lvl['emoji'],
        ];
    }
    return ['bintang' => $sesudah, 'level' => $lvl, 'level_naik' => $naik, 'sertifikat' => $sertifikat];
}

/** Tabel sudah dibuat? */
function tabel_ada(string $nama): bool
{
    global $DB_DRIVER;
    $pdo = db();
    if ($DB_DRIVER === 'sqlite') {
        $q = $pdo->prepare("SELECT name FROM sqlite_master WHERE type='table' AND name = ?");
    } else {
        $q = $pdo->prepare("SHOW TABLES LIKE ?");
    }
    $q->execute([$nama]);
    return $q->fetch() !== false;
}
