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

cek_asal();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    gagal('Metode tidak didukung.', 405);
}

$aksi = $_GET['aksi'] ?? '';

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

    // pelindung percobaan berlebihan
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
        gagal('Nama pengguna atau sandi salah.', 401);
    }
    unset($_SESSION[$kunci]);
    session_regenerate_id(true);
    $_SESSION['staf_id'] = $g['id'];
    sukses([
        'nama' => $g['nama'], 'peran' => $g['peran'],
        'posisi' => $g['posisi'], 'emoji' => $g['emoji'],
    ]);
}

case 'logout': {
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
    // Fase 2 — Roadmap #21: anak mengirim karya, guru meninjau sebelum tayang.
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
        'dimensi' => ['Nilai Agama & Moral', 'Fisik Motorik', 'Kognitif', 'Bahasa', 'Sosial Emosional', 'Seni'],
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
    if ($dimensi === '' || $catatan === '') gagal('Dimensi dan catatan wajib diisi.');

    $q = db()->prepare('SELECT id FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$siswaId]);
    if (!$q->fetch()) gagal('Ananda tidak ditemukan.');

    $pdo = db();
    $pdo->prepare('INSERT INTO observasi (id, siswa_id, tanggal, dimensi, catatan, bintang, penulis) VALUES (?,?,?,?,?,?,?)')
        ->execute([uid(), $siswaId, hari_ini(), $dimensi, $catatan, $bintang, $g['nama']]);
    if ($bintang > 0) {
        sukses(array_merge(['bintang' => $bintang], tambah_bintang_siswa($pdo, $siswaId, $bintang)));
    }
    sukses(['bintang' => $bintang]);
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

    sukses([
        'kepala' => ['nama' => $g['nama'], 'emoji' => $g['emoji']],
        'hari_ini' => $hari,
        'kpi' => [
            'siswa' => $totalSiswa, 'guru' => $totalGuru, 'materi' => $totalMateri,
            'bintang' => $totalBintang, 'persen_hadir' => $persenHadir,
            'detail_hari_ini' => $hariIni,
            'karya_menunggu' => $karyaMenunggu, 'karya_disetujui' => $karyaDisetujui,
        ],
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

default:
    gagal('Aksi tidak dikenal: ' . htmlspecialchars($aksi), 404);
}
