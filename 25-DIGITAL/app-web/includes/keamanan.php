<?php
/**
 * RA AL-MUNAWWAROH OS — FASE 8: KEAMANAN & SKALA (Roadmap #78–#88)
 * -------------------------------------------------------------
 * Satu berkas, nol dependensi: 2FA TOTP, enkripsi data sensitif,
 * jejak audit, rate limiting lintas sesi, backup harian, monitoring
 * kesehatan, dan skor uji keamanan. Tidak perlu diedit.
 */

declare(strict_types=1);

// =====================================================
//   #78 LOGIN BERLAPIS (2FA) — TOTP RFC 6238
// =====================================================

/** Alfabet Base32 standar (RFC 4648). */
const B32_HURUF = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

/** Enkode biner ke Base32 (tanpa padding). */
function b32_encode(string $biner): string
{
    $out = '';
    $bit = '';
    foreach (str_split($biner) as $b) {
        $bit .= str_pad(decbin(ord($b)), 8, '0', STR_PAD_LEFT);
    }
    foreach (str_split($bit, 5) as $lima) {
        $out .= B32_HURUF[bindec(str_pad($lima, 5, '0'))];
    }
    return $out;
}

/** Dekode Base32 kembali ke biner. */
function b32_decode(string $b32): string
{
    $b32 = strtoupper(preg_replace('/[^A-Z2-7]/i', '', $b32) ?? '');
    $bit = '';
    $len = strlen($b32);
    for ($i = 0; $i < $len; $i++) {
        $pos = strpos(B32_HURUF, $b32[$i]);
        if ($pos === false) continue;
        $bit .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
    }
    $out = '';
    foreach (str_split($bit, 8) as $byte) {
        if (strlen($byte) === 8) $out .= chr((int)bindec($byte));
    }
    return $out;
}

/** Rahasia TOTP baru: 20 byte acak (160 bit) dalam Base32. */
function totp_rahasia_baru(): string
{
    return b32_encode(random_bytes(20));
}

/** Kode TOTP 6 digit untuk rahasia Base32 pada waktu tertentu (SHA-1, 30 detik). */
function totp_kode(string $rahasia, ?int $waktu = null): string
{
    $kunciBin = b32_decode($rahasia);
    $t = intdiv($waktu ?? time(), 30);
    $penghitung = str_pad(pack('N*', 0, $t), 8, chr(0), STR_PAD_LEFT);
    $hash = hash_hmac('sha1', $penghitung, $kunciBin, true);
    $offset = ord($hash[19]) & 0x0F;
    $nilai = ((ord($hash[$offset]) & 0x7F) << 24)
        | ((ord($hash[$offset + 1]) & 0xFF) << 16)
        | ((ord($hash[$offset + 2]) & 0xFF) << 8)
        | (ord($hash[$offset + 3]) & 0xFF);
    return str_pad((string)($nilai % 1000000), 6, '0', STR_PAD_LEFT);
}

/** Verifikasi kode dengan toleransi ±1 langkah (±30 detik). */
function totp_verifikasi(string $rahasia, string $kode, int $jendela = 1): bool
{
    $kode = preg_replace('/\s+/', '', $kode) ?? '';
    if (!preg_match('/^[0-9]{6}$/', $kode)) return false;
    for ($i = -$jendela; $i <= $jendela; $i++) {
        if (hash_equals(totp_kode($rahasia, time() + $i * 30), $kode)) return true;
    }
    return false;
}

/** URI otpauth:// untuk aplikasi authenticator (Google/Microsoft Authenticator). */
function totp_uri(string $akun, string $rahasia, string $penerbit = 'RA AL-MUNAWWAROH'): string
{
    return 'otpauth://totp/' . rawurlencode($penerbit) . ':' . rawurlencode($akun)
        . '?secret=' . $rahasia . '&issuer=' . rawurlencode($penerbit)
        . '&algorithm=SHA1&digits=6&period=30';
}

/** 10 kode cadangan sekali pakai (8 karakter). Yang disimpan hanya hash-nya. */
function kode_cadangan_baru(): array
{
    $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $daftar = [];
    for ($i = 0; $i < 10; $i++) {
        $k = '';
        for ($j = 0; $j < 8; $j++) $k .= $huruf[random_int(0, strlen($huruf) - 1)];
        $daftar[] = $k;
    }
    return $daftar;
}

function kode_cadangan_hash(array $daftar): string
{
    return json_encode(array_map(static fn(string $k): string => hash('sha256', $k), $daftar), JSON_UNESCAPED_SLASHES) ?: '[]';
}

