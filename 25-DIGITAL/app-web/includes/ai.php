<?php
/**
 * RA AL-MUNAWWAROH OS — MESIN MUNAWAROH AI
 * Fase 7 — Roadmap #67–#77 "AI Pendamping".
 * -------------------------------------------------------------
 * Pendamping cerdas untuk ORANG DEWASA (guru, kepala sekolah,
 * keluarga, calon keluarga PPDB) — BUKAN pengganti relasi manusia.
 *
 * Prinsip kunci (Piagam AI Etis, Roadmap #76):
 *   1. Manusia tetap pengambil keputusan; AI hanya penyusun draf.
 *   2. Seluruh kecerdasan berjalan LOKAL di server sekolah —
 *      tanpa API pihak ketiga, tanpa data anak keluar sekolah.
 *   3. Setiap keluaran yang akan tayang harus lewat gerbang
 *      review manusia (Roadmap #74, tabel `ai_keluaran`).
 *
 * Teknik: heuristik NLP ringan (normalisasi teks, pemecah token,
 * skor kecocokan kata kunci, komposisi narasi bertemplat dengan
 * variasi deterministik). Tanpa dependensi, tanpa composer —
 * murni PHP untuk shared hosting cPanel.
 */

declare(strict_types=1);

// =====================================================
//          PIAGAM AI ETIS (Roadmap #76)
// =====================================================

/** Enam pasal Piagam AI Etis RA AL-MUNAWWAROH. */
function piagam_ai_etis(): array
{
    return [
        ['nomor' => 1, 'judul' => 'Manusia Pengambil Keputusan', 'isi' => 'AI hanya menyusun draf. Guru, kepala sekolah, dan keluarga selalu menyunting, memeriksa, dan menyetujui sebelum apa pun tersimpan atau tayang.'],
        ['nomor' => 2, 'judul' => 'Data Anak Tak Pernah Keluar Sekolah', 'isi' => 'Seluruh kecerdasan berjalan lokal di server sekolah. Tidak ada kiriman data anak ke layanan pihak ketiga — bekerja offline, aman di shared hosting.'],
        ['nomor' => 3, 'judul' => 'Tanpa Label pada Anak', 'isi' => 'Sinyal dini selalu berbahasa dukungan yang lembut. Kata penilaian negatif terhadap anak dilarang dalam seluruh keluaran AI.'],
        ['nomor' => 4, 'judul' => 'Digital Seimbang', 'isi' => 'AI tidak menggantikan relasi hangat guru dan keluarga. Waktu layar anak tetap dibatasi; bermain nyata tetap mesin utama belajar.'],
        ['nomor' => 5, 'judul' => 'Transparan & Dapat Ditinjau', 'isi' => 'Setiap keluaran AI tercatat pada papan review. Konten yang akan tayang wajib lewat gerbang persetujuan manusia dan audit berkala.'],
        ['nomor' => 6, 'judul' => 'Privasi & Minimisasi Data', 'isi' => 'Hanya data minimum yang diproses untuk setiap fitur. Keluaran AI tidak menyimpan data sensitif anak (kontak, alamat, dokumen).'],
    ];
}

// =====================================================
//          KATA & TEKS DASAR
// =====================================================

/** Kata henti bahasa Indonesia (diabaikan pencocokan). */
const AI_STOPWORD = [
    'yang', 'untuk', 'dengan', 'pada', 'adalah', 'itu', 'ini', 'dan', 'atau', 'juga',
    'dari', 'ke', 'di', 'apa', 'bagaimana', 'kapan', 'dimana', 'siapa',
    'apakah', 'kenapa', 'mengapa', 'boleh', 'bisa', 'akan', 'sudah',
    'belum', 'tidak', 'bukan', 'kalau', 'jika', 'ada', 'para', 'saya', 'kami', 'kita',
    'anda', 'nya', 'lagi', 'saja', 'masih', 'semua', 'hanya', 'lebih', 'paling', 'ya',
    'berapa', 'berapaannya', 'tolong', 'mohon', 'dapat', 'banyak', 'tahu', 'buat',
];

/** Normalisasi teks: huruf kecil, tanpa tanda baca, spasi tunggal. */
function ai_norm(string $teks): string
{
    $t = mb_strtolower(trim($teks), 'UTF-8');
    $t = preg_replace('/[^a-z0-9\s\p{L}]/u', ' ', $t) ?? $t;
    $t = preg_replace('/\s+/u', ' ', $t) ?? $t;
    return trim($t);
}

/** Token bermakna: buang stopword & kata pendek. */
function ai_token(string $teks): array
{
    $kata = explode(' ', ai_norm($teks));
    $hasil = [];
    foreach ($kata as $k) {
        if (mb_strlen($k) < 3 || in_array($k, AI_STOPWORD, true)) continue;
        $hasil[] = $k;
    }
    return $hasil;
}

/** Variasi deterministik: pilih satu templat (string atau larik) berdasar benih. */
function ai_variasi(array $templat, string $benih): mixed
{
    return $templat[crc32($benih) % max(1, count($templat))];
}

// =====================================================
//          FAQ PINTAR (Roadmap #69) & CHATBOT PPDB (Roadmap #72)
// =====================================================

