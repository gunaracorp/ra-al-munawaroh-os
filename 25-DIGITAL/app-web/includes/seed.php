<?php
/**
 * RA AL-MUNAWWAROH OS — DATA AWAL (SEED)
 * Berisi: guru, siswa, 99 langkah roadmap, materi, doa,
 * 10 sistem dunia, pengumuman, presensi & observasi contoh.
 * Tidak perlu diedit; install.php yang menjalankan ini.
 */

declare(strict_types=1);

function fase_roadmap(): array
{
    return [
        1 => 'Fondasi & Identitas Digital',
        2 => 'Zona Anak Cerdas',
        3 => 'Zona Guru Produktif',
        4 => 'Zona Keluarga Terhubung',
        5 => 'Kendali Kepala Sekolah',
        6 => 'Kurikulum & Konten',
        7 => 'AI Pendamping',
        8 => 'Keamanan & Skala',
        9 => 'Warisan & Replikasi',
    ];
}

/** 99 langkah: [judul, deskripsi, hasil] — kelompok 11 langkah per fase. */
function langkah_99(): array
{
    return [
        // ===== FASE 1 — FONDASI & IDENTITAS DIGITAL =====
        ['Peluncuran Situs & MVP Supra-Sistem', 'Situs publik futuristik ringan hidup di almunawwaroh.web.id dengan identitas resmi RA AL-MUNAWWAROH.', 'Situs online & dapat diakses publik'],
        ['Sistem Desain Omnibrand v1', 'Palet spektrum penuh, kartu kaca aurora, animasi CSS GPU-ringan yang tetap halus di ponsel.', 'omnibrand.css sebagai sumber desain tunggal'],
        ['Optimasi Kecepatan', 'Nol dependensi berat: tanpa framework front-end, animasi murni CSS, ringan untuk jaringan 3G desa.', 'Halaman tetap cepat di koneksi lemah'],
        ['SEO & Meta Dasar', 'Judul, deskripsi, OpenGraph, dan struktur heading ramah mesin pencari.', 'Meta lengkap & terindeks rapi'],
        ['Basis Data & Wizard Instalasi', '12 tabel MySQL + data awal lengkap lewat install.php sekali klik.', 'Instalasi cPanel selesai < 5 menit'],
        ['Zona Anak Ramah Anak', 'Pintu masuk tanpa password: pilih nama & avatar emoji, huruf besar, tombol sebesar telapak.', 'Zona Anak v1 digunakan murid'],
        ['Zona Guru & Zona Kepala', 'Login aman untuk staf dengan dashboard per peran.', 'Portal staf berjalan'],
        ['Roadmap 99 Interaktif', 'Pelacak 9 fase, filter status, tanggal otomatis berirama 2 harian.', 'Modul roadmap hidup'],
        ['Keamanan Dasar', 'PDO prepared statement, hashing password, sesi aman, validasi & escape seluruh input-output.', 'Lapisan keamanan aktif'],
        ['Responsif & Aksesibilitas', 'Mobile-first, target sentuh >= 44px, kontras aman, struktur semantik.', 'Nyaman di semua perangkat'],
        ['Backup & Panduan Instalasi', 'Panduan cPanel berbahasa Indonesia untuk pemula + ekspor data.', 'Sekolah mandiri mengelola situs'],

        // ===== FASE 2 — ZONA ANAK CERDAS =====
        ['Game Berhitung Ceria', 'Menghitung benda 1-10 secara interaktif dengan animasi bintang.', 'Game #1 bermain sambil berhitung'],
        ['Game Hijaiyah Match', 'Mengenali huruf hijaiyah lewat permainan padankan.', 'Game #2 literasi Quran'],
        ['Game Memori Cerdas', 'Permainan memori 3 pasang kartu untuk melatih fokus.', 'Game #3 daya ingat'],
        ['Sistem Bintang & Lencana', 'Bintang tersimpan di basis data dan terbawa ke setiap perangkat.', 'Reward persist seumur pakai'],
        ['Misi Doa Harian', 'Enam doa harian dengan checklist pagi yang menyala.', 'Tracker doa harian'],
        ['Cerita Interaktif', 'Enam cerita pendek bernilai dengan tombol besar dan ramah dibaca.', 'Pojok cerita digital'],
        ['Lagu & Gerak', 'Kumpulan lagu anak dengan instruksi gerak sederhana.', 'Empat lagu siap pakai'],
        ['Timer Layar Sehat', 'Timer 20 menit dengan pengingat istirahat mata dan gerak.', 'Mode sehat otomatis'],
        ['Portofolio Karya Sederhana', 'Galeri karya anak dengan persetujuan sebelum tayang.', 'Portofolio v1'],
        ['Sertifikat Bermain', 'Sertifikat digital setiap anak menyelesaikan misi besar.', 'Generator sertifikat'],
        ['Penilaian Mini Tanpa Tekanan', 'Kuis ringan bergaya bermain, hasilnya bintang bukan nilai merah.', 'Mini-asesmen ramah anak'],

        // ===== FASE 3 — ZONA GURU PRODUKTIF =====
        ['Presensi 1 Klik', 'HADIR / SAKIT / IZIN / ALPHA per siswa dalam satu layar sentuh.', 'Presensi < 60 detik per kelas'],
        ['Rekap Presensi Otomatis', 'Statistik harian dan mingguan per kelas tanpa menghitung manual.', 'Rekap otomatis'],
        ['Jurnal Observasi 6 Dimensi', 'Catatan perkembangan sesuai STPPA: agama-moral, fisik-motorik, kognitif, bahasa, sosial-emosional, seni.', 'Jurnal digital per siswa'],
        ['Bintang Guru Sinkron', 'Bintang dari guru langsung muncul di Zona Anak murid.', 'Reward lintas zona'],
        ['RPPH Mingguan', 'Rencana kegiatan harian per tema dengan template siap salin.', 'Template RPPH'],
        ['Materi Kurasi', 'Bank materi dengan filter mata pelajaran dan kelompok usia.', 'Bank materi 18+'],
        ['Pengumuman Sekolah', 'Pembuatan pengumuman dengan prioritas dan audiens sasaran.', 'Broadcast terkontrol'],
        ['Portofolio Observasi', 'Riwayat catatan lengkap per siswa yang bisa ditelusuri.', 'Portofolio guru'],
        ['Evaluasi Semester Otomatis', 'Rangkuman capaian per siswa sekali klik.', 'Laporan semester'],
        ['Mode Cetak', 'Rekap dan laporan siap dicetak/di-PDF dari browser.', 'Halaman cetak rapi'],
        ['Diferensiasi Kelompok', 'Penanda kebutuhan pendampingan khusus yang sopan dan rahasia.', 'Tanda dukungan'],

        // ===== FASE 4 — ZONA KELUARGA TERHUBUNG =====
        ['Portal Keluarga v1', 'Masuk dengan kode siswa untuk melihat perkembangan buah hati.', 'Pintu keluarga'],
        ['Laporan Harian Anak', 'Ringkasan kegiatan, makan, dan istirahat setiap hari.', 'Laporan harian'],
        ['Presensi Real-time', 'Kehadiran langsung terlihat keluarga saat anak ditandai hadir.', 'Ketenangan keluarga'],
        ['Portofolio Keluarga', 'Karya dan catatan guru tayang setelah izin publikasi.', 'Galeri keluarga'],
        ['Pesan Dua Arah', 'Komunikasi guru-keluarga yang menjaga jam istirahat.', 'Pesan aman & teratur'],
        ['Kalender Akademik', 'Agenda, tema mingguan, dan jadwal libur satu kalender.', 'Kalender hidup'],
        ['Akademi Keluarga', 'Kumpulan tips pengasuhan dan adab di rumah.', '12 artikel kurasi'],
        ['PPDB Online v1', 'Formulir pendaftaran online dengan verifikasi dokumen.', 'Pendaftaran tanpa antre'],
        ['Info SPP Transparan', 'Tagihan dan riwayat pembayaran jelas tanpa gertak.', 'Keuangan jernih'],
        ['Survey Kepuasan', 'Suara keluarga tiap semester, anonim dan dihargai.', 'Instrumen survey'],
        ['Laporan Semester Digital', 'Capaian 6 dimensi plus galeri karya dalam satu tampilan.', 'Rapor digital'],

        // ===== FASE 5 — KENDALI KEPALA SEKOLAH =====
        ['Dashboard KPI', 'Jantung data lembaga: siswa, guru, kehadiran, bintang, materi.', 'KPI real-time'],
        ['Grafik Tren Kehadiran', 'Grafik SVG 7 hari lintas kelas tanpa pustaka berat.', 'Tren terlihat sekilas'],
        ['Analitik 6 Dimensi', 'Sebaran observasi STPPA untuk membaca kebutuhan kelas.', 'Grafik dimensi'],
        ['Pelacak Roadmap 99', 'Sembilan fase, persentase, dan upgrade berikutnya.', 'Pusat kendali 99 langkah'],
        ['Manajemen Pengumuman', 'Publikasi, arsip, dan penonaktifan berita sekolah.', 'Kontrol berita'],
        ['Audit Kepatuhan', 'Daftar periksa safeguarding, perizinan, dan SOP dari RAM-017/020.', 'Checklist audit'],
        ['Manajemen Guru', 'Data staf, peran, dan catatan pengembangan.', 'SDM digital'],
        ['Laporan Bulanan Otomatis', 'PDF laporan bulanan siap unduh setiap akhir bulan.', 'Laporan bulan'],
        ['Papan Risiko', 'Register risiko dengan pemilik dan tenggat tindak lanjut.', 'Register risiko'],
        ['Alur Persetujuan Konten', 'Semua konten lewat dua mata sebelum tayang.', 'Gerbang mutu'],
        ['Mode Pengawas Yayasan', 'Akses khusus pantau untuk yayasan tanpa hak mengubah.', 'Akses pengawas'],

        // ===== FASE 6 — KURIKULUM & KONTEN =====
        ['Peta Kurikulum Tematik', 'Tema mingguan satu tahun terhubung ke capaian pembelajaran.', 'Peta setahun'],
        ['Bank 100+ Aktivitas', 'Permainan terkurasi per usia dan dimensi perkembangan.', 'Bank aktivitas'],
        ['Konten Iman & Adab', 'Doa, kisah nabi, dan adab harian dengan bahasa lembut.', 'Konten islami'],
        ['Sains Mini Aman', 'Dua belas eksperimen sederhana yang aman dan menakjubkan.', 'Modul sains'],
        ['E-book Cerita Interaktif', 'Buku digital bersuara untuk menumbuhkan caca baca.', '12 e-book'],
        ['Permainan Numerasi Konkret', 'Pola, bentuk, dan ukuran lewat benda nyata.', 'Game numerasi'],
        ['Proyek Alam & Kebun', 'Modul kebun sekolah: menanam, merawat, bersyukur.', 'Modul alam'],
        ['Musik & Seni Digital', 'Galeri karya dan bank lagu dengan gerak.', 'Galeri seni'],
        ['Kurasi Pakar PAUD', 'Seluruh konten direview praktisi pendidikan anak usia dini.', 'Sertifikasi isi'],
        ['Capaian Otomatis dari Bermain', 'Aktivitas bermain otomatis tercatat sebagai capaian.', 'Pelacakan main'],
        ['Diferensiasi Tahap', 'Konten bertingkat sesuai kesiapan setiap anak.', 'Konten bertingkat'],

        // ===== FASE 7 — AI PENDAMPING =====
        ['Asisten Jurnal Guru', 'Draf catatan observasi otomatis yang guru finalisasi.', 'AI draf jurnal'],
        ['Ringkasan Laporan Otomatis', 'Rangkuman mingguan kelas dalam tiga kalimat.', 'Ringkasan AI'],
        ['FAQ Pintar Keluarga', 'Tanya jawab terkurasi 24/7 untuk pertanyaan umum.', 'Chatbot FAQ'],
        ['Rekomendasi Aktivitas Personal', 'Saran aktivitas sesuai minat tiap anak.', 'Saran personal'],
        ['Sinyal Dini Lembut', 'Pola kesulitan belajar dini tanpa melabeli anak.', 'Sinyal dukungan'],
        ['Chatbot PPDB', 'Bantuan pendaftaran calon keluarga 24/7.', 'CS otomatis'],
        ['Multi-bahasa', 'Antarmuka bertahap: Sunda, Arab, Inggris.', 'Tiga bahasa'],
        ['Review Keamanan Konten AI', 'Filter manusia-beri-izin sebelum konten AI tayang.', 'Gerbang AI'],
        ['Prediksi Kehadiran', 'Antisipasi hari sepi untuk penyesuaian kegiatan.', 'Prediksi'],
        ['Piagam AI Etis', 'Manusia tetap pengambil keputusan; AI hanya pendamping.', 'Kebijakan AI'],
        ['Audit AI Berkala', 'Uji keadilan, privasi, dan bias tiap kuartal.', 'Laporan audit'],

        // ===== FASE 8 — KEAMANAN & SKALA =====
        ['Login Berlapis (2FA)', 'Verifikasi dua langkah untuk akun staf.', '2FA aktif'],
        ['Kontrol Akses Granular', 'Izin per peran hingga tingkat tombol.', 'RBAC rinci'],
        ['Enkripsi Data Sensitif', 'Data anak terenkripsi di basis data.', 'Enkripsi at-rest'],
        ['Backup Otomatis Harian', 'Ekspor terjadwal + penyimpanan luar situs.', 'Backup harian'],
        ['Jejak Audit Penuh', 'Setiap aksi tercatat: siapa, kapan, apa.', 'Audit trail'],
        ['Uji Keamanan', 'Pengujian penetrasi dan perbaikan temuan.', 'Laporan uji'],
        ['Kebijakan Privasi Anak', 'Persetujuan keluarga, retensi, dan penghapusan data.', 'Kebijakan data'],
        ['Rate Limiting', 'Pelindung percobaan login dan spam.', 'Anti-brute force'],
        ['Monitoring Uptime', 'Status layanan dan peringatan dini gangguan.', 'Dashboard status'],
        ['SOP Insiden', 'Runbook respons kejadian keamanan langkah demi langkah.', 'Runbook insiden'],
        ['SSL & Header Aman', 'HTTPS penuh + header keamanan modern.', 'Transport aman'],

        // ===== FASE 9 — WARISAN & REPLIKASI =====
        ['Ekspor & Portabilitas Data', 'Data sepenuhnya milik sekolah, bisa dibawa ke mana saja.', 'Ekspor bebas'],
        ['Arsip Institusi Digital', 'Memori 100 tahun: keputusan, karya, dan sejarah.', 'Arsip hidup'],
        ['Piagam Warisan Digital', 'Nilai yang wajib dijaga lintas generasi pengelola.', 'Piagam warisan'],
        ['Mode Replikasi Sekolah', 'Paket installer untuk RA lain yang ingin meniru.', 'Replika berkualitas'],
        ['Laporan Dampak Tahunan', 'Laporan dampak otomatis, jujur, dan transparan.', 'Laporan dampak'],
        ['Jejaring Alumni', 'Koneksi keluarga besar RA AL-MUNAWWAROH.', 'Alumni terhubung'],
        ['Open API Mitra', 'Integrasi aman untuk mitra terpilih.', 'API terbatas'],
        ['Sertifikasi Mutu Digital', 'Penilaian eksternal atas praktik digital lembaga.', 'Sertifikat mutu'],
        ['Benchmark Internasional', 'Belajar lintas negara dengan pertanyaan jelas.', 'Studi banding'],
        ['Dewan Penasihat Digital', 'Pakar lintas bidang berkumpul secara digital.', 'Dewan aktif'],
        ['Tinjauan Strategis & v2.0', 'Refleksi setahun dan peluncuran generasi kedua.', 'Supra-sistem gen-2'],
    ];
}

