<?php
/**
 * RA AL-MUNAWAROH OS — API AJAX
 * Seluruh pertukaran data zona berjalan lewat file ini.
 * Tidak perlu diedit.
 */

declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/keamanan.php'; // Fase 8 — Keamanan & Skala (Roadmap #78–#88)
require __DIR__ . '/includes/schema.php';
require __DIR__ . '/includes/ai.php'; // Fase 7 — Mesin Munawaroh AI (Roadmap #67–#77)

cek_asal();

// Fase 4, 5, 6, 7 & 8 — pastikan skema terbaru hadir (migrasi aditif; aman untuk
// instalasi lama). Dibungkus diam agar endpoint lain tetap memberi pesan
// error koneksi yang jelas.
try {
    if (tabel_ada('pengaturan')) {
        pastikan_fase4();
        pastikan_fase5();
        pastikan_fase6();
        pastikan_fase7();
        pastikan_fase8();
        pastikan_fase9(); // Fase 9 — Warisan & Replikasi (Roadmap #89–#99)
    }
} catch (Throwable $e) {
    // dibiarkan: keluhan muncul alami di endpoint yang memakai db()
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    gagal('Metode tidak didukung.', 405);
}

$aksi = $_GET['aksi'] ?? '';

// Fase 8 — jejak audit: setiap permintaan tulis (non-baca) tercatat siapa-kapan-apa.
keamanan_catat_permintaan($aksi);