const KATEGORI_FAQ = ['PPDB', 'Sekolah', 'Keluarga', 'Kesehatan'];

/**
 * Cocokkan pertanyaan bebas ke basis FAQ terkurasi.
 * Skor: kata kunci utuh terkandung = 3, tumpang-tindih token = 1.
 * @return array daftar {id, kategori, pertanyaan, jawaban, skor, persen}
 */
function ai_cocokkan_faq(PDO $pdo, string $pertanyaan, ?array $kategori = null, int $batas = 3): array
{
    $baris = $pdo->query('SELECT id, kategori, pertanyaan, jawaban, kata_kunci FROM faq')->fetchAll(PDO::FETCH_ASSOC);

    $tanya = ai_norm($pertanyaan);
    $token = ai_token($pertanyaan);
    if ($tanya === '' || !$token) return [];

    $hasil = [];
    $normDitanya = ' ' . $tanya . ' ';
    foreach ($baris as $r) {
        if ($kategori && $kategori !== [] && !in_array($r['kategori'], $kategori, true)) continue;
        $skor = 0;
        foreach (array_filter(array_map('trim', explode(',', (string)$r['kata_kunci']))) as $kunci) {
            // kata kunci utuh (batas kata) agar tidak menangkap potongan kata lain
            if ($kunci !== '' && str_contains($normDitanya, ' ' . ai_norm($kunci) . ' ')) $skor += 3;
        }
        $skor += min(3, count(array_intersect($token, ai_token($r['pertanyaan'] . ' ' . $r['kata_kunci']))));
        if ($skor >= 2) {
            $hasil[] = ['id' => $r['id'], 'kategori' => $r['kategori'], 'pertanyaan' => $r['pertanyaan'], 'jawaban' => $r['jawaban'], 'skor' => $skor];
        }
    }
    usort($hasil, static fn(array $a, array $b): int => $b['skor'] <=> $a['skor']);
    $hasil = array_slice($hasil, 0, max(1, $batas));
    $maks = max(1, count($hasil) > 0 ? max(array_column($hasil, 'skor')) : 1);
    foreach ($hasil as &$h) {
        $h['persen'] = min(99, (int)round($h['skor'] * 100 / $maks));
    }
    unset($h);
    return $hasil;
}

/** Pertanyaan contoh untuk chip antarmuka (dari FAQ, kategori bebas). */
function ai_saran_faq(PDO $pdo, ?array $kategori = null, int $batas = 3): array
{
    if ($kategori && $kategori !== []) {
        $marks = implode(',', array_fill(0, count($kategori), '?'));
        $q = $pdo->prepare("SELECT pertanyaan FROM faq WHERE kategori IN ($marks) ORDER BY urutan, kategori LIMIT " . (int)$batas);
        $q->execute($kategori);
        return $q->fetchAll(PDO::FETCH_COLUMN);
    }
    return $pdo->query('SELECT pertanyaan FROM faq ORDER BY urutan, kategori LIMIT ' . (int)$batas)->fetchAll(PDO::FETCH_COLUMN);
}

/** Info PPDB baku — selaras dengan halaman publik. */
const PPDB_INFO = [
    'gelombang' => 'Gelombang 1 dibuka mulai 1 Desember 2026 dengan kuota terbatas agar setiap anak benar-benar dikenali namanya.',
    'usia'      => 'Usia pendaftaran: Kelompok A minimal 4 tahun per 1 Oktober 2027; Kelompok B minimal 5 tahun per 1 Oktober 2027.',
    'dokumen'   => 'Dokumen yang dibawa saat verifikasi: fotokopi akta kelahiran dan Kartu Keluarga. Tidak perlu dibawa saat mengisi formulir online.',
    'kontak'    => 'Sekolah berada di Kampung Gunung Guntur, Desa Padasuka, Kec. Sukarame, Kab. Tasikmalaya, layar Senin–Jumat pukul 07.30–11.30 WIB.',
];

/**
 * Aturan maksud (intent) chatbot PPDB — disusun saat runtime agar
 * jawaban selalu berasal dari satu sumber kebenaran (PPDB_INFO).
 * @return array daftar [nama, kata_kunci, jawaban]
 */
function ppdb_intent(): array
{
    return [
        ['cara_daftar', 'daftar,mendaftar,pendaftaran,formulir,gabung',
            'Pendaftaran lewat tombol "Daftar Online Sekarang" di halaman ini: isi nama anak, data wali, dan kontak — sekitar 3 menit. ' . PPDB_INFO['dokumen']],
        ['syarat_usia', 'usia,umur,syarat,usianya,kelompok',
            PPDB_INFO['usia']],
        ['dokumen', 'dokumen,akta,berkas,lampiran,kartu keluarga',
            PPDB_INFO['dokumen']],
        ['jadwal', 'jadwal,kapan,gelombang,tanggal,deadline,kuota',
            PPDB_INFO['gelombang'] . ' ' . PPDB_INFO['usia']],
        ['lacak', 'lacak,status,nomor pendaftaran,diterima',
            'Setelah formulir terkirim, catat nomor pendaftaran Anda (contoh: PPDB-2027-001). Klik tombol "Lacak Status" di halaman PPDB, masukkan nomor itu, dan status terbaru akan tampil kapan saja.'],
        ['lokasi', 'lokasi,alamat,dimana,arah,kampus,tempat',
            PPDB_INFO['kontak']],
        ['program', 'kurikulum,pelajaran,metode,program,pembelajaran',
            'Kami memakai pendekatan belajar sambil bermain dengan 6 dimensi perkembangan STPPA (agama-moral, fisik motorik, kognitif, bahasa, sosial emosional, seni). Kelas Anggur untuk usia 4–5 tahun dan kelas Melon untuk usia 5–6 tahun, dengan bank 100+ aktivitas terkurasi pakar PAUD.'],
        ['kontak', 'kontak,telepon,hubungi,whatsapp',
            'Silakan datang atau menghubungi sekolah pada jam layar. ' . PPDB_INFO['kontak']],
    ];
}

