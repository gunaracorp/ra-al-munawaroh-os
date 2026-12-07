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
 * Gelar level bintang Zona Anak (Fase 2 — Roadmap #15 "Sistem Bintang & Lencana").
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
 * Tambah bintang seorang siswa + deteksi kenaikan gelar (Fase 2 — Roadmap #21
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

// =====================================================
//        FASE 5 — PPDB ONLINE & PAPAN RISIKO
// =====================================================

/**
 * Level risiko dari skor (kemungkinan × dampak) — Roadmap #53.
 * 1-4 RENDAH, 5-9 SEDANG, 10-14 TINGGI, 15-25 KRITIS.
 * @return array{kode:string,label:string,warna:string}
 */
function level_risiko(int $skor): array
{
    return match (true) {
        $skor >= 15 => ['kode' => 'KRITIS',  'label' => 'Kritis',  'warna' => '#fb7185'],
        $skor >= 10 => ['kode' => 'TINGGI',  'label' => 'Tinggi',  'warna' => '#fb923c'],
        $skor >= 5  => ['kode' => 'SEDANG',  'label' => 'Sedang',  'warna' => '#fbbf24'],
        default     => ['kode' => 'RENDAH', 'label' => 'Rendah',  'warna' => '#34d399'],
    };
}

/** Kategori risiko baku (RAM-020 — risiko & kesinambungan). */
const KATEGORI_RISIKO = [
    'Kesehatan', 'Keamanan', 'Keuangan', 'SDM', 'Akademik', 'Reputasi', 'Sarana', 'Digital',
];

/** Status PPDB yang sah beserta label ramahnya. */
const STATUS_PPDB = [
    'MENUNGGU' => 'Menunggu verifikasi',
    'PROSES'   => 'Sedang diproses',
    'DITERIMA' => 'Diterima',
    'DITOLAK'  => 'Tidak dapat diproses',
];

/**
 * Nomor pendaftaran berikutnya: PPDB-<tahun>-<urutan 3 digit>.
 * Urutan naik dari jumlah baris; benturan dicek dengan loop.
 */
function no_daftar_baru(PDO $pdo): string
{
    $tahun = (int)zona_wib()->format('Y');
    $q = $pdo->prepare("SELECT COUNT(*) FROM ppdb WHERE no_daftar LIKE ?");
    $awalan = 'PPDB-' . $tahun . '-%';
    $q->execute([$awalan]);
    $n = (int)$q->fetchColumn() + 1;
    do {
        $no = sprintf('PPDB-%d-%03d', $tahun, $n);
        $qCek = $pdo->prepare('SELECT COUNT(*) FROM ppdb WHERE no_daftar = ?');
        $qCek->execute([$no]);
        $ada = (int)$qCek->fetchColumn() > 0;
        $n++;
    } while ($ada);
    return $no;
}

/**
 * Usia (tahun penuh) anak pada tanggal acuan — dipakai validasi PPDB.
 */
function usia_tahun(string $tanggalLahir, ?string $acuan = null): int
{
    $lahir = DateTimeImmutable::createFromFormat('Y-m-d', $tanggalLahir);
    if (!$lahir) return -1;
    $acuan = $acuan ? DateTimeImmutable::createFromFormat('Y-m-d', $acuan) : zona_wib();
    if (!$acuan) return -1;
    return (int)$lahir->diff($acuan)->format('%y');
}

// =====================================================
//        FASE 6 — KURIKULUM & KONTEN (Roadmap #56–#66)
// =====================================================

/** Kategori baku Bank Aktivitas (Roadmap #57). */
const KATEGORI_AKTIVITAS = [
    'Iman & Adab', 'Bahasa', 'Numerasi', 'Sains', 'Seni',
    'Motorik Halus', 'Motorik Kasar', 'Alam & Lingkungan', 'Sosial & Emosi',
];

/**
 * Label tingkat diferensiasi (Roadmap #66 "Diferensiasi Tahap").
 * 1 pemula, 2 sesuai usia, 3 menantang.
 * @return array{kode:int,label:string,emoji:string,warna:string}
 */
function label_tingkat(int $tingkat): array
{
    return match ($tingkat) {
        3 => ['kode' => 3, 'label' => 'Menantang',  'emoji' => '🚀', 'warna' => '#fb923c'],
        1 => ['kode' => 1, 'label' => 'Pemula',     'emoji' => '🌱', 'warna' => '#34d399'],
        default => ['kode' => 2, 'label' => 'Sesuai Usia', 'emoji' => '⭐', 'warna' => '#60a5fa'],
    };
}

/** Status kurasi konten yang sah beserta label ramahnya (Roadmap #64). */
const STATUS_KURASI = [
    'MENUNGGU' => 'Menunggu kurasi pakar',
    'DIKURASI' => 'Sudah dikurasi pakar PAUD',
    'DITOLAK'  => 'Perlu diperbaiki',
];

/** Tahap kebun ceria (Roadmap #62): 0 bibit → 4 sudah panen. */
const TAHAP_KEBUN = [
    0 => ['label' => 'Bibit Ditanam',  'emoji' => '🌰', 'pesan' => 'Ayo siram tiap hari, ya!'],
    1 => ['label' => 'Tunas Muncul',   'emoji' => '🌱', 'pesan' => 'Tunas kecil makin tinggi!'],
    2 => ['label' => 'Tumbuh Rimbun',  'emoji' => '🪴', 'pesan' => 'Tetap dirawat dengan sayang!'],
    3 => ['label' => 'Siap Panen',     'emoji' => '🥬', 'pesan' => 'Hampir siap panen, semangat!'],
    4 => ['label' => 'Sudah Dipanen',  'emoji' => '🧺', 'pesan' => 'Alhamdulillah, hasil kebun!'],
];

/** Pilihan tanaman kebun yang aman & seru untuk anak. */
const TANAMAN_KEBUN = [
    'Bayam', 'Kangkung', 'Timun', 'Tomat Ceri', 'Cabai Kecil', 'Bunga Matahari',
];

/**
 * Capaian otomatis dari bermain (Roadmap #65): catat jejak ke
 * `capaian_bermain` + beri bintang sekali per konten per hari.
 * Idempoten: pengulangan konten sama di hari yang sama tidak
 * menambah bintang, hanya mengembalikan status tanpa duplikasi.
 *
 * @param int $bintang jumlah bintang (1-5)
 * @return array{bintang:int,level:array,level_naik:bool,sertifikat:?array,baru:bool}
 */
function catat_capaian(
    PDO $pdo,
    string $siswaId,
    string $sumber,
    string $ref,
    string $judul,
    string $dimensi,
    int $bintang = 1,
    string $catatan = ''
): array {
    // ref boleh kosong (aktivitas bebas); bila ada, satu konten satu bintang per hari
    if ($ref !== '') {
        $q = $pdo->prepare('SELECT id FROM capaian_bermain WHERE siswa_id = ? AND tanggal = ? AND sumber = ? AND ref = ?');
        $q->execute([$siswaId, hari_ini(), $sumber, $ref]);
        if ($q->fetch()) {
            return ['bintang' => 0, 'level' => [], 'level_naik' => false, 'sertifikat' => null, 'baru' => false];
        }
    } else {
        // tanpa ref: maksimal 6 capaian bebas per hari (pelindung sederhana)
        $q = $pdo->prepare('SELECT COUNT(*) FROM capaian_bermain WHERE siswa_id = ? AND tanggal = ? AND sumber = ? AND ref = \'\'');
        $q->execute([$siswaId, hari_ini(), $sumber]);
        if ((int)$q->fetchColumn() >= 6) {
            return ['bintang' => 0, 'level' => [], 'level_naik' => false, 'sertifikat' => null, 'baru' => false];
        }
    }

    $pdo->prepare('INSERT INTO capaian_bermain (id, siswa_id, tanggal, sumber, ref, judul, dimensi, catatan, bintang) VALUES (?,?,?,?,?,?,?,?,?)')
        ->execute([uid(), $siswaId, hari_ini(), $sumber, $ref, mb_substr($judul, 0, 150), mb_substr($dimensi, 0, 60), mb_substr($catatan, 0, 200), max(0, min(5, $bintang))]);

    $hasil = tambah_bintang_siswa($pdo, $siswaId, max(0, min(5, $bintang)));
    $hasil['baru'] = true;
    return $hasil;
}

/** Jejak capaian bermain seorang siswa (14 hari terakhir, terbaru dulu). */
function jejak_capaian(PDO $pdo, string $siswaId, int $batas = 30): array
{
    $q = $pdo->prepare('SELECT tanggal, sumber, judul, dimensi, bintang FROM capaian_bermain WHERE siswa_id = ? ORDER BY dibuat_pada DESC LIMIT ' . (int)$batas);
    $q->execute([$siswaId]);
    return $q->fetchAll(PDO::FETCH_ASSOC);
}

/** Minggu berjalan pada peta kurikulum: minggu ke-1 dimulai Senin pertama Juli. */
function minggu_kurikulum_aktif(?string $iso = null): int
{
    $t = $iso ? DateTimeImmutable::createFromFormat('Y-m-d', $iso) : zona_wib();
    if (!$t) return 1;
    $y = (int)$t->format('Y');
    $m = (int)$t->format('n');
    // awal tahun ajaran: 1 Juli tahun berjalan (semester 1) atau sebelumnya
    $mulai = $m >= 7
        ? new DateTimeImmutable(sprintf('%d-07-01', $y), new DateTimeZone('Asia/Jakarta'))
        : new DateTimeImmutable(sprintf('%d-07-01', $y - 1), new DateTimeZone('Asia/Jakarta'));
    $mulai = $mulai->modify('monday this week');
    $selisih = (int)$mulai->diff($t->setTime(0, 0))->format('%r%a');
    $minggu = intdiv($selisih, 7) + 1;
    return max(1, min(40, $minggu));
}

// =====================================================
//          FASE 3 — ZONA GURU PRODUKTIF
// =====================================================

/** Enam dimensi perkembangan STPPA. */
const DIMENSI_STPPA = [
    'Nilai Agama & Moral', 'Fisik Motorik', 'Kognitif', 'Bahasa', 'Sosial Emosional', 'Seni',
];

/** Tingkat capaian STPPA: kode => [label lengkap, skor]. */
const CAPAIAN_STPPA = [
    'BB'  => ['Belum Berkembang', 1],
    'MB'  => ['Mulai Berkembang', 2],
    'BSH' => ['Berkembang Sesuai Harapan', 3],
    'BSB' => ['Berkembang Sangat Baik', 4],
];

/** Validasi & normalisasi kode capaian ('' bila tidak sah). */
function capaian_sah(?string $kode): string
{
    $k = strtoupper(trim((string)$kode));
    return isset(CAPAIAN_STPPA[$k]) ? $k : '';
}

/** Tahun ajaran aktif ("2026/2027") — berganti setiap 1 Juli. */
function tahun_ajaran_aktif(?DateTimeImmutable $t = null): string
{
    $t = $t ?? zona_wib();
    $y = (int)$t->format('Y');
    $m = (int)$t->format('n');
    return $m >= 7 ? sprintf('%d/%d', $y, $y + 1) : sprintf('%d/%d', $y - 1, $y);
}

/** Semester berjalan: 1 (Juli–Desember) / 2 (Januari–Juni). */
function semester_berjalan(): int
{
    return (int)zona_wib()->format('n') >= 7 ? 1 : 2;
}

/** Rentang tanggal sebuah semester: 1 = Jul–Des, 2 = Jan–Jun. */
function rentang_semester(string $tahunAjaran, int $semester): array
{
    [$awal] = explode('/', $tahunAjaran);
    $y = (int)$awal;
    if ($semester === 1) {
        return ['mulai' => sprintf('%d-07-01', $y), 'selesai' => sprintf('%d-12-31', $y)];
    }
    return ['mulai' => sprintf('%d-01-01', $y + 1), 'selesai' => sprintf('%d-06-30', $y + 1)];
}

/** Hari Senin dari minggu yang memuat tanggal (default hari ini). */
function senin_minggu(?string $iso = null): string
{
    $t = $iso ? DateTimeImmutable::createFromFormat('Y-m-d', $iso) : zona_wib();
    if (!$t) return hari_ini();
    $t = $t->setTime(0, 0);
    return $t->modify('monday this week')->format('Y-m-d');
}

/** Senin minggu berikutnya dari sebuah tanggal Senin. */
function minggu_depan(string $senin): string
{
    return tambah_hari($senin, 7);
}

/**
 * Rekap capaian seorang siswa per dimensi STPPA (Fase 3 — portofolio observasi).
 * Mode (nilai terbanyak; seri diambil yang lebih tinggi) + sebaran + jumlah catatan.
 */
function capaian_siswa(PDO $pdo, string $siswaId, string $mulai, string $selesai): array
{
    $q = $pdo->prepare("SELECT dimensi, capaian, COUNT(*) n FROM observasi
        WHERE siswa_id = ? AND tanggal BETWEEN ? AND ? AND capaian IN ('BB','MB','BSH','BSB')
        GROUP BY dimensi, capaian");
    $q->execute([$siswaId, $mulai, $selesai]);
    $sebaran = [];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $sebaran[$r['dimensi']][$r['capaian']] = (int)$r['n'];
    }
    $hasil = [];
    foreach (DIMENSI_STPPA as $d) {
        if (empty($sebaran[$d])) {
            $hasil[$d] = ['mode' => null, 'sebaran' => [], 'jumlah' => 0];
            continue;
        }
        $mode = null;
        $skor = -1;
        $jumlah = 0;
        foreach (CAPAIAN_STPPA as $kode => $info) {
            $n = $sebaran[$d][$kode] ?? 0;
            $jumlah += $n;
            if ($n > 0 && $n >= $skor) {           // seri: ambil tingkat lebih tinggi
                $skor = $n;
                $mode = $kode;
            }
        }
        $hasil[$d] = ['mode' => $mode, 'sebaran' => $sebaran[$d], 'jumlah' => $jumlah];
    }
    return $hasil;
}

/** Narasi ramah otomatis per dimensi (guru bebas menyunting). */
function narasi_capaian(string $dimensi, ?string $kode): string
{
    $d = strtolower($dimensi);
    return match ($kode) {
        'BSB' => "Ananda menunjukkan perkembangan luar biasa pada aspek {$d}; konsisten, mandiri, dan kerap menjadi teladan bagi teman-temannya.",
        'BSH' => "Ananda berkembang sesuai harapan usianya pada aspek {$d}; gemar mencoba dan bangga atas hasil kerjanya.",
        'MB'  => "Ananda mulai berkembang pada aspek {$d}; penguatan rutin lewat bermain terbimbing akan sangat membantu.",
        'BB'  => "Ananda masih memerlukan pendampingan hangat pada aspek {$d}; guru dan keluarga bermitra memberi rangsangan lewat aktivitas menyenangkan.",
        default => "Belum ada catatan capaian aspek {$d} pada semester ini; ajak Ananda bermain dan diamati lebih lanjut.",
    };
}

/**
 * Susun draf laporan semester lengkap dari data hidup (Fase 3 — evaluasi
 * semester otomatis). Guru menyunting narasi/catatan sebelum menyimpan.
 */
function susun_data_laporan(PDO $pdo, string $siswaId, int $semester, string $tahunAjaran, string $penyusun): array
{
    $q = $pdo->prepare('SELECT * FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$siswaId]);
    $s = $q->fetch(PDO::FETCH_ASSOC);
    if (!$s) gagal('Ananda tidak ditemukan.');

    $r = rentang_semester($tahunAjaran, $semester);

    // kehadiran semester
    $q = $pdo->prepare('SELECT status, COUNT(*) n FROM absensi WHERE siswa_id = ? AND tanggal BETWEEN ? AND ? GROUP BY status');
    $q->execute([$siswaId, $r['mulai'], $r['selesai']]);
    $hadir = ['HADIR' => 0, 'SAKIT' => 0, 'IZIN' => 0, 'ALPHA' => 0];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $hadir[$row['status']] = (int)$row['n'];
    }
    $totalHari = array_sum($hadir);

    $capaian = capaian_siswa($pdo, $siswaId, $r['mulai'], $r['selesai']);

    $q = $pdo->prepare('SELECT judul, emoji, tanggal FROM prestasi WHERE siswa_id = ? AND tanggal BETWEEN ? AND ? ORDER BY tanggal DESC LIMIT 6');
    $q->execute([$siswaId, $r['mulai'], $r['selesai']]);
    $prestasi = $q->fetchAll(PDO::FETCH_ASSOC);

    $q = $pdo->prepare("SELECT COUNT(*) FROM karya WHERE siswa_id = ? AND status = 'DISETUJUI' AND tanggal BETWEEN ? AND ?");
    $q->execute([$siswaId, $r['mulai'], $r['selesai']]);
    $karyaTerbit = (int)$q->fetchColumn();

    $cap = [];
    $narasi = [];
    foreach (DIMENSI_STPPA as $d) {
        $cap[$d] = $capaian[$d]['mode'];
        $narasi[$d] = narasi_capaian($d, $capaian[$d]['mode']);
    }

    return [
        'profil' => [
            'nama' => $s['nama'], 'kelas' => $s['kelas'], 'kelompok' => $s['kelompok'],
            'wali' => $s['wali'], 'tahun_lahir' => (int)$s['tahun_lahir'], 'emoji' => $s['emoji'],
        ],
        'semester' => (string)$semester,
        'tahun_ajaran' => $tahunAjaran,
        'rentang' => $r,
        'kehadiran' => $hadir + ['total' => $totalHari, 'persen' => $totalHari > 0 ? round($hadir['HADIR'] * 100 / $totalHari, 1) : 0.0],
        'bintang' => (int)$s['bintang'],
        'level' => level_bintang((int)$s['bintang']),
        'prestasi' => $prestasi,
        'karya_terbit' => $karyaTerbit,
        'capaian' => $cap,
        'narasi' => $narasi,
        'penyusun' => $penyusun,
        'tanggal' => hari_ini(),
    ];
}