// ---------- Sesi aktif ----------
function sesi_anak(): ?array
{
    if (empty($_SESSION['anak_id'])) return null;
    $q = db()->prepare('SELECT * FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$_SESSION['anak_id']]);
    $s = $q->fetch(PDO::FETCH_ASSOC);
    return $s ?: null;
}

function sesi_staf(): ?array
{
    if (empty($_SESSION['staf_id'])) return null;
    $q = db()->prepare('SELECT id, nama, username, peran, posisi, emoji FROM guru WHERE id = ? AND aktif = 1');
    $q->execute([$_SESSION['staf_id']]);
    $g = $q->fetch(PDO::FETCH_ASSOC);
    return $g ?: null;
}

function butuh_anak(): array
{
    $a = sesi_anak();
    if (!$a) gagal('Sesi anak berakhir. Silakan masuk lagi.', 401);
    return $a;
}

function butuh_staf(string ...$peran): array
{
    $g = sesi_staf();
    if (!$g) gagal('Sesi staf berakhir. Silakan masuk lagi.', 401);
    if ($peran && !in_array($g['peran'], $peran, true)) {
        gagal('Peran Anda tidak berwenang untuk aksi ini.', 403);
    }
    return $g;
}

function sesi_keluarga(): ?array
{
    if (empty($_SESSION['keluarga_anak_id'])) return null;
    $q = db()->prepare('SELECT * FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$_SESSION['keluarga_anak_id']]);
    $s = $q->fetch(PDO::FETCH_ASSOC);
    return $s ?: null;
}

function butuh_keluarga(): array
{
    $s = sesi_keluarga();
    if (!$s) gagal('Sesi keluarga berakhir. Silakan masuk lagi.', 401);
    return $s;
}

/** Status tampil roadmap dihitung dinamis dari tanggal vs hari ini. */
function status_tampil(array $baris): string
{
    if ($baris['status'] === 'SELESAI') return 'SELESAI';
    $hari = hari_ini();
    if ($baris['jadwal'] < $hari) return 'TERTINGGAL';
    if ($baris['status'] === 'BERJALAN') return 'BERJALAN';
    if ($baris['jadwal'] === $hari) return 'BERJALAN';
    return 'TERJADWAL';
}

/** Ringkasan progres roadmap: per fase + langkah berikutnya. */
function ringkas_roadmap(): array
{
    $baris = db()->query('SELECT * FROM roadmap_99 ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    $fase = [];
    $berikutnya = null;
    foreach ($baris as $b) {
        $st = status_tampil($b);
        if (!isset($fase[$b['fase']])) {
            $fase[$b['fase']] = ['fase' => (int)$b['fase'], 'nama' => $b['nama_fase'], 'total' => 0, 'selesai' => 0, 'berjalan' => 0];
        }
        $fase[$b['fase']]['total']++;
        if ($st === 'SELESAI') $fase[$b['fase']]['selesai']++;
        if ($st === 'BERJALAN') {
            $fase[$b['fase']]['berjalan']++;
            $berikutnya = [
                'no' => (int)$b['id'], 'judul' => $b['judul'], 'fase' => $b['nama_fase'],
                'jadwal' => $b['jadwal'], 'pemilik' => $b['pemilik'], 'hasil' => $b['hasil'],
            ];
        }
    }
    $selesaiTotal = array_sum(array_column($fase, 'selesai'));
    return [
        'fase' => array_values($fase),
        'total' => count($baris),
        'selesai' => $selesaiTotal,
        'berikutnya' => $berikutnya,
    ];
}

// =====================================================
//     FASE 9 — WARISAN & REPLIKASI (Roadmap #89–#99)
// =====================================================

/** Jenis arsip institusi yang sah (#90). */
const JENIS_ARSIP = ['Rilis', 'Keamanan', 'Brand', 'Prestasi', 'Acara', 'Keputusan', 'Lainnya'];

/** Kriteria mutu digital 8 butir (#96) — label + keterangan. */
const BUTIR_MUTU = [
    'backup'  => 'Backup harian berjalan & arsip terbaru tersedia',
    'audit'   => 'Jejak audit aktif dan ditinjau berkala',
    'privasi' => 'Persetujuan privasi keluarga tercatat per anak',
    'kurasi'  => 'Gerbang kurasi dua mata berjalan (konten & AI)',
    'akses'   => 'Antarmuka nyaman di ponsel & koneksi lemah desa',
    'sandi'   => 'Sandi kuat + 2FA aktif untuk seluruh staf',
    'ekspor'  => 'Data sekolah bisa diekspor & dibawa kapan saja',
    'dampak'  => 'Laporan dampak tersusun jujur setiap tahun',
];

/** Tabel inti yang boleh diekspor (#89) — tanpa kredensial staf. */
const TABEL_EKSPOR = [
    'siswa', 'absensi', 'observasi', 'karya', 'prestasi', 'doa', 'materi',
    'pengumuman', 'rppm', 'rpph', 'laporan', 'pesan', 'ppdb', 'risiko',
    'aktivitas', 'konten_islami', 'sains_mini', 'ebook_cerita', 'bank_lagu',
    'capaian_bermain', 'kebun', 'peta_tema', 'faq', 'persetujuan_privasi',
    'arsip_kejadian', 'piagam_pasal', 'alumni', 'dampak_tahunan',
    'dewan_penasihat', 'dewan_notulen', 'mutu_kuartal', 'benchmark_negara',
    'benchmark_catatan', 'tinjauan_strategis', 'roadmap_99', 'sistem_dunia',
];

/** Kolom dekripsi saat ekspor (data milik sekolah, dibaca pemiliknya). */
const KOLOM_DEKRIPSI = [
    'ppdb'   => ['telepon', 'alamat'],
    'alumni' => ['telepon'],
];

/** Statistik dampak untuk periode tertentu (#93) — hanya angka agregat. */
function dampak_statistik(PDO $pdo, string $tahunAjaran, int $semester): array
{
    $r = $semester >= 1
        ? rentang_semester($tahunAjaran, $semester)
        : ['mulai' => substr($tahunAjaran, 0, 4) . '-07-01', 'selesai' => tambah_hari(substr($tahunAjaran, 0, 4) . '-07-01', 364)];

    $out = ['periode' => ['tahun_ajaran' => $tahunAjaran, 'semester' => $semester, 'mulai' => $r['mulai'], 'selesai' => $r['selesai']]];

    $q = $pdo->prepare('SELECT status, COUNT(*) n FROM absensi WHERE tanggal BETWEEN ? AND ? GROUP BY status');
    $q->execute([$r['mulai'], $r['selesai']]);
    $hadir = ['HADIR' => 0, 'SAKIT' => 0, 'IZIN' => 0, 'ALPHA' => 0];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) $hadir[$row['status']] = (int)$row['n'];
    $total = array_sum($hadir);
    $out['kehadiran'] = $hadir + ['total' => $total, 'persen' => $total > 0 ? round($hadir['HADIR'] * 100 / $total, 1) : 0.0];

    $q = $pdo->prepare('SELECT dimensi, COUNT(*) n FROM observasi WHERE tanggal BETWEEN ? AND ? AND dimensi NOT IN (\'Bermain Zona Anak\') GROUP BY dimensi');
    $q->execute([$r['mulai'], $r['selesai']]);
    $out['observasi_dimensi'] = $q->fetchAll(PDO::FETCH_ASSOC);

    $out['murid_aktif'] = (int)$pdo->query('SELECT COUNT(*) FROM siswa WHERE aktif=1')->fetchColumn();
    $out['staf'] = (int)$pdo->query('SELECT COUNT(*) FROM guru WHERE aktif=1')->fetchColumn();
    $out['bintang_total'] = (int)$pdo->query('SELECT COALESCE(SUM(bintang),0) FROM siswa')->fetchColumn();
    $out['karya_terbit'] = (int)$pdo->query("SELECT COUNT(*) FROM karya WHERE status = 'DISETUJUI'")->fetchColumn();
    $q = $pdo->prepare('SELECT COUNT(*) FROM prestasi WHERE tanggal BETWEEN ? AND ?');
    $q->execute([$r['mulai'], $r['selesai']]);
    $out['prestasi'] = (int)$q->fetchColumn();
    $q = $pdo->prepare('SELECT COUNT(*) FROM rppm WHERE minggu_mulai >= ? AND minggu_mulai <= ?');
    $q->execute([$r['mulai'], $r['selesai']]);
    $out['rpph_disusun'] = (int)$q->fetchColumn();
    $q = $pdo->prepare('SELECT COUNT(*) FROM pesan WHERE dibuat_pada >= ? AND dibuat_pada <= ?');
    $q->execute([$r['mulai'] . ' 00:00:00', $r['selesai'] . ' 23:59:59']);
    $out['pesan_keluarga'] = (int)$q->fetchColumn();
    $q = $pdo->prepare('SELECT COUNT(*) FROM ppdb WHERE status = \'DITERIMA\' AND dibuat_pada >= ?');
    $q->execute([$r['mulai'] . ' 00:00:00']);
    $out['ppdb_diterima'] = (int)$q->fetchColumn();

    try {
        $out['alumni_terkonfirmasi'] = (int)$pdo->query("SELECT COUNT(*) FROM alumni WHERE status = 'TERKONFIRMASI'")->fetchColumn();
    } catch (Throwable $e) {
        $out['alumni_terkonfirmasi'] = 0;
    }
    try {
        $q = $pdo->prepare('SELECT COUNT(*) FROM capaian_bermain WHERE tanggal BETWEEN ? AND ?');
        $q->execute([$r['mulai'], $r['selesai']]);
        $out['capaian_bermain'] = (int)$q->fetchColumn();
    } catch (Throwable $e) {
        $out['capaian_bermain'] = 0;
    }
    return $out;
}

/** Narasi otomatis laporan dampak — jujur, tanpa klaim tanpa bukti (#93). */
function dampak_narasi(array $s): string
{
    $sem = $s['periode']['semester'] >= 1 ? 'Semester ' . $s['periode']['semester'] : 'Setahun penuh';
    $k = $s['kehadiran'];
    $dimTeratas = '';
    if ($s['observasi_dimensi']) {
        $atas = $s['observasi_dimensi'];
        usort($atas, fn($a, $b) => $b['n'] <=> $a['n']);
        $dimTeratas = 'Aktivitas observasi paling banyak berlangsung pada dimensi ' . $atas[0]['dimensi'] . ' (' . $atas[0]['n'] . ' catatan). ';
    }
    return sprintf(
        'Pada %s tahun ajaran %s, RA AL-MUNAWWAROH mendampingi %d murid bersama %d staf. ' .
        'Kehadiran tercatat %s%% dari %d hari presensi (HADIR %d · SAKIT %d · IZIN %d · ALPHA %d). ' .
        $dimTeratas .
        'Tercatat %d karya anak terbit, %d prestasi, dan %d RPPH tersusun, dengan %s percakapan dua arah keluarga–guru. ' .
        'Kumpulan bintang bermain mencapai %d. PPDB diterima %d anak baru; alumni terkonfirmasi %d. ' .
        'Angka di atas berasal langsung dari basis data sekolah dan dapat diverifikasi melalui jejak audit — ' .
        'laporan ini disusun tanpa klaim yang tidak dapat diperiksa.',
        $sem, $s['periode']['tahun_ajaran'],
        $s['murid_aktif'], $s['staf'],
        number_format((float)$k['persen'], 1, ',', '.'), $k['total'], $k['HADIR'], $k['SAKIT'], $k['IZIN'], $k['ALPHA'],
        $s['karya_terbit'], $s['prestasi'], $s['rpph_disusun'],
        number_format((int)$s['pesan_keluarga'], 0, ',', '.'),
        $s['bintang_total'], $s['ppdb_diterima'], $s['alumni_terkonfirmasi']
    );
}

// =====================================================
//                     AKSI PUBLIK
// =====================================================
switch ($aksi) {

case 'publik': {
    $stat = [
        'siswa'   => (int)db()->query('SELECT COUNT(*) FROM siswa WHERE aktif=1')->fetchColumn(),
        'guru'    => (int)db()->query('SELECT COUNT(*) FROM guru WHERE aktif=1')->fetchColumn(),
        'materi'  => (int)db()->query('SELECT COUNT(*) FROM materi')->fetchColumn(),
        'bintang' => (int)db()->query('SELECT COALESCE(SUM(bintang),0) FROM siswa')->fetchColumn(),
    ];
    $q = db()->prepare("SELECT judul, isi, prioritas, penulis, tanggal FROM pengumuman WHERE audiens IN ('semua','keluarga') ORDER BY tanggal DESC, dibuat_pada DESC LIMIT 4");
    $q->execute();
    $berita = $q->fetchAll(PDO::FETCH_ASSOC);
    sukses([
        'stat' => $stat,
        'berita' => $berita,
        'roadmap' => ringkas_roadmap(),
        'sistem_dunia' => db()->query('SELECT * FROM sistem_dunia ORDER BY id')->fetchAll(PDO::FETCH_ASSOC),
        'sekolah' => $SEKOLAH,
        'mode_demo' => $MODE_DEMO,
    ]);
}

case 'daftar_siswa': {
    $siswa = db()->query('SELECT id, nama, emoji, kelas FROM siswa WHERE aktif=1 ORDER BY nama')->fetchAll(PDO::FETCH_ASSOC);
    sukses(['siswa' => $siswa]);
}

// =====================================================
//     FASE 5 — PPDB ONLINE (PUBLIK, ROADMAP #41)
// =====================================================
case 'daftar_ppdb': {
    // Fase 8 — pelindung lintas sesi: maksimal 5 pendaftaran / jam / perangkat
    rate_cegat('daftar_ppdb', 5, 3600, 'Terlalu banyak pendaftaran dari perangkat ini. Silakan hubungi kantor sekolah.');
    rate_catat('daftar_ppdb');

    // pelindung spam: maksimal 3 pendaftaran per sesi
    $_SESSION['ppdb_kirim'] = ($_SESSION['ppdb_kirim'] ?? 0) + 1;
    if ((int)$_SESSION['ppdb_kirim'] > 3) {
        gagal('Terlalu banyak pendaftaran dari perangkat ini. Silakan hubungi kantor sekolah.', 429);
    }

    $b = body_json();
    $namaAnak  = trim((string)($b['nama_anak'] ?? ''));
    $kelamin   = strtoupper(trim((string)($b['jenis_kelamin'] ?? '')));
    $lahir     = trim((string)($b['tanggal_lahir'] ?? ''));
    $kelompok  = strtoupper(trim((string)($b['kelompok'] ?? '')));
    $namaWali  = trim((string)($b['nama_wali'] ?? ''));
    $hubungan  = trim((string)($b['hubungan'] ?? 'Wali'));
    $telepon   = trim((string)($b['telepon'] ?? ''));
    $alamat    = trim((string)($b['alamat'] ?? ''));
    $catatan   = trim((string)($b['catatan'] ?? ''));

    if (mb_strlen($namaAnak) < 3 || mb_strlen($namaAnak) > 100) gagal('Nama lengkap anak 3–100 karakter ya, Bapak/Ibu.');
    if (!in_array($kelamin, ['L', 'P'], true)) gagal('Pilih jenis kelamin anak.');
    if (!in_array($kelompok, ['A', 'B'], true)) gagal('Pilih kelompok pendaftaran (A / B).');

    $tgl = DateTimeImmutable::createFromFormat('Y-m-d', $lahir);
    if (!$tgl || $tgl->format('Y-m-d') !== $lahir) gagal('Tanggal lahir tidak sah.');
    $usia = usia_tahun($lahir);
    if ($usia < 3 || $usia > 7) gagal('Usia anak untuk PPDB RA adalah 3–7 tahun (Kelompok A usia 4, B usia 5 per 1 Oktober). Silakan hubungi kantor bila butuh pengecualian.');

    if (mb_strlen($namaWali) < 3 || mb_strlen($namaWali) > 100) gagal('Nama wali 3–100 karakter.');
    if (!in_array($hubungan, ['Ayah', 'Ibu', 'Wali'], true)) $hubungan = 'Wali';
    $teleponBersih = preg_replace('/[\s\-().]/', '', $telepon) ?? '';
    if (!preg_match('/^[0-9+]{9,15}$/', $teleponBersih)) gagal('Nomor telepon/WhatsApp tidak sah (9–15 digit).');
    if (mb_strlen($alamat) < 10) gagal('Alamat terlalu singkat — tulis alamat lengkap minimal 10 karakter.');
    if (mb_strlen($catatan) > 500) $catatan = mb_substr($catatan, 0, 500);

    // honeypot anti-bot: bidang tersembunyi harus kosong
    if (trim((string)($b['situs_web'] ?? '')) !== '') gagal('Permintaan tidak sah.');

    // Fase 8 — #84 persetujuan Kebijakan Privasi wajib dicentang
    if ((int)($b['setuju_privasi'] ?? 0) !== 1) {
        gagal('Mohon centang persetujuan Kebijakan Privasi & Perlindungan Data Anak sebelum mengirim.');
    }

    $pdo = db();
    $no = no_daftar_baru($pdo);
    // Fase 8 — #80 kontak pendaftar disimpan terenkripsi (AES-256) at-rest
    $pdo->prepare('INSERT INTO ppdb (id, no_daftar, nama_anak, jenis_kelamin, tanggal_lahir, kelompok, nama_wali, hubungan, telepon, alamat, catatan, gelombang, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')
        ->execute([uid(), $no, $namaAnak, $kelamin, $lahir, $kelompok, $namaWali, $hubungan, ra_enc($teleponBersih), ra_enc($alamat), $catatan, 1, 'MENUNGGU']);

    sukses([
        'no_daftar' => $no,
        'nama_anak' => $namaAnak,
        'kelompok'  => $kelompok,
        'status'    => 'MENUNGGU',
        'pesan'     => 'Pendaftaran tercatat. Simpan nomor pendaftaran untuk melacak statusnya.',
    ]);
}

case 'lacak_ppdb': {
    $b = body_json();
    $no = strtoupper(trim((string)($b['no_daftar'] ?? '')));
    if (!preg_match('/^PPDB-[0-9]{4}-[0-9]{3,}$/', $no)) gagal('Format nomor pendaftaran: PPDB-2026-001.');

    // pelindung percobaan: maksimal 10 pelacakan per sesi
    $_SESSION['ppdb_lacak'] = ($_SESSION['ppdb_lacak'] ?? 0) + 1;
    if ((int)$_SESSION['ppdb_lacak'] > 10) {
        gagal('Terlalu banyak pelacakan. Coba beberapa saat lagi.', 429);
    }

    $q = db()->prepare('SELECT no_daftar, nama_anak, kelompok, nama_wali, status, catatan_verifikasi, siswa_id, dibuat_pada FROM ppdb WHERE no_daftar = ?');
    $q->execute([$no]);
    $r = $q->fetch(PDO::FETCH_ASSOC);
    if (!$r) gagal('Nomor pendaftaran tidak ditemukan. Periksa kembali atau hubungi kantor sekolah.', 404);

    sukses([
        'no_daftar' => $r['no_daftar'],
        'nama_anak' => $r['nama_anak'],
        'kelompok'  => $r['kelompok'],
        'wali'      => $r['nama_wali'],
        'status'    => $r['status'],
        'status_label' => STATUS_PPDB[$r['status']] ?? $r['status'],
        'catatan'   => $r['catatan_verifikasi'],
        'sudah_murid' => $r['siswa_id'] !== '' && $r['siswa_id'] !== null,
        'didaftar'  => $r['dibuat_pada'],
    ]);
}

case 'login_anak': {
    $b = body_json();
    $id = (string)($b['siswa_id'] ?? '');
    $q = db()->prepare('SELECT * FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$id]);
    $s = $q->fetch(PDO::FETCH_ASSOC);
    if (!$s) gagal('Ananda belum terdaftar. Pilih nama di layar ya.', 401);
    $_SESSION['anak_id'] = $s['id'];
    sukses(['nama' => $s['nama'], 'emoji' => $s['emoji']]);
}

case 'login_staf': {
    $b = body_json();
    $user = trim((string)($b['username'] ?? ''));
    $sandi = (string)($b['password'] ?? '');

    // Fase 8 — pelindung lintas sesi (tabel, per IP): gagal berulang diblok
    rate_cegat('login_staf', 15, 900, 'Terlalu banyak percobaan masuk dari perangkat ini. Mohon tunggu ±15 menit.');

    // pelindung percobaan berlebihan (per sesi)
    $kunci = 'coba_' . md5($user);
    $coba = (int)($_SESSION[$kunci]['n'] ?? 0);
    $beku = (int)($_SESSION[$kunci]['beku'] ?? 0);
    if ($beku > time()) {
        gagal('Terlalu banyak percobaan. Coba lagi dalam ' . ceil(($beku - time()) / 60) . ' menit.', 429);
    }

    $q = db()->prepare('SELECT * FROM guru WHERE username = ? AND aktif = 1');
    $q->execute([$user]);
    $g = $q->fetch(PDO::FETCH_ASSOC);
    if (!$g || !password_verify($sandi, $g['password_hash'])) {
        $coba++;
        $_SESSION[$kunci] = ['n' => $coba, 'beku' => $coba >= 5 ? time() + 120 : 0];
        rate_catat('login_staf'); // Fase 8 — dihitung juga lintas sesi
        catat_audit('login_staf_gagal', mb_substr($user, 0, 50));
        gagal('Nama pengguna atau sandi salah.', 401);
    }
    unset($_SESSION[$kunci]);

    // Fase 8 — #78 Login Berlapis: sandi benar belum cukup bila 2FA aktif.
    // Langkah kedua menunggu kode dari aplikasi authenticator.
    $rahasia2fa = '';
    if (tabel_ada('dua_faktor')) {
        $q2 = db()->prepare('SELECT rahasia FROM dua_faktor WHERE guru_id = ? AND aktif = 1');
        $q2->execute([$g['id']]);
        $rahasia2fa = (string)$q2->fetchColumn();
    }
    if ($rahasia2fa !== '') {
        $_SESSION['tfa_tunggu'] = ['id' => $g['id'], 'kadaluarsa' => time() + 300, 'coba' => 0];
        sukses(['butuh_kode' => true, 'nama' => $g['nama']]);
    }

    session_regenerate_id(true);
    $_SESSION['staf_id'] = $g['id'];
    $_SESSION['staf_nama'] = $g['nama'];
    $_SESSION['staf_peran'] = $g['peran'];
    sukses([
        'nama' => $g['nama'], 'peran' => $g['peran'],
        'posisi' => $g['posisi'], 'emoji' => $g['emoji'],
    ]);
}

case 'login_staf_kode': {
    // Fase 8 — langkah kedua 2FA: 6 digit dari aplikasi authenticator,
    // atau salah satu kode cadangan sekali pakai.
    $b = body_json();
    $t = $_SESSION['tfa_tunggu'] ?? null;
    if (!$t || (int)($t['kadaluarsa'] ?? 0) < time()) {
        unset($_SESSION['tfa_tunggu']);
        gagal('Sesi verifikasi kedua berakhir — silakan masuk ulang.', 401);
    }
    $_SESSION['tfa_tunggu']['coba'] = (int)($t['coba'] ?? 0) + 1;
    if ((int)$_SESSION['tfa_tunggu']['coba'] > 5) {
        unset($_SESSION['tfa_tunggu']);
        gagal('Terlalu banyak kode salah. Silakan masuk ulang.', 429);
    }

    $q = db()->prepare('SELECT g.*, f.rahasia FROM guru g JOIN dua_faktor f ON f.guru_id = g.id AND f.aktif = 1 WHERE g.id = ? AND g.aktif = 1');
    $q->execute([$t['id']]);
    $g = $q->fetch(PDO::FETCH_ASSOC);
    $kode = strtoupper(preg_replace('/\s+/', '', (string)($b['kode'] ?? '')) ?? '');
    if (!$g || $kode === '') gagal('Kode verifikasi tidak sah.', 401);

    $ok = totp_verifikasi((string)$g['rahasia'], $kode);
    if (!$ok) $ok = pakai_kode_cadangan(db(), $g['id'], $kode);
    if (!$ok) {
        catat_audit('login_2fa_gagal', $g['username']);
        gagal('Kode verifikasi salah. Periksa aplikasi authenticator atau pakai kode cadangan.', 401);
    }

    unset($_SESSION['tfa_tunggu']);
    session_regenerate_id(true);
    $_SESSION['staf_id'] = $g['id'];
    $_SESSION['staf_nama'] = $g['nama'];
    $_SESSION['staf_peran'] = $g['peran'];
    catat_audit('login_2fa', $g['username']);
    sukses([
        'nama' => $g['nama'], 'peran' => $g['peran'],
        'posisi' => $g['posisi'], 'emoji' => $g['emoji'],
    ]);
}

case 'logout': {
    catat_audit('logout');
    $_SESSION = [];
    session_destroy();
    sukses([]);
}

case 'data_roadmap': {
    $baris = db()->query('SELECT * FROM roadmap_99 ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($baris as &$b) $b['status_tampil'] = status_tampil($b);
    sukses(['roadmap' => $baris, 'ringkas' => ringkas_roadmap()]);
}

// =====================================================
//                     ZONA ANAK
// =====================================================
case 'data_anak': {
    $a = butuh_anak();
    $pdo = db();
    $q = $pdo->prepare('SELECT judul, emoji, tanggal FROM prestasi WHERE siswa_id = ? ORDER BY tanggal DESC LIMIT 6');
    $q->execute([$a['id']]);
    $prestasi = $q->fetchAll(PDO::FETCH_ASSOC);

    $q = $pdo->prepare('SELECT d.id, d.judul, d.teks_arab, d.teks_latin, d.arti,
        CASE WHEN t.doa_id IS NULL THEN 0 ELSE 1 END AS sudah
        FROM doa d
        LEFT JOIN doa_track t ON t.doa_id = d.id AND t.siswa_id = ? AND t.tanggal = ?
        ORDER BY d.urutan');
    $q->execute([$a['id'], hari_ini()]);
    $doa = $q->fetchAll(PDO::FETCH_ASSOC);

    // Bugfix v1.0.0: kolom isi wajib ikut agar cerita/lagu bisa dibaca.
    $materi = $pdo->query("SELECT judul, jenis, mapel, emoji, isi FROM materi WHERE jenis IN ('cerita','lagu') ORDER BY RANDOM() LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);

    // Fase 2 — portofolio karya Ananda.
    $q = $pdo->prepare('SELECT id, judul, emoji, isi, status, peninjau, tanggal FROM karya WHERE siswa_id = ? ORDER BY tanggal DESC, dibuat_pada DESC LIMIT 12');
    $q->execute([$a['id']]);
    $karya = $q->fetchAll(PDO::FETCH_ASSOC);

    sukses([
        'profil' => ['id' => $a['id'], 'nama' => $a['nama'], 'emoji' => $a['emoji'], 'kelas' => $a['kelas'], 'kelompok' => $a['kelompok']],
        'bintang' => (int)$a['bintang'],
        'level' => level_bintang((int)$a['bintang']),
        'prestasi' => $prestasi,
        'doa' => $doa,
        'materi' => $materi,
        'karya' => $karya,
        'hari_ini' => hari_ini(),
    ]);
}

case 'toggle_doa': {
    $a = butuh_anak();
    $b = body_json();
    $doaId = (string)($b['doa_id'] ?? '');
    $q = db()->prepare('SELECT id FROM doa WHERE id = ?');
    $q->execute([$doaId]);
    if (!$q->fetch()) gagal('Doa tidak ditemukan.');

    $q = db()->prepare('SELECT 1 FROM doa_track WHERE siswa_id = ? AND tanggal = ? AND doa_id = ?');
    $q->execute([$a['id'], hari_ini(), $doaId]);
    if ($q->fetch()) gagal('Doa ini sudah dicentang hari ini. Hebat, Ananda!');

    $pdo = db();
    $pdo->beginTransaction();
    $pdo->prepare('INSERT INTO doa_track (siswa_id, tanggal, doa_id) VALUES (?,?,?)')
        ->execute([$a['id'], hari_ini(), $doaId]);
    $pdo->commit();
    // +1 bintang + deteksi kenaikan gelar (sertifikat digital Fase 2).
    sukses(tambah_bintang_siswa($pdo, $a['id'], 1));
}

case 'simpan_bintang': {
    $a = butuh_anak();
    $b = body_json();
    $jumlah = max(1, min(10, (int)($b['jumlah'] ?? 1)));
    $alasan = mb_substr(trim((string)($b['alasan'] ?? '')), 0, 100);

    // maksimal 5 penambahan per sesi per jam (pelindung sederhana)
    $kunci = 'bintang_' . hari_ini();
    $_SESSION[$kunci] = ($_SESSION[$kunci] ?? 0) + 1;
    if ($_SESSION[$kunci] > 40) gagal('Kuota bintang bermain hari ini sudah penuh. Istirahat dulu ya, Ananda!');

    $pdo = db();
    $pdo->prepare('INSERT INTO observasi (id, siswa_id, tanggal, dimensi, catatan, bintang, penulis) VALUES (?,?,?,?,?,?,?)')
        ->execute([uid(), $a['id'], hari_ini(), 'Bermain Zona Anak', $alasan ?: 'Selesai bermain edukatif di Zona Anak', $jumlah, 'Sistem']);
    sukses(tambah_bintang_siswa($pdo, $a['id'], $jumlah));
}

case 'kirim_karya': {
    // Fase 2 — Roadmap #20: anak mengirim karya, guru meninjau sebelum tayang.
    $a = butuh_anak();
    $b = body_json();
    $judul = mb_substr(trim((string)($b['judul'] ?? '')), 0, 150);
    $isi   = mb_substr(trim((string)($b['isi'] ?? '')), 0, 1000);
    $emoji = mb_substr(trim((string)($b['emoji'] ?? '🎨')), 0, 16);
    if ($judul === '' || $isi === '') gagal('Judul dan cerita karya wajib diisi, Ananda.');

    $q = db()->prepare("SELECT COUNT(*) FROM karya WHERE siswa_id = ? AND status = 'MENUNGGU'");
    $q->execute([$a['id']]);
    if ((int)$q->fetchColumn() >= 2) {
        gagal('Masih ada 2 karya Ananda menunggu dicek Ibu Guru. Tunggu sebentar ya!');
    }

    db()->prepare('INSERT INTO karya (id, siswa_id, judul, emoji, isi, status, tanggal) VALUES (?,?,?,?,?,?,?)')
        ->execute([uid(), $a['id'], $judul, $emoji, $isi, 'MENUNGGU', hari_ini()]);
    sukses([]);
}

// =====================================================
//                     ZONA GURU
// =====================================================
case 'data_guru': {
    $g = butuh_staf('guru', 'kepala');
    $pdo = db();
    $hari = hari_ini();

    $siswa = $pdo->query('SELECT s.id, s.nama, s.emoji, s.kelas, s.kelompok, s.bintang, s.wali
        FROM siswa s WHERE s.aktif = 1 ORDER BY s.kelas, s.nama')->fetchAll(PDO::FETCH_ASSOC);

    $q = $pdo->prepare('SELECT siswa_id, status FROM absensi WHERE tanggal = ?');
    $q->execute([$hari]);
    $mapAbsen = [];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) $mapAbsen[$r['siswa_id']] = $r['status'];

    $obs = $pdo->query('SELECT o.tanggal, o.dimensi, o.catatan, o.bintang, o.penulis, s.nama AS siswa
        FROM observasi o JOIN siswa s ON s.id = o.siswa_id
        ORDER BY o.tanggal DESC, o.dibuat_pada DESC LIMIT 12')->fetchAll(PDO::FETCH_ASSOC);

    $materi = $pdo->query('SELECT * FROM materi ORDER BY judul')->fetchAll(PDO::FETCH_ASSOC);

    $berita = $pdo->query('SELECT * FROM pengumuman ORDER BY tanggal DESC, dibuat_pada DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);

    // Fase 2 — daftar karya untuk ditinjau guru (yang menunggu selalu paling atas).
    $karya = $pdo->query("SELECT k.id, k.judul, k.emoji, k.isi, k.status, k.tanggal, k.peninjau,
        s.nama AS siswa, s.emoji AS siswa_emoji, s.kelas
        FROM karya k JOIN siswa s ON s.id = k.siswa_id
        ORDER BY CASE k.status WHEN 'MENUNGGU' THEN 0 ELSE 1 END, k.tanggal DESC, k.dibuat_pada DESC
        LIMIT 30")->fetchAll(PDO::FETCH_ASSOC);

    // Rekap presensi 7 hari sekolah terakhir per kelas (Fase 2 — penyempurnaan zona guru).
    $minggu = hari_sekolah(7);
    $tanda = implode(',', array_fill(0, count($minggu), '?'));
    $q = $pdo->prepare("SELECT s.kelas,
        SUM(CASE WHEN a.status = 'HADIR' THEN 1 ELSE 0 END) AS hadir, COUNT(*) AS total
        FROM absensi a JOIN siswa s ON s.id = a.siswa_id
        WHERE a.tanggal IN ($tanda) GROUP BY s.kelas ORDER BY s.kelas");
    $q->execute($minggu);
    $statKelas = array_map(static fn(array $r): array => [
        'kelas'  => $r['kelas'],
        'hadir'  => (int)$r['hadir'],
        'total'  => (int)$r['total'],
        'persen' => $r['total'] > 0 ? round(((int)$r['hadir']) * 100 / (int)$r['total'], 1) : 0.0,
    ], $q->fetchAll(PDO::FETCH_ASSOC));

    // Fase 3 — daftar RPPH mingguan (ringkas) untuk Zona Guru.
    $rppm = $pdo->query('SELECT r.id, r.kelompok, r.semester, r.tahun_ajaran, r.tema, r.sub_tema,
        r.minggu_mulai, r.minggu_selesai, r.status, r.penulis,
        (SELECT COUNT(*) FROM rpph h WHERE h.rppm_id = r.id) AS hari_terisi
        FROM rppm r ORDER BY r.minggu_mulai DESC LIMIT 24')->fetchAll(PDO::FETCH_ASSOC);

    // Fase 3 — daftar laporan semester tersimpan.
    $laporan = $pdo->query('SELECT l.id, l.siswa_id, l.semester, l.tahun_ajaran, l.status, l.penyusun, l.diperbarui,
        s.nama AS siswa, s.emoji AS siswa_emoji, s.kelas, s.kelompok
        FROM laporan l JOIN siswa s ON s.id = l.siswa_id
        ORDER BY s.kelas, s.nama LIMIT 200')->fetchAll(PDO::FETCH_ASSOC);

    // Fase 4 — benang pesan keluarga: pesan terakhir per anak + jumlah belum dibaca guru.
    // Dijaga try-catch: zona tetap terbuka bila tabel pesan belum termigrasi.
    $pesanDaftar = [];
    $pesanBelum = 0;
    try {
        $semuaPesan = $pdo->query('SELECT p.siswa_id, p.pengirim, p.nama, p.isi, p.dibaca, p.dibuat_pada,
            s.nama AS siswa, s.emoji AS siswa_emoji, s.kelas, s.wali
            FROM pesan p JOIN siswa s ON s.id = p.siswa_id
            ORDER BY p.dibuat_pada ASC')->fetchAll(PDO::FETCH_ASSOC);
        $benang = [];
        foreach ($semuaPesan as $pm) {
            $sid = $pm['siswa_id'];
            if (!isset($benang[$sid])) {
                $benang[$sid] = [
                    'siswa_id' => $sid, 'siswa' => $pm['siswa'], 'siswa_emoji' => $pm['siswa_emoji'],
                    'kelas' => $pm['kelas'], 'wali' => $pm['wali'], 'belum' => 0,
                ];
            }
            if ($pm['pengirim'] === 'keluarga' && (int)$pm['dibaca'] === 0) {
                $benang[$sid]['belum']++;
                $pesanBelum++;
            }
            $benang[$sid]['terakhir'] = [
                'pengirim' => $pm['pengirim'], 'nama' => $pm['nama'],
                'isi' => $pm['isi'], 'dibuat_pada' => $pm['dibuat_pada'],
            ];
        }
        usort($benang, static function (array $a, array $b): int {
            if ($a['belum'] !== $b['belum']) return $b['belum'] <=> $a['belum'];
            return strcmp((string)$b['terakhir']['dibuat_pada'], (string)$a['terakhir']['dibuat_pada']);
        });
        $pesanDaftar = array_slice(array_values($benang), 0, 40);
    } catch (Throwable $e) {
        // tabel pesan belum tersedia — abaikan
    }

    // Fase 6 — tema minggu berjalan dari Peta Kurikulum Tematik (Roadmap #56)
    // + ringkasan bank aktivitas. Dijaga try-catch demi instalasi pra-migrasi.
    $kurikulum = ['minggu_aktif' => minggu_kurikulum_aktif($hari), 'tema_minggu' => null, 'aktivitas_total' => 0, 'aktivitas_kurasi' => 0];
    try {
        $qTm = $pdo->prepare('SELECT minggu, semester, tema, sub_tema, fokus, capaian, emoji FROM peta_tema WHERE minggu = ?');
        $qTm->execute([$kurikulum['minggu_aktif']]);
        $kurikulum['tema_minggu'] = $qTm->fetch(PDO::FETCH_ASSOC) ?: null;
        $kurikulum['aktivitas_total'] = (int)$pdo->query('SELECT COUNT(*) FROM aktivitas')->fetchColumn();
        $kurikulum['aktivitas_kurasi'] = (int)$pdo->query("SELECT COUNT(*) FROM aktivitas WHERE kurasi = 'DIKURASI'")->fetchColumn();
    } catch (Throwable $e) {
        // tabel Fase 6 belum termigrasi — blok tetap tampil bernilai netral
    }

    sukses([
        'guru' => ['nama' => $g['nama'], 'posisi' => $g['posisi'], 'peran' => $g['peran'], 'emoji' => $g['emoji']],
        'hari_ini' => $hari,
        'siswa' => $siswa,
        'absensi_hari_ini' => $mapAbsen,
        'observasi' => $obs,
        'materi' => $materi,
        'pengumuman' => $berita,
        'karya' => $karya,
        'stat_kelas' => $statKelas,
        'dimensi' => DIMENSI_STPPA,
        'capaian' => array_map(static fn(string $k): array => ['kode' => $k, 'label' => CAPAIAN_STPPA[$k][0]], array_keys(CAPAIAN_STPPA)),
        'rppm' => $rppm,
        'laporan' => $laporan,
        'pesan' => $pesanDaftar,
        'pesan_belum' => $pesanBelum,
        'tahun_ajaran' => tahun_ajaran_aktif(),
        'senin_ini' => senin_minggu($hari),
        'kurikulum' => $kurikulum,
        'kategori_aktivitas' => KATEGORI_AKTIVITAS,
    ]);
}

case 'putuskan_karya': {
    // Fase 2 — persetujuan karya oleh guru/kepala; karya disetujui = +5 bintang + lencana.
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $id = (string)($b['karya_id'] ?? '');
    $keputusan = strtoupper((string)($b['keputusan'] ?? ''));
    if (!in_array($keputusan, ['DISETUJUI', 'DITOLAK'], true)) gagal('Keputusan tidak dikenal.');

    $pdo = db();
    $q = $pdo->prepare('SELECT k.*, s.nama AS siswa FROM karya k JOIN siswa s ON s.id = k.siswa_id WHERE k.id = ?');
    $q->execute([$id]);
    $k = $q->fetch(PDO::FETCH_ASSOC);
    if (!$k) gagal('Karya tidak ditemukan.');
    if ($k['status'] !== 'MENUNGGU') gagal('Karya ini sudah diputuskan sebelumnya.');

    $pdo->prepare('UPDATE karya SET status = ?, peninjau = ? WHERE id = ?')
        ->execute([$keputusan, $g['nama'], $id]);

    $hasil = ['keputusan' => $keputusan, 'judul' => $k['judul'], 'siswa' => $k['siswa']];
    if ($keputusan === 'DISETUJUI') {
        $pdo->prepare('INSERT INTO prestasi (id, siswa_id, judul, emoji, tanggal) VALUES (?,?,?,?,?)')
            ->execute([uid(), $k['siswa_id'], 'Karya Diterbitkan: ' . mb_substr($k['judul'], 0, 80), '🎨', hari_ini()]);
        $hasil = array_merge($hasil, tambah_bintang_siswa($pdo, $k['siswa_id'], 5));
    }
    sukses($hasil);
}

case 'simpan_absensi': {
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $siswaId = (string)($b['siswa_id'] ?? '');
    $status = strtoupper((string)($b['status'] ?? ''));
    $tanggal = (string)($b['tanggal'] ?? hari_ini());
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) gagal('Format tanggal salah.');
    if (!in_array($status, ['HADIR', 'SAKIT', 'IZIN', 'ALPHA'], true)) gagal('Status tidak dikenal.');

    $q = db()->prepare('SELECT id FROM siswa WHERE id = ?');
    $q->execute([$siswaId]);
    if (!$q->fetch()) gagal('Siswa tidak ditemukan.');

    $pdo = db();
    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
        $sql = 'INSERT INTO absensi (id, siswa_id, tanggal, status, penulis) VALUES (?,?,?,?,?)
                ON CONFLICT(siswa_id, tanggal) DO UPDATE SET status = excluded.status, penulis = excluded.penulis';
    } else {
        $sql = 'INSERT INTO absensi (id, siswa_id, tanggal, status, penulis) VALUES (?,?,?,?,?)
                ON DUPLICATE KEY UPDATE status = VALUES(status), penulis = VALUES(penulis)';
    }
    $pdo->prepare($sql)->execute([uid(), $siswaId, $tanggal, $status, $g['nama']]);
    sukses(['siswa_id' => $siswaId, 'status' => $status, 'tanggal' => $tanggal]);
}

case 'simpan_observasi': {
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $siswaId = (string)($b['siswa_id'] ?? '');
    $dimensi = mb_substr(trim((string)($b['dimensi'] ?? '')), 0, 60);
    $catatan = mb_substr(trim((string)($b['catatan'] ?? '')), 0, 1000);
    $bintang = max(0, min(5, (int)($b['bintang'] ?? 0)));
    $capaian = capaian_sah((string)($b['capaian'] ?? ''));
    $tindak = mb_substr(trim((string)($b['tindak_lanjut'] ?? '')), 0, 500);
    if ($dimensi === '' || $catatan === '') gagal('Dimensi dan catatan wajib diisi.');

    $q = db()->prepare('SELECT id FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$siswaId]);
    if (!$q->fetch()) gagal('Ananda tidak ditemukan.');

    $pdo = db();
    $pdo->prepare('INSERT INTO observasi (id, siswa_id, tanggal, dimensi, catatan, bintang, penulis, capaian, tindak_lanjut) VALUES (?,?,?,?,?,?,?,?,?)')
        ->execute([uid(), $siswaId, hari_ini(), $dimensi, $catatan, $bintang, $g['nama'], $capaian, $tindak]);
    if ($bintang > 0) {
        sukses(array_merge(['bintang' => $bintang, 'capaian' => $capaian], tambah_bintang_siswa($pdo, $siswaId, $bintang)));
    }
    sukses(['bintang' => $bintang, 'capaian' => $capaian]);
}

case 'simpan_pengumuman': {
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $judul = mb_substr(trim((string)($b['judul'] ?? '')), 0, 200);
    $isi = mb_substr(trim((string)($b['isi'] ?? '')), 0, 4000);
    $audiens = in_array($b['audiens'] ?? '', ['semua', 'guru', 'keluarga'], true) ? $b['audiens'] : 'semua';
    $prioritas = ($b['prioritas'] ?? '') === 'penting' ? 'penting' : 'biasa';
    if ($judul === '' || $isi === '') gagal('Judul dan isi wajib diisi.');

    db()->prepare('INSERT INTO pengumuman (id, judul, isi, audiens, prioritas, penulis, tanggal) VALUES (?,?,?,?,?,?,?)')
        ->execute([uid(), $judul, $isi, $audiens, $prioritas, $g['nama'], hari_ini()]);
    sukses([]);
}

// =====================================================
//        FASE 3 — ZONA GURU PRODUKTIF
// (semester_berjalan() berada di includes/functions.php)
// =====================================================

case 'simpan_rppm': {
    // Fase 3 — Roadmap #27: susun / sunting RPPH mingguan (Senin–Jumat).
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $pdo = db();

    $id = (string)($b['id'] ?? '');
    $kelompok = strtoupper(mb_substr(trim((string)($b['kelompok'] ?? '')), 0, 2));
    if (!in_array($kelompok, ['A', 'B'], true)) gagal('Kelompok harus A atau B.');
    $semester = (string)max(1, min(2, (int)($b['semester'] ?? semester_berjalan())));
    $tahunAjaran = trim((string)($b['tahun_ajaran'] ?? tahun_ajaran_aktif()));
    if (!preg_match('#^\d{4}/\d{4}$#', $tahunAjaran)) gagal('Format tahun ajaran: 2026/2027.');
    $tema = mb_substr(trim((string)($b['tema'] ?? '')), 0, 100);
    if ($tema === '') gagal('Tema minggu wajib diisi.');
    $subTema = mb_substr(trim((string)($b['sub_tema'] ?? '')), 0, 150);
    $catatan = mb_substr(trim((string)($b['catatan'] ?? '')), 0, 500);
    $mulai = senin_minggu((string)($b['minggu_mulai'] ?? ''));
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $mulai)) gagal('Tanggal minggu tidak sah.');
    $selesai = tambah_hari($mulai, 4);

    // ---------- sanitasi 5 hari ----------
    $masuk = $b['hari'] ?? [];
    if (!is_array($masuk)) gagal('Data hari tidak sah.');
    $bersih = [];
    $adaIsi = false;
    for ($h = 1; $h <= 5; $h++) {
        $baris = null;
        foreach ($masuk as $item) {
            if (is_array($item) && (int)($item['hari'] ?? 0) === $h) { $baris = $item; break; }
        }
        $pembuka = mb_substr(trim((string)($baris['pembuka'] ?? '')), 0, 600);
        $istirahat = mb_substr(trim((string)($baris['istirahat'] ?? '')), 0, 300);
        $penutup = mb_substr(trim((string)($baris['penutup'] ?? '')), 0, 600);
        $kegiatan = [];
        if (isset($baris['inti']) && is_array($baris['inti'])) {
            foreach ($baris['inti'] as $k) {
                if (!is_array($k)) continue;
                $nama = mb_substr(trim((string)($k['nama'] ?? '')), 0, 150);
                if ($nama === '') continue;
                $kegiatan[] = [
                    'nama'    => $nama,
                    'dimensi' => mb_substr(trim((string)($k['dimensi'] ?? '')), 0, 60),
                    'metode'  => mb_substr(trim((string)($k['metode'] ?? '')), 0, 60),
                    'media'   => mb_substr(trim((string)($k['media'] ?? '')), 0, 100),
                    'menit'   => max(0, min(180, (int)($k['menit'] ?? 0))),
                ];
            }
        }
        if ($pembuka !== '' || $penutup !== '' || $kegiatan) $adaIsi = true;
        $bersih[$h] = [
            'tanggal'   => tambah_hari($mulai, $h - 1),
            'pembuka'   => $pembuka,
            'inti'      => $kegiatan,
            'istirahat' => $istirahat,
            'penutup'   => $penutup,
        ];
    }
    if (!$adaIsi) gagal('Isi minimal kegiatan satu hari sebelum menyimpan.');

    // ---------- status ----------
    $statusLama = null;
    if ($id !== '') {
        $q = $pdo->prepare('SELECT status FROM rppm WHERE id = ?');
        $q->execute([$id]);
        $statusLama = $q->fetchColumn();
        if ($statusLama === false) gagal('RPPH tidak ditemukan.', 404);
        $statusLama = (string)$statusLama;
    }
    $statusBaru = strtoupper((string)($b['status'] ?? ''));
    if (!in_array($statusBaru, ['DRAF', 'FINAL'], true)) $statusBaru = $statusLama ?: 'DRAF';

    $pdo->beginTransaction();
    try {
        if ($id === '') {
            $id = uid();
            $pdo->prepare('INSERT INTO rppm (id, kelompok, semester, tahun_ajaran, tema, sub_tema, minggu_mulai, minggu_selesai, catatan, status, penulis) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([$id, $kelompok, $semester, $tahunAjaran, $tema, $subTema, $mulai, $selesai, $catatan, $statusBaru, $g['nama']]);
        } else {
            $pdo->prepare('UPDATE rppm SET kelompok=?, semester=?, tahun_ajaran=?, tema=?, sub_tema=?, minggu_mulai=?, minggu_selesai=?, catatan=?, status=? WHERE id=?')
                ->execute([$kelompok, $semester, $tahunAjaran, $tema, $subTema, $mulai, $selesai, $catatan, $statusBaru, $id]);
            $pdo->prepare('DELETE FROM rpph WHERE rppm_id = ?')->execute([$id]);
        }
        $qHari = $pdo->prepare('INSERT INTO rpph (id, rppm_id, hari, tanggal, pembuka, inti, istirahat, penutup) VALUES (?,?,?,?,?,?,?,?)');
        foreach ($bersih as $h => $d) {
            // hari kosong tidak disimpan — agar "hari terisi" jujur menghitung hari berisi saja
            if ($d['pembuka'] === '' && $d['penutup'] === '' && $d['istirahat'] === '' && !$d['inti']) {
                continue;
            }
            $qHari->execute([uid(), $id, $h, $d['tanggal'], $d['pembuka'], json_encode($d['inti'], JSON_UNESCAPED_UNICODE), $d['istirahat'], $d['penutup']]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        gagal('Gagal menyimpan RPPH: ' . $e->getMessage(), 500);
    }
    sukses(['id' => $id, 'status' => $statusBaru, 'minggu_mulai' => $mulai]);
}

case 'detail_rppm': {
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $q = db()->prepare('SELECT * FROM rppm WHERE id = ?');
    $q->execute([(string)($b['id'] ?? '')]);
    $rppm = $q->fetch(PDO::FETCH_ASSOC);
    if (!$rppm) gagal('RPPH tidak ditemukan.', 404);

    $q = db()->prepare('SELECT hari, tanggal, pembuka, inti, istirahat, penutup FROM rpph WHERE rppm_id = ? ORDER BY hari');
    $q->execute([$rppm['id']]);
    $hari = [];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $h) {
        $h['inti'] = json_decode((string)$h['inti'], true) ?: [];
        $hari[(int)$h['hari']] = $h;
    }
    sukses(['rppm' => $rppm, 'hari' => $hari]);
}

case 'final_rppm': {
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $status = strtoupper((string)($b['status'] ?? ''));
    if (!in_array($status, ['DRAF', 'FINAL'], true)) gagal('Status tidak dikenal.');
    $q = db()->prepare('UPDATE rppm SET status = ? WHERE id = ?');
    $q->execute([$status, (string)($b['id'] ?? '')]);
    if ($q->rowCount() === 0) gagal('RPPH tidak ditemukan.', 404);
    sukses(['status' => $status]);
}

case 'hapus_rppm': {
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $pdo = db();
    $id = (string)($b['id'] ?? '');
    $q = $pdo->prepare('SELECT id FROM rppm WHERE id = ?');
    $q->execute([$id]);
    if (!$q->fetch()) gagal('RPPH tidak ditemukan.', 404);
    $pdo->beginTransaction();
    try {
        $pdo->prepare('DELETE FROM rpph WHERE rppm_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM rppm WHERE id = ?')->execute([$id]);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        gagal('Gagal menghapus.', 500);
    }
    sukses([]);
}

case 'salin_rppm': {
    // Fase 3 — template siap salin: gandakan RPPH ke minggu berikutnya.
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $pdo = db();
    $q = $pdo->prepare('SELECT * FROM rppm WHERE id = ?');
    $q->execute([(string)($b['id'] ?? '')]);
    $asal = $q->fetch(PDO::FETCH_ASSOC);
    if (!$asal) gagal('RPPH tidak ditemukan.', 404);

    $mulaiBaru = minggu_depan($asal['minggu_mulai']);
    $selesaiBaru = tambah_hari($mulaiBaru, 4);
    $idBaru = uid();

    $pdo->beginTransaction();
    try {
        $pdo->prepare('INSERT INTO rppm (id, kelompok, semester, tahun_ajaran, tema, sub_tema, minggu_mulai, minggu_selesai, catatan, status, penulis) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([$idBaru, $asal['kelompok'], $asal['semester'], $asal['tahun_ajaran'], $asal['tema'], $asal['sub_tema'], $mulaiBaru, $selesaiBaru, $asal['catatan'], 'DRAF', $g['nama']]);
        $qHari = $pdo->prepare('INSERT INTO rpph (id, rppm_id, hari, tanggal, pembuka, inti, istirahat, penutup) VALUES (?,?,?,?,?,?,?,?)');
        $qAsal = $pdo->prepare('SELECT hari, pembuka, inti, istirahat, penutup FROM rpph WHERE rppm_id = ? ORDER BY hari');
        $qAsal->execute([$asal['id']]);
        foreach ($qAsal->fetchAll(PDO::FETCH_ASSOC) as $h) {
            $qHari->execute([uid(), $idBaru, (int)$h['hari'], tambah_hari($mulaiBaru, (int)$h['hari'] - 1), $h['pembuka'], $h['inti'], $h['istirahat'], $h['penutup']]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        gagal('Gagal menyalin: ' . $e->getMessage(), 500);
    }
    sukses(['id' => $idBaru, 'minggu_mulai' => $mulaiBaru]);
}

case 'portfolio_siswa': {
    // Fase 3 — Roadmap #30: portofolio observasi lengkap per siswa.
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $pdo = db();
    $siswaId = (string)($b['siswa_id'] ?? '');
    $q = $pdo->prepare('SELECT * FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$siswaId]);
    $s = $q->fetch(PDO::FETCH_ASSOC);
    if (!$s) gagal('Ananda tidak ditemukan.', 404);

    $tahunAjaran = tahun_ajaran_aktif();
    $semester = semester_berjalan();
    $r = rentang_semester($tahunAjaran, $semester);

    $q = $pdo->prepare('SELECT tanggal, dimensi, catatan, bintang, penulis, capaian, tindak_lanjut FROM observasi WHERE siswa_id = ? ORDER BY tanggal DESC, dibuat_pada DESC LIMIT 80');
    $q->execute([$siswaId]);
    $obs = $q->fetchAll(PDO::FETCH_ASSOC);

    $q = $pdo->prepare('SELECT id, judul, emoji, isi, status, peninjau, tanggal FROM karya WHERE siswa_id = ? ORDER BY tanggal DESC, dibuat_pada DESC LIMIT 20');
    $q->execute([$siswaId]);
    $karya = $q->fetchAll(PDO::FETCH_ASSOC);

    $q = $pdo->prepare('SELECT judul, emoji, tanggal FROM prestasi WHERE siswa_id = ? ORDER BY tanggal DESC LIMIT 12');
    $q->execute([$siswaId]);
    $prestasi = $q->fetchAll(PDO::FETCH_ASSOC);

    $q = $pdo->prepare('SELECT status, COUNT(*) n FROM absensi WHERE siswa_id = ? AND tanggal BETWEEN ? AND ? GROUP BY status');
    $q->execute([$siswaId, $r['mulai'], $r['selesai']]);
    $hadir = ['HADIR' => 0, 'SAKIT' => 0, 'IZIN' => 0, 'ALPHA' => 0];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) $hadir[$row['status']] = (int)$row['n'];
    $totalHari = array_sum($hadir);

    sukses([
        'profil' => [
            'id' => $s['id'], 'nama' => $s['nama'], 'emoji' => $s['emoji'], 'kelas' => $s['kelas'],
            'kelompok' => $s['kelompok'], 'wali' => $s['wali'], 'bintang' => (int)$s['bintang'],
            'level' => level_bintang((int)$s['bintang']),
        ],
        'semester' => (string)$semester,
        'tahun_ajaran' => $tahunAjaran,
        'rentang' => $r,
        'capaian' => capaian_siswa($pdo, $siswaId, $r['mulai'], $r['selesai']),
        'observasi' => $obs,
        'karya' => $karya,
        'prestasi' => $prestasi,
        'kehadiran' => $hadir + ['total' => $totalHari, 'persen' => $totalHari > 0 ? round($hadir['HADIR'] * 100 / $totalHari, 1) : 0.0],
    ]);
}

case 'susun_laporan': {
    // Fase 3 — Roadmap #31: evaluasi semester otomatis (draf, belum tersimpan).
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $siswaId = (string)($b['siswa_id'] ?? '');
    $semester = max(1, min(2, (int)($b['semester'] ?? semester_berjalan())));
    $tahunAjaran = trim((string)($b['tahun_ajaran'] ?? tahun_ajaran_aktif()));
    if (!preg_match('#^\d{4}/\d{4}$#', $tahunAjaran)) gagal('Format tahun ajaran: 2026/2027.');
    sukses(susun_data_laporan(db(), $siswaId, $semester, $tahunAjaran, $g['nama']));
}

case 'simpan_laporan': {
    // Fase 3 — simpan/simpan-ulang laporan semester (upsert per siswa+semester).
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $pdo = db();
    $siswaId = (string)($b['siswa_id'] ?? '');
    $semester = (string)max(1, min(2, (int)($b['semester'] ?? semester_berjalan())));
    $tahunAjaran = trim((string)($b['tahun_ajaran'] ?? tahun_ajaran_aktif()));
    if (!preg_match('#^\d{4}/\d{4}$#', $tahunAjaran)) gagal('Format tahun ajaran: 2026/2027.');

    $q = $pdo->prepare('SELECT id FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$siswaId]);
    if (!$q->fetch()) gagal('Ananda tidak ditemukan.', 404);

    // basis segar + suntingan guru
    $data = susun_data_laporan($pdo, $siswaId, (int)$semester, $tahunAjaran, $g['nama']);
    $capaianIn = is_array($b['capaian'] ?? null) ? $b['capaian'] : [];
    $narasiIn = is_array($b['narasi'] ?? null) ? $b['narasi'] : [];
    foreach (DIMENSI_STPPA as $d) {
        $k = capaian_sah((string)($capaianIn[$d] ?? ''));
        if ($k !== '') $data['capaian'][$d] = $k;
        if (isset($narasiIn[$d]) && trim((string)$narasiIn[$d]) !== '') {
            $data['narasi'][$d] = mb_substr(trim((string)$narasiIn[$d]), 0, 800);
        }
    }
    $catatanGuru = mb_substr(trim((string)($b['catatan_guru'] ?? '')), 0, 2000);
    $data['catatan_guru'] = $catatanGuru;
    $dataJson = json_encode($data, JSON_UNESCAPED_UNICODE);

    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
        $sql = 'INSERT INTO laporan (id, siswa_id, semester, tahun_ajaran, data, catatan_guru, status, penyusun, diperbarui)
                VALUES (?,?,?,?,?,?,?,?,?)
                ON CONFLICT(siswa_id, semester, tahun_ajaran) DO UPDATE SET
                data = excluded.data, catatan_guru = excluded.catatan_guru,
                penyusun = excluded.penyusun, diperbarui = excluded.diperbarui';
    } else {
        $sql = 'INSERT INTO laporan (id, siswa_id, semester, tahun_ajaran, data, catatan_guru, status, penyusun, diperbarui)
                VALUES (?,?,?,?,?,?,?,?,?)
                ON DUPLICATE KEY UPDATE
                data = VALUES(data), catatan_guru = VALUES(catatan_guru),
                penyusun = VALUES(penyusun), diperbarui = VALUES(diperbarui)';
    }
    $pdo->prepare($sql)->execute([uid(), $siswaId, $semester, $tahunAjaran, $dataJson, $catatanGuru, 'DRAF', $g['nama'], hari_ini()]);

    $q = $pdo->prepare('SELECT id, status FROM laporan WHERE siswa_id = ? AND semester = ? AND tahun_ajaran = ?');
    $q->execute([$siswaId, $semester, $tahunAjaran]);
    $row = $q->fetch(PDO::FETCH_ASSOC);
    sukses(['id' => $row['id'], 'status' => $row['status']]);
}

case 'detail_laporan': {
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $q = db()->prepare('SELECT l.*, s.nama AS siswa, s.emoji AS siswa_emoji, s.kelas, s.kelompok
        FROM laporan l JOIN siswa s ON s.id = l.siswa_id WHERE l.id = ?');
    $q->execute([(string)($b['id'] ?? '')]);
    $l = $q->fetch(PDO::FETCH_ASSOC);
    if (!$l) gagal('Laporan tidak ditemukan.', 404);
    $l['data'] = json_decode((string)$l['data'], true) ?: [];
    sukses(['laporan' => $l]);
}

case 'terbitkan_laporan': {
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $status = strtoupper((string)($b['status'] ?? ''));
    if (!in_array($status, ['DRAF', 'TERBIT'], true)) gagal('Status tidak dikenal.');
    $q = db()->prepare('UPDATE laporan SET status = ? WHERE id = ?');
    $q->execute([$status, (string)($b['id'] ?? '')]);
    if ($q->rowCount() === 0) gagal('Laporan tidak ditemukan.', 404);
    sukses(['status' => $status]);
}

// =====================================================
//        FASE 4 — ZONA KELUARGA TERHUBUNG
// =====================================================

case 'login_keluarga': {
    // Fase 4 — Roadmap #34 "Portal Keluarga v1": pilih anak + kode keluarga.
    $b = body_json();
    $siswaId = (string)($b['siswa_id'] ?? '');
    $kode = strtoupper(trim((string)($b['kode'] ?? '')));
    if ($kode === '' || strlen($kode) > 12) gagal('Kode keluarga tidak sah.');

    // Fase 8 — pelindung lintas sesi: 10 salah / 15 menit per perangkat
    rate_cegat('login_keluarga', 10, 900, 'Terlalu banyak percobaan dari perangkat ini. Mohon tunggu ±15 menit.');

    $kunci = 'coba_kel_' . md5($siswaId);
    $coba = (int)($_SESSION[$kunci]['n'] ?? 0);
    $beku = (int)($_SESSION[$kunci]['beku'] ?? 0);
    if ($beku > time()) {
        gagal('Terlalu banyak percobaan. Coba lagi dalam ' . ceil(($beku - time()) / 60) . ' menit.', 429);
    }

    $q = db()->prepare('SELECT * FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$siswaId]);
    $s = $q->fetch(PDO::FETCH_ASSOC);
    $kodeTersimpan = strtoupper(trim((string)($s['kode_keluarga'] ?? '')));
    if (!$s || $kodeTersimpan === '' || $kodeTersimpan !== $kode) {
        $coba++;
        $_SESSION[$kunci] = ['n' => $coba, 'beku' => $coba >= 5 ? time() + 300 : 0];
        rate_catat('login_keluarga'); // Fase 8 — dihitung juga lintas sesi
        gagal('Kode keluarga belum cocok. Periksa kembali kode dari sekolah.', 401);
    }

    unset($_SESSION[$kunci]);
    unset($_SESSION['anak_id'], $_SESSION['staf_id']); // satu sesi satu peran
    session_regenerate_id(true);
    $_SESSION['keluarga_anak_id'] = $s['id'];
    sukses(['nama' => $s['nama'], 'emoji' => $s['emoji'], 'wali' => $s['wali']]);
}

case 'data_keluarga': {
    $a = butuh_keluarga();
    $pdo = db();
    $hari = hari_ini();
    $tahunAjaran = tahun_ajaran_aktif();
    $semester = semester_berjalan();
    $r = rentang_semester($tahunAjaran, $semester);

    // presensi hari ini — terlihat keluarga begitu guru menandai (Roadmap #36)
    $q = $pdo->prepare('SELECT status, catatan FROM absensi WHERE siswa_id = ? AND tanggal = ?');
    $q->execute([$a['id'], $hari]);
    $absenHariIni = $q->fetch(PDO::FETCH_ASSOC) ?: null;

    // riwayat 10 hari sekolah terakhir milik Ananda
    $riwayat = [];
    $q = $pdo->prepare('SELECT status FROM absensi WHERE siswa_id = ? AND tanggal = ?');
    foreach (hari_sekolah(10) as $tg) {
        $q->execute([$a['id'], $tg]);
        $riwayat[] = ['tanggal' => $tg, 'status' => $q->fetchColumn() ?: '-'];
    }

    // kehadiran semester
    $q = $pdo->prepare('SELECT status, COUNT(*) n FROM absensi WHERE siswa_id = ? AND tanggal BETWEEN ? AND ? GROUP BY status');
    $q->execute([$a['id'], $r['mulai'], $r['selesai']]);
    $hadir = ['HADIR' => 0, 'SAKIT' => 0, 'IZIN' => 0, 'ALPHA' => 0];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) $hadir[$row['status']] = (int)$row['n'];
    $totalHari = array_sum($hadir);

    // catatan guru terbaru (tanpa log bermain otomatis Zona Anak)
    $q = $pdo->prepare("SELECT tanggal, dimensi, catatan, capaian, tindak_lanjut, penulis FROM observasi
        WHERE siswa_id = ? AND dimensi <> 'Bermain Zona Anak'
        ORDER BY tanggal DESC, dibuat_pada DESC LIMIT 8");
    $q->execute([$a['id']]);
    $obs = $q->fetchAll(PDO::FETCH_ASSOC);

    $q = $pdo->prepare('SELECT judul, emoji, status, tanggal FROM karya WHERE siswa_id = ? ORDER BY tanggal DESC, dibuat_pada DESC LIMIT 10');
    $q->execute([$a['id']]);
    $karya = $q->fetchAll(PDO::FETCH_ASSOC);

    $q = $pdo->prepare('SELECT judul, emoji, tanggal FROM prestasi WHERE siswa_id = ? ORDER BY tanggal DESC LIMIT 6');
    $q->execute([$a['id']]);
    $prestasi = $q->fetchAll(PDO::FETCH_ASSOC);

    // rapor semester digital — hanya yang sudah TERBIT (Roadmap #44)
    $q = $pdo->prepare("SELECT id, semester, tahun_ajaran, data, catatan_guru, diperbarui, penyusun FROM laporan
        WHERE siswa_id = ? AND status = 'TERBIT' ORDER BY tahun_ajaran DESC, semester DESC LIMIT 1");
    $q->execute([$a['id']]);
    $rapor = $q->fetch(PDO::FETCH_ASSOC) ?: null;
    if ($rapor) $rapor['data'] = json_decode((string)$rapor['data'], true) ?: [];

    // tema minggu ini dari RPPH final (Roadmap #39 kalender akademik)
    $q = $pdo->prepare('SELECT tema, sub_tema, minggu_mulai, minggu_selesai, status FROM rppm
        WHERE kelompok = ? AND minggu_mulai <= ? AND minggu_selesai >= ?
        ORDER BY minggu_mulai DESC LIMIT 1');
    $q->execute([$a['kelompok'], $hari, $hari]);
    $tema = $q->fetch(PDO::FETCH_ASSOC) ?: null;

    // pengumuman untuk keluarga
    $berita = $pdo->query("SELECT judul, isi, prioritas, penulis, tanggal FROM pengumuman WHERE audiens IN ('semua','keluarga') ORDER BY tanggal DESC, dibuat_pada DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

    // pesan dua arah (Roadmap #38) — 80 pesan terakhir, urut waktu naik
    $q = $pdo->prepare('SELECT pengirim, nama, isi, dibaca, dibuat_pada FROM pesan WHERE siswa_id = ? ORDER BY dibuat_pada DESC LIMIT 80');
    $q->execute([$a['id']]);
    $pesanSemua = array_reverse($q->fetchAll(PDO::FETCH_ASSOC));
    $pesanBelum = 0;
    foreach ($pesanSemua as $pm) {
        if ($pm['pengirim'] === 'guru' && (int)$pm['dibaca'] === 0) $pesanBelum++;
    }

    // akademi keluarga (Roadmap #40)
    $akademi = $pdo->query("SELECT judul, emoji, isi FROM materi WHERE jenis = 'keluarga' ORDER BY judul LIMIT 12")->fetchAll(PDO::FETCH_ASSOC);

    // Fase 7 — Roadmap #68 + #74: kabar kelas minggu ini (ringkasan AI
    // yang SUDAH DISETUJUI kepala sekolah untuk kelas Ananda).
    $kabarKelas = null;
    if (tabel_ada('ai_keluaran')) {
        $q = $pdo->prepare("SELECT isi, peninjau, tanggal, konteks FROM ai_keluaran
            WHERE jenis = 'RINGKASAN' AND status = 'DISETUJUI' AND konteks = ?
            ORDER BY tanggal DESC, dibuat_pada DESC LIMIT 1");
        $q->execute([$a['kelas']]);
        $kabarKelas = $q->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    sukses([
        'profil' => [
            'id' => $a['id'], 'nama' => $a['nama'], 'emoji' => $a['emoji'], 'kelas' => $a['kelas'],
            'kelompok' => $a['kelompok'], 'wali' => $a['wali'], 'bintang' => (int)$a['bintang'],
            'level' => level_bintang((int)$a['bintang']),
        ],
        'hari_ini' => $hari,
        'absensi_hari_ini' => $absenHariIni,
        'riwayat_kehadiran' => $riwayat,
        'kehadiran' => $hadir + ['total' => $totalHari, 'persen' => $totalHari > 0 ? round($hadir['HADIR'] * 100 / $totalHari, 1) : 0.0],
        'observasi' => $obs,
        'karya' => $karya,
        'prestasi' => $prestasi,
        'rapor' => $rapor,
        'tema_minggu_ini' => $tema,
        'pengumuman' => $berita,
        'pesan' => $pesanSemua,
        'pesan_belum' => $pesanBelum,
        'akademi' => $akademi,
        'kabar_kelas' => $kabarKelas,
        'semester' => (string)$semester,
        'tahun_ajaran' => $tahunAjaran,
    ]);
}

case 'kirim_pesan': {
    // Fase 4 — Roadmap #38 "Pesan Dua Arah": keluarga ↔ guru, satu benang per anak.
    $b = body_json();
    $isi = mb_substr(trim((string)($b['isi'] ?? '')), 0, 1000);
    if ($isi === '') gagal('Isi pesan wajib diisi.');

    $pdo = db();
    $guru = sesi_staf();
    $keluarga = sesi_keluarga();

    if ($guru && in_array($guru['peran'], ['guru', 'kepala'], true)) {
        $siswaId = (string)($b['siswa_id'] ?? '');
        $q = $pdo->prepare('SELECT id FROM siswa WHERE id = ? AND aktif = 1');
        $q->execute([$siswaId]);
        if (!$q->fetch()) gagal('Ananda tidak ditemukan.', 404);
        $pengirim = 'guru';
        $nama = $guru['nama'];
    } elseif ($keluarga) {
        $siswaId = $keluarga['id'];
        $pengirim = 'keluarga';
        $nama = 'Keluarga ' . (trim((string)$keluarga['wali']) !== '' ? trim((string)$keluarga['wali']) : $keluarga['nama']);
    } else {
        gagal('Sesi berakhir. Silakan masuk lagi.', 401);
    }

    // pelindung spam sederhana per sesi
    $kunci = 'pesan_' . $pengirim;
    $_SESSION[$kunci] = ($_SESSION[$kunci] ?? 0) + 1;
    if ($_SESSION[$kunci] > 40) gagal('Terlalu banyak pesan terkirim hari ini. Mohon jeda sejenak.');

    $pdo->prepare('INSERT INTO pesan (id, siswa_id, pengirim, nama, isi, dibaca) VALUES (?,?,?,?,?,0)')
        ->execute([uid(), $siswaId, $pengirim, $nama, $isi]);
    sukses(['pengirim' => $pengirim, 'nama' => $nama]);
}

case 'baca_pesan': {
    // Fase 4 — tandai pesan pihak lawan sebagai sudah dibaca.
    $b = body_json();
    $pdo = db();
    $guru = sesi_staf();
    $keluarga = sesi_keluarga();
    if ($guru && in_array($guru['peran'], ['guru', 'kepala'], true)) {
        $siswaId = (string)($b['siswa_id'] ?? '');
        $q = $pdo->prepare("UPDATE pesan SET dibaca = 1 WHERE siswa_id = ? AND pengirim = 'keluarga'");
    } elseif ($keluarga) {
        $siswaId = $keluarga['id'];
        $q = $pdo->prepare("UPDATE pesan SET dibaca = 1 WHERE siswa_id = ? AND pengirim = 'guru'");
    } else {
        gagal('Sesi berakhir. Silakan masuk lagi.', 401);
    }
    $q->execute([$siswaId]);
    sukses([]);
}

case 'pesan_benang': {
    // Fase 4 — seluruh percakapan satu anak (dipakai Zona Guru).
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $pdo = db();
    $siswaId = (string)($b['siswa_id'] ?? '');
    $q = $pdo->prepare('SELECT id, nama, wali, kelas, emoji FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$siswaId]);
    $s = $q->fetch(PDO::FETCH_ASSOC);
    if (!$s) gagal('Ananda tidak ditemukan.', 404);

    $q = $pdo->prepare('SELECT pengirim, nama, isi, dibaca, dibuat_pada FROM pesan WHERE siswa_id = ? ORDER BY dibuat_pada DESC LIMIT 80');
    $q->execute([$siswaId]);
    $pesan = array_reverse($q->fetchAll(PDO::FETCH_ASSOC));

    // guru membuka benang → pesan keluarga dianggap sudah dibaca
    $pdo->prepare("UPDATE pesan SET dibaca = 1 WHERE siswa_id = ? AND pengirim = 'keluarga'")->execute([$siswaId]);

    sukses(['siswa' => $s, 'pesan' => $pesan]);
}

// =====================================================
//                ZONA KEPALA SEKOLAH
// =====================================================
case 'data_kepala': {
    $g = butuh_staf('kepala');
    $pdo = db();
    $hari = hari_ini();

    $totalSiswa = (int)$pdo->query('SELECT COUNT(*) FROM siswa WHERE aktif=1')->fetchColumn();
    $totalGuru = (int)$pdo->query('SELECT COUNT(*) FROM guru WHERE aktif=1')->fetchColumn();
    $totalMateri = (int)$pdo->query('SELECT COUNT(*) FROM materi')->fetchColumn();
    $totalBintang = (int)$pdo->query('SELECT COALESCE(SUM(bintang),0) FROM siswa')->fetchColumn();

    // kehadiran hari ini
    $q = $pdo->prepare('SELECT status, COUNT(*) n FROM absensi WHERE tanggal = ? GROUP BY status');
    $q->execute([$hari]);
    $hariIni = ['HADIR' => 0, 'SAKIT' => 0, 'IZIN' => 0, 'ALPHA' => 0];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) $hariIni[$r['status']] = (int)$r['n'];
    $tercatat = array_sum($hariIni);
    $persenHadir = $tercatat > 0 ? round($hariIni['HADIR'] * 100 / $tercatat, 1) : 0.0;

    // tren 10 hari sekolah terakhir (diperluas di Fase 2)
    $tren = [];
    foreach (hari_sekolah(10) as $tg) {
        $q = $pdo->prepare("SELECT
            SUM(CASE WHEN status='HADIR' THEN 1 ELSE 0 END) hadir, COUNT(*) total
            FROM absensi WHERE tanggal = ?");
        $q->execute([$tg]);
        $r = $q->fetch(PDO::FETCH_ASSOC);
        $tren[] = [
            'tanggal' => $tg,
            'persen' => $r['total'] > 0 ? round(((int)$r['hadir']) * 100 / (int)$r['total'], 1) : 0.0,
        ];
    }

    // observasi per dimensi
    $dim = $pdo->query("SELECT dimensi, COUNT(*) n FROM observasi
        WHERE dimensi NOT IN ('Bermain Zona Anak') GROUP BY dimensi ORDER BY n DESC")->fetchAll(PDO::FETCH_ASSOC);

    // distribusi kelas
    $kelas = $pdo->query('SELECT kelas, COUNT(*) n FROM siswa WHERE aktif=1 GROUP BY kelas')->fetchAll(PDO::FETCH_ASSOC);

    // bintang per kelas
    $bintangKelas = $pdo->query('SELECT kelas, COALESCE(SUM(bintang),0) n FROM siswa WHERE aktif=1 GROUP BY kelas')->fetchAll(PDO::FETCH_ASSOC);

    $berita = $pdo->query('SELECT * FROM pengumuman ORDER BY tanggal DESC, dibuat_pada DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);

    $siswa = $pdo->query('SELECT s.id, s.nama, s.emoji, s.kelas, s.bintang FROM siswa s WHERE s.aktif = 1 ORDER BY s.bintang DESC LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);

    // Fase 2 — KPI portofolio karya + daftar menunggu persetujuan.
    $karyaMenunggu  = (int)$pdo->query("SELECT COUNT(*) FROM karya WHERE status = 'MENUNGGU'")->fetchColumn();
    $karyaDisetujui = (int)$pdo->query("SELECT COUNT(*) FROM karya WHERE status = 'DISETUJUI'")->fetchColumn();
    $karyaMenungguDaftar = $pdo->query("SELECT k.id, k.judul, k.emoji, k.tanggal, s.nama AS siswa, s.kelas
        FROM karya k JOIN siswa s ON s.id = k.siswa_id
        WHERE k.status = 'MENUNGGU' ORDER BY k.tanggal DESC, k.dibuat_pada DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

    // Fase 4 — KPI kemitraan keluarga: rapor terbit, pesan belum dibaca, kode terpasang.
    // Dijaga try-catch: KPI tampil 0 bila tabel Fase 4 belum termigrasi.
    $raporTerbit  = 0;
    $raporDraf    = 0;
    $pesanBelum   = 0;
    $pesanKeluarga = 0;
    $keluargaKode = 0;
    try {
        $raporTerbit  = (int)$pdo->query("SELECT COUNT(*) FROM laporan WHERE status = 'TERBIT'")->fetchColumn();
        $raporDraf    = (int)$pdo->query("SELECT COUNT(*) FROM laporan WHERE status = 'DRAF'")->fetchColumn();
        $pesanBelum   = (int)$pdo->query("SELECT COUNT(*) FROM pesan WHERE pengirim = 'keluarga' AND dibaca = 0")->fetchColumn();
        $pesanKeluarga = (int)$pdo->query("SELECT COUNT(DISTINCT siswa_id) FROM pesan")->fetchColumn();
        $keluargaKode = (int)$pdo->query("SELECT COUNT(*) FROM siswa WHERE aktif = 1 AND kode_keluarga IS NOT NULL AND kode_keluarga <> ''")->fetchColumn();
    } catch (Throwable $e) {
        // sebagian fitur Fase 4 belum tersedia — KPI tetap tampil
    }

    // Fase 5 — KPI PPDB & risiko (dijaga try-catch demi instalasi pra-migrasi).
    $ppdbMenunggu = 0;
    $ppdbTotal    = 0;
    $ppdbDiterima = 0;
    $risikoAktif  = 0;
    $risikoKritis = 0;
    $risikoLewat  = 0;
    try {
        $ppdbMenunggu = (int)$pdo->query("SELECT COUNT(*) FROM ppdb WHERE status IN ('MENUNGGU','PROSES')")->fetchColumn();
        $ppdbTotal    = (int)$pdo->query('SELECT COUNT(*) FROM ppdb')->fetchColumn();
        $ppdbDiterima = (int)$pdo->query("SELECT COUNT(*) FROM ppdb WHERE status = 'DITERIMA'")->fetchColumn();
        $risikoAktif  = (int)$pdo->query("SELECT COUNT(*) FROM risiko WHERE status = 'AKTIF'")->fetchColumn();
        $risikoKritis = (int)$pdo->query("SELECT COUNT(*) FROM risiko WHERE status <> 'TERTUTUP' AND skor >= 15")->fetchColumn();
        $qRl = $pdo->prepare("SELECT COUNT(*) FROM risiko WHERE status = 'AKTIF' AND tenggat < ?");
        $qRl->execute([$hari]);
        $risikoLewat  = (int)$qRl->fetchColumn();
    } catch (Throwable $e) {
        // tabel Fase 5 belum termigrasi — KPI tetap tampil
    }

    // Fase 6 — KPI kurikulum & konten: antrean kurasi pakar PAUD (Roadmap #64)
    // + peta tema minggu berjalan. Dijaga try-catch demi instalasi pra-migrasi.
    $kurasiMenunggu = 0;
    $aktivitasKurasi = 0;
    $temaMinggu = null;
    try {
        $kurasiMenunggu = (int)$pdo->query("SELECT COUNT(*) FROM aktivitas WHERE kurasi = 'MENUNGGU'")->fetchColumn()
            + (int)$pdo->query("SELECT COUNT(*) FROM konten_islami WHERE kurasi = 'MENUNGGU'")->fetchColumn()
            + (int)$pdo->query("SELECT COUNT(*) FROM sains_mini WHERE kurasi = 'MENUNGGU'")->fetchColumn()
            + (int)$pdo->query("SELECT COUNT(*) FROM ebook_cerita WHERE kurasi = 'MENUNGGU'")->fetchColumn()
            + (int)$pdo->query("SELECT COUNT(*) FROM bank_lagu WHERE kurasi = 'MENUNGGU'")->fetchColumn();
        $aktivitasKurasi = (int)$pdo->query("SELECT COUNT(*) FROM aktivitas WHERE kurasi = 'DIKURASI'")->fetchColumn();
        $qTm = $pdo->prepare('SELECT minggu, semester, tema, sub_tema, fokus, capaian, emoji FROM peta_tema WHERE minggu = ?');
        $qTm->execute([minggu_kurikulum_aktif($hari)]);
        $temaMinggu = $qTm->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (Throwable $e) {
        // tabel Fase 6 belum termigrasi — KPI tetap tampil
    }

    // Fase 9 — KPI Warisan & Replikasi (alumni menunggu, arsip, dewan aktif).
    // Dijaga try-catch demi instalasi pra-migrasi.
    $alumniMenunggu = 0;
    $alumniTerkonfirmasi = 0;
    $arsipJumlah = 0;
    $dewanAktif = 0;
    $mitraAktif = 0;
    try {
        $alumniMenunggu = (int)$pdo->query("SELECT COUNT(*) FROM alumni WHERE status = 'MENUNGGU'")->fetchColumn();
        $alumniTerkonfirmasi = (int)$pdo->query("SELECT COUNT(*) FROM alumni WHERE status = 'TERKONFIRMASI'")->fetchColumn();
        $arsipJumlah = (int)$pdo->query('SELECT COUNT(*) FROM arsip_kejadian')->fetchColumn();
        $dewanAktif = (int)$pdo->query('SELECT COUNT(*) FROM dewan_penasihat WHERE aktif = 1')->fetchColumn();
        $mitraAktif = (int)$pdo->query('SELECT COUNT(*) FROM mitra_api WHERE aktif = 1')->fetchColumn();
    } catch (Throwable $e) {
        // tabel Fase 9 belum termigrasi — KPI tetap tampil
    }

    // Fase 4 — Manajemen Guru (Roadmap #51): rekap aktivitas staf 30 hari terakhir.
    $batas30 = tambah_hari($hari, -30);
    $staf = $pdo->query('SELECT id, nama, peran, posisi, emoji, aktif FROM guru')->fetchAll(PDO::FETCH_ASSOC);
    usort($staf, static function (array $a, array $b): int {
        if ($a['peran'] !== $b['peran']) return $a['peran'] === 'kepala' ? -1 : 1;
        return strcmp($a['nama'], $b['nama']);
    });
    $qObsS = $pdo->prepare('SELECT COUNT(*) FROM observasi WHERE penulis = ? AND tanggal >= ?');
    $qAbsS = $pdo->prepare('SELECT COUNT(*) FROM absensi WHERE penulis = ? AND tanggal >= ?');
    $qRppS = $pdo->prepare('SELECT COUNT(*) FROM rppm WHERE penulis = ? AND minggu_mulai >= ?');
    $qPsnS = $pdo->prepare("SELECT COUNT(*) FROM pesan WHERE pengirim = 'guru' AND nama = ? AND dibuat_pada >= ?");
    foreach ($staf as &$st) {
        $qObsS->execute([$st['nama'], $batas30]);
        $st['observasi_30h'] = (int)$qObsS->fetchColumn();
        $qAbsS->execute([$st['nama'], $batas30]);
        $st['absensi_30h'] = (int)$qAbsS->fetchColumn();
        $qRppS->execute([$st['nama'], $batas30]);
        $st['rpph_30h'] = (int)$qRppS->fetchColumn();
        $qPsnS->execute([$st['nama'], $batas30]);
        $st['pesan_30h'] = (int)$qPsnS->fetchColumn();
        $st['aktif'] = (int)$st['aktif'];
    }
    unset($st);

    sukses([
        'kepala' => ['nama' => $g['nama'], 'emoji' => $g['emoji']],
        'hari_ini' => $hari,
        'kpi' => [
            'siswa' => $totalSiswa, 'guru' => $totalGuru, 'materi' => $totalMateri,
            'bintang' => $totalBintang, 'persen_hadir' => $persenHadir,
            'detail_hari_ini' => $hariIni,
            'karya_menunggu' => $karyaMenunggu, 'karya_disetujui' => $karyaDisetujui,
            'rapor_terbit' => $raporTerbit, 'rapor_draf' => $raporDraf,
            'pesan_keluarga' => $pesanKeluarga, 'pesan_belum' => $pesanBelum,
            'keluarga_kode' => $keluargaKode,
            'ppdb_total' => $ppdbTotal, 'ppdb_menunggu' => $ppdbMenunggu, 'ppdb_diterima' => $ppdbDiterima,
            'risiko_aktif' => $risikoAktif, 'risiko_kritis' => $risikoKritis, 'risiko_lewat' => $risikoLewat,
            'kurasi_menunggu' => $kurasiMenunggu, 'aktivitas_kurasi' => $aktivitasKurasi,
            'alumni_menunggu' => $alumniMenunggu, 'alumni_terkonfirmasi' => $alumniTerkonfirmasi,
            'arsip_jumlah' => $arsipJumlah, 'dewan_aktif' => $dewanAktif, 'mitra_aktif' => $mitraAktif,
        ],
        'tema_minggu' => $temaMinggu,
        'staf' => $staf,
        'karya_menunggu_daftar' => $karyaMenungguDaftar,
        'tren' => $tren,
        'dimensi' => $dim,
        'kelas' => $kelas,
        'bintang_kelas' => $bintangKelas,
        'pengumuman' => $berita,
        'bintang_teratas' => $siswa,
        'roadmap' => ringkas_roadmap(),
    ]);
}

case 'selesai_langkah': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $no = (int)($b['no'] ?? 0);
    if ($no < 1 || $no > 99) gagal('Nomor langkah tidak sah.');
    db()->prepare('UPDATE roadmap_99 SET status = ? WHERE id = ?')->execute(['SELESAI', $no]);
    sukses(['no' => $no]);
}

case 'ubah_sandi': {
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $lama = (string)($b['sandi_lama'] ?? '');
    $baru = (string)($b['sandi_baru'] ?? '');
    if (strlen($baru) < 8) gagal('Sandi baru minimal 8 karakter.');

    $q = db()->prepare('SELECT password_hash FROM guru WHERE id = ?');
    $q->execute([$g['id']]);
    $hash = $q->fetchColumn();
    if (!password_verify($lama, (string)$hash)) gagal('Sandi lama salah.');

    db()->prepare('UPDATE guru SET password_hash = ? WHERE id = ?')
        ->execute([password_hash($baru, PASSWORD_DEFAULT), $g['id']]);
    sukses([]);
}

// =====================================================
//   FASE 5 — PPDB: VERIFIKASI KEPALA SEKOLAH (#41)
// =====================================================
case 'data_ppdb': {
    $g = butuh_staf('kepala');
    $pdo = db();

    $baris = $pdo->query('SELECT * FROM ppdb ORDER BY dibuat_pada DESC')->fetchAll(PDO::FETCH_ASSOC);

    $stat = ['MENUNGGU' => 0, 'PROSES' => 0, 'DITERIMA' => 0, 'DITOLAK' => 0];
    $perKelompok = ['A' => 0, 'B' => 0];
    foreach ($baris as &$r) {
        $r['gelombang'] = (int)$r['gelombang'];
        $r['status_label'] = STATUS_PPDB[$r['status']] ?? $r['status'];
        $r['usia'] = usia_tahun($r['tanggal_lahir']);
        // Fase 8 — #80 dekripsi kontak utk tampilan (di basis data tetap terenkripsi)
        $r['telepon'] = ra_dek($r['telepon']);
        $r['alamat'] = ra_dek($r['alamat']);
        if (isset($stat[$r['status']])) $stat[$r['status']]++;
        if (isset($perKelompok[$r['kelompok']])) $perKelompok[$r['kelompok']]++;
    }
    unset($r);

    sukses([
        'kepala' => $g['nama'],
        'daftar' => $baris,
        'stat' => $stat + ['total' => count($baris)],
        'kelompok' => $perKelompok,
    ]);
}

case 'putuskan_ppdb': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $id = (string)($b['id'] ?? '');
    $status = strtoupper(trim((string)($b['status'] ?? '')));
    $catatan = trim((string)($b['catatan'] ?? ''));
    if (!isset(STATUS_PPDB[$status])) gagal('Status PPDB tidak sah.');
    if (mb_strlen($catatan) > 500) gagal('Catatan verifikasi maksimal 500 karakter.');

    $pdo = db();
    $q = $pdo->prepare('SELECT * FROM ppdb WHERE id = ?');
    $q->execute([$id]);
    $p = $q->fetch(PDO::FETCH_ASSOC);
    if (!$p) gagal('Pendaftar tidak ditemukan.', 404);

    // transisi sah: MENUNGGU -> PROSES -> DITERIMA/DITOLAK (batal: DITERIMA/DITOLAK -> PROSES)
    $urutan = ['MENUNGGU' => 0, 'PROSES' => 1, 'DITERIMA' => 2, 'DITOLAK' => 2];
    if ($urutan[$status] < $urutan[$p['status']]) gagal('Status tidak dapat mundur ke ' . $status . '.');

    $siswaId = $p['siswa_id'];

    // "Terima & jadikan murid": daftarkan langsung sebagai siswa aktif
    if ($status === 'DITERIMA' && ($siswaId === '' || $siswaId === null)) {
        $qCek = $pdo->prepare('SELECT id FROM siswa WHERE nama = ? AND wali = ? AND aktif = 1');
        $qCek->execute([$p['nama_anak'], $p['nama_wali']]);
        $sudah = $qCek->fetch(PDO::FETCH_COLUMN);
        if ($sudah) {
            $siswaId = (string)$sudah;
        } else {
            $kelas = $p['kelompok'] === 'A' ? 'Anggur' : 'Melon';
            // kode keluarga unik 6 karakter
            do {
                $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                $kode = '';
                for ($i = 0; $i < 6; $i++) $kode .= $huruf[random_int(0, strlen($huruf) - 1)];
                $qK = $pdo->prepare('SELECT COUNT(*) FROM siswa WHERE kode_keluarga = ?');
                $qK->execute([$kode]);
            } while ((int)$qK->fetchColumn() > 0);

            $siswaId = uid();
            $pdo->prepare('INSERT INTO siswa (id, nama, kelompok, kelas, wali, tahun_lahir, bintang, emoji, guru_id, kode_keluarga, aktif) VALUES (?,?,?,?,?,?,0,?,?,?,1)')
                ->execute([
                    $siswaId, $p['nama_anak'], $p['kelompok'], $kelas, $p['nama_wali'],
                    (int)(new DateTimeImmutable($p['tanggal_lahir']))->format('Y'),
                    '🧒', null, $kode,
                ]);
        }
    }

    $pdo->prepare('UPDATE ppdb SET status = ?, catatan_verifikasi = ?, verifikator = ?, siswa_id = ? WHERE id = ?')
        ->execute([$status, $catatan, $g['nama'], $siswaId ?? '', $id]);

    sukses(['id' => $id, 'status' => $status, 'siswa_id' => $siswaId ?? '']);
}

// =====================================================
//   FASE 5 — PAPAN RISIKO KEPALA SEKOLAH (#53)
// =====================================================
case 'data_risiko': {
    $g = butuh_staf('kepala');
    $hari = hari_ini();
    $pdo = db();

    $baris = $pdo->query('SELECT * FROM risiko ORDER BY skor DESC, tenggat ASC')->fetchAll(PDO::FETCH_ASSOC);

    // matriks 5x5: [kemungkinan][dampak] => jumlah
    $matriks = [];
    for ($k = 1; $k <= 5; $k++) {
        for ($d = 1; $d <= 5; $d++) $matriks[$k][$d] = 0;
    }
    $perStatus = ['AKTIF' => 0, 'DIMITIGASI' => 0, 'TERTUTUP' => 0];
    $perKategori = [];
    $lewat = 0;

    foreach ($baris as &$r) {
        $r['kemungkinan'] = (int)$r['kemungkinan'];
        $r['dampak'] = (int)$r['dampak'];
        $r['skor'] = (int)$r['skor'];
        $r['level'] = level_risiko($r['skor']);
        $r['lewat'] = $r['status'] === 'AKTIF' && $r['tenggat'] < $hari;
        if ($r['lewat']) $lewat++;
        if ($r['kemungkinan'] >= 1 && $r['kemungkinan'] <= 5 && $r['dampak'] >= 1 && $r['dampak'] <= 5) {
            $matriks[$r['kemungkinan']][$r['dampak']]++;
        }
        if (isset($perStatus[$r['status']])) $perStatus[$r['status']]++;
        $perKategori[$r['kategori']] = ($perKategori[$r['kategori']] ?? 0) + 1;
    }
    unset($r);

    arsort($perKategori);

    sukses([
        'kepala' => $g['nama'],
        'hari_ini' => $hari,
        'daftar' => $baris,
        'matriks' => $matriks,
        'per_status' => $perStatus + ['total' => count($baris)],
        'per_kategori' => $perKategori,
        'lewat' => $lewat,
    ]);
}

case 'simpan_risiko': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $pdo = db();

    $id = trim((string)($b['id'] ?? ''));
    $kategori = trim((string)($b['kategori'] ?? ''));
    $judul = trim((string)($b['judul'] ?? ''));
    $deskripsi = trim((string)($b['deskripsi'] ?? ''));
    $kemungkinan = (int)($b['kemungkinan'] ?? 0);
    $dampak = (int)($b['dampak'] ?? 0);
    $mitigasi = trim((string)($b['mitigasi'] ?? ''));
    $pemilik = trim((string)($b['pemilik'] ?? ''));
    $tenggat = trim((string)($b['tenggat'] ?? ''));
    $status = strtoupper(trim((string)($b['status'] ?? 'AKTIF')));

    if (!in_array($kategori, KATEGORI_RISIKO, true)) gagal('Kategori risiko tidak sah.');
    if (mb_strlen($judul) < 5 || mb_strlen($judul) > 150) gagal('Judul risiko 5–150 karakter.');
    if (mb_strlen($deskripsi) < 10) gagal('Deskripsi risiko minimal 10 karakter.');
    if ($kemungkinan < 1 || $kemungkinan > 5) gagal('Kemungkinan harus 1–5.');
    if ($dampak < 1 || $dampak > 5) gagal('Dampak harus 1–5.');
    if (mb_strlen($mitigasi) < 10) gagal('Rencana mitigasi minimal 10 karakter.');
    if (mb_strlen($pemilik) < 3) gagal('Pemilik risiko (penanggung jawab) minimal 3 karakter.');
    $t = DateTimeImmutable::createFromFormat('Y-m-d', $tenggat);
    if (!$t || $t->format('Y-m-d') !== $tenggat) gagal('Tanggal tenggat tidak sah.');
    if (!in_array($status, ['AKTIF', 'DIMITIGASI', 'TERTUTUP'], true)) gagal('Status risiko tidak sah.');

    $skor = $kemungkinan * $dampak;

    if ($id !== '') {
        $q = $pdo->prepare('SELECT id FROM risiko WHERE id = ?');
        $q->execute([$id]);
        if (!$q->fetch()) gagal('Risiko tidak ditemukan.', 404);
        $pdo->prepare('UPDATE risiko SET kategori=?, judul=?, deskripsi=?, kemungkinan=?, dampak=?, skor=?, mitigasi=?, pemilik=?, tenggat=?, status=? WHERE id=?')
            ->execute([$kategori, $judul, $deskripsi, $kemungkinan, $dampak, $skor, $mitigasi, $pemilik, $tenggat, $status, $id]);
        sukses(['id' => $id, 'skor' => $skor, 'level' => level_risiko($skor)]);
    }

    // kode risiko berikutnya: R-01, R-02, …
    $n = (int)$pdo->query('SELECT COUNT(*) FROM risiko')->fetchColumn() + 1;
    do {
        $kode = sprintf('R-%02d', $n);
        $qK = $pdo->prepare('SELECT COUNT(*) FROM risiko WHERE kode = ?');
        $qK->execute([$kode]);
        $ada = (int)$qK->fetchColumn() > 0;
        $n++;
    } while ($ada);

    $idBaru = uid();
    $pdo->prepare('INSERT INTO risiko (id, kode, kategori, judul, deskripsi, kemungkinan, dampak, skor, mitigasi, pemilik, tenggat, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)')
        ->execute([$idBaru, $kode, $kategori, $judul, $deskripsi, $kemungkinan, $dampak, $skor, $mitigasi, $pemilik, $tenggat, $status]);
    sukses(['id' => $idBaru, 'kode' => $kode, 'skor' => $skor, 'level' => level_risiko($skor)]);
}

case 'status_risiko': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $id = (string)($b['id'] ?? '');
    $status = strtoupper(trim((string)($b['status'] ?? '')));
    if (!in_array($status, ['AKTIF', 'DIMITIGASI', 'TERTUTUP'], true)) gagal('Status risiko tidak sah.');

    $pdo = db();
    $q = $pdo->prepare('SELECT id FROM risiko WHERE id = ?');
    $q->execute([$id]);
    if (!$q->fetch()) gagal('Risiko tidak ditemukan.', 404);

    $pdo->prepare('UPDATE risiko SET status = ? WHERE id = ?')->execute([$status, $id]);
    sukses(['id' => $id, 'status' => $status]);
}

case 'hapus_risiko': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $id = (string)($b['id'] ?? '');
    $pdo = db();
    $q = $pdo->prepare('SELECT id, kode FROM risiko WHERE id = ?');
    $q->execute([$id]);
    $r = $q->fetch(PDO::FETCH_ASSOC);
    if (!$r) gagal('Risiko tidak ditemukan.', 404);

    $pdo->prepare('DELETE FROM risiko WHERE id = ?')->execute([$id]);
    sukses(['id' => $id, 'kode' => $r['kode']]);
}

// =====================================================
//   FASE 5 — LAPORAN BULANAN OTOMATIS (#52)
// =====================================================
case 'laporan_bulanan': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $bulan = trim((string)($b['bulan'] ?? '')); // format YYYY-MM
    if (!preg_match('/^(20\d{2})-(0[1-9]|1[0-2])$/', $bulan)) gagal('Format bulan: YYYY-MM (contoh 2026-11).');

    $pdo = db();
    $y = (int)substr($bulan, 0, 4);
    $m = (int)substr($bulan, 5, 2);
    $mulai = sprintf('%04d-%02d-01', $y, $m);
    $selesai = sprintf('%04d-%02d-%02d', $y, $m, (int)date('t', mktime(0, 0, 0, $m, 1, $y)));
    $hari = hari_ini();

    // ---- kehadiran: per hari sekolah ----
    $q = $pdo->prepare('SELECT tanggal, status, COUNT(*) n FROM absensi WHERE tanggal BETWEEN ? AND ? GROUP BY tanggal, status ORDER BY tanggal');
    $q->execute([$mulai, $selesai]);
    $perHari = [];
    $rekap = ['HADIR' => 0, 'SAKIT' => 0, 'IZIN' => 0, 'ALPHA' => 0];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $tg = $r['tanggal'];
        if (!isset($perHari[$tg])) $perHari[$tg] = ['HADIR' => 0, 'SAKIT' => 0, 'IZIN' => 0, 'ALPHA' => 0];
        $perHari[$tg][$r['status']] = (int)$r['n'];
        if (isset($rekap[$r['status']])) $rekap[$r['status']] += (int)$r['n'];
    }
    $tren = [];
    $totalHariEfektif = 0;
    foreach ($perHari as $tg => $d) {
        $tot = array_sum($d);
        $tren[] = ['tanggal' => $tg, 'persen' => $tot > 0 ? round($d['HADIR'] * 100 / $tot, 1) : 0.0];
        $totalHariEfektif++;
    }
    $totalAbsen = array_sum($rekap);
    $persenHadir = $totalAbsen > 0 ? round($rekap['HADIR'] * 100 / $totalAbsen, 1) : 0.0;

    // ---- kehadiran per kelas ----
    $q = $pdo->prepare('SELECT s.kelas, a.status, COUNT(*) n FROM absensi a JOIN siswa s ON s.id = a.siswa_id
        WHERE a.tanggal BETWEEN ? AND ? GROUP BY s.kelas, a.status');
    $q->execute([$mulai, $selesai]);
    $perKelas = [];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $perKelas[$r['kelas']] = $perKelas[$r['kelas']] ?? ['HADIR' => 0, 'total' => 0];
        $perKelas[$r['kelas']][$r['status']] = ($perKelas[$r['kelas']][$r['status']] ?? 0) + (int)$r['n'];
        $perKelas[$r['kelas']]['total'] += (int)$r['n'];
    }
    $kelasRingkas = [];
    foreach ($perKelas as $nama => $d) {
        $kelasRingkas[] = [
            'kelas' => $nama,
            'persen' => $d['total'] > 0 ? round(($d['HADIR'] ?? 0) * 100 / $d['total'], 1) : 0.0,
            'hadir' => $d['HADIR'] ?? 0, 'total' => $d['total'],
        ];
    }
    usort($kelasRingkas, static fn(array $a, array $b): int => $b['persen'] <=> $a['persen']);

    // ---- observasi per dimensi + per guru ----
    $q = $pdo->prepare('SELECT dimensi, COUNT(*) n FROM observasi WHERE tanggal BETWEEN ? AND ? GROUP BY dimensi ORDER BY n DESC');
    $q->execute([$mulai, $selesai]);
    $dimensi = $q->fetchAll(PDO::FETCH_ASSOC);
    $q = $pdo->prepare('SELECT penulis, COUNT(*) n FROM observasi WHERE tanggal BETWEEN ? AND ? GROUP BY penulis ORDER BY n DESC');
    $q->execute([$mulai, $selesai]);
    $obsGuru = $q->fetchAll(PDO::FETCH_ASSOC);
    $totalObs = array_sum(array_map(static fn($r) => (int)$r['n'], $dimensi));

    // ---- capaian STPPA pada bulan itu ----
    $q = $pdo->prepare("SELECT capaian, COUNT(*) n FROM observasi WHERE tanggal BETWEEN ? AND ? AND capaian IN ('BB','MB','BSH','BSB') GROUP BY capaian");
    $q->execute([$mulai, $selesai]);
    $capaian = ['BB' => 0, 'MB' => 0, 'BSH' => 0, 'BSB' => 0];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) $capaian[$r['capaian']] = (int)$r['n'];

    // ---- karya & prestasi & bintang ----
    $q = $pdo->prepare('SELECT status, COUNT(*) n FROM karya WHERE tanggal BETWEEN ? AND ? GROUP BY status');
    $q->execute([$mulai, $selesai]);
    $karya = ['MENUNGGU' => 0, 'DISETUJUI' => 0, 'DITOLAK' => 0];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) $karya[$r['status']] = (int)$r['n'];
    $q = $pdo->prepare('SELECT COALESCE(SUM(bintang),0) FROM observasi WHERE tanggal BETWEEN ? AND ?');
    $q->execute([$mulai, $selesai]);
    $bintangBulan = (int)$q->fetchColumn();
    $q = $pdo->prepare('SELECT COUNT(*) FROM prestasi WHERE tanggal BETWEEN ? AND ?');
    $q->execute([$mulai, $selesai]);
    $prestasiBulan = (int)$q->fetchColumn();

    // ---- RPPH & pesan keluarga ----
    $q = $pdo->prepare('SELECT COUNT(*) FROM rppm WHERE minggu_mulai BETWEEN ? AND ?');
    $q->execute([$mulai, $selesai]);
    $rppmBulan = (int)$q->fetchColumn();
    // filter bulan pada kolom datetime — sintaks berbeda per driver
    global $DB_DRIVER;
    $kolBulan = $DB_DRIVER === 'sqlite'
        ? "substr(cast(dibuat_pada as text), 1, 7) = ?"
        : "DATE_FORMAT(dibuat_pada, '%Y-%m') = ?";
    $q = $pdo->prepare("SELECT COUNT(*) FROM pesan WHERE {$kolBulan}");
    $q->execute([$bulan]);
    $pesanBulan = (int)$q->fetchColumn();

    // ---- PPDB & pengumuman ----
    $ppdbBulan = 0;
    $ppdbTerima = 0;
    try {
        $q = $pdo->prepare("SELECT status, COUNT(*) n FROM ppdb WHERE {$kolBulan} GROUP BY status");
        $q->execute([$bulan]);
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $ppdbBulan += (int)$r['n'];
            if ($r['status'] === 'DITERIMA') $ppdbTerima = (int)$r['n'];
        }
    } catch (Throwable $e) {
        // tabel ppdb belum termigrasi
    }
    $q = $pdo->prepare('SELECT COUNT(*) FROM pengumuman WHERE tanggal BETWEEN ? AND ?');
    $q->execute([$mulai, $selesai]);
    $pengumumanBulan = (int)$q->fetchColumn();

    // ---- profil lembaga ----
    $siswaAktif = (int)$pdo->query('SELECT COUNT(*) FROM siswa WHERE aktif=1')->fetchColumn();
    $guruAktif = (int)$pdo->query('SELECT COUNT(*) FROM guru WHERE aktif=1')->fetchColumn();

    // ---- risiko aktif saat laporan ----
    $risikoAktif = 0;
    $risikoKritis = 0;
    try {
        $risikoAktif = (int)$pdo->query("SELECT COUNT(*) FROM risiko WHERE status <> 'TERTUTUP'")->fetchColumn();
        $risikoKritis = (int)$pdo->query("SELECT COUNT(*) FROM risiko WHERE status <> 'TERTUTUP' AND skor >= 15")->fetchColumn();
    } catch (Throwable $e) {
        // tabel risiko belum termigrasi
    }

    // ---- Fase 6: kurikulum & konten (Roadmap #56-#66) ----
    // aktivitas terkurasi, konten menunggu kurasi, capaian bermain anak bulan itu
    $kurikulum = ['aktivitas_kurasi' => 0, 'kurasi_menunggu' => 0, 'capaian_bermain' => 0, 'minggu_aktif' => minggu_kurikulum_aktif($hari)];
    try {
        $kurikulum['aktivitas_kurasi'] = (int)$pdo->query("SELECT COUNT(*) FROM aktivitas WHERE kurasi = 'DIKURASI'")->fetchColumn();
        $kurikulum['kurasi_menunggu']
            = (int)$pdo->query("SELECT COUNT(*) FROM aktivitas WHERE kurasi = 'MENUNGGU'")->fetchColumn()
            + (int)$pdo->query("SELECT COUNT(*) FROM konten_islami WHERE kurasi = 'MENUNGGU'")->fetchColumn()
            + (int)$pdo->query("SELECT COUNT(*) FROM sains_mini WHERE kurasi = 'MENUNGGU'")->fetchColumn()
            + (int)$pdo->query("SELECT COUNT(*) FROM ebook_cerita WHERE kurasi = 'MENUNGGU'")->fetchColumn()
            + (int)$pdo->query("SELECT COUNT(*) FROM bank_lagu WHERE kurasi = 'MENUNGGU'")->fetchColumn();
        $q = $pdo->prepare('SELECT COUNT(*) FROM capaian_bermain WHERE tanggal BETWEEN ? AND ?');
        $q->execute([$mulai, $selesai]);
        $kurikulum['capaian_bermain'] = (int)$q->fetchColumn();
    } catch (Throwable $e) {
        // tabel Fase 6 belum termigrasi — bagian tetap bernilai netral
    }

    // ---- narasi otomatis ----
    $ketHadir = $persenHadir >= 90 ? 'sangat baik' : ($persenHadir >= 80 ? 'baik dan stabil' : ($persenHadir >= 70 ? 'cukup, perlu ditingkatkan' : 'perlu perhatian khusus'));
    $labelBulan = NAMA_BULAN[$m] . ' ' . $y;
    $narasi = "Pada {$labelBulan}, kehadiran murid berada pada tingkat {$ketHadir} ({$persenHadir}%). "
        . "Guru mencatat {$totalObs} observasi perkembangan; "
        . ($totalObs > 0 ? 'mayoritas capaian berada pada tingkat ' . ($capaian['BSH'] + $capaian['BSB'] >= ($capaian['BB'] + $capaian['MB']) ? 'BSH/BSB (sesuai & melebihi harapan)' : 'MB/BB (perlu penguatan)') . '. ' : 'belum ada data capaian bulan ini. ')
        . ($pesanBulan > 0 ? "Komitmen kemitraan keluarga tampak dari {$pesanBulan} pesan dua arah. " : '')
        . ($ppdbBulan > 0 ? "PPDB online menerima {$ppdbBulan} pendaftaran" . ($ppdbTerima > 0 ? " ({$ppdbTerima} diterima)" : '') . '. ' : '')
        . "Kurikulum berjalan pada minggu ke-{$kurikulum['minggu_aktif']} peta tematik dengan {$kurikulum['aktivitas_kurasi']} aktivitas terkurasi"
        . ($kurikulum['capaian_bermain'] > 0 ? " dan {$kurikulum['capaian_bermain']} capaian bermain anak tercatat" : '')
        . ($kurikulum['kurasi_menunggu'] > 0 ? "; {$kurikulum['kurasi_menunggu']} konten menunggu kurasi pakar PAUD." : '. ')
        . ($risikoKritis > 0 ? "Papan risiko mencatat {$risikoKritis} risiko kritis yang menuntut tindak lanjut segera." : 'Tidak ada risiko kritis terbuka pada papan risiko.');

    sukses([
        'bulan' => $bulan,
        'label' => $labelBulan,
        'rentang' => ['mulai' => $mulai, 'selesai' => $selesai, 'hari_efektif' => $totalHariEfektif],
        'kehadiran' => $rekap + ['total' => $totalAbsen, 'persen' => $persenHadir],
        'tren' => $tren,
        'kelas' => $kelasRingkas,
        'dimensi' => $dimensi,
        'observasi_guru' => $obsGuru,
        'capaian' => $capaian,
        'karya' => $karya,
        'bintang_bulan' => $bintangBulan,
        'prestasi_bulan' => $prestasiBulan,
        'rppm_bulan' => $rppmBulan,
        'pesan_bulan' => $pesanBulan,
        'ppdb_bulan' => $ppdbBulan,
        'ppdb_terima' => $ppdbTerima,
        'pengumuman_bulan' => $pengumumanBulan,
        'siswa_aktif' => $siswaAktif,
        'guru_aktif' => $guruAktif,
        'risiko_aktif' => $risikoAktif,
        'risiko_kritis' => $risikoKritis,
        'kurikulum' => $kurikulum,
        'narasi' => $narasi,
        'penyusun' => $g['nama'],
        'tanggal' => $hari,
    ]);
}

// =====================================================
//   FASE 6 — KURIKULUM & KONTEN (Roadmap #56–#66)
// =====================================================

case 'data_kurikulum': {
    // Peta kurikulum tematik + bank aktivitas untuk Zona Guru & Zona Kepala.
    $g = butuh_staf('guru', 'kepala');
    $pdo = db();

    $peta = $pdo->query('SELECT minggu, semester, tema, sub_tema, fokus, capaian, emoji FROM peta_tema ORDER BY minggu')->fetchAll(PDO::FETCH_ASSOC);

    $aktivitas = $pdo->query("SELECT id, judul, kategori, kelompok, tingkat, dimensi, alat, langkah, capaian, emoji, di_rumah, kurasi, kurasi_oleh, kurasi_catatan, kurasi_tanggal
        FROM aktivitas ORDER BY CASE kurasi WHEN 'MENUNGGU' THEN 0 ELSE 1 END, kategori, judul")->fetchAll(PDO::FETCH_ASSOC);

    // sebaran per kategori + status kurasi
    $perKategori = [];
    foreach ($aktivitas as $a) {
        $perKategori[$a['kategori']] = ($perKategori[$a['kategori']] ?? 0) + 1;
    }

    // antrean kurasi lintas tabel (Roadmap #64)
    $menunggu = [];
    $mapMenunggu = [
        'aktivitas'    => ['tabel' => 'aktivitas',    'label' => 'Aktivitas',        'sql' => "SELECT id, judul, emoji, tingkat, kurasi_oleh AS dibuat FROM aktivitas WHERE kurasi = 'MENUNGGU'"],
        'islami'       => ['tabel' => 'konten_islami','label' => 'Iman & Adab',      'sql' => "SELECT id, judul, emoji, tingkat, '' AS dibuat FROM konten_islami WHERE kurasi = 'MENUNGGU'"],
        'sains'        => ['tabel' => 'sains_mini',   'label' => 'Sains Mini',       'sql' => "SELECT id, judul, emoji, tingkat, '' AS dibuat FROM sains_mini WHERE kurasi = 'MENUNGGU'"],
        'ebook'        => ['tabel' => 'ebook_cerita', 'label' => 'E-book Cerita',    'sql' => "SELECT id, judul, emoji, tingkat, '' AS dibuat FROM ebook_cerita WHERE kurasi = 'MENUNGGU'"],
        'lagu'         => ['tabel' => 'bank_lagu',    'label' => 'Lagu & Gerak',     'sql' => "SELECT id, judul, emoji, 0 AS tingkat, '' AS dibuat FROM bank_lagu WHERE kurasi = 'MENUNGGU'"],
    ];
    foreach ($mapMenunggu as $jenis => $m) {
        try {
            $rows = $pdo->query($m['sql'])->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            $rows = []; // tabel belum termigrasi
        }
        foreach ($rows as $r) {
            $r['jenis'] = $jenis;
            $r['label'] = $m['label'];
            $menunggu[] = $r;
        }
    }

    $mingguAktif = minggu_kurikulum_aktif(hari_ini());
    sukses([
        'minggu_aktif' => $mingguAktif,
        'semester_aktif' => semester_berjalan(),
        'peta' => $peta,
        'aktivitas' => array_map(static fn(array $a): array => $a + ['di_rumah' => (int)$a['di_rumah'], 'tingkat' => (int)$a['tingkat']], $aktivitas),
        'per_kategori' => $perKategori,
        'kategori' => KATEGORI_AKTIVITAS,
        'dimensi' => DIMENSI_STPPA,
        'menunggu' => $menunggu,
        'stat' => ['aktivitas' => count($aktivitas), 'di_rumah' => count(array_filter($aktivitas, static fn($a) => (int)$a['di_rumah'] === 1)), 'menunggu' => count($menunggu)],
    ]);
}

case 'simpan_aktivitas': {
    // Guru (atau kepala) menambah aktivitas baru ke bank (Roadmap #57).
    // Alur dua mata: tambahan guru masuk antrean kurasi; tambahan kepala
    // langsung DIKURASI karena kepala adalah gerbang mutu terakhir.
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $pdo = db();

    $judul = mb_substr(trim((string)($b['judul'] ?? '')), 0, 150);
    $kategori = trim((string)($b['kategori'] ?? ''));
    $kelompok = strtoupper(trim((string)($b['kelompok'] ?? 'semua')));
    $tingkat = max(1, min(3, (int)($b['tingkat'] ?? 2)));
    $dimensi = trim((string)($b['dimensi'] ?? ''));
    $alat = mb_substr(trim((string)($b['alat'] ?? '')), 0, 300);
    $langkah = mb_substr(trim((string)($b['langkah'] ?? '')), 0, 1200);
    $capaian = mb_substr(trim((string)($b['capaian'] ?? '')), 0, 300);
    $emoji = mb_substr(trim((string)($b['emoji'] ?? '🧩')), 0, 16);
    $diRumah = !empty($b['di_rumah']) ? 1 : 0;

    if ($judul === '' || $langkah === '') gagal('Judul dan langkah kegiatan wajib diisi.');
    if (!in_array($kategori, KATEGORI_AKTIVITAS, true)) gagal('Kategori aktivitas tidak dikenal.');
    if (!in_array($kelompok, ['A', 'B', 'SEMUA'], true)) gagal('Kelompok hanya boleh A, B, atau SEMUA.');
    if (!in_array($dimensi, DIMENSI_STPPA, true)) gagal('Dimensi STPPA tidak dikenal.');

    $kurasi = $g['peran'] === 'kepala' ? 'DIKURASI' : 'MENUNGGU';
    $pdo->prepare('INSERT INTO aktivitas (id, judul, kategori, kelompok, tingkat, dimensi, alat, langkah, capaian, emoji, di_rumah, kurasi, kurasi_oleh, kurasi_catatan, kurasi_tanggal) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
        ->execute([
            uid(), $judul, $kategori, $kelompok, $tingkat, $dimensi, $alat, $langkah, $capaian, $emoji, $diRumah,
            $kurasi,
            $kurasi === 'DIKURASI' ? $g['nama'] : '',
            $kurasi === 'DIKURASI' ? 'Disusun langsung oleh kepala sekolah.' : '',
            $kurasi === 'DIKURASI' ? hari_ini() : '',
        ]);
    sukses(['kurasi' => $kurasi]);
}

case 'kurasi_konten': {
    // Keputusan kurasi pakar PAUD oleh kepala sekolah (Roadmap #64):
    // DIKURASI (terbit untuk anak) atau DITOLAK (kembali perlu perbaikan).
    $g = butuh_staf('kepala');
    $b = body_json();
    $pdo = db();

    $jenis = (string)($b['jenis'] ?? '');
    $id = (string)($b['id'] ?? '');
    $keputusan = strtoupper(trim((string)($b['keputusan'] ?? '')));
    $catatan = mb_substr(trim((string)($b['catatan'] ?? '')), 0, 300);

    $tabelSah = [
        'aktivitas' => 'aktivitas',
        'islami'    => 'konten_islami',
        'sains'     => 'sains_mini',
        'ebook'     => 'ebook_cerita',
        'lagu'      => 'bank_lagu',
    ];
    if (!isset($tabelSah[$jenis])) gagal('Jenis konten tidak dikenal.');
    if (!in_array($keputusan, ['DIKURASI', 'DITOLAK'], true)) gagal('Keputusan hanya DIKURASI atau DITOLAK.');

    $tabel = $tabelSah[$jenis];
    $q = $pdo->prepare("SELECT id, judul FROM {$tabel} WHERE id = ?");
    $q->execute([$id]);
    $row = $q->fetch(PDO::FETCH_ASSOC);
    if (!$row) gagal('Konten tidak ditemukan.');

    $pdo->prepare("UPDATE {$tabel} SET kurasi = ?, kurasi_oleh = ?, kurasi_catatan = ?, kurasi_tanggal = ? WHERE id = ?")
        ->execute([$keputusan, $g['nama'], $catatan !== '' ? $catatan : ($keputusan === 'DIKURASI' ? 'Aman dan sesuai perkembangan usia.' : 'Mohon disunting lalu ajukan ulang.'), hari_ini(), $id]);
    sukses(['judul' => $row['judul'], 'keputusan' => $keputusan]);
}

case 'data_konten_anak': {
    // Seluruh konten belajar terkurasi untuk Zona Anak (Roadmap #58–#63):
    // kisah & adab, e-book, sains mini, bank lagu, dan status kebun pribadi.
    // Konten MENUNGGU/DITOLAK tidak pernah tampil di sisi anak.
    $a = butuh_anak();
    $pdo = db();

    $kisah = $pdo->query("SELECT id, judul, emoji, isi, hikmah, tingkat FROM konten_islami WHERE jenis = 'KISAH' AND kurasi = 'DIKURASI' ORDER BY tingkat, judul")->fetchAll(PDO::FETCH_ASSOC);
    $adab = $pdo->query("SELECT id, judul, emoji, isi, hikmah, tingkat FROM konten_islami WHERE jenis = 'ADAB' AND kurasi = 'DIKURASI' ORDER BY tingkat, judul")->fetchAll(PDO::FETCH_ASSOC);

    $ebook = $pdo->query("SELECT id, judul, tema, emoji, halaman, makna, tingkat FROM ebook_cerita WHERE kurasi = 'DIKURASI' ORDER BY tingkat, judul")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($ebook as &$b) {
        $b['halaman'] = json_decode((string)$b['halaman'], true) ?: [];
        $b['tingkat'] = (int)$b['tingkat'];
    }
    unset($b);

    $sains = $pdo->query("SELECT id, judul, emoji, alat, langkah, keajaiban, aman, dimensi, tingkat FROM sains_mini WHERE kurasi = 'DIKURASI' ORDER BY tingkat, judul")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($sains as &$s) $s['tingkat'] = (int)$s['tingkat'];
    unset($s);

    $lagu = $pdo->query("SELECT id, judul, tema, emoji, bait, gerakan FROM bank_lagu WHERE kurasi = 'DIKURASI' ORDER BY judul")->fetchAll(PDO::FETCH_ASSOC);

    // aktivitas "di rumah" yang juga bisa dilakukan anak dengan keluarga
    // (kelompok difilter sesuai kelompok usia anak — diferensiasi #66)
    $q = $pdo->prepare("SELECT id, judul, kategori, kelompok, tingkat, dimensi, alat, langkah, capaian, emoji FROM aktivitas WHERE kurasi = 'DIKURASI' AND di_rumah = 1 AND (LOWER(kelompok) = 'semua' OR UPPER(kelompok) = UPPER(?)) ORDER BY kategori, judul");
    $q->execute([strtoupper((string)$a['kelompok'])]);
    $aktivitas = $q->fetchAll(PDO::FETCH_ASSOC);

    // kebun pribadi anak (Roadmap #62)
    $q = $pdo->prepare('SELECT tanaman, emoji, tahap, siram, siram_hariini, panen, syukur, tanam_tanggal FROM kebun WHERE siswa_id = ?');
    $q->execute([$a['id']]);
    $kebun = $q->fetch(PDO::FETCH_ASSOC) ?: null;
    if ($kebun) {
        $kebun['tahap'] = (int)$kebun['tahap'];
        $kebun['siram'] = (int)$kebun['siram'];
        $kebun['panen'] = (int)$kebun['panen'];
        $kebun['syukur'] = (int)$kebun['syukur'];
    }

    // capaian bermain hari ini (untuk penghitung ramah anak)
    $q = $pdo->prepare('SELECT COUNT(*) FROM capaian_bermain WHERE siswa_id = ? AND tanggal = ?');
    $q->execute([$a['id'], hari_ini()]);
    $capaianHariIni = (int)$q->fetchColumn();

    // jejak capaian terbaru
    $jejak = jejak_capaian($pdo, $a['id'], 10);

    sukses([
        'kisah' => array_map(static fn(array $r): array => $r + ['tingkat' => (int)$r['tingkat']], $kisah),
        'adab' => array_map(static fn(array $r): array => $r + ['tingkat' => (int)$r['tingkat']], $adab),
        'ebook' => $ebook,
        'sains' => $sains,
        'lagu' => $lagu,
        'aktivitas' => array_map(static fn(array $r): array => $r + ['tingkat' => (int)$r['tingkat']], $aktivitas),
        'kebun' => $kebun,
        'tanaman' => TANAMAN_KEBUN,
        'tahap_kebun' => TAHAP_KEBUN,
        'capaian_hari_ini' => $capaianHariIni,
        'jejak' => $jejak,
    ]);
}

case 'selesai_konten': {
    // Capaian otomatis dari bermain (Roadmap #65): anak menyelesaikan
    // e-book/kisah/sains/lagu/aktivitas → jejak tercatat + bintang,
    // sekali per konten per hari (idempoten lewat catat_capaian()).
    $a = butuh_anak();
    $b = body_json();
    $pdo = db();

    $jenis = strtoupper(trim((string)($b['jenis'] ?? '')));
    $ref = (string)($b['ref'] ?? '');
    $judul = mb_substr(trim((string)($b['judul'] ?? '')), 0, 150);
    $dimensi = trim((string)($b['dimensi'] ?? ''));

    $sumberSah = ['EBOOK', 'KISAH', 'ADAB', 'SAINS', 'LAGU', 'AKTIVITAS', 'KEBUN'];
    if (!in_array($jenis, $sumberSah, true)) gagal('Jenis capaian tidak dikenal.');
    if ($judul === '') gagal('Judul capaian wajib ada.');
    if ($ref !== '') {
        $ref = mb_substr($ref, 0, 32);
        // bintang hanya untuk konten yang memang terkurasi
        $tabelRef = ['EBOOK' => 'ebook_cerita', 'KISAH' => 'konten_islami', 'ADAB' => 'konten_islami', 'SAINS' => 'sains_mini', 'LAGU' => 'bank_lagu', 'AKTIVITAS' => 'aktivitas'];
        $t = $tabelRef[$jenis] ?? '';
        if ($t !== '') {
            $q = $pdo->prepare("SELECT kurasi FROM {$t} WHERE id = ?");
            $q->execute([$ref]);
            $k = $q->fetchColumn();
            if ($k === false) gagal('Konten tidak ditemukan.');
            if ($k !== 'DIKURASI') gagal('Konten ini belum dikurasi. Tunggu sebentar, ya!');
        }
    }
    if ($dimensi !== '' && !in_array($dimensi, DIMENSI_STPPA, true)) $dimensi = '';

    // jenis ADAB tanpa ref → dihitung sebagai capaian bebas
    sukses(catat_capaian($pdo, $a['id'], $jenis, $ref, $judul, $dimensi, 1));
}

case 'aksi_kebun': {
    // Proyek Alam & Kebun (Roadmap #62): tanam → siram harian → panen →
    // doa syukur → mulai siklus baru. Tahap naik setiap 2 hari menyiram.
    $a = butuh_anak();
    $b = body_json();
    $pdo = db();

    $aksi = trim((string)($b['aksi'] ?? ''));
    $tanaman = mb_substr(trim((string)($b['tanaman'] ?? '')), 0, 30);

    $q = $pdo->prepare('SELECT tanaman, emoji, tahap, siram, siram_hariini, panen, syukur, tanam_tanggal FROM kebun WHERE siswa_id = ?');
    $q->execute([$a['id']]);
    $kebun = $q->fetch(PDO::FETCH_ASSOC);

    $emojiTanaman = static function (string $nama): string {
        return match ($nama) {
            'Bayam' => '🌿', 'Kangkung' => '🍃', 'Timun' => '🥒', 'Tomat Ceri' => '🍅',
            'Cabai Kecil' => '🌶️', 'Bunga Matahari' => '🌻', default => '🌱',
        };
    };

    if ($aksi === 'tanam') {
        if (!in_array($tanaman, TANAMAN_KEBUN, true)) gagal('Pilih tanaman dari daftar, ya!');
        if ($kebun && (int)$kebun['tahap'] < 4) gagal('Kebun Ananda sedang tumbuh. Rawat dulu sampai panen, ya!');
        // siram_hariini dikosongkan agar hari penanaman anak tetap bisa menyiram
        if ($kebun) {
            $pdo->prepare('UPDATE kebun SET tanaman = ?, emoji = ?, tahap = 0, siram = 0, siram_hariini = \'\', panen = 0, syukur = 0, tanam_tanggal = ? WHERE siswa_id = ?')
                ->execute([$tanaman, $emojiTanaman($tanaman), hari_ini(), $a['id']]);
        } else {
            $pdo->prepare('INSERT INTO kebun (siswa_id, tanaman, emoji, tahap, siram, siram_hariini, panen, syukur, tanam_tanggal) VALUES (?,?,?,?,?,?,?,?,?)')
                ->execute([$a['id'], $tanaman, $emojiTanaman($tanaman), 0, 0, '', 0, 0, hari_ini()]);
        }
        sukses(['pesan' => 'Bibit ' . $tanaman . ' ditanam! Siram setiap hari, ya!', 'tahap' => 0, 'baru' => true]);
    }

    if (!$kebun) gagal('Ananda belum menanam. Tanam bibit pertama di Kebun Ceria!');

    $tahap = (int)$kebun['tahap'];

    if ($aksi === 'siram') {
        if ($tahap >= 4) gagal('Kebun sudah dipanen. Tanam bibit baru, ya!');
        if ($kebun['siram_hariini'] === hari_ini()) gagal('Kebun sudah disiram hari ini. Besok lagi, ya — tanaman juga bisa kebasahan!');
        $siram = (int)$kebun['siram'] + 1;
        $tahapBaru = min(3, intdiv($siram, 2)); // tiap 2 siram, tahap naik
        $pdo->prepare('UPDATE kebun SET siram = ?, tahap = ?, siram_hariini = ? WHERE siswa_id = ?')
            ->execute([$siram, $tahapBaru, hari_ini(), $a['id']]);
        $hasil = catat_capaian($pdo, $a['id'], 'KEBUN', 'siram-' . hari_ini(), 'Menyiram ' . $kebun['tanaman'], 'Fisik Motorik', 1);
        $naik = $tahapBaru > $tahap;
        if ($naik) {
            $hasil = tambah_bintang_siswa($pdo, $a['id'], 2);
        }
        sukses([
            'pesan' => $naik ? 'Masya Allah! Tanaman Ananda naik tahap: ' . TAHAP_KEBUN[$tahapBaru]['label'] : 'Terima kasih sudah menyiram!',
            'tahap' => $tahapBaru, 'tahap_naik' => $naik,
            'bintang' => $hasil['bintang'] ?? null, 'level_naik' => $hasil['level_naik'] ?? false,
        ]);
    }

    if ($aksi === 'panen') {
        if ($tahap !== 3) gagal('Belum waktunya panen. Tanaman masih bertumbuh!');
        $pdo->prepare('UPDATE kebun SET tahap = 4, panen = 1 WHERE siswa_id = ?')->execute([$a['id']]);
        $hasil = catat_capaian($pdo, $a['id'], 'KEBUN', 'panen-' . hari_ini(), 'Panen ' . $kebun['tanaman'], 'Kognitif', 3);
        sukses([
            'pesan' => 'Alhamdulillah, panen ' . $kebun['tanaman'] . ' sukses! Jangan lupa doa syukur.',
            'tahap' => 4, 'bintang' => $hasil['bintang'] ?? null, 'level_naik' => $hasil['level_naik'] ?? false,
        ]);
    }

    if ($aksi === 'syukur') {
        if ((int)$kebun['panen'] !== 1) gagal('Panen dulu sebelum berdoa syukur, ya!');
        if ((int)$kebun['syukur'] === 1) gagal('Ananda sudah berdoa syukur untuk kebun ini.');
        $pdo->prepare('UPDATE kebun SET syukur = 1 WHERE siswa_id = ?')->execute([$a['id']]);
        $hasil = catat_capaian($pdo, $a['id'], 'KEBUN', 'syukur-' . hari_ini(), 'Doa syukur hasil kebun', 'Nilai Agama & Moral', 2);
        sukses([
            'pesan' => 'Syukur membuat hasil kebun bermanfaat. Masya Allah, Ananda hebat!',
            'bintang' => $hasil['bintang'] ?? null, 'level_naik' => $hasil['level_naik'] ?? false,
        ]);
    }

    gagal('Aksi kebun tidak dikenal.');
}

case 'aktivitas_rumah': {
    // Aktivitas "di rumah" untuk Zona Keluarga (Roadmap #57 + #66):
    // terkurasi, cocok untuk kelompok usia anak, berlabel tingkat
    // diferensiasi, plus jejak capaian bermain Ananda (Roadmap #65).
    $a = butuh_keluarga();
    $pdo = db();

    $kelompok = strtoupper((string)$a['kelompok']);
    $q = $pdo->prepare("SELECT id, judul, kategori, kelompok, tingkat, dimensi, alat, langkah, capaian, emoji
        FROM aktivitas WHERE kurasi = 'DIKURASI' AND di_rumah = 1 AND (LOWER(kelompok) = 'semua' OR UPPER(kelompok) = ?)
        ORDER BY kategori, tingkat, judul");
    $q->execute([$kelompok]);
    $daftar = $q->fetchAll(PDO::FETCH_ASSOC);

    sukses([
        'aktivitas' => array_map(static fn(array $r): array => $r + ['tingkat' => (int)$r['tingkat'], 'cocok' => $r['kelompok'] === 'SEMUA' ? 'semua kelompok' : 'kelompok ' . $r['kelompok']], $daftar),
        'jejak' => jejak_capaian($pdo, $a['id'], 12),
        'sumber_label' => ['EBOOK' => '📖 E-book', 'KISAH' => '🕋 Kisah Nabi', 'ADAB' => '🤲 Adab', 'SAINS' => '🔬 Sains', 'LAGU' => '🎵 Lagu', 'AKTIVITAS' => '🧩 Aktivitas', 'KEBUN' => '🌱 Kebun', 'GAME' => '🎮 Bermain', 'DOA' => '🤲 Doa'],
    ]);
}

// =====================================================
//   FASE 7 — AI PENDAMPING (ROADMAP #67–#77)
//   Semua keluaran mesin AI lokal; manusia tetap pengambil
//   keputusan (Piagam AI Etis, Roadmap #76).
// =====================================================

case 'ai_draf_jurnal': {
    // Roadmap #67 — Asisten Jurnal Guru: poin kasar guru disusun
    // menjadi draf narasi observasi. Tersimpan sebagai DRAF pribadi;
    // guru WAJIB menyunting lalu menyimpan lewat simpan_observasi.
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $pdo = db();

    $siswaId = trim((string)($b['siswa_id'] ?? ''));
    $dimensi = trim((string)($b['dimensi'] ?? ''));
    $poin = trim((string)($b['poin'] ?? ''));
    if ($siswaId === '' || $poin === '') gagal('Pilih Ananda dan tuliskan poin-poin singkatnya.');
    if (!in_array($dimensi, DIMENSI_STPPA, true)) gagal('Dimensi perkembangan tidak sah.');

    $q = $pdo->prepare('SELECT nama, kelas FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$siswaId]);
    $s = $q->fetch(PDO::FETCH_ASSOC);
    if (!$s) gagal('Ananda tidak ditemukan.');

    $draf = ai_draf_observasi($s['nama'], $dimensi, $poin, $s['kelas']);
    if ($draf === '') gagal('Poin belum cukup untuk disusun menjadi draf.');

    $pdo->prepare("INSERT INTO ai_keluaran (id, jenis, siswa_id, konteks, isi, status, pembuat, tanggal) VALUES (?,?,?,?,?,?,?,?)")
        ->execute([uid(), 'JURNAL', $siswaId, $s['kelas'], $draf, 'DRAF', $g['nama'], hari_ini()]);

    sukses(['draf' => $draf, 'pesan' => 'Draf AI siap — baca, sunting seperlunya, lalu simpan sebagai observasi resmi Anda.']);
}

case 'ai_ringkasan': {
    // Roadmap #68 — Ringkasan mingguan kelas dalam tiga kalimat.
    // Hasil disimpan DRAF; guru bisa mengajukan review (Roadmap #74).
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $pdo = db();

    $kelas = strtoupper(trim((string)($b['kelas'] ?? ''))) === 'MELON' ? 'Melon' : 'Anggur';
    $hasil = ai_ringkasan_mingguan($pdo, $kelas);

    $id = uid();
    $pdo->prepare("INSERT INTO ai_keluaran (id, jenis, siswa_id, konteks, isi, status, pembuat, tanggal) VALUES (?,?,?,?,?,?,?,?)")
        ->execute([$id, 'RINGKASAN', '', $kelas, $hasil['teks'], 'DRAF', $g['nama'], hari_ini()]);

    sukses(['id' => $id, 'teks' => $hasil['teks'], 'angka' => $hasil['angka'], 'rentang' => $hasil['rentang']]);
}

case 'ai_rekomendasi': {
    // Roadmap #70 — Rekomendasi aktivitas personal per anak.
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $siswaId = trim((string)($b['siswa_id'] ?? ''));
    if ($siswaId === '') gagal('Pilih Ananda terlebih dahulu.');
    sukses(ai_rekomendasi_aktivitas(db(), $siswaId));
}

case 'ai_sinyal': {
    // Roadmap #71 — Sinyal dini lembut per kelas (tanpa melabeli anak).
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $kelas = strtoupper(trim((string)($b['kelas'] ?? ''))) === 'MELON' ? 'Melon' : 'Anggur';
    sukses(ai_sinyal_dini(db(), $kelas));
}

case 'ai_draf_list': {
    // Daftar draf AI milik guru sendiri (JURNAL + RINGKASAN).
    $g = butuh_staf('guru', 'kepala');
    $pdo = db();
    $q = $pdo->prepare("SELECT id, jenis, konteks, isi, status, tanggal, catatan FROM ai_keluaran
        WHERE pembuat = ? AND status IN ('DRAF','MENUNGGU','DITOLAK')
        ORDER BY dibuat_pada DESC LIMIT 20");
    $q->execute([$g['nama']]);
    sukses(['draf' => $q->fetchAll(PDO::FETCH_ASSOC)]);
}

case 'ai_ajukan': {
    // Roadmap #74 — guru mengajukan drafnya ke antrean review kepala sekolah.
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $pdo = db();
    $id = trim((string)($b['id'] ?? ''));
    $q = $pdo->prepare("SELECT id, status FROM ai_keluaran WHERE id = ? AND pembuat = ?");
    $q->execute([$id, $g['nama']]);
    $row = $q->fetch(PDO::FETCH_ASSOC);
    if (!$row) gagal('Draf tidak ditemukan.');
    if (!in_array($row['status'], ['DRAF', 'DITOLAK'], true)) gagal('Draf sedang menunggu atau sudah disetujui.');
    $pdo->prepare("UPDATE ai_keluaran SET status = 'MENUNGGU', catatan = '', peninjau = '' WHERE id = ?")->execute([$id]);
    sukses(['pesan' => 'Draf masuk antrean review kepala sekolah.']);
}

case 'ai_hapus_draf': {
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $pdo = db();
    $id = trim((string)($b['id'] ?? ''));
    $q = $pdo->prepare("SELECT status FROM ai_keluaran WHERE id = ? AND pembuat = ?");
    $q->execute([$id, $g['nama']]);
    if (!$q->fetch()) gagal('Draf tidak ditemukan.');
    // draf milik sendiri boleh dihapus kecuali sedang disetujui (jejak audit)
    $pdo->prepare("DELETE FROM ai_keluaran WHERE id = ? AND pembuat = ? AND status <> 'DISETUJUI'")->execute([$id, $g['nama']]);
    sukses(['pesan' => 'Draf dihapus.']);
}

case 'data_ai': {
    // Roadmap #74, #75, #76, #77 — pusat AI Zona Kepala Sekolah.
    $g = butuh_staf('kepala');
    $pdo = db();

    // antrean review
    $antrean = $pdo->query("SELECT a.id, a.jenis, a.konteks, a.isi, a.pembuat, a.tanggal, a.catatan,
        s.nama AS siswa FROM ai_keluaran a LEFT JOIN siswa s ON s.id = a.siswa_id
        WHERE a.status = 'MENUNGGU' ORDER BY a.dibuat_pada ASC LIMIT 30")->fetchAll(PDO::FETCH_ASSOC);

    // riwayat keputusan terbaru
    $riwayat = $pdo->query("SELECT a.id, a.jenis, a.konteks, a.isi, a.pembuat, a.peninjau, a.catatan, a.tanggal, a.status,
        s.nama AS siswa FROM ai_keluaran a LEFT JOIN siswa s ON s.id = a.siswa_id
        WHERE a.status IN ('DISETUJUI','DITOLAK') ORDER BY a.dibuat_pada DESC LIMIT 15")->fetchAll(PDO::FETCH_ASSOC);

    // statistik
    $stat = [
        'menunggu' => count($antrean),
        'disetujui' => 0, 'ditolak' => 0, 'draf' => 0, 'faq' => 0,
    ];
    foreach ($pdo->query("SELECT status, COUNT(*) n FROM ai_keluaran GROUP BY status")->fetchAll(PDO::FETCH_ASSOC) as $r) {
        if (isset($stat[strtolower($r['status'])])) $stat[strtolower($r['status'])] = (int)$r['n'];
    }
    $stat['faq'] = tabel_ada('faq') ? (int)$pdo->query('SELECT COUNT(*) FROM faq')->fetchColumn() : 0;

    // audit kuartalan (Roadmap #77)
    $audit = $pdo->query('SELECT kuartal, tanggal, pemeriksa, skor, temuan, catatan FROM audit_ai ORDER BY tanggal DESC LIMIT 6')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($audit as &$au) {
        $au['temuan'] = json_decode((string)$au['temuan'], true) ?: [];
    }
    unset($au);

    sukses([
        'antrean' => $antrean,
        'riwayat' => $riwayat,
        'stat' => $stat,
        'prediksi' => ai_prediksi_kehadiran($pdo),          // Roadmap #75
        'piagam' => piagam_ai_etis(),                        // Roadmap #76
        'audit' => $audit,                                   // Roadmap #77
        'hari_ini' => hari_ini(),
    ]);
}

case 'putuskan_ai': {
    // Roadmap #74 — gerbang manusia: hanya kepala sekolah yang memutuskan.
    $g = butuh_staf('kepala');
    $b = body_json();
    $pdo = db();
    $id = trim((string)($b['id'] ?? ''));
    $keputusan = strtoupper(trim((string)($b['keputusan'] ?? '')));
    $catatan = mb_substr(trim((string)($b['catatan'] ?? '')), 0, 500);
    if (!in_array($keputusan, ['DISETUJUI', 'DITOLAK'], true)) gagal('Keputusan tidak sah.');
    if ($keputusan === 'DITOLAK' && $catatan === '') gagal('Tuliskan catatan perbaikan untuk guru.');

    $q = $pdo->prepare("SELECT status FROM ai_keluaran WHERE id = ?");
    $q->execute([$id]);
    $row = $q->fetch(PDO::FETCH_ASSOC);
    if (!$row) gagal('Keluaran tidak ditemukan.');
    if ($row['status'] !== 'MENUNGGU') gagal('Keluaran ini tidak sedang menunggu review.');

    $pdo->prepare('UPDATE ai_keluaran SET status = ?, peninjau = ?, catatan = ? WHERE id = ?')
        ->execute([$keputusan, $g['nama'], $catatan, $id]);
    sukses(['pesan' => $keputusan === 'DISETUJUI'
        ? 'Keluaran disetujui — kini tayang sebagai kabar kelas di Zona Keluarga.'
        : 'Keluaran dikembalikan ke guru dengan catatan perbaikan.']);
}

case 'simpan_audit_ai': {
    // Roadmap #77 — jalankan audit otomatis + catat ke register kuartalan.
    $g = butuh_staf('kepala');
    $b = body_json();
    $pdo = db();
    $hasil = ai_audit_otomatis($pdo);
    $catatan = mb_substr(trim((string)($b['catatan'] ?? '')), 0, 500);

    // satu audit per kuartal — perbarui bila kuartal yang sama sudah ada
    $q = $pdo->prepare('SELECT id FROM audit_ai WHERE kuartal = ?');
    $q->execute([$hasil['kuartal']]);
    if ($lama = $q->fetch(PDO::FETCH_ASSOC)) {
        $pdo->prepare('UPDATE audit_ai SET tanggal = ?, pemeriksa = ?, skor = ?, temuan = ?, catatan = ? WHERE id = ?')
            ->execute([$hasil['dibuat'], $g['nama'], $hasil['skor'], json_encode($hasil['temuan'], JSON_UNESCAPED_UNICODE), $catatan, $lama['id']]);
    } else {
        $pdo->prepare('INSERT INTO audit_ai (id, kuartal, tanggal, pemeriksa, skor, temuan, catatan) VALUES (?,?,?,?,?,?,?)')
            ->execute([uid(), $hasil['kuartal'], $hasil['dibuat'], $g['nama'], $hasil['skor'], json_encode($hasil['temuan'], JSON_UNESCAPED_UNICODE), $catatan]);
    }
    sukses(['hasil' => $hasil, 'pesan' => 'Audit kuartal ' . $hasil['kuartal'] . ' tersimpan dengan skor ' . $hasil['skor'] . '/100.']);
}

case 'tanya_faq': {
    // Roadmap #69 — FAQ Pintar untuk Zona Keluarga: 24/7, terkurasi.
    // Pertanyaan kosong = minta daftar pertanyaan populer (chip saran).
    $a = butuh_keluarga();
    $b = body_json();
    $pdo = db();
    $teks = trim((string)($b['pertanyaan'] ?? ''));
    if (mb_strlen($teks) > 300) $teks = mb_substr($teks, 0, 300);

    if ($teks === '') {
        sukses(['cocok' => [], 'saran' => ai_saran_faq($pdo, null, 4)]);
    }
    $cocok = ai_cocokkan_faq($pdo, $teks, null, 3);
    sukses([
        'cocok' => array_map(static fn(array $f): array => [
            'kategori' => $f['kategori'], 'pertanyaan' => $f['pertanyaan'], 'jawaban' => $f['jawaban'], 'persen' => $f['persen'],
        ], $cocok),
        'saran' => ai_saran_faq($pdo, null, 4),
    ]);
}

case 'chatbot_saran': {
    // Roadmap #72 — chip pertanyaan populer untuk widget Chatbot PPDB publik.
    sukses(['saran' => ai_saran_faq(db(), ['PPDB'], 3)]);
}

case 'chatbot_ppdb': {
    // Roadmap #72 — Chatbot PPDB publik 24/7 (tanpa akun, tanpa data anak).
    $b = body_json();
    $pdo = db();
    $teks = trim((string)($b['pertanyaan'] ?? ''));
    if ($teks === '') gagal('Tuliskan pertanyaan Anda.');
    if (mb_strlen($teks) > 300) $teks = mb_substr($teks, 0, 300);

    // pelindung sederhana: maksimal 20 tanya per sesi per 10 menit
    if (!isset($_SESSION['chat_n'])) $_SESSION['chat_n'] = [];
    $_SESSION['chat_n'] = array_values(array_filter($_SESSION['chat_n'], static fn(float $t): bool => $t > (microtime(true) - 600)));
    if (count($_SESSION['chat_n']) >= 20) gagal('Percakapan sangat ramai — beri jeda beberapa menit ya.', 429);
    $_SESSION['chat_n'][] = microtime(true);

    sukses(ai_chatbot_ppdb($pdo, $teks));
}

// =====================================================
//   FASE 8 — KEAMANAN & SKALA (Roadmap #78–#88)
// =====================================================
case '2fa_status': {
    // Status login berlapis akun staf yang sedang masuk.
    $g = butuh_staf('guru', 'kepala');
    sukses(dua_faktor_status(db(), $g['id']));
}

case '2fa_mulai': {
    // Mulai pemasangan: rahasia dibuat, belum aktif sampai dikonfirmasi.
    $g = butuh_staf('guru', 'kepala');
    $rahasia = totp_rahasia_baru();
    $pdo = db();
    $pdo->prepare('DELETE FROM dua_faktor WHERE guru_id = ? AND aktif = 0')->execute([$g['id']]);
    $pdo->prepare('INSERT INTO dua_faktor (guru_id, rahasia, aktif, kode_cadangan) VALUES (?,?,0,?)')
        ->execute([$g['id'], $rahasia, '[]']);
    catat_audit('2fa_mulai', $g['username']);
    sukses([
        'rahasia' => $rahasia,
        'uri'     => totp_uri($g['username'], $rahasia),
        'langkah' => 'Buka aplikasi Google Authenticator / Microsoft Authenticator di ponsel Anda, pilih "Tambah akun - Masukkan kunci penyiapan", lalu ketik/salin kode rahasia di atas (tanpa spasi). Aplikasi akan menampilkan kode 6 digit yang berganti tiap 30 detik.',
    ]);
}

case '2fa_konfirmasi': {
    // Konfirmasi kode pertama → 2FA aktif + 10 kode cadangan sekali pakai.
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $kode = preg_replace('/\s+/', '', (string)($b['kode'] ?? '')) ?? '';
    $pdo = db();
    $q = $pdo->prepare('SELECT rahasia FROM dua_faktor WHERE guru_id = ? AND aktif = 0');
    $q->execute([$g['id']]);
    $rahasia = (string)$q->fetchColumn();
    if ($rahasia === '') gagal('Belum memulai pemasangan 2FA. Klik "Aktifkan 2FA" dulu.');
    if (!totp_verifikasi($rahasia, $kode)) gagal('Kode belum cocok. Pastikan waktu ponsel akurat, lalu coba kode berikutnya.');

    $cadangan = kode_cadangan_baru();
    $pdo->prepare('UPDATE dua_faktor SET aktif = 1, kode_cadangan = ? WHERE guru_id = ?')
        ->execute([kode_cadangan_hash($cadangan), $g['id']]);
    catat_audit('2fa_aktif', $g['username']);
    sukses(['aktif' => true, 'cadangan' => $cadangan]);
}

case '2fa_matikan': {
    // Matikan 2FA: wajib sandi + kode aplikasi yang sedang berlaku.
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    $pdo = db();
    $q = $pdo->prepare('SELECT g.password_hash, f.rahasia FROM guru g JOIN dua_faktor f ON f.guru_id = g.id AND f.aktif = 1 WHERE g.id = ?');
    $q->execute([$g['id']]);
    $r = $q->fetch(PDO::FETCH_ASSOC);
    if (!$r) gagal('2FA tidak sedang aktif.');
    if (!password_verify((string)($b['sandi'] ?? ''), (string)$r['password_hash'])) gagal('Sandi salah.');
    if (!totp_verifikasi((string)$r['rahasia'], preg_replace('/\s+/', '', (string)($b['kode'] ?? '')) ?? '')) gagal('Kode authenticator salah.');
    $pdo->prepare('DELETE FROM dua_faktor WHERE guru_id = ?')->execute([$g['id']]);
    catat_audit('2fa_matikan', $g['username']);
    sukses(['aktif' => false]);
}

case 'audit_daftar': {
    // #82 Jejak audit — kepala sekolah menelusuri siapa-kapan-apa.
    $g = butuh_staf('kepala');
    $b = body_json();
    $halaman = max(1, (int)($b['halaman'] ?? 1));
    $cari = trim((string)($b['cari'] ?? ''));
    $perHalaman = 50;

    $pdo = db();
    $where = '';
    $param = [];
    if ($cari !== '') {
        $where = ' WHERE aksi LIKE ? OR pengguna LIKE ? OR entitas LIKE ?';
        $param = ["%{$cari}%", "%{$cari}%", "%{$cari}%"];
    }
    $q = $pdo->prepare("SELECT COUNT(*) FROM jejak_audit{$where}");
    $q->execute($param);
    $total = (int)$q->fetchColumn();

    $q = $pdo->prepare("SELECT waktu, pengguna, peran, aksi, entitas, ip FROM jejak_audit{$where} ORDER BY waktu DESC, id DESC LIMIT " . $perHalaman . ' OFFSET ' . (($halaman - 1) * $perHalaman));
    $q->execute($param);
    $baris = $q->fetchAll(PDO::FETCH_ASSOC);

    // rekap aksi terbanyak utk pil pintar
    $rekap = $pdo->query('SELECT aksi, COUNT(*) n FROM jejak_audit GROUP BY aksi ORDER BY n DESC LIMIT 12')->fetchAll(PDO::FETCH_ASSOC);

    sukses([
        'baris'   => $baris,
        'total'   => $total,
        'halaman' => $halaman,
        'per_halaman' => $perHalaman,
        'rekap'   => $rekap,
    ]);
}

case 'backup_buat': {
    // #81 Backup manual oleh kepala sekolah (cron menjalankan otomatis tiap hari).
    $g = butuh_staf('kepala');
    $hasil = backup_buat(db(), $g['nama']);
    catat_audit('backup_buat', $hasil['nama'], ['baris' => $hasil['baris']]);
    sukses($hasil);
}

case 'backup_daftar': {
    butuh_staf('kepala');
    sukses(['daftar' => backup_daftar(db())]);
}

case 'backup_unduh': {
    // Unduh berkas backup (stream gzip; dicatat di jejak audit).
    $g = butuh_staf('kepala');
    $b = body_json();
    $pdo = db();
    $q = $pdo->prepare('SELECT id, nama FROM catatan_backup WHERE id = ?');
    $q->execute([(string)($b['id'] ?? '')]);
    $r = $q->fetch(PDO::FETCH_ASSOC);
    if (!$r) gagal('Catatan backup tidak ditemukan.', 404);
    $path = backup_path((string)$r['nama']);
    if (!is_file($path)) gagal('Berkas backup sudah tidak ada di server.', 404);
    catat_audit('backup_unduh', (string)$r['nama']);
    header('Content-Type: application/gzip');
    header('Content-Disposition: attachment; filename="' . $r['nama'] . '"');
    header('Content-Length: ' . (string)filesize($path));
    header('Cache-Control: no-store');
    readfile($path);
    exit;
}

case 'backup_hapus': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $pdo = db();
    $q = $pdo->prepare('SELECT id, nama FROM catatan_backup WHERE id = ?');
    $q->execute([(string)($b['id'] ?? '')]);
    $r = $q->fetch(PDO::FETCH_ASSOC);
    if (!$r) gagal('Catatan backup tidak ditemukan.', 404);
    @unlink(backup_path((string)$r['nama']));
    $pdo->prepare('DELETE FROM catatan_backup WHERE id = ?')->execute([$r['id']]);
    catat_audit('backup_hapus', (string)$r['nama']);
    sukses([]);
}

case 'skor_keamanan': {
    // #83 Uji keamanan otomatis + #87 status layanan.
    $g = butuh_staf('kepala');
    $pdo = db();
    $skor = skor_keamanan($pdo);

    // jalankan enkripsi migrasi PPDB bila ada yang tertinggal (tombol manual)
    $b = body_json();
    if ((int)($b['enkripsi_jalan'] ?? 0) === 1) {
        $n = enkripsi_ppdb_jalan($pdo);
        catat_audit('enkripsi_jalan', '', ['baris' => $n]);
        $skor = skor_keamanan($pdo);
        $skor['dienkripsi'] = $n;
    }

    $kesehatan = kesehatan_baca();
    sukses([
        'kepala'   => $g['nama'],
        'skor'     => $skor,
        'kesehatan' => $kesehatan,
        'uptime'   => kesehatan_uptime(),
        'backup'   => backup_daftar($pdo)[0] ?? null,
        'waktu'    => zona_wib()->format('Y-m-d H:i:s'),
    ]);
}

case 'privasi_status': {
    // #84 status persetujuan seluruh murid aktif.
    butuh_staf('guru', 'kepala');
    sukses(['siswa' => privasi_status_siswa(db()), 'jenis' => JENIS_PERSETUJUAN]);
}

case 'privasi_set': {
    // #84 catat persetujuan keluarga per anak (izin foto publik / dokumentasi).
    $g = butuh_staf('guru', 'kepala');
    $b = body_json();
    privasi_simpan(
        db(),
        (string)($b['siswa_id'] ?? ''),
        strtoupper(trim((string)($b['jenis'] ?? ''))),
        strtoupper(trim((string)($b['status'] ?? ''))),
        $g['nama'],
        trim((string)($b['catatan'] ?? ''))
    );
    catat_audit('privasi_set', (string)($b['siswa_id'] ?? ''), ['jenis' => $b['jenis'] ?? '', 'status' => $b['status'] ?? '']);
    sukses(['siswa' => privasi_status_siswa(db())]);
}

case 'privasi_anonim': {
    // #84 hak penghapusan: anonimkan data seorang anak atas permintaan keluarga.
    $g = butuh_staf('kepala');
    $b = body_json();
    $siswaId = (string)($b['siswa_id'] ?? '');
    $konfirmasi = trim((string)($b['konfirmasi'] ?? ''));
    $q = db()->prepare('SELECT nama FROM siswa WHERE id = ?');
    $q->execute([$siswaId]);
    $nama = (string)$q->fetchColumn();
    if ($nama === '' || strcasecmp($konfirmasi, $nama) !== 0) {
        gagal('Tulis ulang nama lengkap Ananda persis sebagai konfirmasi.');
    }
    sukses(anonim_siswa(db(), $siswaId, $g['nama']));
}

// ---------- PUBLIK: alumni daftar (#94) ----------
case 'alumni_daftar': {
    rate_cegat('alumni_daftar', 5, 3600, 'Terlalu banyak pendaftaran alumni dari perangkat ini. Coba lagi satu jam lagi, ya.');
    $b = body_json();
    $namaAnak = trim((string)($b['nama_anak'] ?? ''));
    $tahun = trim((string)($b['tahun_lulus'] ?? ''));
    $wali = trim((string)($b['nama_wali'] ?? ''));
    $telepon = trim((string)($b['telepon'] ?? ''));
    $pesan = mb_substr(trim((string)($b['pesan'] ?? '')), 0, 500);
    if (mb_strlen($namaAnak) < 2 || mb_strlen($namaAnak) > 100) gagal('Nama alumni wajib diisi (2–100 karakter).');
    if (!preg_match('/^(19|20)\d{2}$/', $tahun)) gagal('Tahun lulus diisi empat digit, misalnya 2024.');
    if ((int)$tahun > (int)zona_wib()->format('Y')) gagal('Tahun lulus tidak mungkin di masa depan.');
    if (mb_strlen($wali) < 2 || mb_strlen($wali) > 100) gagal('Nama wali wajib diisi.');
    if ($telepon !== '' && !preg_match('/^[0-9+\-\s()]{8,25}$/', $telepon)) gagal('Nomor telepon tidak sah.');
    $pdo = db();
    $pdo->prepare('INSERT INTO alumni (id, nama_anak, tahun_lulus, nama_wali, telepon, pesan, status) VALUES (?,?,?,?,?,?,?)')
        ->execute([uid(), $namaAnak, $tahun, $wali, $telepon !== '' ? ra_enc($telepon) : '', $pesan, 'MENUNGGU']);
    catat_audit('alumni_daftar', mb_substr($namaAnak, 0, 60));
    sukses(['pesan' => 'Terima kasih! Data alumni Anda masuk antrean — kepala sekolah akan memverifikasi sebaik-baiknya.']);
}

// ---------- PUBLIK: open API mitra (#95) ----------
case 'mitra_publik': {
    $token = (string)($_SERVER['HTTP_X_MITRA_TOKEN'] ?? $_GET['token'] ?? '');
    if ($token === '') gagal('Token mitra wajib di header X-Mitra-Token.', 401);
    rate_cegat('mitra_api', 120, 3600, 'Batas permintaan API mitra tercapai (120/jam).');
    $pdo = db();
    $hash = hash('sha256', $token);
    $q = $pdo->prepare('SELECT id, nama FROM mitra_api WHERE token_hash = ? AND aktif = 1');
    $q->execute([$hash]);
    $m = $q->fetch(PDO::FETCH_ASSOC);
    if (!$m) gagal('Token mitra tidak dikenal atau sudah nonaktif.', 403);
    $pdo->prepare('UPDATE mitra_api SET terakhir_pakai = ? WHERE id = ?')
        ->execute([zona_wib()->format('Y-m-d H:i:s'), $m['id']]);
    // hanya statistik agregat publik — tidak ada data pribadi anak
    $stat = [
        'murid_aktif' => (int)$pdo->query('SELECT COUNT(*) FROM siswa WHERE aktif=1')->fetchColumn(),
        'staf'        => (int)$pdo->query('SELECT COUNT(*) FROM guru WHERE aktif=1')->fetchColumn(),
        'karya_terbit' => (int)$pdo->query("SELECT COUNT(*) FROM karya WHERE status = 'DISETUJUI'")->fetchColumn(),
        'bintang_total' => (int)$pdo->query('SELECT COALESCE(SUM(bintang),0) FROM siswa')->fetchColumn(),
        'materi'      => (int)$pdo->query('SELECT COUNT(*) FROM materi')->fetchColumn(),
    ];
    $arsipPublik = [];
    try {
        $arsipPublik = $pdo->query('SELECT tanggal, jenis, judul FROM arsip_kejadian WHERE publik = 1 ORDER BY tanggal DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        // tabel Fase 9 belum ada — kirim tanpa arsip
    }
    sukses([
        'lembaga' => ['nama' => 'RA AL-MUNAWWAROH', 'domain' => 'almunawwaroh.web.id'],
        'mitra'   => $m['nama'],
        'versi'   => versi_aplikasi(),
        'statistik' => $stat,
        'roadmap' => ringkas_roadmap(),
        'arsip_publik' => $arsipPublik,
        'waktu'   => zona_wib()->format('Y-m-d H:i:s'),
    ]);
}

// ---------- KEPALA: data lengkap tab Warisan ----------
case 'data_warisan': {
    $g = butuh_staf('kepala');
    $pdo = db();

    $arsip = $pdo->query('SELECT * FROM arsip_kejadian ORDER BY tanggal DESC, dibuat_pada DESC LIMIT 100')->fetchAll(PDO::FETCH_ASSOC);
    $piagam = $pdo->query('SELECT id, nomor, judul, isi, diubah_oleh FROM piagam_pasal ORDER BY nomor')->fetchAll(PDO::FETCH_ASSOC);
    $alumni = $pdo->query('SELECT id, nama_anak, tahun_lulus, nama_wali, pesan, status, verifikator, dibuat_pada FROM alumni ORDER BY dibuat_pada DESC LIMIT 200')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($alumni as &$a) {
        // telepon tidak diikutkan di daftar — hanya lewat ekspor resmi
        unset($a['telepon']);
    }
    unset($a);
    $mitra = $pdo->query('SELECT id, nama, aktif, terakhir_pakai, dibuat_pada FROM mitra_api ORDER BY dibuat_pada DESC')->fetchAll(PDO::FETCH_ASSOC);
    $mutu = $pdo->query('SELECT id, kuartal, tahun, butir, skor, catatan, penilai, dibuat_pada FROM mutu_kuartal ORDER BY dibuat_pada DESC LIMIT 12')->fetchAll(PDO::FETCH_ASSOC);
    $benchmark = $pdo->query('SELECT kode, negara, bendera, praktik, pertanyaan, urutan FROM benchmark_negara ORDER BY urutan')->fetchAll(PDO::FETCH_ASSOC);
    $benchCatatan = $pdo->query('SELECT c.id, c.kode_negara, n.negara, n.bendera, c.tanggal, c.temuan, c.tindak_lanjut, c.pembuat FROM benchmark_catatan c LEFT JOIN benchmark_negara n ON n.kode = c.kode_negara ORDER BY c.tanggal DESC LIMIT 100')->fetchAll(PDO::FETCH_ASSOC);
    $dewan = $pdo->query('SELECT * FROM dewan_penasihat ORDER BY aktif DESC, nama')->fetchAll(PDO::FETCH_ASSOC);
    $notulen = $pdo->query('SELECT * FROM dewan_notulen ORDER BY tanggal DESC LIMIT 50')->fetchAll(PDO::FETCH_ASSOC);
    $dampak = $pdo->query('SELECT id, tahun_ajaran, semester, narasi, penyusun, dibuat_pada FROM dampak_tahunan ORDER BY dibuat_pada DESC LIMIT 12')->fetchAll(PDO::FETCH_ASSOC);
    $tinjauan = $pdo->query('SELECT id, tahun, refleksi, pelajaran, arah_v2, penyusun, dibuat_pada FROM tinjauan_strategis ORDER BY tahun DESC, dibuat_pada DESC LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);

    // jumlah baris per tabel inti — pratinjau sebelum ekspor (#89)
    $statistikEkspor = [];
    foreach (TABEL_EKSPOR as $t) {
        try {
            $statistikEkspor[$t] = (int)$pdo->query("SELECT COUNT(*) FROM {$t}")->fetchColumn();
        } catch (Throwable $e) {
            $statistikEkspor[$t] = null; // tabel tidak ada (instalasi lama) — dilewati saat ekspor
        }
    }

    sukses([
        'kepala' => ['nama' => $g['nama']],
        'hari_ini' => hari_ini(),
        'arsip' => $arsip,
        'piagam' => $piagam,
        'alumni' => $alumni,
        'mitra' => $mitra,
        'mutu' => $mutu,
        'butir_mutu' => BUTIR_MUTU,
        'benchmark' => $benchmark,
        'benchmark_catatan' => $benchCatatan,
        'dewan' => $dewan,
        'notulen' => $notulen,
        'dampak' => $dampak,
        'tinjauan' => $tinjauan,
        'statistik_ekspor' => $statistikEkspor,
        'skor_keamanan' => skor_keamanan($pdo)['skor'] ?? null,
        'versi' => versi_aplikasi(),
    ]);
}

// ---------- KEPALA: arsip institusi (#90) ----------
case 'arsip_tambah': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $tanggal = trim((string)($b['tanggal'] ?? ''));
    $jenis = trim((string)($b['jenis'] ?? 'Lainnya'));
    $judul = trim((string)($b['judul'] ?? ''));
    $narasi = trim((string)($b['narasi'] ?? ''));
    $publik = !empty($b['publik']) ? 1 : 0;
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) gagal('Tanggal tidak sah.');
    if (!in_array($jenis, JENIS_ARSIP, true)) $jenis = 'Lainnya';
    if (mb_strlen($judul) < 3 || mb_strlen($judul) > 150) gagal('Judul momen wajib 3–150 karakter.');
    if (mb_strlen($narasi) < 3 || mb_strlen($narasi) > 2000) gagal('Narasi wajib 3–2000 karakter.');
    db()->prepare('INSERT INTO arsip_kejadian (id, tanggal, jenis, judul, narasi, publik, pemilik) VALUES (?,?,?,?,?,?,?)')
        ->execute([uid(), $tanggal, $jenis, $judul, $narasi, $publik, $g['nama']]);
    catat_audit('arsip_tambah', mb_substr($judul, 0, 80));
    sukses(['pesan' => 'Momen arsip tersimpan di memori institusi.']);
}

case 'arsip_publik': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $id = (string)($b['id'] ?? '');
    $q = db()->prepare('SELECT publik FROM arsip_kejadian WHERE id = ?');
    $q->execute([$id]);
    $cur = $q->fetchColumn();
    if ($cur === false) gagal('Momen arsip tidak ditemukan.', 404);
    $baru = (int)$cur === 1 ? 0 : 1;
    db()->prepare('UPDATE arsip_kejadian SET publik = ? WHERE id = ?')->execute([$baru, $id]);
    catat_audit('arsip_publik', $id, ['publik' => $baru]);
    sukses(['publik' => $baru]);
}

case 'arsip_hapus': {
    $g = butuh_staf('kepala');
    $b = body_json();
    db()->prepare('DELETE FROM arsip_kejadian WHERE id = ?')->execute([(string)($b['id'] ?? '')]);
    catat_audit('arsip_hapus', (string)($b['id'] ?? ''));
    sukses([]);
}

// ---------- KEPALA: piagam warisan (#91) ----------
case 'piagam_simpan': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $pasal = $b['pasal'] ?? [];
    if (!is_array($pasal) || !$pasal) gagal('Tidak ada pasal yang dikirim.');
    $q = db()->prepare('UPDATE piagam_pasal SET judul = ?, isi = ?, diubah_oleh = ? WHERE id = ? AND nomor = ?');
    $n = 0;
    foreach ($pasal as $p) {
        $judul = trim((string)($p['judul'] ?? ''));
        $isi = trim((string)($p['isi'] ?? ''));
        $nomor = (int)($p['nomor'] ?? 0);
        if ($nomor < 1 || mb_strlen($judul) < 2 || mb_strlen($isi) < 2) continue;
        $q->execute([mb_substr($judul, 0, 120), mb_substr($isi, 0, 1000), $g['nama'], (string)($p['id'] ?? ''), $nomor]);
        $n++;
    }
    catat_audit('piagam_simpan', '', ['pasal' => $n]);
    sukses(['pesan' => "Piagam Warisan Digital disunting ($n pasal)."]);
}

// ---------- KEPALA: jejaring alumni (#94) ----------
case 'alumni_putuskan': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $id = (string)($b['id'] ?? '');
    $status = strtoupper(trim((string)($b['status'] ?? '')));
    if (!in_array($status, ['TERKONFIRMASI', 'DITOLAK'], true)) gagal('Keputusan alumni tidak sah.');
    db()->prepare('UPDATE alumni SET status = ?, verifikator = ? WHERE id = ?')->execute([$status, $g['nama'], $id]);
    catat_audit('alumni_' . strtolower($status), $id);
    sukses([]);
}

case 'alumni_hapus': {
    $g = butuh_staf('kepala');
    $b = body_json();
    db()->prepare('DELETE FROM alumni WHERE id = ?')->execute([(string)($b['id'] ?? '')]);
    catat_audit('alumni_hapus', (string)($b['id'] ?? ''));
    sukses([]);
}

// ---------- KEPALA: open API mitra (#95) ----------
case 'mitra_buat': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $nama = trim((string)($b['nama'] ?? ''));
    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) gagal('Nama mitra wajib 3–100 karakter.');
    $pdo = db();
    $token = 'ram_' . bin2hex(random_bytes(16));
    $pdo->prepare('INSERT INTO mitra_api (id, nama, token_hash) VALUES (?,?,?)')
        ->execute([uid(), $nama, hash('sha256', $token)]);
    catat_audit('mitra_buat', mb_substr($nama, 0, 80));
    sukses(['token' => $token, 'pesan' => 'Token dibuat. Simpan sekarang — token hanya tampil sekali ini saja.']);
}

case 'mitra_toggle': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $id = (string)($b['id'] ?? '');
    $q = db()->prepare('SELECT aktif FROM mitra_api WHERE id = ?');
    $q->execute([$id]);
    $cur = $q->fetchColumn();
    if ($cur === false) gagal('Mitra tidak ditemukan.', 404);
    $baru = (int)$cur === 1 ? 0 : 1;
    db()->prepare('UPDATE mitra_api SET aktif = ? WHERE id = ?')->execute([$baru, $id]);
    catat_audit('mitra_toggle', $id, ['aktif' => $baru]);
    sukses(['aktif' => $baru]);
}

case 'mitra_hapus': {
    $g = butuh_staf('kepala');
    $b = body_json();
    db()->prepare('DELETE FROM mitra_api WHERE id = ?')->execute([(string)($b['id'] ?? '')]);
    catat_audit('mitra_hapus', (string)($b['id'] ?? ''));
    sukses([]);
}

// ---------- KEPALA: sertifikasi mutu digital (#96) ----------
case 'mutu_simpan': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $kuartal = strtoupper(trim((string)($b['kuartal'] ?? '')));
    $tahun = (int)($b['tahun'] ?? 0);
    $isi = $b['butir'] ?? [];
    $catatan = mb_substr(trim((string)($b['catatan'] ?? '')), 0, 1000);
    if (!preg_match('/^K[1-4]$/', $kuartal)) gagal('Kuartal diisi K1–K4.');
    if ($tahun < 2024 || $tahun > 2100) gagal('Tahun tidak sah.');
    if (!is_array($isi)) gagal('Butir penilaian tidak sah.');
    $kotor = 0;
    foreach (BUTIR_MUTU as $k => $label) {
        if (!empty($isi[$k])) $kotor++;
    }
    $skorKeamanan = (int)(skor_keamanan(db())['skor'] ?? 0);
    $skor = (int)min(100, round($kotor * 80 / count(BUTIR_MUTU) + $skorKeamanan * 20 / 100));
    db()->prepare('INSERT INTO mutu_kuartal (id, kuartal, tahun, butir, skor, catatan, penilai) VALUES (?,?,?,?,?,?,?)')
        ->execute([uid(), $kuartal, $tahun, json_encode($isi, JSON_UNESCAPED_UNICODE), $skor, $catatan, $g['nama']]);
    catat_audit('mutu_simpan', $kuartal . ' ' . $tahun, ['skor' => $skor]);
    sukses(['skor' => $skor, 'pesan' => 'Penilaian mutu kuartal tersimpan — skor ' . $skor . '/100.']);
}

// ---------- KEPALA: benchmark internasional (#97) ----------
case 'benchmark_catat_tambah': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $kode = strtoupper(trim((string)($b['kode_negara'] ?? '')));
    $temuan = trim((string)($b['temuan'] ?? ''));
    $tindak = trim((string)($b['tindak_lanjut'] ?? ''));
    $tanggal = trim((string)($b['tanggal'] ?? '')) ?: hari_ini();
    $q = db()->prepare('SELECT COUNT(*) FROM benchmark_negara WHERE kode = ?');
    $q->execute([$kode]);
    if (!(int)$q->fetchColumn()) gagal('Kode negara tidak dikenal.');
    if (mb_strlen($temuan) < 3 || mb_strlen($temuan) > 1000) gagal('Temuan wajib 3–1000 karakter.');
    if (mb_strlen($tindak) < 3 || mb_strlen($tindak) > 1000) gagal('Tindak lanjut wajib 3–1000 karakter.');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) $tanggal = hari_ini();
    db()->prepare('INSERT INTO benchmark_catatan (id, kode_negara, tanggal, temuan, tindak_lanjut, pembuat) VALUES (?,?,?,?,?,?)')
        ->execute([uid(), $kode, $tanggal, $temuan, $tindak, $g['nama']]);
    catat_audit('benchmark_catat', $kode);
    sukses(['pesan' => 'Catatan benchmark tersimpan.']);
}

case 'benchmark_catatan_hapus': {
    $g = butuh_staf('kepala');
    $b = body_json();
    db()->prepare('DELETE FROM benchmark_catatan WHERE id = ?')->execute([(string)($b['id'] ?? '')]);
    catat_audit('benchmark_catatan_hapus', (string)($b['id'] ?? ''));
    sukses([]);
}

// ---------- KEPALA: laporan dampak tahunan (#93) ----------
case 'dampak_susun': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $ta = trim((string)($b['tahun_ajaran'] ?? ''));
    $sem = (int)($b['semester'] ?? 0);
    if (!preg_match('/^\d{4}\/\d{4}$/', $ta)) gagal('Format tahun ajaran: 2026/2027.');
    if ($sem < 0 || $sem > 2) $sem = 0;
    $stat = dampak_statistik(db(), $ta, $sem);
    sukses(['stat' => $stat, 'narasi' => dampak_narasi($stat)]);
}

case 'dampak_simpan': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $ta = trim((string)($b['tahun_ajaran'] ?? ''));
    $sem = (int)($b['semester'] ?? 0);
    if (!preg_match('/^\d{4}\/\d{4}$/', $ta)) gagal('Format tahun ajaran: 2026/2027.');
    if ($sem < 0 || $sem > 2) $sem = 0;
    $stat = dampak_statistik(db(), $ta, $sem);
    $narasi = mb_substr(trim((string)($b['narasi'] ?? '')) ?: dampak_narasi($stat), 0, 4000);
    db()->prepare('INSERT INTO dampak_tahunan (id, tahun_ajaran, semester, data_json, narasi, penyusun) VALUES (?,?,?,?,?,?)')
        ->execute([uid(), $ta, $sem, json_encode($stat, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $narasi, $g['nama']]);
    catat_audit('dampak_simpan', $ta . ($sem ? ' S' . $sem : ''));
    sukses(['pesan' => 'Laporan dampak tersimpan sebagai snapshot teraudit.']);
}

case 'dampak_hapus': {
    $g = butuh_staf('kepala');
    $b = body_json();
    db()->prepare('DELETE FROM dampak_tahunan WHERE id = ?')->execute([(string)($b['id'] ?? '')]);
    catat_audit('dampak_hapus', (string)($b['id'] ?? ''));
    sukses([]);
}

// ---------- KEPALA: dewan penasihat digital (#98) ----------
case 'dewan_tambah': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $nama = trim((string)($b['nama'] ?? ''));
    $keahlian = trim((string)($b['keahlian'] ?? ''));
    $afiliasi = mb_substr(trim((string)($b['afiliasi'] ?? '')), 0, 120);
    $peran = mb_substr(trim((string)($b['peran'] ?? '')), 0, 120);
    if (mb_strlen($nama) < 2 || mb_strlen($nama) > 100) gagal('Nama anggota wajib 2–100 karakter.');
    if (mb_strlen($keahlian) < 2 || mb_strlen($keahlian) > 120) gagal('Bidang keahlian wajib 2–120 karakter.');
    db()->prepare('INSERT INTO dewan_penasihat (id, nama, keahlian, afiliasi, peran) VALUES (?,?,?,?,?)')
        ->execute([uid(), $nama, $keahlian, $afiliasi, $peran]);
    catat_audit('dewan_tambah', mb_substr($nama, 0, 80));
    sukses(['pesan' => 'Anggota dewan penasihat ditambahkan.']);
}

case 'dewan_toggle': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $id = (string)($b['id'] ?? '');
    $q = db()->prepare('SELECT aktif FROM dewan_penasihat WHERE id = ?');
    $q->execute([$id]);
    $cur = $q->fetchColumn();
    if ($cur === false) gagal('Anggota tidak ditemukan.', 404);
    $baru = (int)$cur === 1 ? 0 : 1;
    db()->prepare('UPDATE dewan_penasihat SET aktif = ? WHERE id = ?')->execute([$baru, $id]);
    catat_audit('dewan_toggle', $id, ['aktif' => $baru]);
    sukses(['aktif' => $baru]);
}

case 'dewan_hapus': {
    $g = butuh_staf('kepala');
    $b = body_json();
    db()->prepare('DELETE FROM dewan_penasihat WHERE id = ?')->execute([(string)($b['id'] ?? '')]);
    catat_audit('dewan_hapus', (string)($b['id'] ?? ''));
    sukses([]);
}

case 'notulen_tambah': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $tanggal = trim((string)($b['tanggal'] ?? '')) ?: hari_ini();
    $agenda = trim((string)($b['agenda'] ?? ''));
    $ringkasan = trim((string)($b['ringkasan'] ?? ''));
    $rekomendasi = mb_substr(trim((string)($b['rekomendasi'] ?? '')), 0, 2000);
    if (mb_strlen($agenda) < 3 || mb_strlen($agenda) > 150) gagal('Agenda wajib 3–150 karakter.');
    if (mb_strlen($ringkasan) < 3 || mb_strlen($ringkasan) > 2000) gagal('Ringkasan wajib 3–2000 karakter.');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) $tanggal = hari_ini();
    db()->prepare('INSERT INTO dewan_notulen (id, tanggal, agenda, ringkasan, rekomendasi, pembuat) VALUES (?,?,?,?,?,?)')
        ->execute([uid(), $tanggal, $agenda, $ringkasan, $rekomendasi, $g['nama']]);
    catat_audit('notulen_tambah', mb_substr($agenda, 0, 80));
    sukses(['pesan' => 'Notulen rapat dewan tersimpan.']);
}

case 'notulen_hapus': {
    $g = butuh_staf('kepala');
    $b = body_json();
    db()->prepare('DELETE FROM dewan_notulen WHERE id = ?')->execute([(string)($b['id'] ?? '')]);
    catat_audit('notulen_hapus', (string)($b['id'] ?? ''));
    sukses([]);
}

// ---------- KEPALA: tinjauan strategis v2.0 (#99) ----------
case 'tinjauan_simpan': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $tahun = (int)($b['tahun'] ?? 0);
    $refleksi = trim((string)($b['refleksi'] ?? ''));
    $pelajaran = mb_substr(trim((string)($b['pelajaran'] ?? '')), 0, 2000);
    $arah = mb_substr(trim((string)($b['arah_v2'] ?? '')), 0, 2000);
    if ($tahun < 2024 || $tahun > 2100) gagal('Tahun tinjauan tidak sah.');
    if (mb_strlen($refleksi) < 10 || mb_strlen($refleksi) > 3000) gagal('Refleksi wajib 10–3000 karakter.');
    db()->prepare('INSERT INTO tinjauan_strategis (id, tahun, refleksi, pelajaran, arah_v2, penyusun) VALUES (?,?,?,?,?,?)')
        ->execute([uid(), $tahun, $refleksi, $pelajaran, $arah, $g['nama']]);
    catat_audit('tinjauan_simpan', (string)$tahun);
    sukses(['pesan' => 'Tinjauan strategis tersimpan — satu langkah menuju generasi kedua.']);
}

// ---------- KEPALA: ekspor data (#89) ----------
case 'ekspor_data': {
    $g = butuh_staf('kepala');
    $pdo = db();
    $hasil = [];
    foreach (TABEL_EKSPOR as $t) {
        if (!tabel_ada($t)) continue;
        try {
            $baris = $pdo->query("SELECT * FROM {$t}")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            continue;
        }
        foreach (KOLOM_DEKRIPSI[$t] ?? [] as $kol) {
            foreach ($baris as &$r) {
                if (isset($r[$kol])) $r[$kol] = ra_dek((string)$r[$kol]);
            }
            unset($r);
        }
        $hasil[$t] = $baris;
    }
    $paket = [
        'meta' => [
            'lembaga' => 'RA AL-MUNAWWAROH',
            'domain' => 'almunawwaroh.web.id',
            'versi_aplikasi' => versi_aplikasi(),
            'diekspor_pada' => zona_wib()->format('Y-m-d H:i:s'),
            'diekspor_oleh' => $g['nama'],
            'format' => 'JSON v1',
            'kebijakan' => 'Data milik sekolah — simpan aman, jangan dibagikan tanpa keputusan resmi.',
        ],
        'tabel' => $hasil,
    ];
    $nama = 'ekspor-ra-almunawwaroh-' . hari_ini() . '.json';
    $isi = json_encode($paket, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    catat_audit('ekspor_data', $nama, ['tabel' => count($hasil)]);
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $nama . '"');
    header('Cache-Control: no-store');
    echo $isi;
    exit;
}

case 'ekspor_csv': {
    $g = butuh_staf('kepala');
    $b = body_json();
    $tabel = strtolower(trim((string)($b['tabel'] ?? '')));
    if (!in_array($tabel, TABEL_EKSPOR, true)) gagal('Tabel tidak termasuk daftar ekspor resmi.');
    $pdo = db();
    if (!tabel_ada($tabel)) gagal('Tabel belum tersedia di instalasi ini.');
    $baris = $pdo->query("SELECT * FROM {$tabel}")->fetchAll(PDO::FETCH_ASSOC);
    foreach (KOLOM_DEKRIPSI[$tabel] ?? [] as $kol) {
        foreach ($baris as &$r) {
            if (isset($r[$kol])) $r[$kol] = ra_dek((string)$r[$kol]);
        }
        unset($r);
    }
    $nama = 'ekspor-' . $tabel . '-' . hari_ini() . '.csv';
    catat_audit('ekspor_csv', $nama, ['baris' => count($baris)]);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $nama . '"');
    header('Cache-Control: no-store');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM agar Excel membaca UTF-8
    if ($baris) {
        fputcsv($out, array_keys($baris[0]), ';');
        foreach ($baris as $r) {
            fputcsv($out, array_map(fn($v) => $v === null ? '' : (string)$v, $r), ';');
        }
    } else {
        fputcsv($out, ['(kosong — belum ada data)'], ';');
    }
    fclose($out);
    exit;
}

// ---------- KEPALA: paket replikasi sekolah (#92) ----------
case 'replikasi_paket': {
    $g = butuh_staf('kepala');
    $pdo = db();
    // Paket berisi KESEPAKATAN & KONTEN TERKURASI saja — nol data anak/staf.
    $pilih = ['peta_tema', 'faq', 'doa', 'benchmark_negara', 'piagam_pasal'];
    $konten = [];
    foreach ($pilih as $t) {
        if (!tabel_ada($t)) continue;
        try {
            $konten[$t] = $pdo->query("SELECT * FROM {$t}")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            $konten[$t] = [];
        }
    }
    // konten anak hanya yang SUDAH DIKURASI (gerbang dua mata tetap dihormati)
    foreach (['aktivitas', 'konten_islami', 'sains_mini', 'ebook_cerita', 'bank_lagu'] as $t) {
        if (!tabel_ada($t)) continue;
        try {
            $q = $pdo->prepare("SELECT * FROM {$t} WHERE kurasi = 'DIKURASI'");
            $q->execute();
            $konten[$t] = $q->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            $konten[$t] = [];
        }
    }
    $paket = [
        'meta' => [
            'paket' => 'Mode Replikasi Sekolah — RA AL-MUNAWWAROH OS',
            'versi' => versi_aplikasi(),
            'dibuat' => zona_wib()->format('Y-m-d H:i:s'),
            'oleh' => $g['nama'],
            'kebijakan' => 'Tanpa data anak, tanpa data staf, tanpa kredensial. Konten hanya yang terkurasi.',
        ],
        'konten' => $konten,
        'petunjuk' => [
            '1. Unduh paket ini dan simpan bersama paket aplikasi (25-DIGITAL/app-web).',
            '2. Instal aplikasi di hosting sekolah replika (lihat PANDUAN-INSTALASI-CPANEL.txt).',
            '3. Isi identitas sekolah replika di config.php — bukan menyalin identitas RA AL-MUNAWWAROH.',
            '4. Baca Piagam Warisan Digital di paket — nilai tidak boleh ditawar saat mereplikasi.',
            '5. Kurasi ulang seluruh konten sesuai konteks lokal sebelum ditayangkan kepada anak.',
            '6. Sebutkan asal sistem dengan hormat; berbagi kembali perbaikan Anda adalah bagian dari piagam pasal 7.',
        ],
    ];
    $nama = 'paket-replikasi-ra-almunawwaroh-' . hari_ini() . '.json';
    catat_audit('replikasi_paket', $nama);
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $nama . '"');
    header('Cache-Control: no-store');
    echo json_encode($paket, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

default:
    gagal('Aksi tidak dikenal: ' . htmlspecialchars($aksi), 404);
}