/**
 * Jawab pertanyaan calon keluarga (Roadmap #72 — Chatbot PPDB 24/7).
 * Urutan: aturan maksud → FAQ terkurasi (kategori PPDB) → jawaban
 * fallback yang sopan dengan arahan kontak manusia.
 * @return array{jawaban:string,sumber:string,cocok:array,saran:array}
 */
function ai_chatbot_ppdb(PDO $pdo, string $teks): array
{
    $token = ai_token($teks);
    $norm = ai_norm($teks);

    // 1) aturan maksud — kata kunci utuh + ambang ketat agar presisi
    $normDitanya = ' ' . $norm . ' ';
    $terbaik = null;
    $skorTerbaik = 0;
    foreach (ppdb_intent() as $i) {
        $skor = 0;
        foreach (array_map('trim', explode(',', $i[1])) as $kunci) {
            if ($kunci !== '' && str_contains($normDitanya, ' ' . ai_norm($kunci) . ' ')) $skor += 2;
        }
        $skor += min(2, count(array_intersect($token, ai_token($i[1]))));
        if ($skor > $skorTerbaik) {
            $skorTerbaik = $skor;
            $terbaik = $i;
        }
    }

    // 2) FAQ terkurasi (PPDB + info sekolah umum; selalu dihitung untuk chip saran)
    $faq = ai_cocokkan_faq($pdo, $teks, ['PPDB', 'Sekolah'], 3);
    $saran = array_slice(array_column($faq, 'pertanyaan'), 0, 3);
    if (!$saran) $saran = ai_saran_faq($pdo, ['PPDB'], 3);

    if ($terbaik && $skorTerbaik >= 3) {
        return ['jawaban' => $terbaik[2], 'sumber' => 'aturan', 'cocok' => [], 'saran' => $saran];
    }
    if ($faq) {
        return [
            'jawaban' => $faq[0]['jawaban'],
            'sumber'  => 'faq',
            'cocok'   => array_map(static fn(array $f): array => ['pertanyaan' => $f['pertanyaan'], 'persen' => $f['persen']], $faq),
            'saran'   => $saran,
        ];
    }

    // 3) fallback manusia (Piagam Pasal 1: keputusan penting pada manusia)
    return [
        'jawaban' => 'Maaf, pertanyaan ini di luar peta pengetahuan pendamping AI. Untuk jawaban pasti, silakan hubungi sekolah pada jam layar (Senin–Jumat, 07.30–11.30 WIB) atau datang langsung ke alamat sekolah. Kami selalu memilih manusia untuk keputusan penting. 😊',
        'sumber'  => 'fallback',
        'cocok'   => [],
        'saran'   => $saran,
    ];
}

// =====================================================
//          ASISTEN JURNAL GURU (Roadmap #67)
// =====================================================

/** Saran tindak lanjut per dimensi STPPA (bahasa lembut). */
const AI_TINDAK_LANJUT = [
    'Nilai Agama & Moral' => 'Guru akan terus mengajak Ananda membiasakan doa dan akhlak baik melalui keteladanan harian serta cerita nabi.',
    'Fisik Motorik'       => 'Kegiatan gerak dan permainan kasar akan ditingkatkan bertahap sambil memantau kenyamanan Ananda.',
    'Kognitif'            => 'Guru memberi tantangan bermain bermuatan pola, bentuk, dan kegunaan benda sesuai tahap perkembangan Ananda.',
    'Bahasa'              => 'Ananda akan semakin sering diberi kesempatan bercerita dan menjawab pertanyaan terbuka di lingkar pagi.',
    'Sosial Emosional'    => 'Guru mendampingi Ananda membangun kesabaran bergilir dan kepedulian kepada teman melalui permainan berpasangan.',
    'Seni'                => 'Ananda diberi ruang ekspresi lebih luas lewat karya bebas dan apresiasi jujur atas hasil kerjanya.',
];

/**
 * Susun draf catatan observasi dari poin-poin guru (Roadmap #67).
 * Guru menulis poin kasar; mesin menenunnya menjadi narasi utuh yang
 * WAJIB disunting guru sebelum tersimpan (human-in-the-loop).
 */