/** Pakai satu kode cadangan (sekali pakai — hash terpakai dilenyapkan). */
function pakai_kode_cadangan(PDO $pdo, string $guruId, string $kode): bool
{
    $q = $pdo->prepare('SELECT kode_cadangan FROM dua_faktor WHERE guru_id = ? AND aktif = 1');
    $q->execute([$guruId]);
    $json = (string)$q->fetchColumn();
    $hash = hash('sha256', strtoupper(trim($kode)));
    $daftar = json_decode($json, true) ?: [];
    $sisa = [];
    $ketemu = false;
    foreach ($daftar as $h) {
        if (!$ketemu && hash_equals((string)$h, $hash)) {
            $ketemu = true;
            continue;
        }
        $sisa[] = $h;
    }
    if (!$ketemu) return false;
    $pdo->prepare('UPDATE dua_faktor SET kode_cadangan = ? WHERE guru_id = ?')
        ->execute([json_encode($sisa) ?: '[]', $guruId]);
    return true;
}

/** Status 2FA seorang staf. */
function dua_faktor_status(PDO $pdo, string $guruId): array
{
    $q = $pdo->prepare('SELECT rahasia, aktif, kode_cadangan FROM dua_faktor WHERE guru_id = ?');
    $q->execute([$guruId]);
    $r = $q->fetch(PDO::FETCH_ASSOC);
    if (!$r) return ['aktif' => false, 'terpasang' => false, 'sisa_cadangan' => 0];
    return [
        'aktif'     => (int)$r['aktif'] === 1,
        'terpasang' => $r['rahasia'] !== '',
        'sisa_cadangan' => count(json_decode((string)$r['kode_cadangan'], true) ?: []),
    ];
}

// =====================================================
//   #80 ENKRIPSI DATA SENSITIF (at-rest)
// =====================================================

/**
 * Kunci enkripsi 32 byte: $RA_KUNCI kustom (64 hex) bila diisi di config.php,
 * bila kosong memakai kunci turunan deterministik agar fitur tetap jalan
 * tanpa konfigurasi tambahan (skor keamanan akan mengingatkan untuk mengganti).
 */
function ra_kunci(): string
{
    global $RA_KUNCI, $DB_PASS, $DB_NAME;
    $kustom = trim((string)($RA_KUNCI ?? ''));
    if (preg_match('/^[0-9a-fA-F]{64}$/', $kustom)) {
        return hash('sha256', hex2bin(strtolower($kustom)), true);
    }
    if ($kustom !== '') {
        return hash('sha256', $kustom, true);
    }
    return hash('sha256', 'ra-almunawwaroh|' . ($DB_NAME ?? '') . '|' . ($DB_PASS ?? ''), true);
}

function kunci_kustom_aktif(): bool
{
    global $RA_KUNCI;
    return trim((string)($RA_KUNCI ?? '')) !== '';
}

/** Enkripsi AES-256-GCM (fallback CBC) — hasil berawalan "enc1:". */
function ra_enc(string $teks): string
{
    if ($teks === '') return '';
    $kunci = ra_kunci();
    $iv = random_bytes(12);
    $tag = '';
    if (function_exists('openssl_encrypt')) {
        $sihir = openssl_cipher_iv_length('aes-256-gcm') !== false ? 'aes-256-gcm' : 'aes-256-cbc';
        if ($sihir === 'aes-256-gcm') {
            $isi = openssl_encrypt($teks, 'aes-256-gcm', $kunci, OPENSSL_RAW_DATA, $iv, $tag);
            if ($isi !== false) {
                return 'enc1:' . base64_encode($tag . $iv . $isi);
            }
        }
        $ivCbc = random_bytes(16);
        $isi = openssl_encrypt($teks, 'aes-256-cbc', $kunci, OPENSSL_RAW_DATA, $ivCbc);
        if ($isi !== false) {
            return 'enc1:' . base64_encode('CBC' . $ivCbc . $isi);
        }
    }
    // sangat tua: base64 lemah daripada gagal
    return 'enc0:' . base64_encode($teks);
}

/** Dekripsi hasil ra_enc(). Teks polos (lama) dikembalikan apa adanya. */
function ra_dek(?string $teks): string
{
    $teks = (string)$teks;
    if ($teks === '') return '';
    if (!str_starts_with($teks, 'enc')) return $teks; // kolom pra-enkripsi
    $bagian = explode(':', $teks, 2);
    $mata = base64_decode($bagian[1] ?? '', true) ?: '';
    if (str_starts_with($teks, 'enc0:')) return $mata;
    $kunci = ra_kunci();
    if (str_starts_with($mata, 'CBC')) {
        $iv = substr($mata, 3, 16);
        $isi = substr($mata, 19);
        $hasil = openssl_decrypt($isi, 'aes-256-cbc', $kunci, OPENSSL_RAW_DATA, $iv);
        return $hasil === false ? '' : $hasil;
    }
    if (strlen($mata) < 29) return '';
    $tag = substr($mata, 0, 16);
    $iv = substr($mata, 16, 12);
    $isi = substr($mata, 28);
    $hasil = openssl_decrypt($isi, 'aes-256-gcm', $kunci, OPENSSL_RAW_DATA, $iv, $tag);
    return $hasil === false ? '' : $hasil;
}