function pemilik_fase(int $fase): string
{
    return match ($fase) {
        1, 2 => 'PT Digital Bisnis Manajemen',
        3 => 'Guru Kelas',
        4 => 'Kepala Sekolah & Keluarga',
        5 => 'Kepala Sekolah',
        6 => 'Guru & Pakar PAUD',
        7 => 'Tim Digital & PT Top Konsultan Internasional',
        8 => 'PT Top Konsultan Internasional',
        9 => 'Yayasan & PT Digital Bisnis Manajemen',
    };
}

function seed_semua(PDO $pdo, string $mulai, int $kadensi): void
{
    $pdo->beginTransaction();

    // ---------- GURU ----------
    $guru = [
        ['Hj. Euis Komariah, S.Pd.AUD', 'kepala', 'Kepala Sekolah', 'kepala', 'munawwaroh26', '👑'],
        ['Rina Marlina, S.Pd', 'guru', 'Guru Kelas A - Anggur', 'rina', 'rina2026', '👩‍🏫'],
        ['Fitri Handayani, S.Pd.AUD', 'guru', 'Guru Kelas B - Melon', 'fitri', 'fitri2026', '👩‍🏫'],
        ['Dedi Supriadi, S.Pd.I', 'guru', 'Guru Pendamping & PAI', 'dedi', 'dedi2026', '🧑‍🏫'],
    ];
    $qG = $pdo->prepare('INSERT INTO guru (id, nama, username, password_hash, peran, posisi, emoji) VALUES (?,?,?,?,?,?,?)');
    foreach ($guru as $g) {
        $qG->execute([uid(), $g[0], $g[3], password_hash($g[4], PASSWORD_DEFAULT), $g[1], $g[2], $g[5]]);
    }
    $idGuru = $pdo->query("SELECT id FROM guru WHERE peran='guru' ORDER BY dibuat_pada LIMIT 2")->fetchAll(PDO::FETCH_COLUMN);
    $idRina = $idGuru[0] ?? null;
    $idFitri = $idGuru[1] ?? null;

    // ---------- SISWA ----------
    // Fase 4 — kode_keluarga: kode akses Zona Keluarga (diberikan sekolah ke wali).
    $siswa = [
        // Kelompok A - Anggur
        ['Aisyah Putri Ramadhani', 'A', 'Anggur', 'Bpk. Ramadhani', 2022, 26, '🌸', 'MUNA26'],
        ['Muhammad Zaki Ardiansyah', 'A', 'Anggur', 'Bpk. Ardiansyah', 2022, 31, '🚀', 'ZAKI31'],
        ['Fatimah Azzahra', 'A', 'Anggur', 'Ibu Siti Aminah', 2022, 19, '🌺', 'FATI19'],
        ['Ahmad Fauzan Nurdin', 'A', 'Anggur', 'Bpk. Nurdin', 2021, 42, '⚡', 'FAUZ42'],
        ['Khadijah Salma Zahra', 'A', 'Anggur', 'Bpk. Zahra', 2022, 22, '🦋', 'SALM22'],
        ['Umar Hasyim Alfarizi', 'A', 'Anggur', 'Bpk. Alfarizi', 2021, 35, '🦁', 'UMAR35'],
        ['Aisyah Nur Kamilah', 'A', 'Anggur', 'Ibu Kamilah', 2022, 28, '🌟', 'KAML28'],
        // Kelompok B - Melon
        ['Ali Ridho Syakur', 'B', 'Melon', 'Bpk. Syakur', 2021, 47, '🐧', 'RIDH47'],
        ['Yusuf Hakim Wijaya', 'B', 'Melon', 'Bpk. Wijaya', 2021, 39, '🐢', 'YUSF39'],
        ['Zulfa Kamila Putri', 'B', 'Melon', 'Ibu Putri', 2020, 58, '🌙', 'ZULF58'],
        ['Hamid Rizki Abdullah', 'B', 'Melon', 'Bpk. Abdullah', 2021, 44, '🐝', 'HAM44'],
        ['Maryam Azka Hidayah', 'B', 'Melon', 'Ibu Hidayah', 2020, 63, '☀️', 'AZKA63'],
        ['Ibrahim Khalil Ramadhan', 'B', 'Melon', 'Bpk. Ramadhan', 2020, 51, '🌲', 'IBRM51'],
        ['Hafsa Nuraini Salsabila', 'B', 'Melon', 'Ibu Salsabila', 2020, 55, '🦜', 'HAFS55'],
    ];
    $qS = $pdo->prepare('INSERT INTO siswa (id, nama, kelompok, kelas, wali, tahun_lahir, bintang, emoji, guru_id, kode_keluarga) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $idSiswa = [];
    foreach ($siswa as $s) {
        $id = uid();
        $idSiswa[] = $id;
        $guruKelas = $s[1] === 'A' ? $idRina : $idFitri;
        $qS->execute([$id, $s[0], $s[1], $s[2], $s[3], $s[4], $s[5], $s[6], $guruKelas, $s[7]]);
    }

    // ---------- PRESENSI 10 HARI SEKOLAH TERAKHIR ----------
    $qA = $pdo->prepare('INSERT OR IGNORE INTO absensi (id, siswa_id, tanggal, status, penulis) VALUES (?,?,?,?,?)');
    // MySQL tidak mengenal "INSERT OR IGNORE" — pakai REPLACE-style via cek driver
    global $DB_DRIVER;
    if ($DB_DRIVER === 'mysql') {
        $qA = $pdo->prepare('INSERT IGNORE INTO absensi (id, siswa_id, tanggal, status, penulis) VALUES (?,?,?,?,?)');
    }
    $hariSekolah = hari_sekolah(10);
    foreach ($hariSekolah as $tg) {
        foreach ($idSiswa as $id) {
            $r = random_int(1, 100);
            $status = $r <= 92 ? 'HADIR' : ($r <= 96 ? 'SAKIT' : ($r <= 98 ? 'IZIN' : 'ALPHA'));
            $qA->execute([uid(), $id, $tg, $status, 'Rina Marlina, S.Pd']);
        }
    }

    // ---------- OBSERVASI CONTOH (Fase 3 — dengan capaian STPPA) ----------
    $bankObs = [
        'Nilai Agama & Moral' => [
            'Ananda menghafal doa harian dengan lancar dan mengajak temannya berdoa bersama.',
            'Ananda menjawab salam dengan senyum dan mengucap terima kasih saat menerima snack.',
            'Ananda menirukan gerakan wudhu dengan tertib sesuai urutan.',
        ],
        'Fisik Motorik' => [
            'Ananda melompat dengan dua kaki ke lingkaran searah jarum jam tanpa kehilangan keseimbangan.',
            'Ananda meronce manik-manik dengan tangan yang semakin mantap.',
            'Ananda melempar bola ke keranjang tiga dari lima percobaan berhasil.',
        ],
        'Kognitif' => [
            'Ananda mengelompokkan benda menurut warna dan bentuk dengan tepat.',
            'Ananda mengurutkan kartu angka 1-10 dari posisi acak tanpa bantuan.',
            'Ananda menebak isi kotak rahasia dengan alasan yang masuk akal.',
        ],
        'Bahasa' => [
            'Ananda bercerita pengalaman di rumah dengan kalimat runtut tiga bagian.',
            'Ananda mengenal huruf awal dari nama teman-temannya satu kelas.',
            'Ananda menambahkan kata sifat saat menyebut nama benda di sekitar.',
        ],
        'Sosial Emosional' => [
            'Ananda mengajak teman baru ikut bermain balok tanpa diminta.',
            'Ananda menunggu antrean dengan tenang selama permainan berkelompok.',
            'Ananda menyampaikan rasa kesalnya dengan kata-kata, bukan tangan.',
        ],
        'Seni' => [
            'Ananda mewarnai bidang rapi dan memadukan tiga warna dengan selaras.',
            'Ananda menampilkan gerak lagu di depan kelas dengan percaya diri.',
            'Ananda melipat kertas menjadi bunga dan menambahkan hiasannya sendiri.',
        ],
    ];
    $capaianBobot = ['MB' => 18, 'BSH' => 55, 'BSB' => 20, 'BB' => 7]; // bobot realistis
    $tindakOpsi = [
        'Puji di depan kelas dan beri kesempatan mengulang kegiatan.',
        'Ajak bermain serupa dua kali seminggu untuk penguatan.',
        'Bermitra dengan wali: latih singkat 10 menit di rumah.',
        'Pasangkan dengan teman sebaya yang lebih mantap.',
    ];
    $qO = $pdo->prepare('INSERT INTO observasi (id, siswa_id, tanggal, dimensi, catatan, bintang, penulis, capaian, tindak_lanjut) VALUES (?,?,?,?,?,?,?,?,?)');
    $hariPanjang = hari_sekolah(30);
    foreach ($idSiswa as $idx => $id) {
        $penulisObs = ($idx % 7 < 4) ? 'Rina Marlina, S.Pd' : 'Fitri Handayani, S.Pd.AUD';
        foreach ($bankObs as $dim => $daftarCat) {
            $jumlah = random_int(1, 2);
            for ($k = 0; $k < $jumlah; $k++) {
                $rolet = random_int(1, 100);
                $batas = 0;
                $cap = 'BSH';
                foreach ($capaianBobot as $kode => $bobot) {
                    $batas += $bobot;
                    if ($rolet <= $batas) { $cap = $kode; break; }
                }
                $tgl = $hariPanjang[random_int(0, count($hariPanjang) - 1)];
                $tindak = ($cap === 'MB' || $cap === 'BB') && random_int(1, 100) <= 45
                    ? $tindakOpsi[random_int(0, count($tindakOpsi) - 1)] : '';
                $qO->execute([
                    uid(), $id, $tgl, $dim,
                    $daftarCat[random_int(0, count($daftarCat) - 1)],
                    random_int(1, 3), $penulisObs, $cap, $tindak,
                ]);
            }
        }
    }

    // ---------- PRESTASI ----------
    $prestasi = [
        [$idSiswa[1], 'Juara Cepat Tepat Berhitung 1-10', '🏆', $hariSekolah[count($hariSekolah) - 1]],
        [$idSiswa[9], 'Bintang Berbagi Bulan Ini', '🌟', $hariSekolah[count($hariSekolah) - 1]],
        [$idSiswa[4], 'Rajin Merapikan Mainan', '🎖️', $hariSekolah[count($hariSekolah) - 1]],
    ];
    $qP = $pdo->prepare('INSERT INTO prestasi (id, siswa_id, judul, emoji, tanggal) VALUES (?,?,?,?,?)');
    foreach ($prestasi as $p) {
        $qP->execute([uid(), $p[0], $p[1], $p[2], $p[3]]);
    }

    // ---------- PENGUMUMAN ----------
    $pengumuman = [
        ['PPDB Tahun Ajaran 2027/2028 Resmi Dibuka', 'Pendaftaran peserta didik baru RA AL-MUNAWWAROH Gelombang 1 dibuka 1 Desember 2026. Kuota terbatas untuk Kelompok A dan B. Informasi persyaratan dapat dilihat pada seksi Pendaftaran atau menghubungi kantor kami pada jam layanan.', 'semua', 'penting', 'Hj. Euis Komariah, S.Pd.AUD'],
        ['Manasik Haji Kecil Seru Bersama', 'Alhamdulillah, Sabtu 12 Desember 2026 anak-anak akan mengenal manasik haji dengan cara bermain: thawaf keliling halaman, sa\'i bolak-balik, dan wukuf di tenda. Mohon anak hadir memakai pakaian putih rapi ya Bapak/Ibu.', 'semua', 'biasa', 'Rina Marlina, S.Pd'],
        ['Pertemuan Wali Murid Awal Semester', 'Bapak/Ibu wali murid dipersilakan hadir pada Jumat, 4 Desember 2026 pukul 09.00 WIB di aula RA untuk berdiskusi tentang program semester dan kemitraan keluarga-sekolah.', 'keluarga', 'penting', 'Hj. Euis Komariah, S.Pd.AUD'],
        ['Lingkar Belajar Guru: Literasi & Numerasi Menyenangkan', 'Seluruh bapak/ibu guru diundang mengikuti lingkar belajar internal tentang permainan literasi dan numerasi usia dini. Hari Rabu, 2 Desember 2026, pukul 13.00 di ruang guru.', 'guru', 'biasa', 'Hj. Euis Komariah, S.Pd.AUD'],
    ];
    $qN = $pdo->prepare('INSERT INTO pengumuman (id, judul, isi, audiens, prioritas, penulis, tanggal) VALUES (?,?,?,?,?,?,?)');
    foreach ($pengumuman as $p) {
        $qN->execute([uid(), $p[0], $p[1], $p[2], $p[3], $p[4], $hariSekolah[0]]);
    }

    // ---------- DOA HARIAN ----------
    $doa = [
        ['Doa Sebelum Makan', 'اللَّهُمَّ بَارِكْ لَنَا فِيْمَا رَزَقْتَنَا وَقِنَا عَذَابَ النَّارِ', 'Allahumma barik lana fima razaqtana wa qina \'adzaban nar', 'Ya Allah, berkahilah rezeki yang Engkau berikan kepada kami, dan jagalah kami dari azab api neraka.'],
        ['Doa Sesudah Makan', 'اَلْحَمْدُ ِللهِ الَّذِيْ أَطْعَمَنَا وَسَقَانَا وَجَعَلَنَا مُسْلِمِيْنَ', 'Alhamdulillahilladzi ath\'amana wa saqana wa ja\'alana muslimin', 'Segala puji bagi Allah yang telah memberi kami makan dan minum, serta menjadikan kami muslim.'],
        ['Doa Sebelum Tidur', 'بِسْمِكَ اللَّهُمَّ أَمُوْتُ وَأَحْيَا', 'Bismika Allahumma amutu wa ahya', 'Dengan nama-Mu ya Allah, aku mati dan aku hidup.'],
        ['Doa Bangun Tidur', 'اَلْحَمْدُ ِللهِ الَّذِيْ أَحْيَانَا بَعْدَ مَا أَمَاتَنَا وَإِلَيْهِ النُّشُوْرُ', 'Alhamdulillahilladzi ahyana ba\'da ma amatana wa ilaihin nusyur', 'Segala puji bagi Allah yang menghidupkan kami setelah mematikan kami, dan hanya kepada-Nya kami dikembalikan.'],
        ['Doa Masuk Kamar Mandi', 'اَللَّهُمَّ إِنِّيْ أَعُوْذُ بِكَ مِنَ الْخُبُثِ وَالْخَبَآئِثِ', 'Allahumma inni a\'udzu bika minal khubsi wal khaba\'is', 'Ya Allah, aku berlindung kepada-Mu dari setan laki-laki dan setan perempuan.'],
        ['Doa Keluar Kamar Mandi', 'غُفْرَانَكَ', 'Ghufranak', 'Aku memohon ampunan-Mu, ya Allah.'],
    ];
    $qD = $pdo->prepare('INSERT INTO doa (id, judul, teks_arab, teks_latin, arti, urutan) VALUES (?,?,?,?,?,?)');
    foreach ($doa as $i => $d) {
        $qD->execute([uid(), $d[0], $d[1], $d[2], $d[3], $i + 1]);
    }

    // ---------- MATERI ----------
    $materi = [
        ['Si Kancil dan Kebaikan', 'cerita', 'iman', 'semua', '🦌', 'Di tepi hutan kecil hiduplah Kancil yang cerdik. Suatu hari ia menemukan buah ranum jatuh di jalan. Ia bisa memakan semuanya sendiri, tetapi ia ingat pesan Ibu Kancil: "kebaikan yang dibagi akan berlipat ganda." Kancil lalu membagi buah itu kepada Kura-kura yang kelaparan dan Burung Pipit yang kecil. Ajaib! Di tempat Kancil berbagi, tumbuh pohon buah baru esok harinya. Nilai: berbagi membuat hati lapang dan berkah bertambah.'],
        ['Kisah Nabi Ibrahim dan Burung', 'cerita', 'iman', 'semua', '🕊️', 'Nabi Ibrahim pernah bertanya kepada Allah bagaimana Allah menghidupkan yang telah mati. Allah lalu berpesan: ambil empat burung, pisahkan mereka di empat bukit, lalu panggil mereka. Ketika Nabi Ibrahim memanggil, burung-burung itu terbang kembali utuh kepadanya. Anak-anak belajar: Allah Maha Kuasa atas segala sesuatu, dan rasa ingin tahu adalah pintu keimanan.'],
        ['Anak Rajin Merapikan Mainan', 'cerita', 'adab', 'A', '🧸', 'Bagas selalu meninggalkan balok mainan berserakan. Suatu malam ia bermimpi balok-balok itu menangis karena tidak bisa pulang ke rumahnya. Sejak pagi itu, Bagas berjanji merapikan mainan sebelum pulang sekolah. Seminggu kemudian, ia mendapat tepuk tangan dari Ibu Guru karena kelasnya paling rapi. Nilai: merapikan adalah bentuk sayang pada benda dan teman kelas.'],
        ['Bunga yang Suka Berbagi', 'cerita', 'sosial', 'A', '🌷', 'Bunga Melati di kebun sekolah suka sekali membagi harumnya. Kupu-kupu datang, lebah datang, bahkan angin pun ikut membawa harum itu ke jauh. Ketika hujan besar datang, justru kupu-kupu dan lebah yang melindungi Melati dari tetesan air. Nilai: kebaikan yang kita tabur akan kembali melindungi kita.'],
        ['Hujan Pertama Musim', 'cerita', 'alam', 'semua', '🌧️', 'Setelah hari yang panas, hujan pertama akhirnya turun. Adik dan Kakak keluar berkelep-kelepan sambil menadahkan tangan. "Alhamdulillah," ujar Kakak, "hujan adalah rezeki bumi." Mereka lalu menanam biji bunga di pot dan menyiramnya dengan air hujan. Nilai: bersyukur atas nikat Allah dan merawat alam.'],
        ['Pipin Belajar Sabar', 'cerita', 'emosi', 'A', '🐢', 'Pipin ingin segera memakan kue panas dari oven. Ibu berkata, "tunggu sebentar, panas." Pipin menarik napas panjang seperti balon yang mengembang, lalu melepaskannya perlahan. Tiga kali hitungan dan kue pun cukup dingin untuk dinikmati lezat. Nilai: sabar itu seperti kue — makin menunggu dengan tenang, makin nikmat hasilnya.'],
        ['Berkebun Mini: Menanam Kacang Hijau', 'aktivitas', 'alam', 'semua', '🌱', 'Alat: kapas, wadah bening, kacang hijau, air. Langkah: (1) basahi kapas dan letakkan di wadah, (2) taruh 3-5 biji kacang di atas kapas, (3) letakkan di tempat terang namun tidak panas, (4) siram sedikit tiap pagi, amati dan gambar pertumbuhannya selama seminggu. Anak belajar: kesabaran, urutan, dan syukur panen.'],
        ['Eksperimen Air: Mengapung atau Tenggelam?', 'aktivitas', 'alam', 'B', '🧪', 'Siapkan baskom air dan benda aman: sendok kayu, batu kecil, daun, koin mainan, bola pingpong. Anak menebak dulu mana yang mengapung, lalu menguji satu per satu. Catat hasil dengan stiker senyum dan sedih. Anak belajar: membuat dugaan, menguji, dan menyimpulkan — inti dari berpikir ilmiah.'],
        ['Membentuk Angka dari Adonan', 'aktivitas', 'numerasi', 'A', '🔟', 'Gunakan adonan aman atau tanah liat. Anak membentuk angka 1-5 sambil menyebutkan jumlah benda di sekitar: "satu hidung, dua telapak, tiga jendela kelas." Aktivitas ini menyatukan gerak halus, bilang, dan kesadaran angka.'],
        ['Berbelanja di Kecil-Kecilan: Mengenal Uang', 'aktivitas', 'sosial', 'B', '🛒', 'Buat warung kecil di kelas dengan barang mainan dan harga 1-5 koin. Anak bergantian menjadi penjual dan pembeli. Latihan: berhitung koin, mengucapkan tolong dan terima kasih, menunggu antrean. Nilai: numerasi, adab jual-beli, dan kesabaran.'],
        ['Berhitung 1-10 dengan Buah', 'numerasi', 'numerasi', 'A', '🍎', 'Gunakan buah asli atau kartun: 1 apel, 2 jeruk, 3 pisang... Anak menyentuh dan membilang sambil menyebut nama buah. Lanjutkan dengan permainan "buah hilang" — satu buah disembunyikan, anak menebak berapa yang tersisa.'],
        ['Mengenal Bentuk di Sekeliling Kita', 'numerasi', 'numerasi', 'semua', '🔺', 'Bentuk lingkaran seperti bola, segitiga seperti atap rumah, persegi seperti jendela. Ajak anak berburu bentuk di kelas dengan membawa "kacamata detektif" (karton). Setiap temu ditempel di papan bentuk.'],
        ['Mengenal Huruf A-J dengan Gambar', 'literasi', 'bahasa', 'A', '🔤', 'A seperti Apel, B seperti Bola, C seperti Capung... Gunakan kartun huruf besar dan gambar berwarna. Anak melompat ke huruf yang disebut guru di lantai huruf.'],
        ['Huruf Hijaiyah Bersuara', 'literasi', 'iman', 'semua', '🕌', 'Kenalkan huruf alif, ba, ta secara perlahan dengan lagu. Gunakan kartu hijaiyah berwarna, ucapkan bersama, lalu anak menunjuk huruf yang disebut. Tanpa paksaan — puji setiap usaha.'],
        ['Naik-Naik ke Puncak Gunung', 'lagu', 'seni', 'semua', '⛰️', 'Lagu klasik anak yang mengajarkan semangat: naik-naik ke puncak gunung, tinggi-tinggi sekali. Gerak: melangkah maju bergantian kaki, tangan naik ke atas saat "tinggi-tinggi sekali". Latihan: napas panjang dan keberanian tampil.'],
        ['Balonku Ada Lima', 'lagu', 'numerasi', 'A', '🎈', 'Balonku ada lima, rupa-rupa warnanya... Lagu sempurna untuk berhitung mundur 5-4-3-2-1 dan mengenal warna. Properti: balon kertas dengan tali, dilepas satu-satu sesuai lirik.'],
        ['Ambil Bulan Bidadari', 'lagu', 'seni', 'semua', '🌙', 'Lagu lembut untuk waktu tenang jelang pulang. Anak duduk melingkar, lampu diredupkan sedikit, giring-giring kecil dibunyikan lembut. Latihan pendengaran dan ketenangan emosi.'],
        ['Nasyid Gembira: Assalamu\'alaikum', 'lagu', 'iman', 'semua', '🎵', 'Nasyid ceria tentang salam. Anak berlatih menyalami teman bergantian sambil bernyanyi. Nilai: adab islami menyapa dan menyayangi teman baru.'],
        // Fase 4 — Roadmap #40 "Akademi Keluarga": artikel pengasuhan untuk wali.
        ['5 Menit Adab Pagi Bersama Anak', 'keluarga', 'pengasuhan', 'semua', '🌅', 'Sebelum berangkat sekolah, cukup lima menit untuk tiga hal kecil yang membekas: (1) ucapkan salam dan pelukan hangat, (2) satu doa singkat bersama — "Bismillah, hari Ananda menyenangkan", (3) pamit dengan mata bertemu, tanpa HP. Anak yang diantar dengan tenang datang ke sekolah dengan hati yang siap belajar. Kebiasaan kecil dan konsisten mengalahkan yang besar tapi sesekali.'],
        ['Bermain Itu Belajar: Peran Ayah & Ibu', 'keluarga', 'pengasuhan', 'semua', '🧩', 'Anak usia 4-6 tahun belajar lewat bermain — bukan hafalan. Peran keluarga bukan menggurui, melainkan: ikut bermain 15 menit tanpa mengarahkan, bertanya terbuka ("ceritakan menaramu ya"), dan menghargai proses bukan hasil ("kamu teliti sekali meronce"). Ayah yang ikut bermain mengangkat keberanian anak; Ibu yang mendengarkan mengembangkan bahasanya.'],
        ['Ketika Anak Marah: 3 Langkah Tenang', 'keluarga', 'pengasuhan', 'semua', '🌊', 'Marah adalah bahasa anak sebelum ia menguasai kata-kata. Tiga langkah: (1) TENANGKAN DIRI dulu — napas panjang, turunkan suara; (2) NAMAkan perasaannya — "Adik kesal ya, baloknya roboh"; (3) TAWARKAN pilihan, bukan perintah — "mau susun ulang bersama atau main dulu yang lain?". Hukuman menghentikan tangisan, kehangatan mengajarkan pengendalian.'],
        ['Membangun Jam Tidur Anak yang Sehat', 'keluarga', 'pengasuhan', 'semua', '🌙', 'Anak TK membutuhkan 10-13 jam tidur. Kunci keberhasilannya konsistensi, bukan kepatuhan: (1) jam mulai tidur sama setiap malam, termasuk akhir pekan; (2) ritual menenangkan 20 menit — mandi hangat, gosok gigi, cerita pendek, doa; (3) kamar gelap dan sejuk, tanpa layar sejam sebelum tidur. Anak cukup tidur lebih mudah fokus, jarari rewel, dan daya tahan tubuhnya lebih baik.'],
        ['Bekal Sehat Sederhana ala Rumah', 'keluarga', 'pengasuhan', 'semua', '🍱', 'Bekal terbaik bukan yang mahal, melainkan berwarna dan dikenal anak: nasi + lauk + sayur + buah potong. Libatkan anak memilih buah dan memasukkannya ke kotak — anak yang ikut menyiapkan lebih mau memakan. Hindari camilan manis menjelang sekolah; gula cepat naik lalu turun, dan konsentrasi ikut turun. Air putih selalu lebih baik daripada sirup.'],
        ['Mengaji Bersama: Suasana, Bukan Paksaan', 'keluarga', 'pengasuhan', 'semua', '📖', 'Iqra\' di rumah paling subur saat terasa menyenangkan: waktu tetap tapi santai (mis. ba\'da magrib 10 menit), tempat sama dan nyaman, Ibu/Ayah ikut membaca buku sambil menunggu, dan selesai dengan pujian proses. Jangan bandingkan dengan kakak atau tetangga. Anak yang mengaitkan ngaji dengan hangatnya rumah akan membawanya seumur hidup.'],
    ];
    $qM = $pdo->prepare('INSERT INTO materi (id, judul, jenis, mapel, kelompok, emoji, isi) VALUES (?,?,?,?,?,?,?)');
    foreach ($materi as $m) {
        $qM->execute([uid(), $m[0], $m[1], $m[2], $m[3], $m[4], $m[5]]);
    }

    // ---------- 10 SISTEM DUNIA ----------
    $sistem = [
        ['Khan Academy Kids', 'Amerika Serikat', 'Aplikasi belajar gratis usia 2-8 dengan pendekatan whole-child', 'Materi permainan Zona Anak yang ringan, gratis, tanpa iklan, dan tanpa tekanan nilai.', '🐻'],
        ['ABCmouse', 'Amerika Serikat', 'Learning path bertahap 10 level dengan hadiah tiket', 'Jalur misi bertingkat dan sistem bintang yang menumbuhkan semangat berlatih.', '🐭'],
        ['Seesaw', 'Amerika Serikat', 'Portofolio digital siswa + keterlibatan keluarga aktif', 'Portofolio observasi per anak yang bisa dilihat keluarga (fase 4).', '📔'],
        ['ClassDojo', 'Amerika Serikat', 'Poin perilaku positif dan komunikasi kelas dua arah', 'Bintang adab harian serta pengumuman sekolah yang terarah dan sopan.', '🐉'],
        ['Brightwheel', 'Amerika Serikat', 'Manajemen TK: presensi, tagihan, laporan harian terintegrasi', 'Presensi 1-klik guru dan rekap otomatis untuk kepala sekolah.', '🎒'],
        ['Frog VLE', 'Malaysia', 'Platform belajar virtual nasional untuk sekolah', 'Materi digital terkurasi per kelas yang mudah dipakai guru.', '🐸'],
        ['Tapestry / EYFS', 'Inggris', 'Observasi perkembangan berbasis framework resmi EYFS', 'Jurnal observasi 6 dimensi STPPA yang sesuai kurikulum Indonesia.', '🌳'],
        ['Montessori Compass', 'Amerika Serikat', 'Pencatatan progres Montessori real-time tanpa kertas', 'Pencatatan capaian yang terjadi alami saat anak bermain.', '🔔'],
        ['Lillio (HiMama)', 'Kanada', 'Laporan harian + foto untuk keluarga', 'Laporan harian anak dan galeri dengan izin publikasi keluarga (fase 4).', '☀️'],
        ['Wilma', 'Finlandia', 'Portal kesejahteraan & komunikasi sekolah ala Finlandia', 'Prinsip kesejahteraan guru dan mode layar sehat 20 menit.', '🌌'],
    ];
    $qW = $pdo->prepare('INSERT INTO sistem_dunia (id, nama, negara, sistem, kekuatan, adaptasi, emoji) VALUES (?,?,?,?,?,?,?)');
    foreach ($sistem as $i => $s) {
        $qW->execute([$i + 1, $s[0], $s[1], $s[2], $s[3], $s[4], $s[5]]);
    }

    // ---------- ROADMAP 99 ----------
    $langkah = langkah_99();
    $fase = fase_roadmap();
    $qR = $pdo->prepare('INSERT INTO roadmap_99 (id, fase, nama_fase, judul, deskripsi, hasil, pemilik, status, jadwal) VALUES (?,?,?,?,?,?,?,?,?)');
    $total = count($langkah);
    foreach ($langkah as $i => $l) {
        $no = $i + 1;
        $f = intdiv($i, 11) + 1;
        $jadwal = tambah_hari($mulai, ($no - 1) * $kadensi);
        $status = $no === 1 ? 'SELESAI' : ($no === 2 ? 'BERJALAN' : 'TERJADWAL');
        $qR->execute([$no, $f, $fase[$f], $l[0], $l[1], $l[2], pemilik_fase($f), $status, $jadwal]);
    }

    // ---------- KARYA ANAK (Fase 2 — portofolio) ----------
    $karya = [
        [$idSiswa[0], 'Lukisan Keluargaku', '🌈', 'Aku menggambar Ayah, Ibu, dan adik memegang tangan di depan rumah. Langitnya aku warnai biru dan ada pelangi karena aku senang sekali hari itu.', 'DISETUJUI', 'Rina Marlina, S.Pd', $hariSekolah[7]],
        [$idSiswa[9], 'Menara Balok Tersusun Tinggi', '🏰', 'Aku dan teman-teman menyusun balok jadi menara tinggi sampai sepuluh tingkat. Tidak roboh! Kami bersyukur dan berseru hore.', 'MENUNGGU', '', $hariSekolah[9]],
        [$idSiswa[8], 'Bunga dari Kertas Origami', '🌸', 'Ibu Guru mengajari melipat kertas jadi bunga. Aku buat dua: satu untuk Ibu di rumah, satu untuk Ibu Guru.', 'DISETUJUI', 'Fitri Handayani, S.Pd.AUD', $hariSekolah[8]],
    ];
    $qK = $pdo->prepare('INSERT INTO karya (id, siswa_id, judul, emoji, isi, status, peninjau, tanggal) VALUES (?,?,?,?,?,?,?,?)');
    foreach ($karya as $k) {
        $qK->execute([uid(), $k[0], $k[1], $k[2], $k[3], $k[4], $k[5], $k[6]]);
    }

    // ---------- RPPH MINGGUAN (Fase 3 — Roadmap #27) ----------
    $seninIni = senin_minggu();
    $seninLalu = tambah_hari($seninIni, -7);
    $pembukaUmum = 'Lingkaran pagi: salam, doa bersama, lagu ceria, dan berkenalan dengan tema.';
    $istirahatUmum = 'Snack sehat, bermain bebas di halaman, ke toilet bergantian.';
    $penutupUmum = 'Refleksi kegiatan hari ini, doa pulang, dan bersalaman.';
    $rppmSeed = [
        [ // minggu lalu — kelompok A, FINAL
            'id' => uid(), 'kelompok' => 'A', 'tema' => 'Diriku', 'sub_tema' => 'Anggota Tubuhku & Indriaku',
            'mulai' => $seninLalu, 'status' => 'FINAL', 'penulis' => 'Rina Marlina, S.Pd',
            'catatan' => 'Minggu pembuka tahun ajaran: fokus pembiasaan salam dan doa sebelum belajar.',
            'hari' => [
                1 => [
                    ['Tebak Nada Tubuh', 'Fisik Motorik', 'Bermain terbimbing', 'Kartu gambar anggota tubuh', 25],
                    ['Doa Sebelum Belajar & hafalan singkat', 'Nilai Agama & Moral', 'Bercerita', 'Kartu doa berwarna', 20],
                ],
                2 => [
                    ['Menggambar Tangan & Sidik Jari', 'Seni', 'Praktik langsung', 'Kertas, cat jari', 30],
                    ['Berhitung Jari 1-10', 'Kognitif', 'Bermain terbimbing', 'Jari tangan sendiri', 20],
                ],
                3 => [
                    ['Eksperimen Indera: Kotak Rahasia', 'Kognitif', 'Eksplorasi', 'Kotak kardus, benda aman', 30],
                    ['Bercerita "Telinga Saya Dengar"', 'Bahasa', 'Bercerita', 'Buku cerita besar', 20],
                ],
                4 => [
                    ['Senam Ceria Bagian Tubuh', 'Fisik Motorik', 'Bernyanyi & gerak', 'Lagu "Kepala Pundak"', 30],
                    ['Menyapa Teman & Berpasangan', 'Sosial Emosional', 'Bermain bebas', 'Lingkaran kelas', 15],
                ],
                5 => [
                    ['Menutup Tema: Bercerita Pengalaman', 'Bahasa', 'Bercerita', 'Papan cerita', 25],
                    ['Membentuk Huruf dari Adonan', 'Fisik Motorik', 'Praktik langsung', 'Adonan aman', 25],
                ],
            ],
        ],
        [ // minggu ini — kelompok B, DRAF (3 hari terisi)
            'id' => uid(), 'kelompok' => 'B', 'tema' => 'Alam Semesta', 'sub_tema' => 'Langit, Bintang & Bulan',
            'mulai' => $seninIni, 'status' => 'DRAF', 'penulis' => 'Fitri Handayani, S.Pd.AUD',
            'catatan' => 'Kamis direncanakan observasi langit sore bersama wali jika cuaca cerah.',
            'hari' => [
                1 => [
                    ['Mengamati Langit Pagi', 'Kognitif', 'Eksplorasi', 'Halaman sekolah', 25],
                    ['Membuat Bintang Origami', 'Seni', 'Praktik langsung', 'Kertas warna', 30],
                ],
                2 => [
                    ['Lagu "Bintang Kecil" & Gerak', 'Seni', 'Bernyanyi & gerak', 'Giring-giring', 20],
                    ['Menghitung Bintang Karton 1-20', 'Kognitif', 'Bermain terbimbing', 'Bintang karton', 20],
                ],
                3 => [
                    ['Kisah Nabi Ibrahim & Langit Berbintang', 'Nilai Agama & Moral', 'Bercerita', 'Buku cerita', 25],
                ],
            ],
        ],
    ];
    $qRppm = $pdo->prepare('INSERT INTO rppm (id, kelompok, semester, tahun_ajaran, tema, sub_tema, minggu_mulai, minggu_selesai, catatan, status, penulis) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
    $qRpph = $pdo->prepare('INSERT INTO rpph (id, rppm_id, hari, tanggal, pembuka, inti, istirahat, penutup) VALUES (?,?,?,?,?,?,?,?)');
    foreach ($rppmSeed as $rr) {
        $qRppm->execute([
            $rr['id'], $rr['kelompok'], (string)semester_berjalan(), tahun_ajaran_aktif(),
            $rr['tema'], $rr['sub_tema'], $rr['mulai'], tambah_hari($rr['mulai'], 4),
            $rr['catatan'], $rr['status'], $rr['penulis'],
        ]);
        foreach ([1, 2, 3, 4, 5] as $h) {
            $inti = $rr['hari'][$h] ?? null;
            if (!$inti) continue;
            $kegiatan = array_map(static fn(array $k): array => [
                'nama' => $k[0], 'dimensi' => $k[1], 'metode' => $k[2], 'media' => $k[3], 'menit' => $k[4],
            ], $inti);
            $qRpph->execute([
                uid(), $rr['id'], $h, tambah_hari($rr['mulai'], $h - 1),
                $pembukaUmum, json_encode($kegiatan, JSON_UNESCAPED_UNICODE), $istirahatUmum, $penutupUmum,
            ]);
        }
    }

    // ---------- LAPORAN SEMESTER CONTOH (Fase 3 — Roadmap #31) ----------
    $qLap = $pdo->prepare('INSERT INTO laporan (id, siswa_id, semester, tahun_ajaran, data, catatan_guru, status, penyusun, diperbarui) VALUES (?,?,?,?,?,?,?,?,?)');
    $laporanSeed = [
        [$idSiswa[10], 'TERBIT', 'Fitri Handayani, S.Pd.AUD', 'Maryam Azka rajin dan hangat pada teman-temannya. Teruskan penguatan membaca di rumah dengan buku bergambar; Ananda mulai tertarik mengarang kalimat sendiri. Jazakumullah khairan atas kemitraannya.'],
        [$idSiswa[0], 'DRAF', 'Rina Marlina, S.Pd', 'Aisyah putri yang ceria dan mudah akrab. Ajak Ananda menceritakan kegiatan hariannya di rumah untuk menumbuhkan kepercayaan diri bercerita.'],
    ];
    foreach ($laporanSeed as $ls) {
        $dataLap = susun_data_laporan($pdo, $ls[0], semester_berjalan(), tahun_ajaran_aktif(), $ls[2]);
        $dataLap['catatan_guru'] = $ls[3];
        $qLap->execute([
            uid(), $ls[0], (string)semester_berjalan(), tahun_ajaran_aktif(),
            json_encode($dataLap, JSON_UNESCAPED_UNICODE), $ls[3], $ls[1], $ls[2], hari_ini(),
        ]);
    }

    // ---------- PESAN DUA ARAH (Fase 4 — Roadmap #38) ----------
    $qPs = $pdo->prepare('INSERT INTO pesan (id, siswa_id, pengirim, nama, isi, dibaca, dibuat_pada) VALUES (?,?,?,?,?,?,?)');
    $pesanSeed = [
        // Benang Aisyah: sapaan guru (sudah dibaca keluarga) + balasan keluarga (belum dibaca guru)
        [$idSiswa[0], 'guru', 'Rina Marlina, S.Pd', 'Assalamu\'alaikum Bapak Ramadhani. Alhamdulillah hari ini Aisyah antusias sekali mengikuti permainan tebak nada tubuh. Ananda juga menolong temannya memungut mainan tanpa diminta — adab yang indah. Masya Allah.', 1, tambah_hari(hari_ini(), -2) . ' 07:40:00'],
        [$idSiswa[0], 'keluarga', 'Keluarga Bpk. Ramadhani', 'Wa\'alaikumussalam Bu Rina. Terima kasih kabarnya, senang sekali mendengarnya. Di rumah Aisyah juga cerita tentang permainan itu sampai dua kali makan malam. Insya Allah kami lanjutkan pembiasaan merapikan mainan di rumah.', 0, tambah_hari(hari_ini(), -1) . ' 20:15:00'],
        // Benang Maryam: pesan guru menunggu dibaca keluarga
        [$idSiswa[11], 'guru', 'Fitri Handayani, S.Pd.AUD', 'Assalamu\'alaikum Ibu Hidayah. Rapor semester Maryam sudah kami susun dan terbit di Zona Keluarga — silakan dibuka pada tab Rapor. Bila ada yang ingin didiskusikan, Ibu dapat membalas pesan ini langsung. Jazakumullah khairan.', 0, tambah_hari(hari_ini(), -1) . ' 13:05:00'],
    ];
    foreach ($pesanSeed as $p) {
        $qPs->execute([uid(), $p[0], $p[1], $p[2], $p[3], $p[4], $p[5]]);
    }

    // ---------- PPDB ONLINE CONTOH (Fase 5 — Roadmap #41) ----------
    // Nomor mengikuti konvensi no_daftar_baru(): PPDB-<tahun berjalan>-<urutan>.
    // Pendaftar publik berikutnya otomatis lanjut ke -004.
    $tahunPPDB = (int)zona_wib()->format('Y');
    $qPpdb = $pdo->prepare('INSERT INTO ppdb (id, no_daftar, nama_anak, jenis_kelamin, tanggal_lahir, kelompok, nama_wali, hubungan, telepon, alamat, catatan, gelombang, status, catatan_verifikasi, verifikator, dibuat_pada) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $ppdbSeed = [
        // menunggu — baru masuk, belum diverifikasi
        ['PPDB-' . $tahunPPDB . '-001', 'Faiz Abdurrahman', 'L', ($tahunPPDB - 4) . '-05-12', 'A', 'Bpk. Sofyan Abdurrahman', 'Ayah', '082223311401', 'Kp. Gunung Guntur RT 03 RW 05, Desa Padasuka, Kec. Sukarame, Tasikmalaya', 'Ananda sudah bisa baca huruf hijaiyah dan sangat menyukai balok. Mohon info jadwal berkenalan.', 1, 'MENUNGGU', '', '', tambah_hari(hari_ini(), -3) . ' 09:12:00'],
        // proses — dokumen lengkap, menunggu jadwal tes berkenalan
        ['PPDB-' . $tahunPPDB . '-002', 'Naila Syakira Putri', 'P', ($tahunPPDB - 5) . '-02-27', 'B', 'Ibu Dewi Masitoh', 'Ibu', '085788221109', 'Kp. Cibeureum RT 02, Desa Padasuka, Kec. Sukarame, Tasikmalaya', 'Kakaknya alumni RA AL-MUNAWWAROH. Berkas akta & KK sudah diserahkan ke kantor.', 1, 'PROSES', 'Berkas lengkap; tinggal jadwal berkenalan bersama wali (Sabtu pekan ini).', 'Hj. Euis Komariah, S.Pd.AUD', tambah_hari(hari_ini(), -6) . ' 14:40:00'],
        // diterima — sudah menjadi murid (siswa_id dikosongkan agar contoh tampil sederhana)
        ['PPDB-' . $tahunPPDB . '-003', 'Rizky Maulana', 'L', ($tahunPPDB - 4) . '-09-03', 'A', 'Bpk. Endang Suryana', 'Ayah', '081322445907', 'Kp. Gunung Guntur RT 05 RW 02, Desa Padasuka, Kec. Sukarame, Tasikmalaya', 'Pindahan dari TK lain karena pindah rumah.', 1, 'DITERIMA', 'Diterima pada Gelombang 1 — kuota Kelompok A masih tersedia. Selamat bergabung!', 'Hj. Euis Komariah, S.Pd.AUD', tambah_hari(hari_ini(), -9) . ' 10:05:00'],
    ];
    foreach ($ppdbSeed as $p) {
        $qPpdb->execute([uid(), $p[0], $p[1], $p[2], $p[3], $p[4], $p[5], $p[6], $p[7], $p[8], $p[9], $p[10], $p[11], $p[12], $p[13], $p[14]]);
    }

    // ---------- PAPAN RISIKO CONTOH (Fase 5 — Roadmap #53) ----------
    // [kode, kategori, judul, deskripsi, kemungkinan, dampak, mitigasi, pemilik, tenggat, status]
    $qRsk = $pdo->prepare('INSERT INTO risiko (id, kode, kategori, judul, deskripsi, kemungkinan, dampak, skor, mitigasi, pemilik, tenggat, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
    $risikoSeed = [
        ['R-01', 'Kesehatan', 'Penularan infeksi saluran pernapasan di kelas',
            'Anak usia dini bermain berdekatan; wabah ISPA/flu dapat menyebar cepat lintas kelompok dan memaksa penutupan sementara.',
            3, 5, 15,
            'Pembiasaan cuci tangan 6 langkah sebelum makan, pemeriksaan suhu pagi, isolasi ruang istirahat bagi anak demam, koordinasi Puskesmas Sukarame untuk vaksinasi musiman.',
            'Hj. Euis Komariah, S.Pd.AUD', tambah_hari(hari_ini(), 60), 'AKTIF'],
        ['R-02', 'Digital', 'Kebocoran data anak & keluarga dari basis data',
            'Data pribadi murid (nama, wali, kode keluarga, catatan perkembangan) berisiko bocor bila sandi staf lemah atau berkas data terunggah ke lokasi publik.',
            2, 5, 10,
            'Kebijakan sandi minimal 8 karakter + pergantian tiap semester, sesi hanya satu peran, backup mingguan disimpan di folder non-publik, dan penghapusan data alumni sesuai kebijakan retensi.',
            'Hj. Euis Komariah, S.Pd.AUD', tambah_hari(hari_ini(), 45), 'AKTIF'],
        ['R-03', 'Keuangan', 'Keterlambatan SPP keluarga menekan arus kas operasional',
            'Pendapatan utama lembaga berasal dari SPP; keterlambatan masif setelah libur panjang dapat mengganggu pembayaran honor guru.',
            3, 3, 9,
            'Skema cicilan dua termin per bulan, pengingat lunak via Pesan Dua Arah menjelang tanggal 25, dan dana cadangan satu bulan operasional di rekening lembaga.',
            'Hj. Euis Komariah, S.Pd.AUD', tambah_hari(hari_ini(), -5), 'AKTIF'],
        ['R-04', 'SDM', 'Guru kunci mengundurkan di tengah tahun ajaran',
            'Setiap kelas hanya memiliki satu guru kelas; kepergian mendadak menyulitkan kontinuitas pembelajaran dan kelekatan anak.',
            2, 4, 8,
            'Pembentukan kaderisasi: satu guru pendamping per kelas, pendokumentasian RPPH & jurnal di sistem agar guru baru cepat melanjutkan, dan jejaring alumni PG-PAUD Tasikmalaya.',
            'Hj. Euis Komariah, S.Pd.AUD', tambah_hari(hari_ini(), 30), 'DIMITIGASI'],
        ['R-05', 'Sarana', 'Atap aula bermain bocor saat musim hujan',
            'Sebagian plafon aula kegiatan menunjukkan rembesan; kegiatan besar terganggu bila hujan panjang.',
            3, 2, 6,
            'Pemeriksaan atap rutin tiap awal musim hujan, alih daya perbaikan bertahap, dan relokasi kegiatan ke ruang kelas saat cuaca buruk.',
            'Bpk. Ujang Solihin (Sarpras)', tambah_hari(hari_ini(), 14), 'AKTIF'],
    ];
    foreach ($risikoSeed as $r) {
        $qRsk->execute([uid(), $r[0], $r[1], $r[2], $r[3], $r[4], $r[5], $r[6], $r[7], $r[8], $r[9], $r[10]]);
    }

    // ---------- PENGATURAN ----------
    $qP = $pdo->prepare('INSERT INTO pengaturan (kunci, nilai) VALUES (?,?)');
    $qP->execute(['versi', '1.4.0']);
    $qP->execute(['terpasang', hari_ini()]);
    $qP->execute(['roadmap_mulai', $mulai]);
    $qP->execute(['roadmap_kadensi', (string)$kadensi]);

    $pdo->commit();
}