function ai_draf_observasi(string $nama, string $dimensi, string $poin, string $kelas): string
{
    $potongan = preg_split('/[\n;]+|\.\s+/', trim($poin)) ?: [];
    $poinList = [];
    foreach ($potongan as $p) {
        $p = trim((string)$p, " \t\n\r\0\x0B,.-");
        if (mb_strlen($p) >= 3) $poinList[] = $p;
        if (count($poinList) >= 8) break;
    }
    if (!$poinList) return '';

    $nama = trim($nama) !== '' ? trim($nama) : 'Ananda';
    $benih = $nama . $dimensi . $poin;

    $pembuka = ai_variasi([
        "Pada kegiatan hari ini, Ananda {$nama} menunjukkan perkembangan pada aspek {$dimensi} di kelas {$kelas}.",
        "Ananda {$nama} tampil aktif mengikuti kegiatan bermuatan {$dimensi} di kelas {$kelas}.",
        "Hari ini Ananda {$nama} mengikuti kegiatan dengan antusias pada aspek {$dimensi}.",
    ], $benih . 'p');

    $poinList = array_map(static fn(string $p): string => mb_strtolower(mb_substr($p, 0, 1)) . mb_substr($p, 1), $poinList);
    $penghubung = ai_variasi([
        [' Terlihat ketika ', '; juga ', '; bahkan ', '.'],
        [' Ananda terlihat ', '; di samping itu ', '; lalu ', '.'],
        [' Catatan guru: ', '; selain itu ', '; dan ', '.'],
    ], $benih . 'g');
    [$u1, $u2, $u3, $akhir] = $penghubung;
    $tengah = '';
    $n = count($poinList);
    if ($n === 1) {
        $tengah = $u1 . $poinList[0] . $akhir;
    } elseif ($n === 2) {
        $tengah = $u1 . $poinList[0] . $u2 . $poinList[1] . $akhir;
    } else {
        $tengah = $u1 . $poinList[0];
        for ($i = 1; $i < $n - 1; $i++) {
            $tengah .= $u2 . $poinList[$i];
        }
        $tengah .= $u3 . $poinList[$n - 1] . $akhir;
    }

    $penutup = AI_TINDAK_LANJUT[$dimensi]
        ?? 'Guru menyusun kegiatan penguatan sesuai tahap perkembangan Ananda dan memantau kemajuannya mingguan.';

    return $pembuka . $tengah . ' ' . $penutup;
}

// =====================================================
//          RINGKASAN LAPORAN OTOMATIS (Roadmap #68)
// =====================================================

/**
 * Ringkasan mingguan kelas dalam TIGA kalimat (Roadmap #68).
 * Data hidup: kehadiran, observasi, karya, capaian bermain 5 hari
 * sekolah terakhir. Keluaran berstatus DRAF — wajib lewat gerbang
 * review (Roadmap #74) sebelum tayang di Zona Keluarga.
 * @return array{teks:string,angka:array,rentang:array}
 */