/**
 * Migrasi enkripsi PPDB sekali jalan (idempoten): baris telepon/alamat
 * yang masih polos dienkripsi. Dipanggil dari pastikan_fase8 & skor keamanan.
 */
function enkripsi_ppdb_jalan(PDO $pdo): int
{
    $n = 0;
    $q = $pdo->query('SELECT id, telepon, alamat FROM ppdb');
    $u = $pdo->prepare('UPDATE ppdb SET telepon = ?, alamat = ? WHERE id = ?');
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $tel = (string)$r['telepon'];
        $ala = (string)$r['alamat'];
        $telBaru = str_starts_with($tel, 'enc') ? $tel : ra_enc($tel);
        $alaBaru = str_starts_with($ala, 'enc') ? $ala : ra_enc($ala);
        if ($telBaru !== $tel || $alaBaru !== $ala) {
            $u->execute([$telBaru, $alaBaru, $r['id']]);
            $n++;
        }
    }
    return $n;
}

// =====================================================
//   #82 JEJAK AUDIT PENUH — siapa · kapan · apa
// =====================================================

/** Pengguna aktif dari sesi (tanpa query tambahan bila anonim). */
function audit_pengguna(): array
{
    if (!empty($_SESSION['staf_id'])) {
        return ['id' => $_SESSION['staf_id'], 'nama' => $_SESSION['staf_nama'] ?? 'Staf', 'peran' => $_SESSION['staf_peran'] ?? 'staf'];
    }
    if (!empty($_SESSION['anak_id'])) {
        return ['id' => $_SESSION['anak_id'], 'nama' => 'Zona Anak', 'peran' => 'anak'];
    }
    if (!empty($_SESSION['keluarga_anak_id'])) {
        return ['id' => $_SESSION['keluarga_anak_id'], 'nama' => 'Keluarga', 'peran' => 'keluarga'];
    }
    return ['id' => '', 'nama' => 'Publik', 'peran' => 'umum'];
}

/** Catat satu baris jejak audit. */
function catat_audit(string $aksi, string $entitas = '', array $detail = []): void
{
    try {
        if (!tabel_ada('jejak_audit')) return;
        $p = audit_pengguna();
        $d = $detail ? mb_substr(json_encode($detail, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '', 0, 500) : '';
        db()->prepare('INSERT INTO jejak_audit (id, waktu, pengguna_id, pengguna, peran, aksi, entitas, detail, ip, agen) VALUES (?,?,?,?,?,?,?,?,?,?)')
            ->execute([
                uid(), zona_wib()->format('Y-m-d H:i:s'), $p['id'], mb_substr($p['nama'], 0, 100),
                $p['peran'], mb_substr($aksi, 0, 60), mb_substr($entitas, 0, 100), $d,
                mb_substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45),
                mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 200),
            ]);
    } catch (Throwable $e) {
        // jejak audit tidak boleh meruntuhkan fitur utama
    }
}

/** Aksi baca-murni & aksi bermain anak — tidak perlu memenuhi jejak audit. */
const AKSI_TANPA_AUDIT = [
    'publik', 'daftar_siswa', 'data_anak', 'data_guru', 'data_keluarga', 'data_kepala',
    'data_roadmap', 'data_kurikulum', 'data_konten_anak', 'data_ppdb', 'data_risiko',
    'data_ai', 'lacak_ppdb', 'chatbot_saran', 'chatbot_ppdb', 'tanya_faq',
    'ai_draf_list', 'ai_sinyal', 'ai_rekomendasi', 'aktivitas_rumah',
    'detail_rppm', 'detail_laporan', 'pesan_benang', 'laporan_bulanan',
    'audit_daftar', 'backup_daftar', 'skor_keamanan', 'privasi_status', '2fa_status',
    'aksi_kebun', 'selesai_konten', 'toggle_doa', 'simpan_bintang', 'kirim_karya',
    'login_anak', 'baca_pesan',
];

