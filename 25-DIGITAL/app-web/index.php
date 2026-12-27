<?php
/**
 * RA AL-MUNAWWAROH OS — HALAMAN UTAMA
 * Landing publik (server-rendered, SEO friendly) + tempat zona
 * interaktif (Zona Anak / Guru / Kepala Sekolah) digambar oleh app.js.
 * Tidak perlu diedit untuk penggunaan normal.
 */

declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/keamanan.php';
require __DIR__ . '/includes/schema.php';

// ---------- data landing ----------
$stat = ['siswa' => 0, 'guru' => 0, 'materi' => 0, 'bintang' => 0];
$berita = [];
$sistemDunia = [];
$ringkas = null;
$cobaMuat = false;

try {
    if (tabel_ada('pengaturan')) {
        $cobaMuat = true;
        // Fase 4-8 — migrasi aditif untuk instalasi lama.
        try {
            pastikan_fase4();
            pastikan_fase5();
            pastikan_fase6();
            pastikan_fase7();
            pastikan_fase8();
            pastikan_fase9(); // Fase 9 — Warisan & Replikasi (Roadmap #89–#99)
        } catch (Throwable $e) {
            // dibiarkan diam — halaman tetap tampil
        }
        $stat = [
            'siswa'   => (int)db()->query('SELECT COUNT(*) FROM siswa WHERE aktif=1')->fetchColumn(),
            'guru'    => (int)db()->query('SELECT COUNT(*) FROM guru WHERE aktif=1')->fetchColumn(),
            'materi'  => (int)db()->query('SELECT COUNT(*) FROM materi')->fetchColumn(),
            'bintang' => (int)db()->query('SELECT COALESCE(SUM(bintang),0) FROM siswa')->fetchColumn(),
        ];
        $q = db()->prepare('SELECT judul, isi, prioritas, penulis, tanggal FROM pengumuman WHERE audiens IN ("semua","keluarga") ORDER BY tanggal DESC, dibuat_pada DESC LIMIT 3');
        $q->execute();
        $berita = $q->fetchAll(PDO::FETCH_ASSOC);
        $sistemDunia = db()->query('SELECT * FROM sistem_dunia ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
        // ringkasan roadmap
        $baris = db()->query('SELECT id, fase, nama_fase, judul, jadwal, status FROM roadmap_99 ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
        $fase = [];
        $selesaiTotal = 0;
        $berikutnya = null;
        foreach ($baris as $b) {
            // Konsisten dengan status_tampil() di api.php
            $st = $b['status'];
            if ($b['status'] !== 'SELESAI') {
                if ($b['jadwal'] < hari_ini()) $st = 'TERTINGGAL';
                elseif ($b['status'] === 'BERJALAN') $st = 'BERJALAN';
                elseif ($b['jadwal'] === hari_ini()) $st = 'BERJALAN';
                else $st = 'TERJADWAL';
            }
            if (!isset($fase[$b['fase']])) {
                $fase[$b['fase']] = ['nama' => $b['nama_fase'], 'total' => 0, 'selesai' => 0];
            }
            $fase[$b['fase']]['total']++;
            if ($st === 'SELESAI') { $fase[$b['fase']]['selesai']++; $selesaiTotal++; }
            // "Upgrade Berikutnya" = langkah non-SELESAI pertama (meski TERTINGGAL)
            if ($st !== 'SELESAI' && $berikutnya === null) {
                $b['status_tampil'] = $st;
                $berikutnya = $b;
            }
        }
        $ringkas = ['fase' => $fase, 'total' => count($baris), 'selesai' => $selesaiTotal, 'berikutnya' => $berikutnya];
    }
} catch (Throwable $e) {
    $cobaMuat = false;
}
$perluInstal = !$cobaMuat;

// Fase 9 — data publik Warisan & Replikasi (arsip publik, alumni terkonfirmasi,
// piagam). Tanpa data pribadi anak: alumni hanya nama + tahun terkonfirmasi.
$arsipPublik = [];
$alumniPublik = [];
$piagamPublik = [];
try {
    if (tabel_ada('arsip_kejadian')) {
        $arsipPublik = db()->query('SELECT tanggal, jenis, judul, narasi FROM arsip_kejadian WHERE publik = 1 ORDER BY tanggal DESC LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);
        $alumniPublik = db()->query("SELECT nama_anak, tahun_lulus FROM alumni WHERE status = 'TERKONFIRMASI' ORDER BY tahun_lulus DESC, nama_anak LIMIT 24")->fetchAll(PDO::FETCH_ASSOC);
        $piagamPublik = db()->query('SELECT nomor, judul, isi FROM piagam_pasal ORDER BY nomor')->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Throwable $e) {
    // tabel Fase 9 belum termigrasi — seksi tetap tampil dengan konten statis
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>RA AL-MUNAWWAROH — TK Islam Berwawasan Internasional | Tasikmalaya</title>
<meta name="description" content="Situs resmi RA AL-MUNAWWAROH, Raudhatul Athfal (TK Islam) berwawasan internasional di Kampung Gunung Guntur, Desa Padasuka, Kecamatan Sukarame, Kabupaten Tasikmalaya. Satu pintu untuk Zona Anak, Zona Guru, Zona Keluarga, dan Zona Kepala Sekolah.">
<meta name="keywords" content="RA Al Munawwaroh, Raudhatul Athfal, TK Islam, Tasikmalaya, Sukarame, Padasuka, Gunung Guntur, pendidikan anak usia dini, TK internasional">
<meta name="theme-color" content="#034C35">
<meta property="og:title" content="RA AL-MUNAWWAROH — TK Islam Berwawasan Internasional">
<meta property="og:description" content="Mesin belajar MUNAWAROH, arsitektur RAM-360, dan 99 langkah pembangunan — RA AL-MUNAWWAROH Tasikmalaya. TUNAS ISLAMI.">
<meta property="og:type" content="website">
<meta property="og:image" content="https://almunawwaroh.web.id/assets/img/logo-resmi.png">
<link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32.png">
<link rel="icon" type="image/png" sizes="192x192" href="assets/img/favicon-192.png">
<link rel="apple-touch-icon" href="assets/img/apple-touch-icon-180.png">
<link rel="stylesheet" href="assets/css/omnibrand.css">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "School",
  "name": "RA AL-MUNAWWAROH",
  "alternateName": "Raudhatul Athfal Al-Munawwaroh",
  "description": "TK Islam berwawasan internasional — TUNAS ISLAMI. Zona Anak, Zona Guru, Zona Keluarga, dan Zona Kepala Sekolah dalam satu platform.",
  "slogan": "TUNAS ISLAMI",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Kampung Gunung Guntur, Desa Padasuka",
    "addressLocality": "Kecamatan Sukarame",
    "addressRegion": "Kabupaten Tasikmalaya, Jawa Barat",
    "addressCountry": "ID"
  },
  "logo": "https://almunawwaroh.web.id/assets/img/logo-resmi.png",
  "url": "https://almunawwaroh.web.id"
}
</script>
</head>
<body>
<div class="aurora" aria-hidden="true"></div>
<div class="bintang" aria-hidden="true"></div>
<?php if ($MODE_DEMO): ?><div class="mode-demo">Mode Demo</div><?php endif; ?>

<div class="shell">

  <!-- ================= NAVBAR ================= -->
  <nav class="navbar">
    <div class="konten navbar-dalam">
      <a class="merek" href="#atas">
        <img class="logo" src="assets/img/logo-mark-transparan.png" alt="Logo resmi RA Al-Munawwaroh">
        <span>
          <b>RA AL-MUNAWWAROH</b>
          <small>TUNAS ISLAMI · TK Islam Internasional</small>
        </span>
      </a>
      <div class="menu-nav" id="menuPublik">
        <a href="#tentang">Tentang</a>
        <a href="#mesin">Mesin Belajar</a>
        <a href="#dunia">10 Sistem Dunia</a>
        <a href="#program">Program</a>
        <a href="#roadmap">Roadmap 99</a>
        <a href="#warisan">Warisan</a>
        <a href="#kontak">Kontak</a>
      </div>
      <button class="tombol tombol-utama tombol-mini" id="btnPortal">✦ Masuk Portal</button>
    </div>
  </nav>

  <?php if ($perluInstal): ?>
  <div class="konten" style="padding-top:24px">
    <div class="kaca" style="border-color:rgba(184,146,63,.6)">
      <b style="color:var(--amber)">⚠ Sistem belum terpasang.</b>
      <p style="color:var(--redup);font-size:.9rem">Buka <a href="install.php">install.php</a> satu kali untuk memasang basis data &amp; data awal.</p>
    </div>
  </div>
  <?php endif; ?>

  <!-- wadah zona interaktif (digambar app.js) -->
  <main id="tampilan" class="tampilan-publik">

    <!-- ================= HERO ================= -->
    <header class="hero" id="atas">
      <div class="konten hero-grid">
        <div>
          <span class="lencana-atas">✦ Raudhatul Athfal · Tasikmalaya, Jawa Barat</span>
          <h1>
            Merawat Manusia Hari Ini,<br>
            <span class="grad">Membangun Peradaban Esok.</span>
          </h1>
          <p class="sub">
            Selamat datang di RA AL-MUNAWWAROH — ekosistem pendidikan anak usia dini
            yang memadukan nilai Islam, kehangatan keluarga, dan teknologi cerdik.
            Satu pintu untuk murid, guru, kepala sekolah, dan keluarga.
          </p>
          <div class="hero-cta">
            <button class="tombol tombol-spektrum" id="btnPortalHero">🚀 Masuk Portal Cerdas</button>
            <a class="tombol tombol-kaca" href="#roadmap">🗺 Lihat Roadmap 99</a>
          </div>
          <div class="statistik">
            <div class="kaca"><b><?= (int)$stat['siswa'] ?></b><span>Murid Ceria</span></div>
            <div class="kaca"><b><?= (int)$stat['guru'] ?></b><span>Guru Teladan</span></div>
            <div class="kaca"><b><?= (int)$stat['materi'] ?></b><span>Materi Belajar</span></div>
            <div class="kaca"><b>☆ <?= (int)$stat['bintang'] ?></b><span>Bintang Ananda</span></div>
          </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
          <div class="orbit">
            <div class="orbit-cincin"></div>
            <div class="orbit-cincin"></div>
            <div class="orbit-cincin"></div>
            <div class="orbit-pusat"><img src="assets/img/logo-mark-transparan.png" alt="Logo resmi RA Al-Munawwaroh"></div>
            <span class="orbit-chip oc1">😇 Zona Anak</span>
            <span class="orbit-chip oc2">👩‍🏫 Zona Guru</span>
            <span class="orbit-chip oc3">👑 Zona Kepala</span>
            <span class="orbit-chip oc4">👨‍👩‍👧 Zona Keluarga</span>
            <span class="orbit-chip oc5">📖 Mesin Munawaroh</span>
          </div>
        </div>
      </div>
    </header>

    <!-- ================= TENTANG ================= -->
    <section class="seksi" id="tentang">
      <div class="konten">
        <div class="kop-judul">
          <span class="senar">Jati Diri</span>
          <h2>North Star — Kompas Peradaban Kami</h2>
          <p>Membantu setiap anak tumbuh menjadi manusia yang beriman, beradab, sehat, ingin tahu,
          mampu berpikir, kreatif, peduli, dan siap berkontribusi sesuai usianya.</p>
        </div>
        <div class="grid-3">
          <div class="kaca spektrum">
            <h3 style="margin-bottom:10px">🏫 Lembaga</h3>
            <p style="color:var(--redup);font-size:.9rem">
              <b style="color:var(--teks)">RA AL-MUNAWWAROH</b> — Raudhatul Athfal (TK Islam)
              untuk anak usia 4–6 tahun, berkhidmat dengan pendekatan <i>belajar sambil bermain</i>.
            </p>
          </div>
          <div class="kaca spektrum">
            <h3 style="margin-bottom:10px">📍 Berkedudukan</h3>
            <p style="color:var(--redup);font-size:.9rem">
              Kampung Gunung Guntur, Desa Padasuka,<br>
              Kecamatan Sukarame, Kabupaten Tasikmalaya,<br>Jawa Barat, Indonesia.
            </p>
            <p style="color:var(--cyan);font-size:.84rem;margin-top:10px">🗓 <?= e($SEKOLAH['jam']) ?></p>
          </div>
          <div class="kaca spektrum">
            <h3 style="margin-bottom:10px">🤝 Janji Inti</h3>
            <p style="color:var(--redup);font-size:.9rem">
              Teknologi membantu manusia, tidak menggantikan kehangatan.
              Data membantu keputusan, tidak mereduksi anak menjadi angka.
            </p>
          </div>
          <div class="kaca spektrum">
            <h3 style="margin-bottom:10px">✨ Prinsip Tak Tertawar</h3>
            <p style="color:var(--redup);font-size:.9rem">
              Child First · Iman, Adab, Ilmu, Ihsan, Rahmah · Human Before Digital ·
              Safeguarding by Design · Continuous Improvement.
            </p>
          </div>
          <div class="kaca spektrum">
            <h3 style="margin-bottom:10px">🧠 Arsitektur RAM-360</h3>
            <p style="color:var(--redup);font-size:.9rem">
              25 sistem operasi pendidikan (RAM-000 s.d. RAM-024) dalam satu peta induk —
              dari konstitusi nilai hingga warisan 100 tahun.
            </p>
          </div>
          <div class="kaca spektrum">
            <h3 style="margin-bottom:10px">🌍 Sumber Kebenaran</h3>
            <p style="color:var(--redup);font-size:.9rem">
              Dokumentasi induk hidup di GitHub:
              <a href="https://github.com/gunaracorp/ra-al-munawaroh-os" target="_blank" rel="noopener">ra-al-munawaroh-os</a>
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= MESIN MUNAWAROH ================= -->
    <section class="seksi" id="mesin" style="background:rgba(3,76,53,.035)">
      <div class="konten">
        <div class="kop-judul">
          <span class="senar">Mesin Pembelajaran</span>
          <h2>Siklus MUNAWAROH — 11 Denyut Belajar</h2>
          <p>Bukan skrip kaku: guru menyesuaikan ritme ini dengan usia, minat, dan respons anak.</p>
        </div>
        <div class="siklus-track" id="siklusTrack"></div>
        <div class="grid-2" style="margin-top:28px">
          <div class="kaca">
            <h3 style="margin-bottom:12px">❓ Tujuh Pertanyaan Pembuka Pikiran</h3>
            <p style="color:var(--redup);font-size:.9rem;letter-spacing:.08em;line-height:2">
              <b style="color:var(--emerald)">WHO</b> · <b style="color:var(--cyan)">WHY</b> ·
              <b style="color:var(--violet)">WHAT</b> · <b style="color:var(--amber)">HOW</b> ·
              <b style="color:var(--coral)">CAN</b> · <b style="color:var(--pink)">WHAT IF</b> ·
              <b style="color:var(--lime)">WHAT SHOULD</b>
            </p>
          </div>
          <div class="kaca">
            <h3 style="margin-bottom:12px">📈 Tangga Penguasaan</h3>
            <p style="color:var(--redup);font-size:.9rem;letter-spacing:.08em;line-height:2">
              <b style="color:var(--emerald)">KNOW</b> → <b style="color:var(--cyan)">UNDERSTAND</b> →
              <b style="color:var(--violet)">APPLY</b> → <b style="color:var(--amber)">CREATE</b> →
              <b style="color:var(--coral)">TRANSFORM</b>
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= RAM-360 ================= -->
    <section class="seksi" id="ram">
      <div class="konten">
        <div class="kop-judul">
          <span class="senar">Arsitektur</span>
          <h2>RAM-360 — 25 Sistem Operasi Pendidikan</h2>
          <p>Peta induk yang memastikan seluruh sistem saling terhubung dan dapat diwariskan.</p>
        </div>
        <div class="ram-grid" id="ramGrid"></div>
      </div>
    </section>

    <!-- ================= 10 SISTEM DUNIA ================= -->
    <section class="seksi" id="dunia" style="background:rgba(3,76,53,.035)">
      <div class="konten">
        <div class="kop-judul">
          <span class="senar">Adaptasi Global</span>
          <h2>10 Sistem Terbaik Dunia, Satu Jiwa Munawaroh</h2>
          <p>Kami belajar secara selektif dari praktik terbaik lintas negara — bukan menyalin,
          melainkan berakar pada nilai Islam dan kebutuhan anak Indonesia.</p>
        </div>
        <div class="grid-3" id="gridDunia"></div>
      </div>
    </section>

    <!-- ================= PROGRAM ================= -->
    <section class="seksi" id="program">
      <div class="konten">
        <div class="kop-judul">
          <span class="senar">Program</span>
          <h2>Dua Kelompok, Satu Perjalanan Tumbuh</h2>
        </div>
        <div class="grid-2">
          <div class="kaca spektrum">
            <span class="pil pil-hijau">Kelompok A · 4–5 Tahun</span>
            <h3 style="margin:14px 0 10px">🍇 Kelas Anggur</h3>
            <p style="color:var(--redup);font-size:.9rem">
              Fokus: pembiasaan adab, kemandirian bertahap, literasi &amp; numerasi awal
              lewat bermain, seni, dan gerak. Doa harian menjadi irama kelas.
            </p>
          </div>
          <div class="kaca spektrum">
            <span class="pil pil-biru">Kelompok B · 5–6 Tahun</span>
            <h3 style="margin:14px 0 10px">🍈 Kelas Melon</h3>
            <p style="color:var(--redup);font-size:.9rem">
              Fokus: kesiapan sekolah dasar dengan cara gembira — eksplorasi sains mini,
              proyek alam, bercerita, dan kolaborasi — transisi yang lembut, tanpa tekanan.
            </p>
          </div>
          <div class="kaca">
            <h3 style="margin-bottom:12px">⏰ Irama Hari Kami</h3>
            <table>
              <tbody>
                <tr><td>07.30</td><td>Bersalaman &amp; doa pagi</td></tr>
                <tr><td>07.45</td><td>Senam &amp; lagu ceria</td></tr>
                <tr><td>08.10</td><td>Siklus belajar tema</td></tr>
                <tr><td>09.30</td><td>Snack sehat &amp; bermain bebas</td></tr>
                <tr><td>10.30</td><td>Proyek / eksplorasi</td></tr>
                <tr><td>11.15</td><td>Refleksi, doa pulang, bersalaman</td></tr>
              </tbody>
            </table>
          </div>
          <div class="kaca">
            <h3 style="margin-bottom:12px">🧭 6 Dimensi Perkembangan (STPPA)</h3>
            <p style="color:var(--redup);font-size:.9rem;line-height:2">
              <b style="color:var(--emerald)">1.</b> Nilai Agama &amp; Moral<br>
              <b style="color:var(--cyan)">2.</b> Fisik Motorik<br>
              <b style="color:var(--violet)">3.</b> Kognitif<br>
              <b style="color:var(--amber)">4.</b> Bahasa<br>
              <b style="color:var(--coral)">5.</b> Sosial Emosional<br>
              <b style="color:var(--pink)">6.</b> Seni
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= ROADMAP ================= -->
    <section class="seksi" id="roadmap" style="background:rgba(3,76,53,.035)">
      <div class="konten">
        <div class="kop-judul">
          <span class="senar">Peta Jalan</span>
          <h2>Roadmap 99 — Diperbarui Setiap 2 Hari</h2>
          <p>Sembilan fase menuju supra-sistem generasi kedua. Dimulai 28 November 2026,
          satu langkah penyempurnaan lahir setiap dua hari.</p>
        </div>
        <?php if ($ringkas): ?>
        <div class="grid-2">
          <div class="kaca spektrum">
            <h3 style="margin-bottom:14px">🎯 Upgrade Berikutnya</h3>
            <?php if ($ringkas['berikutnya']): ?>
              <p style="font-size:1.05rem;margin-bottom:8px">
                <b style="color:var(--cyan)">Langkah #<?= (int)$ringkas['berikutnya']['id'] ?></b> —
                <?= e($ringkas['berikutnya']['judul']) ?>
              </p>
              <p style="color:var(--redup);font-size:.86rem">
                Fase: <?= e($ringkas['berikutnya']['nama_fase']) ?><br>
                Jadwal: <?= tanggal_indo($ringkas['berikutnya']['jadwal']) ?>
                <?php if (!empty($ringkas['berikutnya']['status_tampil'])): ?>
                  &middot; Status: <b style="color:var(--coral)"><?= e($ringkas['berikutnya']['status_tampil']) ?></b>
                <?php endif; ?>
              </p>
            <?php else: ?>
              <p style="color:var(--redup)">Seluruh 99 langkah telah selesai — menuju generasi kedua. ✨</p>
            <?php endif; ?>
            <p style="margin-top:16px;font-size:.86rem;color:var(--redup)">
              Progres: <b style="color:var(--emerald)"><?= (int)$ringkas['selesai'] ?></b> /
              <?= (int)$ringkas['total'] ?> langkah selesai
            </p>
            <div class="relay" style="margin-top:8px"><i style="width:<?= $ringkas['total'] ? (int)round($ringkas['selesai'] * 100 / $ringkas['total']) : 0 ?>%"></i></div>
          </div>
          <div class="kaca">
            <h3 style="margin-bottom:14px">📊 Progres per Fase</h3>
            <?php foreach ($ringkas['fase'] as $i => $f): ?>
              <div class="fase-bar">
                <div class="atas">
                  <b>Fase <?= $i + 1 ?> · <?= e($f['nama']) ?></b>
                  <span><?= (int)$f['selesai'] ?>/<?= (int)$f['total'] ?></span>
                </div>
                <div class="relay"><i style="width:<?= $f['total'] ? (int)round($f['selesai'] * 100 / $f['total']) : 0 ?>%"></i></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <p style="text-align:center;margin-top:22px">
          <button class="tombol tombol-kaca" id="btnRoadmapLengkap">📜 Buka Daftar Lengkap 99 Langkah</button>
        </p>
        <?php endif; ?>
      </div>
    </section>

    <!-- ================= BERITA ================= -->
    <?php if ($berita): ?>
    <section class="seksi" id="berita">
      <div class="konten">
        <div class="kop-judul">
          <span class="senar">Kabar Sekolah</span>
          <h2>Pengumuman Terbaru</h2>
        </div>
        <div class="grid-3">
          <?php foreach ($berita as $b): ?>
          <div class="kaca berita-kartu <?= $b['prioritas'] === 'penting' ? 'penting' : '' ?>">
            <h3><?= e($b['judul']) ?></h3>
            <p><?= e(mb_substr($b['isi'], 0, 140)) ?>…</p>
            <p class="ket">📍 <?= e($b['penulis']) ?> · <?= tanggal_indo($b['tanggal'], false) ?></p>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <!-- ================= WARISAN & REPLIKASI (Fase 9 — Roadmap #89–#99) ================= -->
    <section class="seksi" id="warisan">
      <div class="konten">
        <div class="kop-judul">
          <span class="senar">Warisan &amp; Replikasi</span>
          <h2>Arah yang Jelas, Warisan yang Nyata</h2>
          <p>Nilai yang kami jaga lintas generasi, memori lembaga yang terdokumentasi,
          dan berbagi berkualitas bagi RA lain yang ingin meniru — dengan izin dan adab.</p>
        </div>
        <div class="grid-2">
          <div class="kaca spektrum">
            <h3 style="margin-bottom:12px">📜 Piagam Warisan Digital</h3>
            <p style="color:var(--redup);font-size:.86rem;margin-bottom:12px">
              Tujuh pasal yang wajib dijaga setiap generasi pengelola — dari <i>Anak Utama</i>
              hingga <i>Berbagi &amp; Mewariskan</i>. Dokumen lengkap tersedia di sekolah.
            </p>
            <?php if ($piagamPublik): ?>
            <div style="display:flex;flex-direction:column;gap:8px">
              <?php foreach (array_slice($piagamPublik, 0, 3) as $p): ?>
              <div style="padding:10px 14px;border-radius:12px;background:rgba(7,91,63,.06);border:1px solid rgba(7,91,63,.18)">
                <b style="color:var(--amber);font-size:.85rem">Pasal <?= (int)$p['nomor'] ?> — <?= e($p['judul']) ?></b>
                <p style="color:var(--redup);font-size:.8rem;margin-top:4px"><?= e(mb_substr($p['isi'], 0, 110)) ?>…</p>
              </div>
              <?php endforeach; ?>
            </div>
            <p style="color:var(--redup);font-size:.78rem;margin-top:8px">+ <?= max(0, count($piagamPublik) - 3) ?> pasal lainnya dalam dokumen lengkap.</p>
            <?php endif; ?>
          </div>
          <div class="kaca spektrum">
            <h3 style="margin-bottom:12px">🏛 Memori Institusi — Momen Terpilih</h3>
            <?php if ($arsipPublik): ?>
              <?php foreach ($arsipPublik as $a): ?>
              <div style="padding:9px 0;border-bottom:1px dashed rgba(120,150,140,.3)">
                <b style="font-size:.87rem"><?= e($a['judul']) ?></b>
                <p style="color:var(--redup);font-size:.8rem;margin-top:3px">📅 <?= tanggal_indo($a['tanggal'], false) ?> · <?= e($a['jenis']) ?></p>
              </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p style="color:var(--redup);font-size:.85rem">Arsip momen institusi sedang disusun — catatan publik akan tayang di sini.</p>
            <?php endif; ?>
          </div>
        </div>
        <div class="grid-3" style="margin-top:22px">
          <div class="kaca">
            <h3 style="margin-bottom:10px">🎓 Jejaring Alumni</h3>
            <?php if ($alumniPublik): ?>
            <p style="color:var(--redup);font-size:.85rem;line-height:2">
              <?= implode(' · ', array_map(fn($a) => e($a['nama_anak']) . ' (' . e($a['tahun_lulus']) . ')', array_slice($alumniPublik, 0, 8))) ?><?= count($alumniPublik) > 8 ? ' …' : '' ?>
            </p>
            <p style="color:var(--redup);font-size:.78rem;margin-top:8px">Hanya alumni terverifikasi yang tayang — tanpa kontak pribadi.</p>
            <?php else: ?>
            <p style="color:var(--redup);font-size:.85rem">Keluarga besar kami sedang dibangun. Alumni RA AL-MUNAWWAROH dipersilakan mendaftar — hanya nama &amp; tahun yang tampil publik setelah diverifikasi sekolah.</p>
            <?php endif; ?>
            <button class="tombol tombol-utama tombol-mini" id="btnAlumniDaftar" style="margin-top:14px">🎓 Daftar Alumni</button>
          </div>
          <div class="kaca">
            <h3 style="margin-bottom:10px">🧳 Replikasi Berkualitas</h3>
            <p style="color:var(--redup);font-size:.85rem">
              RA lain yang ingin meniru sistem ini dapat meminta <b>paket replikasi</b>:
              peta kurikulum, bank aktivitas terkurasi, FAQ, doa, dan Piagam Warisan —
              tanpa data anak. Sistem ini punya arsitektur RAM-360 dan buku-buku induknya
              di dokumentasi terbuka.
            </p>
            <p style="color:var(--cyan);font-size:.8rem;margin-top:8px">Hubungi sekolah untuk pendampingan adopsi.</p>
          </div>
          <div class="kaca">
            <h3 style="margin-bottom:10px">🔒 Amanah Data</h3>
            <p style="color:var(--redup);font-size:.85rem">
              Data milik sekolah: bisa diekspor penuh kapan saja (Roadmap #89),
              dijaga enkripsi AES-256, jejak audit penuh, dan penilaian mutu kuartalan (Roadmap #96).
              Statistik agregat untuk mitra terpilih tersedia lewat API resmi (#95).
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= KONTAK / PPDB ================= -->
    <section class="seksi" id="kontak" style="background:rgba(3,76,53,.035)">
      <div class="konten">
        <div class="kop-judul">
          <span class="senar">Bergabung</span>
          <h2>Pendaftaran &amp; Kunjungan</h2>
          <p>Kami menampung kuota terbatas agar setiap anak benar-benar dikenali namanya —
          daftar sekarang bisa dari rumah.</p>
        </div>
        <div class="grid-2">
          <div class="kaca spektrum">
            <h3 style="margin-bottom:12px">📝 PPDB 2027/2028</h3>
            <p style="color:var(--redup);font-size:.9rem;margin-bottom:14px">
              Gelombang 1: <b style="color:var(--emerald)">1 Desember 2026</b> — kuota terbatas.
              Usia Kelompok A: 4 tahun per 1 Oktober 2027; Kelompok B: 5 tahun.
            </p>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
              <button class="tombol tombol-utama" id="btnPpdbDaftar">🚀 Daftar Online Sekarang</button>
              <button class="tombol tombol-kaca" id="btnPpdbLacak">🔎 Lacak Status</button>
            </div>
            <ul style="color:var(--redup);font-size:.88rem;line-height:2">
              <li>✅ Formulir online ±3 menit, tanpa antre ke kantor</li>
              <li>✅ Nomor pendaftaran untuk melacak status kapan saja</li>
              <li>✅ Fotokopi akta kelahiran &amp; Kartu Keluarga saat verifikasi</li>
              <li>✅ Anak hadir bersama wali untuk berkenalan</li>
            </ul>
          </div>
          <div class="kaca">
            <h3 style="margin-bottom:12px">📮 Hubungi Kami</h3>
            <p style="color:var(--redup);font-size:.9rem;line-height:2">
              <b style="color:var(--teks)">RA AL-MUNAWWAROH</b><br>
              Kampung Gunung Guntur, Desa Padasuka,<br>
              Kec. Sukarame, Kab. Tasikmalaya, Jawa Barat<br><br>
              🕗 <?= e($SEKOLAH['jam']) ?><br>
              🌐 <?= e($SEKOLAH['domain']) ?>
            </p>
          </div>
        </div>
      </div>
    </section>
    <section class="seksi" id="privasi">
      <div class="konten">
        <div class="kop-judul">
          <span class="senar">Amanah</span>
          <h2>🔒 Kebijakan Privasi &amp; Perlindungan Data Anak</h2>
          <p>Data anak adalah amanah yang kami jaga sepenuh hati — berikut cara kami mengelolanya.</p>
        </div>
        <div class="grid-2">
          <div class="kaca">
            <h3 style="margin-bottom:12px">📦 Data yang Kami Simpan</h3>
            <p style="color:var(--redup);font-size:.88rem;line-height:1.9">
              <b style="color:var(--teks)">Saat mendaftar (PPDB):</b> nama anak, tanggal lahir, kelompok usia,
              nama &amp; hubungan wali, nomor telepon, dan alamat.<br>
              <b style="color:var(--teks)">Selama belajar:</b> kehadiran, bintang &amp; capaian bermain,
              catatan perkembangan guru (6 dimensi STPPA), karya, dan pesan guru–keluarga.<br>
              <b style="color:var(--teks)">Portal Keluarga:</b> diakses dengan kode rahasia 6 karakter
              yang hanya diberikan kepada wali terdaftar.
            </p>
          </div>
          <div class="kaca">
            <h3 style="margin-bottom:12px">🛡 Cara Kami Menjaganya</h3>
            <p style="color:var(--redup);font-size:.88rem;line-height:1.9">
              ✔ Kontak pendaftar <b style="color:var(--teks)">tersimpan terenkripsi</b> (AES-256) di basis data.<br>
              ✔ Akun staf dilindungi <b style="color:var(--teks)">login berlapis (2FA)</b> dan pembatas percobaan.<br>
              ✔ <b style="color:var(--teks)">Jejak audit</b>: setiap perubahan data tercatat — siapa, kapan, apa.<br>
              ✔ <b style="color:var(--teks)">Backup harian</b> terkompresi + HTTPS penuh dengan header keamanan modern.
            </p>
          </div>
          <div class="kaca">
            <h3 style="margin-bottom:12px">🚫 Yang Tidak Kami Lakukan</h3>
            <p style="color:var(--redup);font-size:.88rem;line-height:1.9">
              ✘ Tidak menjual, membagikan, atau menyerahkan data anak ke pihak ketiga mana pun.<br>
              ✘ Tidak menayangkan foto/karya anak di situs publik tanpa izin tertulis keluarga —
              sejak v1.8.0 setiap persetujuan tercatat resmi per anak.<br>
              ✘ Chatbot PPDB tidak menyimpan percakapan maupun data pribadi.<br>
              ✘ Tidak memakai layanan pelacak pihak luar (tanpa Google Analytics, tanpa pixel iklan).
            </p>
          </div>
          <div class="kaca">
            <h3 style="margin-bottom:12px">⚖ Hak Keluarga &amp; Masa Simpan</h3>
            <p style="color:var(--redup);font-size:.88rem;line-height:1.9">
              <b style="color:var(--teks)">Retensi:</b> data disimpan selama anak aktif + arsip 3 tahun
              untuk laporan lembaga; setelah itu dianonimkan.<br>
              <b style="color:var(--teks)">Hak Anda:</b> meminta salinan, koreksi, penarikan persetujuan,
              hingga penghapusan (anonimisasi) data anak — sampaikan ke kepala sekolah,
              diproses maksimal 7 hari kerja dan dicatat di jejak audit.<br>
              <b style="color:var(--teks)">Kejadian:</b> bila terjadi gangguan keamanan, kami
              menindaklanjuti sesuai SOP-INSIDEN-KEAMANAN dan memberi tahu keluarga terdampak.
            </p>
          </div>
        </div>
        <p style="text-align:center;color:var(--redup);font-size:.8rem;margin-top:18px">
          Pertanyaan atau permintaan terkait data anak? Hubungi kantor sekolah pada jam layanan —
          kami terbuka dan siap menjelaskan. Kebijakan ini berlaku sejak 13 Desember 2026 (v1.8.0).
        </p>
      </div>
    </section>
  </main>

  <!-- ================= FOOTER ================= -->
  <footer class="kaki">
    <div class="konten">
      <div class="kaki-grid">
        <div>
          <img class="kaki-logo" src="assets/img/logo-putih.png" alt="Logo resmi RA AL-MUNAWWAROH — seal emerald-gold, TUNAS ISLAMI">
          <h4>RA AL-MUNAWWAROH</h4>
          <p>Raudhatul Athfal — ekosistem pendidikan anak usia dini berbasis Islam,
          berkelas dunia, berorientasi masa depan. Arah yang jelas, anak yang dimuliakan,
          ilmu yang dihidupkan, peradaban yang dibangun.</p>
        </div>
        <div>
          <h4>Navigasi</h4>
          <ul>
            <li><a href="#tentang">Tentang Kami</a></li>
            <li><a href="#mesin">Mesin Munawaroh</a></li>
            <li><a href="#program">Program &amp; Kelas</a></li>
            <li><a href="#roadmap">Roadmap 99</a></li>
            <li><a href="#warisan">Warisan &amp; Replikasi</a></li>
            <li><a href="#kontak">PPDB &amp; Kontak</a></li>
            <li><a href="#privasi">Kebijakan Privasi</a></li>
          </ul>
        </div>
        <div>
          <h4>Alamat</h4>
          <p>Kampung Gunung Guntur, Desa Padasuka,<br>
          Kecamatan Sukarame, Kabupaten Tasikmalaya,<br>Jawa Barat, Indonesia<br><br>
          <?= e($SEKOLAH['jam']) ?></p>
        </div>
      </div>
      <div class="kaki-credit">
        <span>Design by <b>Digiman.id — PT Digital Bisnis Manajemen</b></span>
        <span>Licensing by <b>PT Top Konsultan Internasional</b> — <a href="https://pusatperizinan.com" target="_blank" rel="noopener">pusatperizinan.com</a></span>
        <span>Hosting &amp; Domain by <b>Juragan Website</b> — <a href="https://juraganwebsite.web.id" target="_blank" rel="noopener">juraganwebsite.web.id</a></span>
        <span>© 2026 RA AL-MUNAWWAROH · Nama resmi: <b>RA ALMUNAWWAROH</b></span>
      </div>
    </div>
  </footer>
</div>

<!-- wadah modal -->
<div id="modalWadah"></div>
<!-- wadah toast -->
<div id="toastWadah"></div>

<script>
window.RA_INISIAL = {
  perluInstal: <?= $perluInstal ? 'true' : 'false' ?>,
  modeDemo: <?= $MODE_DEMO ? 'true' : 'false' ?>,
  hariIni: '<?= hari_ini() ?>',
  sekolah: <?= json_encode($SEKOLAH, JSON_UNESCAPED_UNICODE) ?>
};
</script>
<script src="assets/js/app.js"></script>
</body>
</html>