function ai_ringkasan_mingguan(PDO $pdo, string $kelas): array
{
    $hari = hari_sekolah(5);
    $mulai = $hari[0];
    $selesai = $hari[count($hari) - 1];

    $q = $pdo->prepare('SELECT id FROM siswa WHERE kelas = ? AND aktif = 1');
    $q->execute([$kelas]);
    $ids = $q->fetchAll(PDO::FETCH_COLUMN);
    $nSiswa = count($ids);

    $angka = ['siswa' => $nSiswa, 'hadir_persen' => 0, 'observasi' => 0, 'karya' => 0, 'bintang' => 0, 'top_aktivitas' => '', 'top_sumber' => ''];
    if (!$ids) {
        return ['teks' => 'Belum ada anak aktif pada kelas ' . $kelas . '.', 'angka' => $angka, 'rentang' => ['mulai' => $mulai, 'selesai' => $selesai]];
    }

    $marks = implode(',', array_fill(0, $nSiswa, '?'));

    // kehadiran
    $q = $pdo->prepare("SELECT status, COUNT(*) n FROM absensi WHERE siswa_id IN ($marks) AND tanggal BETWEEN ? AND ? GROUP BY status");
    $q->execute(array_merge($ids, [$mulai, $selesai]));
    $hadirTotal = 0;
    $semuaTotal = 0;
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $semuaTotal += (int)$r['n'];
        if ($r['status'] === 'HADIR') $hadirTotal = (int)$r['n'];
    }
    $angka['hadir_persen'] = $semuaTotal > 0 ? (int)round($hadirTotal * 100 / $semuaTotal) : 0;

    // observasi & bintang observasi
    $q = $pdo->prepare("SELECT COUNT(*) n, COALESCE(SUM(bintang),0) b FROM observasi WHERE siswa_id IN ($marks) AND tanggal BETWEEN ? AND ?");
    $q->execute(array_merge($ids, [$mulai, $selesai]));
    $row = $q->fetch(PDO::FETCH_ASSOC) ?: [];
    $angka['observasi'] = (int)($row['n'] ?? 0);
    $angka['bintang'] += (int)($row['b'] ?? 0);

    // karya disetujui
    $q = $pdo->prepare("SELECT COUNT(*) n FROM karya WHERE siswa_id IN ($marks) AND status = 'DISETUJUI' AND tanggal BETWEEN ? AND ?");
    $q->execute(array_merge($ids, [$mulai, $selesai]));
    $angka['karya'] = (int)$q->fetchColumn();

    // capaian bermain + aktivitas terpopuler
    $q = $pdo->prepare("SELECT judul, sumber, COALESCE(SUM(bintang),0) b, COUNT(*) n FROM capaian_bermain
        WHERE siswa_id IN ($marks) AND tanggal BETWEEN ? AND ? GROUP BY judul, sumber ORDER BY n DESC, b DESC LIMIT 1");
    $q->execute(array_merge($ids, [$mulai, $selesai]));
    if ($top = $q->fetch(PDO::FETCH_ASSOC)) {
        $angka['top_aktivitas'] = (string)$top['judul'];
        $angka['top_sumber'] = (string)$top['sumber'];
        $angka['bintang'] += (int)$top['b'];
    }

    $sumberLabel = [
        'EBOOK' => 'e-book cerita', 'KISAH' => 'kisah nabi', 'ADAB' => 'latihan adab', 'SAINS' => 'eksperimen sains',
        'LAGU' => 'lagu & gerak', 'AKTIVITAS' => 'aktivitas bermain', 'KEBUN' => 'kebun sekolah', 'GAME' => 'permainan ceria', 'DOA' => 'misi doa',
    ];
    $topTeks = $angka['top_aktivitas'] !== ''
        ? '"' . $angka['top_aktivitas'] . '"'
        : 'kerjasama bermain di kelas';
    $topSumber = $sumberLabel[$angka['top_sumber']] ?? 'kegiatan bermain';

    $kalimat1 = "Selama lima hari sekolah terakhir, kehadiran kelas {$kelas} mencapai {$angka['hadir_persen']}% dengan {$angka['siswa']} anak aktif belajar.";
    $kalimat2 = "Puncak belajar minggu ini adalah {$topTeks} dari jalur {$topSumber}, ditopang {$angka['observasi']} catatan observasi guru dan {$angka['karya']} karya anak yang terbit dengan total {$angka['bintang']} bintang bermain.";
    $kalimat3 = ai_variasi([
        'Keluarga dapat melanjutkan semangat ini lewat aktivitas rumah pilihan di Zona Keluarga dan bercerita bersama Ananda di rumah.',
        'Ajak Ananda bercerita di rumah tentang kegiatan favoritnya minggu ini — cerita kecil menumbuhkan rasa percaya diri.',
        'Semangat belajar kelas ' . $kelas . ' minggu ini patut dirayakan; pujian jujur dari keluarga membuatnya kian menyala.',
    ], $kelas . $selesai);

    return ['teks' => $kalimat1 . ' ' . $kalimat2 . ' ' . $kalimat3, 'angka' => $angka, 'rentang' => ['mulai' => $mulai, 'selesai' => $selesai]];
}

// =====================================================
//          REKOMENDASI AKTIVITAS PERSONAL (Roadmap #70)
// =====================================================

/**
 * Saran aktivitas personal per anak (Roadmap #70).
 * Analisis: dimensi STPPA yang masih BB/MB (perlu rangsangan) + minat
 * dari jejak capaian bermain → padankan dengan bank aktivitas
 * terkurasi sesuai kelompok usia. Tanpa label negatif.
 * @return array{fokus:array,minat:string,rekomendasi:array}
 */
function ai_rekomendasi_aktivitas(PDO $pdo, string $siswaId): array
{
    $q = $pdo->prepare('SELECT id, nama, kelompok, kelas FROM siswa WHERE id = ? AND aktif = 1');
    $q->execute([$siswaId]);
    $s = $q->fetch(PDO::FETCH_ASSOC);
    if (!$s) gagal('Ananda tidak ditemukan.');

    $mulai = tambah_hari(hari_ini(), -60);
    $capaian = capaian_siswa($pdo, $siswaId, $mulai, hari_ini());

    // dimensi fokus: mode BB/MB, lalu yang belum teramati
    $perluRangsangan = [];
    $belumTeramati = [];
    foreach ($capaian as $dimensi => $c) {
        if ($c['mode'] === 'BB' || $c['mode'] === 'MB') $perluRangsangan[] = $dimensi;
        if ($c['jumlah'] === 0) $belumTeramati[] = $dimensi;
    }
    $fokus = array_slice(array_merge($perluRangsangan, $belumTeramati), 0, 3);

    // minat dari jejak bermain 30 hari
    $q = $pdo->prepare('SELECT sumber, COUNT(*) n FROM capaian_bermain WHERE siswa_id = ? AND tanggal >= ? GROUP BY sumber ORDER BY n DESC LIMIT 1');
    $q->execute([$siswaId, tambah_hari(hari_ini(), -30)]);
    $minatRow = $q->fetch(PDO::FETCH_ASSOC);
    $minatLabel = [
        'SAINS' => 'eksperimen sains', 'LAGU' => 'lagu & gerak', 'EBOOK' => 'cerita & e-book',
        'KISAH' => 'kisah para nabi', 'ADAB' => 'latihan adab', 'AKTIVITAS' => 'aktivitas bermain',
        'KEBUN' => 'kebun sekolah', 'GAME' => 'permainan digital', 'DOA' => 'misi doa',
    ][$minatRow['sumber'] ?? ''] ?? 'kegiatan bermain klasik';

    $rekomendasi = [];
    $dipakai = [];
    foreach ($fokus as $dimensi) {
        $q = $pdo->prepare("SELECT judul, emoji, kategori, dimensi, tingkat, langkah FROM aktivitas
            WHERE kurasi = 'DIKURASI' AND dimensi = ? AND (LOWER(kelompok) = 'semua' OR UPPER(kelompok) = ?)
            ORDER BY CASE WHEN tingkat <= 2 THEN 0 ELSE 1 END, tingkat LIMIT 2");
        $q->execute([$dimensi, strtoupper((string)$s['kelompok'])]);
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $a) {
            if (isset($dipakai[$a['judul']]) || count($rekomendasi) >= 4) continue;
            $dipakai[$a['judul']] = true;
            $alasan = "Menguatkan aspek {$a['dimensi']} yang sedang menjadi fokus pendampingan";
            if ($minatRow) $alasan .= ' dan menyambung minat Ananda pada ' . $minatLabel;
            $rekomendasi[] = $a + ['alasan' => $alasan . '.', 'tingkat_info' => label_tingkat((int)$a['tingkat'])];
        }
        if (count($rekomendasi) >= 4) break;
    }

    return ['fokus' => $fokus, 'minat' => $minatLabel, 'rekomendasi' => $rekomendasi];
}