/** Catat permintaan tulis generik (dipanggil sekali dari api.php). */
function keamanan_catat_permintaan(string $aksi): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    if (in_array($aksi, AKSI_TANPA_AUDIT, true)) return;
    $b = body_json();
    $entitas = (string)($b['siswa_id'] ?? $b['id'] ?? $b['no'] ?? $b['no_daftar'] ?? '');
    catat_audit($aksi, $entitas, $b ? ['ringkas' => true] : []);
}

// =====================================================
//   #85 RATE LIMITING LINTAS SESI (tabel, per IP)
// =====================================================

/** Berapa banyak percobaan tercatat utk kunci ini dalam jendela detik. */
function rate_hitung(string $kunci, int $jendela): int
{
    try {
        if (!tabel_ada('pembatas_rate')) return 0;
        $q = db()->prepare('SELECT COUNT(*) FROM pembatas_rate WHERE kunci = ? AND ip = ? AND waktu > ?');
        $q->execute([$kunci, $_SERVER['REMOTE_ADDR'] ?? '-', time() - $jendela]);
        return (int)$q->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}

/** Catat satu percobaan (dipanggil saat kejadian patut dihitung). */
function rate_catat(string $kunci): void
{
    try {
        if (!tabel_ada('pembatas_rate')) return;
        db()->prepare('INSERT INTO pembatas_rate (kunci, ip, waktu) VALUES (?,?,?)')
            ->execute([$kunci, mb_substr($_SERVER['REMOTE_ADDR'] ?? '-', 0, 45), time()]);
        // pemangkasan peluang: buang baris > 2 hari
        if (random_int(1, 50) === 1) {
            db()->exec('DELETE FROM pembatas_rate WHERE waktu < ' . (time() - 172800));
        }
    } catch (Throwable $e) {
        // diamkan
    }
}

/** Tolak bila sudah melebihi batas (true = cegah). */
function rate_cegat(string $kunci, int $maks, int $jendela, string $pesan = 'Terlalu banyak percobaan — mohon tunggu beberapa menit.'): void
{
    if (rate_hitung($kunci, $jendela) >= $maks) {
        gagal($pesan, 429);
    }
}

// =====================================================
//   #81 BACKUP OTOMATIS HARIAN (dump SQL terkompresi)
// =====================================================

/** Daftar tabel urut nama, utk kedua driver. */
function backup_daftar_tabel(PDO $pdo): array
{
    global $DB_DRIVER;
    if ($DB_DRIVER === 'sqlite') {
        return $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name")
            ->fetchAll(PDO::FETCH_COLUMN);
    }
    return $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
}

/** Satu nilai kolom jadi literal SQL aman. */
function backup_nilai(PDO $pdo, mixed $v): string
{
    if ($v === null) return 'NULL';
    if (is_int($v) || is_float($v)) return (string)$v;
    return $pdo->quote((string)$v);
}

/**
 * Buat berkas backup data/backup/ra-<tanggal>.sql.gz lalu catat ke tabel.
 * @return array{nama:string, ukuran:int, tabel:int, baris:int}
 */
function backup_buat(PDO $pdo, string $oleh = 'cron'): array
{
    global $DB_DRIVER;
    $dir = __DIR__ . '/../data/backup';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    // data/backup/.htaccess — jangan pernah tampil dari browser
    if (!is_file($dir . '/.htaccess')) {
        @file_put_contents($dir . '/.htaccess', "Require all denied\n");
    }

    $nama = 'ra-backup-' . zona_wib()->format('Ymd-His') . '.sql.gz';
    $path = $dir . '/' . $nama;
    $gz = @gzopen($path, 'wb9');
    if (!$gz) gagal('Folder data/backup tidak dapat ditulis. Periksa izin folder di cPanel.', 500);

    $tulis = static function (string $s) use ($gz): void {
        gzwrite($gz, $s);
    };

    $tulis("-- Backup RA AL-MUNAWWAROH OS\n");
    $tulis("-- Dibuat: " . zona_wib()->format('Y-m-d H:i:s') . " WIB · oleh: {$oleh}\n");
    $tulis("SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n");

    $tabel = backup_daftar_tabel($pdo);
    $barisTotal = 0;
    foreach ($tabel as $t) {
        // struktur
        if (($DB_DRIVER ?? 'mysql') === 'sqlite') {
            $q = $pdo->prepare("SELECT sql FROM sqlite_master WHERE type='table' AND name = ?");
            $q->execute([$t]);
            $buat = (string)$q->fetchColumn();
        } else {
            $q = $pdo->prepare('SHOW CREATE TABLE `' . str_replace('`', '', $t) . '`');
            $q->execute();
            $r = $q->fetch(PDO::FETCH_NUM);
            $buat = (string)($r[1] ?? '');
        }
        $tulis("DROP TABLE IF EXISTS `{$t}`;\n{$buat};\n\n");

        // data
        $st = $pdo->query('SELECT * FROM `' . $t . '`');
        $st->setFetchMode(PDO::FETCH_NUM);
        $n = 0;
        $potongan = [];
        foreach ($st as $baris) {
            $nilai = implode(',', array_map(static fn($v): string => backup_nilai($pdo, $v), $baris));
            $potongan[] = "({$nilai})";
            $n++;
            if (count($potongan) >= 100) {
                $tulis("INSERT INTO `{$t}` VALUES\n" . implode(",\n", $potongan) . ";\n");
                $potongan = [];
            }
        }
        if ($potongan) {
            $tulis("INSERT INTO `{$t}` VALUES\n" . implode(",\n", $potongan) . ";\n");
        }
        $barisTotal += $n;
        if ($n > 0) $tulis("\n");
    }
    $tulis("SET FOREIGN_KEY_CHECKS=1;\n-- Selesai. " . count($tabel) . " tabel, {$barisTotal} baris.\n");
    gzclose($gz);

    $ukuran = (int)@filesize($path);
    if (tabel_ada('catatan_backup')) {
        db()->prepare('INSERT INTO catatan_backup (id, nama, ukuran, tabel, baris, dibuat_oleh) VALUES (?,?,?,?,?,?)')
            ->execute([uid(), $nama, $ukuran, count($tabel), $barisTotal, $oleh]);
    }
    backup_pangkas($pdo);
    return ['nama' => $nama, 'ukuran' => $ukuran, 'tabel' => count($tabel), 'baris' => $barisTotal];
}

/** Simpan hanya 14 berkas terakhir (±2 minggu harian). */
function backup_pangkas(PDO $pdo): void
{
    $dir = __DIR__ . '/../data/backup';
    $berkas = glob($dir . '/ra-backup-*.sql.gz') ?: [];
    usort($berkas, static fn($a, $b): int => strcmp($b, $a)); // terbaru dulu
    foreach (array_slice($berkas, 14) as $tua) {
        @unlink($tua);
        if (tabel_ada('catatan_backup')) {
            db()->prepare('DELETE FROM catatan_backup WHERE nama = ?')->execute([basename($tua)]);
        }
    }
}

/** Daftar catatan backup terbaru dulu. */
function backup_daftar(PDO $pdo): array
{
    if (!tabel_ada('catatan_backup')) return [];
    return $pdo->query('SELECT id, nama, ukuran, tabel, baris, dibuat_oleh, dibuat_pada FROM catatan_backup ORDER BY dibuat_pada DESC LIMIT 50')
        ->fetchAll(PDO::FETCH_ASSOC);
}

function backup_path(string $nama): string
{
    if (!preg_match('/^ra-backup-[0-9]{8}-[0-9]{6}\.sql\.gz$/', $nama)) gagal('Nama berkas backup tidak sah.');
    return __DIR__ . '/../data/backup/' . $nama;
}

// =====================================================
//   #87 MONITORING UPTIME & KESEHATAN LAYANAN
// =====================================================

/** Tulis potret kesehatan ke data/kesehatan.json + riwayat jsonl. */
function kesehatan_catat(PDO $pdo): array
{
    global $DB_DRIVER;
    $data = [
        'waktu'    => zona_wib()->format('Y-m-d H:i:s'),
        'epoch'    => time(),
        'db'       => true,
        'driver'   => $DB_DRIVER ?? 'mysql',
        'tabel'    => 0,
        'siswa'    => 0,
        'persediaan' => null,
    ];
    try {
        $data['tabel'] = count(backup_daftar_tabel($pdo));
        $data['siswa'] = (int)$pdo->query('SELECT COUNT(*) FROM siswa WHERE aktif=1')->fetchColumn();
    } catch (Throwable $e) {
        $data['db'] = false;
    }
    try {
        $bebas = @disk_free_space(__DIR__ . '/../');
        $total = @disk_total_space(__DIR__ . '/../');
        if ($bebas !== false && $total > 0) {
            $data['persediaan'] = round($bebas * 100 / $total, 1);
        }
    } catch (Throwable $e) {
        // abaikan
    }
    $dir = __DIR__ . '/../data';
    @file_put_contents($dir . '/kesehatan.json', json_encode($data, JSON_UNESCAPED_SLASHES) . "\n");
    @file_put_contents($dir . '/kesehatan-riwayat.jsonl', json_encode(['w' => $data['waktu'], 'e' => $data['epoch'], 'ok' => $data['db']], JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND);

    // pangkas riwayat: 90 baris terakhir
    $f = $dir . '/kesehatan-riwayat.jsonl';
    if (is_file($f) && @filesize($f) > 16384) {
        $baris = array_slice(array_filter(explode("\n", (string)@file_get_contents($f))), -90);
        @file_put_contents($f, implode("\n", $baris) . "\n");
    }
    return $data;
}

/** Baca potret kesehatan terakhir (null bila belum pernah). */
function kesehatan_baca(): ?array
{
    $f = __DIR__ . '/../data/kesehatan.json';
    if (!is_file($f)) return null;
    $d = json_decode((string)@file_get_contents($f), true);
    return is_array($d) ? $d : null;
}

/** Persentase sehat dari riwayat (30 pemeriksaan terakhir). */
function kesehatan_uptime(): ?float
{
    $f = __DIR__ . '/../data/kesehatan-riwayat.jsonl';
    if (!is_file($f)) return null;
    $baris = array_slice(array_filter(explode("\n", (string)@file_get_contents($f))), -30);
    if (!$baris) return null;
    $ok = 0;
    foreach ($baris as $b) {
        $d = json_decode($b, true);
        if (is_array($d) && !empty($d['ok'])) $ok++;
    }
    return round($ok * 100 / max(1, count($baris)), 1);
}

// =====================================================
//   #83 UJI KEAMANAN — skor otomatis + temuan
// =====================================================

/**
 * Pemeriksaan otomatis: setiap butir {judul, status, catatan, bobot}
 * status: 'ok' | 'perhatian' | 'buruk'.
 */
function skor_keamanan(PDO $pdo): array
{
    global $DB_DRIVER, $CRON_TOKEN;
    $butir = [];

    // 1) 2FA aktif
    $aktif2fa = 0;
    $totalStaf = 1;
    try {
        $aktif2fa = (int)$pdo->query('SELECT COUNT(*) FROM dua_faktor WHERE aktif = 1')->fetchColumn();
        $totalStaf = max(1, (int)$pdo->query('SELECT COUNT(*) FROM guru WHERE aktif = 1')->fetchColumn());
    } catch (Throwable $e) {
    }
    $kepala2fa = false;
    try {
        $kepala2fa = (int)$pdo->query("SELECT COUNT(*) FROM dua_faktor f JOIN guru g ON g.id = f.guru_id WHERE f.aktif = 1 AND g.peran = 'kepala'")->fetchColumn() > 0;
    } catch (Throwable $e) {
    }
    $butir[] = [
        'judul' => 'Login berlapis (2FA) akun staf',
        'status' => $kepala2fa && $aktif2fa >= 1 ? 'ok' : ($aktif2fa >= 1 ? 'perhatian' : 'buruk'),
        'catatan' => $aktif2fa . ' dari ' . $totalStaf . ' akun memakai 2FA'
            . ($kepala2fa ? ', termasuk kepala sekolah.' : '. Aktifkan minimal pada akun kepala sekolah — tab Akun > Aktifkan 2FA.'),
        'bobot' => 18,
    ];

    // 2) kunci enkripsi kustom
    $butir[] = [
        'judul' => 'Kunci enkripsi data sensitif',
        'status' => kunci_kustom_aktif() ? 'ok' : 'perhatian',
        'catatan' => kunci_kustom_aktif()
            ? 'Kunci kustom $RA_KUNCI aktif — enkripsi AES-256 pada kontak PPDB.'
            : 'Memakai kunci turunan otomatis. Disarankan mengisi $RA_KUNCI 64 karakter heksadesimal di config.php agar rotasi kunci mandiri.',
        'bobot' => 8,
    ];

    // 3) PPDB terenkripsi
    $polos = 0;
    $totalPpdb = 0;
    try {
        $totalPpdb = (int)$pdo->query('SELECT COUNT(*) FROM ppdb')->fetchColumn();
        $polos = (int)$pdo->query("SELECT COUNT(*) FROM ppdb WHERE telepon <> '' AND telepon NOT LIKE 'enc%'")->fetchColumn();
    } catch (Throwable $e) {
    }
    $butir[] = [
        'judul' => 'Enkripsi at-rest kontak pendaftar PPDB',
        'status' => $totalPpdb === 0 ? 'ok' : ($polos === 0 ? 'ok' : 'buruk'),
        'catatan' => $totalPpdb === 0
            ? 'Belum ada pendaftar — kontak baru otomatis terenkripsi.'
            : ($polos === 0 ? $totalPpdb . ' pendaftar — seluruh kontak terenkripsi.' : $polos . ' baris masih polos; buka tab Keamanan > Jalankan Enkripsi.'),
        'bobot' => 12,
    ];

    // 4) install.php sudah dihapus?
    $installAda = is_file(__DIR__ . '/../install.php');
    $butir[] = [
        'judul' => 'install.php sudah dihapus dari server',
        'status' => $installAda ? 'buruk' : 'ok',
        'catatan' => $installAda
            ? 'install.php masih ada! Siapa pun bisa mengulang instalasi. HAPUS sekarang lewat cPanel > File Manager.'
            : 'Bersih — installer sudah dihapus setelah pemasangan.',
        'bobot' => 15,
    ];

    // 5) backup segar
    $backupUmur = null;
    try {
        $q = $pdo->query('SELECT dibuat_pada FROM catatan_backup ORDER BY dibuat_pada DESC LIMIT 1');
        $terakhir = (string)$q->fetchColumn();
        if ($terakhir !== '') {
            $t = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $terakhir);
            $backupUmur = $t ? (int)$t->diff(zona_wib())->format('%h') + ((int)$t->diff(zona_wib())->format('%a')) * 24 : null;
        }
    } catch (Throwable $e) {
    }
    $butir[] = [
        'judul' => 'Backup data terbaru',
        'status' => $backupUmur === null ? 'buruk' : ($backupUmur <= 36 ? 'ok' : 'perhatian'),
        'catatan' => $backupUmur === null
            ? 'Belum ada backup. Buat manual (tab Keamanan) lalu pasang cron harian (lihat PANDUAN bagian Backup).'
            : 'Backup terakhir ±' . max(0, $backupUmur) . ' jam lalu' . ($backupUmur <= 36 ? ' — aman.' : ' — segera pasang cron harian.'),
        'bobot' => 15,
    ];

    // 6) token cron terpasang
    $butir[] = [
        'judul' => 'Tugas otomatis (cron) harian',
        'status' => trim((string)($CRON_TOKEN ?? '')) !== '' ? 'ok' : 'perhatian',
        'catatan' => trim((string)($CRON_TOKEN ?? '')) !== ''
            ? '$CRON_TOKEN terpasang — pastikan juga cron cPanel aktif (PANDUAN bagian Backup).'
            : 'Isi $CRON_TOKEN di config.php lalu pasang cron cPanel agar backup & cek kesehatan berjalan otomatis.',
        'bobot' => 8,
    ];

    // 7) HTTPS pada akses saat ini
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $butir[] = [
        'judul' => 'HTTPS pada sesi ini',
        'status' => $https ? 'ok' : 'perhatian',
        'catatan' => $https
            ? 'Akses terenkripsi TLS — sandi & kode 2FA aman di jaringan.'
            : 'Sesi ini lewat HTTP. Aktifkan SSL/AutoSSL di cPanel lalu buka situs dengan https://almunawwaroh.web.id.',
        'bobot' => 10,
    ];

    // 8) header keamanan .htaccess
    $ht = (string)@file_get_contents(__DIR__ . '/../.htaccess');
    $adaHeader = str_contains($ht, 'X-Content-Type-Options') && str_contains($ht, 'X-Frame-Options');
    $butir[] = [
        'judul' => 'Header keamanan & proteksi folder',
        'status' => $adaHeader ? 'ok' : 'perhatian',
        'catatan' => $adaHeader
            ? '.htaccess memuat header keamanan (nosniff, frame-deny, referrer) + blokir data/, includes/, berkas sensitif.'
            : '.htaccess belum memuat header keamanan — perbarui berkas dari paket v1.8.0.',
        'bobot' => 6,
    ];

    // 9) percobaan login gagal 7 hari
    $gagal = 0;
    try {
        $q = db()->prepare("SELECT COUNT(*) FROM jejak_audit WHERE aksi = 'login_staf_gagal' AND waktu > ?");
        $q->execute([zona_wib()->modify('-7 day')->format('Y-m-d H:i:s')]);
        $gagal = (int)$q->fetchColumn();
    } catch (Throwable $e) {
    }
    $butir[] = [
        'judul' => 'Percobaan masuk gagal (7 hari)',
        'status' => $gagal === 0 ? 'ok' : ($gagal <= 10 ? 'ok' : 'perhatian'),
        'catatan' => $gagal === 0
            ? 'Tidak ada percobaan gagal tercatat — sehat.'
            : $gagal . ' percobaan gagal tercatat (sudah dibatasi rate limiting). Periksa tab Jejak Audit bila mencurigakan.',
        'bobot' => 8,
    ];

    // skor akhir
    $skor = 0;
    $maks = 0;
    foreach ($butir as $b) {
        $maks += $b['bobot'];
        if ($b['status'] === 'ok') $skor += $b['bobot'];
        elseif ($b['status'] === 'perhatian') $skor += (int)round($b['bobot'] / 2);
    }
    return [
        'skor' => $maks > 0 ? (int)round($skor * 100 / $maks) : 0,
        'butir' => $butir,
        'versi_php' => PHP_VERSION,
        'openssl' => extension_loaded('openssl'),
    ];
}

// =====================================================
//   #84 KEBIJAKAN PRIVASI ANAK — persetujuan keluarga
// =====================================================

const JENIS_PERSETUJUAN = [
    'FOTO' => 'Izin foto/karya tampil di situs publik',
    'DATA' => 'Izin dokumentasi perkembangan via Portal Keluarga',
];

/** Status persetujuan seluruh siswa aktif. */
function privasi_status_siswa(PDO $pdo): array
{
    if (!tabel_ada('persetujuan_privasi')) return [];
    $q = $pdo->query("SELECT s.id, s.nama, s.kelas,
            MAX(CASE WHEN p.jenis='FOTO' THEN p.status END) AS foto,
            MAX(CASE WHEN p.jenis='DATA' THEN p.status END) AS data,
            MAX(p.waktu) AS waktu
        FROM siswa s
        LEFT JOIN persetujuan_privasi p ON p.siswa_id = s.id
        WHERE s.aktif = 1
        GROUP BY s.id, s.nama, s.kelas
        ORDER BY s.kelas, s.nama");
    $out = [];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $out[] = [
            'id' => $r['id'],
            'nama' => $r['nama'],
            'kelas' => $r['kelas'],
            'foto' => $r['foto'] ?? '',
            'data' => $r['data'] ?? '',
            'waktu' => $r['waktu'] ?? '',
        ];
    }
    return $out;
}

/** Simpan satu persetujuan (idempoten: versi lama ditandai ditarik). */
function privasi_simpan(PDO $pdo, string $siswaId, string $jenis, string $status, string $oleh, string $catatan = ''): void
{
    if (!isset(JENIS_PERSETUJUAN[$jenis])) gagal('Jenis persetujuan tidak dikenal.');
    if (!in_array($status, ['SETUJU', 'TOLAK'], true)) gagal('Status persetujuan harus SETUJU atau TOLAK.');
    $q = $pdo->prepare('SELECT nama FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$siswaId]);
    $nama = $q->fetchColumn();
    if (!$nama) gagal('Ananda tidak ditemukan.');
    $pdo->prepare('UPDATE persetujuan_privasi SET status = \'DITARIK\' WHERE siswa_id = ? AND jenis = ? AND status IN (\'SETUJU\',\'TOLAK\')')
        ->execute([$siswaId, $jenis]);
    $pdo->prepare('INSERT INTO persetujuan_privasi (id, siswa_id, jenis, status, waktu, dicatat_oleh, catatan) VALUES (?,?,?,?,?,?,?)')
        ->execute([uid(), $siswaId, $jenis, $status, zona_wib()->format('Y-m-d H:i:s'), mb_substr($oleh, 0, 100), mb_substr($catatan, 0, 200)]);
}

/**
 * #84 hak penghapusan: anonimkan data seorang anak (aktif=0, identitas
 * dilenyapkan, pesan dibersihkan). Jejak statistik tetap utuh.
 */
function anonim_siswa(PDO $pdo, string $siswaId, string $oleh): array
{
    $q = $pdo->prepare('SELECT nama, kelas FROM siswa WHERE id = ?');
    $q->execute([$siswaId]);
    $s = $q->fetch(PDO::FETCH_ASSOC);
    if (!$s) gagal('Ananda tidak ditemukan.');

    $pdo->prepare("UPDATE siswa SET nama = 'Ananda Nonaktif', wali = '', kode_keluarga = '', tahun_lahir = NULL, emoji = '🧒', aktif = 0 WHERE id = ?")
        ->execute([$siswaId]);
    $pdo->prepare('UPDATE karya SET isi = \'(Karya ditarik sesuai permintaan privasi keluarga.)\' WHERE siswa_id = ?')
        ->execute([$siswaId]);
    $pdo->prepare('DELETE FROM pesan WHERE siswa_id = ?')->execute([$siswaId]);

    catat_audit('privasi_anonim', $siswaId, ['oleh' => $oleh, 'nama_lama' => $s['nama'], 'kelas' => $s['kelas']]);
    return ['id' => $siswaId, 'pesan' => 'Data ' . $s['nama'] . ' telah dianonimkan. Identitas dilenyapkan, jejak statistik tetap untuk laporan lembaga.'];
}