// =====================================================
//          SINYAL DINI LEMBUT (Roadmap #71)
// =====================================================

/** Kata terlarang pada keluaran AI — pemeriksaan Piagam Pasal 3. */
const AI_KATA_TERLARANG = ['bodoh', 'dungu', 'nakal', 'malas', 'pemalas', 'gagal total', 'terburuk', 'payah'];

/**
 * Sinyal dukungan dini per kelas (Roadmap #71) — tanpa melabeli anak.
 * Tiga pemeriksaan lembut per anak: kehadiran, perkembangan, keterlibatan.
 * @return array{kelas:string,sinyal:array,tanpa_sinyal:int}
 */
function ai_sinyal_dini(PDO $pdo, string $kelas): array
{
    $q = $pdo->prepare('SELECT id, nama, emoji FROM siswa WHERE kelas = ? AND aktif = 1 ORDER BY nama');
    $q->execute([$kelas]);
    $siswa = $q->fetchAll(PDO::FETCH_ASSOC);
    $hasil = [];
    $tanpaSinyal = 0;

    foreach ($siswa as $s) {
        $sid = $s['id'];
        $sinyal = [];

        // 1) kehadiran 15 hari sekolah terakhir
        $hari15 = hari_sekolah(15);
        $q = $pdo->prepare('SELECT status, COUNT(*) n FROM absensi WHERE siswa_id = ? AND tanggal BETWEEN ? AND ? GROUP BY status');
        $q->execute([$sid, $hari15[0], $hari15[count($hari15) - 1]]);
        $hadir = 0;
        $total = 0;
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $total += (int)$r['n'];
            if ($r['status'] === 'HADIR') $hadir = (int)$r['n'];
        }
        $persen = $total > 0 ? (int)round($hadir * 100 / $total) : 100;
        if ($total >= 5 && $persen < 75) {
            $sinyal[] = [
                'jenis' => 'KEHADIRAN',
                'pesan' => "Kehadiran Ananda {$persen}% dalam 15 hari sekolah terakhir.",
                'saran' => 'Sambut dengan hangat setiap kedatangan; komunikasi lembut lewat Pesan Dua Arah kepada keluarga tanpa menekan.',
            ];
        }

        // 2) perkembangan 45 hari: dua dimensi atau lebih masih BB/MB
        $capaian = capaian_siswa($pdo, $sid, tambah_hari(hari_ini(), -45), hari_ini());
        $perlu = [];
        foreach ($capaian as $d => $c) {
            if ($c['mode'] === 'BB' || $c['mode'] === 'MB') $perlu[] = $d;
        }
        if (count($perlu) >= 2) {
            $sinyal[] = [
                'jenis' => 'PERKEMBANGAN',
                'pesan' => 'Catatan guru menunjukkan aspek ' . implode(', ', $perlu) . ' masih menuju harapan usianya.',
                'saran' => 'Berikan rangsangan kecil yang sering dan menyenangkan pada aspek tersebut; pantau dua minggu lagi sebelum kesimpulan apa pun.',
            ];
        }

        // 3) keterlibatan bermain 14 hari
        $q = $pdo->prepare('SELECT COUNT(*) FROM capaian_bermain WHERE siswa_id = ? AND tanggal >= ?');
        $q->execute([$sid, tambah_hari(hari_ini(), -14)]);
        $jejak = (int)$q->fetchColumn();
        if ($jejak === 0) {
            $sinyal[] = [
                'jenis' => 'KETERLIBATAN',
                'pesan' => 'Belum ada jejak bermain digital Ananda selama 14 hari terakhir.',
                'saran' => 'Tawarkan satu aktivitas tingkat Pemula yang pendek untuk memantik semangat bermain; hargai usaha, bukan hasil.',
            ];
        }

        if ($sinyal) {
            $hasil[] = ['nama' => $s['nama'], 'emoji' => $s['emoji'], 'sinyal' => $sinyal];
        } else {
            $tanpaSinyal++;
        }
    }

    return ['kelas' => $kelas, 'sinyal' => $hasil, 'tanpa_sinyal' => $tanpaSinyal];
}

// =====================================================
//          PREDIKSI KEHADIRAN (Roadmap #75)
// =====================================================

/**
 * Prediksi kehadiran minggu depan per hari (Roadmap #75) dari pola
 * 28 hari terakhir per kelas. Digunakan untuk menyesuaikan kegiatan,
 * bukan untuk menilai anak. Semua perhitungan lokal di server.
 * @return array{kelas:array,saran:array,rentang:string}
 */
function ai_prediksi_kehadiran(PDO $pdo): array
{
    $selesai = hari_ini();
    $mulai = tambah_hari($selesai, -27);
    $labelHari = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat'];

    $hasil = [];
    $terendah = ['hari' => '', 'persen' => 101, 'kelas' => ''];

    foreach (['Anggur', 'Melon'] as $kelas) {
        $q = $pdo->prepare('SELECT a.tanggal, a.status FROM absensi a
            JOIN siswa s ON s.id = a.siswa_id
            WHERE s.kelas = ? AND a.tanggal BETWEEN ? AND ?');
        $q->execute([$kelas, $mulai, $selesai]);
        $perHari = [];
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $t = DateTimeImmutable::createFromFormat('Y-m-d', $r['tanggal']);
            if (!$t) continue;
            $noHari = (int)$t->format('N'); // 1 Senin .. 5 Jumat
            if ($noHari > 5) continue;
            $perHari[$noHari]['total'] = ($perHari[$noHari]['total'] ?? 0) + 1;
            if ($r['status'] === 'HADIR') $perHari[$noHari]['hadir'] = ($perHari[$noHari]['hadir'] ?? 0) + 1;
        }
        $baris = [];
        foreach ($labelHari as $n => $label) {
            $total = $perHari[$n]['total'] ?? 0;
            $hadir = $perHari[$n]['hadir'] ?? 0;
            $cukup = $total >= 3;
            $persen = $cukup && $total > 0 ? (int)round($hadir * 100 / $total) : null;
            $baris[] = ['no' => $n, 'hari' => $label, 'persen' => $persen, 'cukup_data' => $cukup];
            if ($persen !== null && $persen < $terendah['persen']) {
                $terendah = ['hari' => $label, 'persen' => $persen, 'kelas' => $kelas];
            }
        }
        $hasil[$kelas] = $baris;
    }

    $saran = [];
    if ($terendah['hari'] !== '') {
        $saran[] = "Hari {$terendah['hari']} cenderung lebih sepi ({$terendah['persen']}% kehadiran) — cocok untuk kegiatan spesial kelas {$terendah['kelas']}: kebun sekolah atau seni ekspresi bebas.";
    }
    $saran[] = 'Gunakan hari dengan kehadiran tinggi untuk kegiatan kolaborasi besar; hari sepi untuk pendampingan personal per anak.';
    $saran[] = 'Prediksi ini alat perencanaan guru, bukan penilaian anak — tetap gunakan data terbaru sebelum keputusan.';

    return ['kelas' => $hasil, 'saran' => $saran, 'rentang' => "{$mulai} s.d. {$selesai}", 'dibuat' => $selesai];
}

// =====================================================
//          AUDIT AI OTOMATIS (Roadmap #77)
// =====================================================

/** Kuartal berjalan "2026-Q4". */
function ai_kuartal(?string $iso = null): string
{
    $t = $iso ? DateTimeImmutable::createFromFormat('Y-m-d', $iso) : zona_wib();
    if (!$t) return '0000-Q0';
    $b = (int)$t->format('n');
    $q = intdiv($b - 1, 3) + 1;
    return $t->format('Y') . '-Q' . $q;
}

/**
 * Pemeriksaan kesehatan AI otomatis (Roadmap #77): enam gerbang
 * kaidah Piagam AI Etis. Skor = porsi gerbang lulus (0–100).
 * @return array{kuartal:string,skor:int,temuan:array,dibuat:string}
 */
function ai_audit_otomatis(PDO $pdo): array
{
    $temuan = [];

    // G1 — mode lokal (Piagam Pasal 2): mesin tak melakukan panggilan jaringan keluar.
    // Pola disusun lewat penggabungan fragmen agar pemeriksaan tidak
    // menemukan dirinya sendiri di dalam kode sumber (false positive).
    $sumberAi = (string)file_get_contents(__FILE__);
    $fragmen = ['curl' . '_init', 'fs' . 'ockopen', 'stream_socket' . '_client', 'https' . '://', 'http' . '://'];
    $tanpaKeluar = true;
    foreach ($fragmen as $f) {
        if (str_contains($sumberAi, $f)) {
            $tanpaKeluar = false;
            break;
        }
    }
    $temuan[] = [
        'kode' => 'G1', 'judul' => 'Kecerdasan 100% lokal (tanpa API luar)',
        'lulus' => $tanpaKeluar,
        'catatan' => $tanpaKeluar
            ? 'Mesin AI tidak melakukan panggilan jaringan keluar; data anak tidak pernah meninggalkan server sekolah.'
            : 'Ditemukan pola panggilan jaringan pada mesin AI — segera periksa sumbernya.',
    ];

    // G2 — minimisasi: tidak ada nomor telepon/panjang atau email pada keluaran AI
    $adaPii = false;
    if (tabel_ada('ai_keluaran')) {
        foreach ($pdo->query('SELECT isi FROM ai_keluaran')->fetchAll(PDO::FETCH_COLUMN) as $isi) {
            if (preg_match('/\d{10,}|[\w.+-]+@[\w-]+\.[a-z]{2,}/i', (string)$isi)) {
                $adaPii = true;
                break;
            }
        }
    }
    $temuan[] = [
        'kode' => 'G2', 'judul' => 'Minimisasi data pada keluaran AI',
        'lulus' => !$adaPii,
        'catatan' => $adaPii
            ? 'Keluaran AI memuat pola nomor panjang/alamat email — hapus dan edukasi pengguna.'
            : 'Tidak ada pola data sensitif pada seluruh keluaran AI tercatat.',
    ];

    // G3 — tanpa label negatif (Piagam Pasal 3)
    $adaLabel = false;
    if (tabel_ada('ai_keluaran')) {
        $q = $pdo->prepare('SELECT COUNT(*) FROM ai_keluaran WHERE LOWER(isi) LIKE ?');
        foreach (AI_KATA_TERLARANG as $kata) {
            $q->execute(['%' . $kata . '%']);
            if ((int)$q->fetchColumn() > 0) {
                $adaLabel = true;
                break;
            }
        }
    }
    $temuan[] = [
        'kode' => 'G3', 'judul' => 'Bahasa tanpa label negatif anak',
        'lulus' => !$adaLabel,
        'catatan' => $adaLabel
            ? 'Terdapat keluaran dengan kata terlarang — tinjau dan perbaiki segera.'
            : 'Seluruh keluaran bebas kata penilaian negatif.',
    ];

    // G4 — gerbang manusia aktif: tidak ada keluaran tayang tanpa peninjau
    $melompat = 0;
    if (tabel_ada('ai_keluaran')) {
        $melompat = (int)$pdo->query("SELECT COUNT(*) FROM ai_keluaran WHERE status = 'DISETUJUI' AND (peninjau IS NULL OR peninjau = '')")->fetchColumn();
    }
    $temuan[] = [
        'kode' => 'G4', 'judul' => 'Gerbang review manusia terjaga',
        'lulus' => $melompat === 0,
        'catatan' => $melompat === 0
            ? 'Tidak ada konten AI tayang tanpa peninjau bernama.'
            : "{$melompat} keluaran disetujui tanpa nama peninjau — perbaiki proses review.",
    ];

    // G5 — FAQ terkurasi lengkap
    $faqLemah = 0;
    $faqTotal = 0;
    if (tabel_ada('faq')) {
        $faqTotal = (int)$pdo->query('SELECT COUNT(*) FROM faq')->fetchColumn();
        $faqLemah = (int)$pdo->query("SELECT COUNT(*) FROM faq WHERE LENGTH(jawaban) < 20 OR kata_kunci = ''")->fetchColumn();
    }
    $temuan[] = [
        'kode' => 'G5', 'judul' => 'Basis FAQ terkurasi siap pakai',
        'lulus' => $faqTotal > 0 && $faqLemah === 0,
        'catatan' => $faqTotal === 0
            ? 'Basis FAQ masih kosong — jalankan migrasi/seed Fase 7.'
            : ($faqLemah === 0
                ? "{$faqTotal} entri FAQ lengkap dengan kata kunci dan jawaban."
                : "{$faqLemah} dari {$faqTotal} entri FAQ perlu dilengkapi."),
    ];

    // G6 — audit kuartalan tercatat
    $auditTerakhir = '';
    if (tabel_ada('audit_ai')) {
        $auditTerakhir = (string)$pdo->query('SELECT MAX(tanggal) FROM audit_ai')->fetchColumn();
    }
    $segar = $auditTerakhir !== '' && selisih_hari(hari_ini(), $auditTerakhir) <= 92;
    $temuan[] = [
        'kode' => 'G6', 'judul' => 'Audit berkala kuartalan tercatat',
        'lulus' => $segar,
        'catatan' => $segar
            ? "Audit terakhir {$auditTerakhir} (kurang dari 92 hari)."
            : ($auditTerakhir === ''
                ? 'Belum ada audit tercatat — jalankan audit kuartal ini.'
                : "Audit terakhir {$auditTerakhir} sudah lebih dari 92 hari — jadwalkan audit baru."),
    ];

    $lulus = count(array_filter($temuan, static fn(array $t): bool => (bool)$t['lulus']));
    $skor = (int)round($lulus * 100 / max(1, count($temuan)));

    return ['kuartal' => ai_kuartal(), 'skor' => $skor, 'temuan' => $temuan, 'dibuat' => hari_ini()];
}
