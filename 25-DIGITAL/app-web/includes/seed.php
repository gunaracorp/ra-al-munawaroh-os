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
    seed_sistem_dunia($pdo);

    // ---------- ROADMAP 99 ----------
    $langkah = langkah_99();
    $fase = fase_roadmap();
    $qR = $pdo->prepare('INSERT INTO roadmap_99 (id, fase, nama_fase, judul, deskripsi, hasil, pemilik, status, jadwal) VALUES (?,?,?,?,?,?,?,?,?)');
    $total = count($langkah);
    foreach ($langkah as $i => $l) {
        $no = $i + 1;
        $f = intdiv($i, 11) + 1;
        $jadwal = tambah_hari($mulai, ($no - 1) * $kadensi);
        $status = $no <= 88 ? 'SELESAI' : ($no === 89 ? 'BERJALAN' : 'TERJADWAL');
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
    $qP->execute(['versi', versi_aplikasi()]);
    $qP->execute(['terpasang', hari_ini()]);
    $qP->execute(['roadmap_mulai', $mulai]);
    $qP->execute(['roadmap_kadensi', (string)$kadensi]);

    // ---------- FASE 6 — KURIKULUM & KONTEN ----------
    seed_konten_fase6($pdo);

    // ---------- FASE 7 — AI PENDAMPING (basis FAQ terkurasi) ----------
    seed_faq($pdo);

    // ---------- FASE 8 — PERSETUJUAN PRIVASI CONTOH (#84) ----------
    // Contoh cara pakai di data demo; sekolah mencatat persetujuan
    // keluarga yang sebenarnya lewat tab Keamanan Zona Kepala.
    $qPriv = $pdo->prepare('INSERT INTO persetujuan_privasi (id, siswa_id, jenis, status, waktu, dicatat_oleh, catatan) VALUES (?,?,?,?,?,?,?)');
    $waktuPriv = zona_wib()->format('Y-m-d H:i:s');
    $qPriv->execute([uid(), $idSiswa[0], 'FOTO', 'SETUJU', $waktuPriv, 'Hj. Euis Komariah, S.Pd.AUD', 'Contoh demo: keluarga menandatangani formulir izin foto.']);
    $qPriv->execute([uid(), $idSiswa[0], 'DATA', 'SETUJU', $waktuPriv, 'Hj. Euis Komariah, S.Pd.AUD', 'Contoh demo: portal keluarga aktif.']);
    $qPriv->execute([uid(), $idSiswa[1], 'FOTO', 'TOLAK', $waktuPriv, 'Hj. Euis Komariah, S.Pd.AUD', 'Contoh demo: keluarga memilih tidak tampil publik.']);
    $qPriv->execute([uid(), $idSiswa[1], 'DATA', 'SETUJU', $waktuPriv, 'Hj. Euis Komariah, S.Pd.AUD', 'Contoh demo: portal keluarga aktif.']);

    // ---------- FASE 9 — WARISAN & REPLIKASI (#89–#99) ----------
    seed_fase9($pdo);

    $pdo->commit();
}

/**
 * Fase 7 — Roadmap #69 "FAQ Pintar Keluarga" & #72 "Chatbot PPDB":
 * 14 entri tanya-jawab terkurasi yang dipadankan mesin AI lokal
 * (ai_cocokkan_faq / ai_chatbot_ppdb di includes/ai.php).
 * Idempoten: hanya mengisi tabel yang masih kosong.
 */
function seed_faq(PDO $pdo): void
{
    if (!tabel_ada('faq')) return;
    $n = (int)$pdo->query('SELECT COUNT(*) FROM faq')->fetchColumn();
    if ($n > 0) return;

    $faq = [
        // --- PPDB (5) ---
        ['PPDB', 'Bagaimana cara mendaftar anak di RA Al-Munawwaroh?',
            'Klik tombol "Daftar Online Sekarang" di halaman utama, isi formulir sekitar 3 menit (nama anak, data wali, kontak), lalu kirim. Anda langsung menerima nomor pendaftaran untuk melacak status.',
            'daftar,pendaftaran,cara,formulir,online', 1],
        ['PPDB', 'Berapa usia minimal anak untuk masuk?',
            'Kelompok A (kelas Anggur) minimal 4 tahun per 1 Oktober 2027; Kelompok B (kelas Melon) minimal 5 tahun per tanggal yang sama.',
            'usia,umur,syarat,kelompok,anggur,melon', 2],
        ['PPDB', 'Dokumen apa saja yang perlu disiapkan?',
            'Saat pendaftaran online tidak ada dokumen yang diunggah. Fotokopi akta kelahiran dan Kartu Keluarga dibawa saat sesi verifikasi dan berkenalan.',
            'dokumen,akta,kk,kartu keluarga,berkas', 3],
        ['PPDB', 'Kapan PPDB dibuka dan apakah kuotanya terbatas?',
            'Gelombang 1 dibuka mulai 1 Desember 2026 dengan kuota terbatas supaya setiap anak benar-benar dikenali namanya oleh gurunya.',
            'jadwal,gelombang,kuota,kapan,buka', 4],
        ['PPDB', 'Bagaimana melacak status pendaftaran saya?',
            'Masukkan nomor pendaftaran Anda (contoh: PPDB-2027-001) pada tombol "Lacak Status" di halaman PPDB. Status tampil kapan saja tanpa perlu menelepon sekolah.',
            'lacak,status,cek,nomor,hasil', 5],

        // --- Sekolah (4) ---
        ['Sekolah', 'Jam belajar RA Al-Munawwaroh jam berapa?',
            'Belajar berlangsung Senin sampai Jumat, pukul 07.30 sampai 11.30 WIB. Mohon anak dijemput tepat waktu agar pulang dengan tenang dan bahagia.',
            'jam,belajar,operasional,jadwal,pulang', 1],
        ['Sekolah', 'Metode belajar di sekolah seperti apa?',
            'Kami memakai belajar sambil bermain dengan 6 dimensi STPPA (nilai agama moral, fisik motorik, kognitif, bahasa, sosial emosional, seni), peta tema 40 minggu, dan bank 100+ aktivitas terkurasi.',
            'metode,kurikulum,belajar,stppa,bermain,aktivitas', 2],
        ['Sekolah', 'Bagaimana cara berkomunikasi dengan guru kelas?',
            'Lewat fitur Pesan Dua Arah di Zona Keluarga: wali masuk dengan kode keluarga, pilih benang percakapan anak, dan pesan langsung tersampaikan ke guru kelas.',
            'guru,komunikasi,pesan,kontak,wali', 3],
        ['Sekolah', 'Apakah ada program percontohan atau sertifikasi konten?',
            'Seluruh konten belajar (aktivitas, e-book, sains, lagu, kisah) melewati kurasi pakar PAUD sebelum tayang untuk anak — alur dua mata: guru menyusun, kepala sekolah memverifikasi.',
            'kurasi,pakar,sertifikasi,konten,mutu', 4],

        // --- Keluarga (3) ---
        ['Keluarga', 'Apa itu kode keluarga dan bagaimana mendapatkannya?',
            'Kode keluarga adalah akses kecil 6 karakter untuk masuk Zona Keluarga (contoh: MUNA26). Kode diberikan guru saat hari pertama atau melalui Pesan Dua Arah.',
            'kode,keluarga,akses,login,masuk', 1],
        ['Keluarga', 'Bagaimana melihat rapor dan perkembangan anak?',
            'Tab "Rapor" di Zona Keluarga menampilkan capaian 6 dimensi, kehadiran, bintang bermain, dan catatan guru per semester — disusun dari data nyata, bukan angka kosong.',
            'rapor,laporan,perkembangan,capaian,semester', 2],
        ['Keluarga', 'Aktivitas apa yang bisa dilakukan bersama anak di rumah?',
            'Tab "Aktivitas Rumah" berisi aktivitas terkurasi sesuai kelompok usia dan tingkat diferensiasi (Pemula, Sesuai Usia, Menantang) — setiap selesai, jejak bermain anak otomatis tercatat dan memberi bintang.',
            'aktivitas,rumah,bermain,bintang,tingkat', 3],

        // --- Kesehatan (2) ---
        ['Kesehatan', 'Bagaimana kebijakan sekolah bila anak sakit?',
            'Anak yang demam atau sakit menular sebaiknya beristirahat di rumah; wali mengabari guru lewat Pesan Dua Arah. Presensi dicatat SAKIT dan tidak mengurangi kehangatan sambutan saat kembali.',
            'sakit,demam,sehat,kebijakan,istirahat', 1],
        ['Kesehatan', 'Apakah dibiasakan cuci tangan dan makanan sehat?',
            'Ya. Kebiasaan cuci tangan sebelum makan dan setelah bermain, snack sehat jam 09.30, serta air minum tersedia — kebiasaan sehat jadi bagian irama harian kelas.',
            'cuci tangan,kebersihan,snack,makanan,sehat', 2],
    ];

    $qF = $pdo->prepare('INSERT INTO faq (id, kategori, pertanyaan, jawaban, kata_kunci, urutan) VALUES (?,?,?,?,?,?)');
    foreach ($faq as $f) {
        $qF->execute([uid(), $f[0], $f[1], $f[2], $f[3], $f[4]]);
    }
}

/**
 * Fase 6 — Roadmap #56–#66: seluruh konten kurikulum & konten belajar
 * (peta tema, bank aktivitas, konten islami, sains, e-book, bank lagu).
 * Hanya mengisi tabel yang masih kosong (idempoten) sehingga aman dipanggil
 * dari install.php maupun migrasi pastikan_fase6().
 */
function seed_konten_fase6(PDO $pdo): void
{
    // ---------- PETA KURIKULUM TEMATIK (#56) — 40 minggu efektif ----------
    if ((int)$pdo->query('SELECT COUNT(*) FROM peta_tema')->fetchColumn() === 0) {
        $peta = [
            [1, 1, 'Diriku', 'Diri Saya yang Unik', 'Sosial Emosional', 'Anak mengenalkan diri: nama, usia, dan hal yang disukai dengan percaya diri.', '🙋'],
            [2, 1, 'Diriku', 'Anggota Tubuh & Indraku', 'Kognitif', 'Anak menyebut fungsi mata, telinga, hidung, dan tangan lewat permainan indra.', '👀'],
            [3, 1, 'Diriku', 'Suka & Tidak Suka Saya', 'Sosial Emosional', 'Anak menyampaikan kesukaan dan perasaannya dengan kata-kata sederhana.', '🌈'],
            [4, 1, 'Diriku', 'Perasaan Saya', 'Sosial Emosional', 'Anak mengenali emosi senang, sedih, dan marah serta cara tenang mengeluarkannya.', '😊'],
            [5, 1, 'Keluargaku', 'Anggota Keluargaku', 'Sosial Emosional', 'Anak menyebut anggota keluarga dan menunjukkan sayang dengan pelukan hangat.', '👨‍👩‍👧'],
            [6, 1, 'Keluargaku', 'Pekerjaan di Rumah', 'Kognitif', 'Anak mengenal pekerjaan ayah, ibu, dan membantu tugas ringan di rumah.', '🧹'],
            [7, 1, 'Keluargaku', 'Rumahku Nyaman', 'Fisik Motorik', 'Anak merapikan mainan dan menjaga kebersihan ruangannya sendiri.', '🏠'],
            [8, 1, 'Sekolahku', 'Teman & Guru Baru', 'Sosial Emosional', 'Anak menyapa teman dan guru dengan salam serta bergantian dengan sopan.', '🏫'],
            [9, 1, 'Sekolahku', 'Kelas & Alat Belajarku', 'Kognitif', 'Anak mengenal sudut kelas dan merawat alat belajar bersama-sama.', '✏️'],
            [10, 1, 'Kebiasaan Sehat', 'Makanan Sehat Cermat', 'Kognitif', 'Anak membedakan makanan sehat dan jarang, serta cuci tangan sebelum makan.', '🍎'],
            [11, 1, 'Kebiasaan Sehat', 'Bersih Diri Mandiri', 'Fisik Motorik', 'Anak berlatih mandi, menyikat gigi, dan memakai pakaian dengan tertib.', '🧼'],
            [12, 1, 'Kebiasaan Sehat', 'Tidur & Istirahat Cukup', 'Nilai Agama & Moral', 'Anak mempraktikkan adab tidur: wudhu, baca doa, dan tidur di jam yang sama.', '🛏️'],
            [13, 1, 'Lingkunganku', 'Rumah & Jalan di Sekitarku', 'Kognitif', 'Anak mengenali rute rumah-sekolah dan aturan aman berjalan di jalan.', '🛣️'],
            [14, 1, 'Lingkunganku', 'Tempat Ibadahku', 'Nilai Agama & Moral', 'Anak mengenal masjid sebagai rumah Allah dan adab di dalamnya.', '🕌'],
            [15, 1, 'Lingkunganku', 'Pasar & Toko', 'Bahasa', 'Anak bermain peran jual-beli sambil mengenal uang kertas dan koin.', '🛒'],
            [16, 1, 'Profesi', 'Guru & Dokter', 'Sosial Emosional', 'Anak menirukan peran guru dan dokter serta menghormati jasa mereka.', '👩‍⚕️'],
            [17, 1, 'Profesi', 'Petani & Nelayan', 'Kognitif', 'Anak mengenal petani dan nelayan yang menyediakan makanan untuk kita.', '🌾'],
            [18, 1, 'Kendaraan', 'Kendaraan Darat', 'Kognitif', 'Anak mengelompokkan kendaraan darat dan aturan naik kendaraan yang aman.', '🚗'],
            [19, 1, 'Kendaraan', 'Kendaraan Air & Udara', 'Seni', 'Anak membuat kapal dan pesawat dari kertas serta menyebut fungsinya.', '✈️'],
            [20, 1, 'Pameran Mini', 'Aku Bisa! Penutup Semester 1', 'Seni', 'Anak menampilkan satu karya terbaiknya dan menceritakannya di depan kelas.', '🎪'],
            [21, 2, 'Alam Semesta', 'Siang & Malam', 'Kognitif', 'Anak membandingkan kegiatan siang dan malam serta urutan harinya.', '☀️'],
            [22, 2, 'Alam Semesta', 'Bintang, Bulan & Matahari', 'Kognitif', 'Anak mengenal matahari siang dan bulan malam sebagai ciptaan Allah.', '🌙'],
            [23, 2, 'Alam Semesta', 'Cuaca Ceria', 'Bahasa', 'Anak menyebut cuaca cerah, hujan, dan berangin serta kesiapan saat hujan.', '🌦️'],
            [24, 2, 'Binatang', 'Binatang Peliharaan', 'Sosial Emosional', 'Anak mengenal binatang peliharaan dan cara merawatnya dengan lembut.', '🐈'],
            [25, 2, 'Binatang', 'Binatang Ternak', 'Kognitif', 'Anak menyebut binatang ternak dan hasilnya: susu, telur, dan daging.', '🐄'],
            [26, 2, 'Binatang', 'Binatang Liar & Laut', 'Seni', 'Anak menirukan gerak binatang dan menyusun galeri binatang kelasnya.', '🐠'],
            [27, 2, 'Tanaman', 'Dari Bibit Menjadi Pohon', 'Kognitif', 'Anak mengamati kecambah dan menyebut kebutuhan tanaman: air, udara, cahaya.', '🌱'],
            [28, 2, 'Tanaman', 'Sayuran & Buah Lokal', 'Bahasa', 'Anak menyebut sayur dan buah khas Tasikmalaya serta rasanya.', '🍆'],
            [29, 2, 'Tanaman', 'Merawat Kebun Sekolah', 'Fisik Motorik', 'Anak menyiram dan membersihkan kebun sekolah dengan alat kecil aman.', '🪴'],
            [30, 2, 'Air & Tanah', 'Air di Sekitarku', 'Kognitif', 'Anak mengenal wujud air dan hemat air di rumah serta sekolah.', '💧'],
            [31, 2, 'Air & Tanah', 'Tanah, Batu & Pasir', 'Fisik Motorik', 'Anak menjelajah tekstur tanah, batu, dan pasir dengan tangan terbuka.', '🪨'],
            [32, 2, 'Musik & Gerak', 'Alat Musik Sederhana', 'Seni', 'Anak membuat giring-giring dan membunyikan ritme cepat serta lambat.', '🪇'],
            [33, 2, 'Musik & Gerak', 'Tari & Gerak Ceria', 'Seni', 'Anak menampilkan gerak lagu daerah dengan percaya diri.', '💃'],
            [34, 2, 'Kisah Para Nabi', 'Teladan Para Nabi', 'Nilai Agama & Moral', 'Anak mendengar kisah nabi dan menyebut satu pelajaran baiknya.', '📖'],
            [35, 2, 'Akhlak Baik', 'Berkata & Berbuat Baik', 'Nilai Agama & Moral', 'Anak mempraktikkan kata tolong, terima kasih, dan maaf dalam kegiatan.', '💬'],
            [36, 2, 'Gotong Royong', 'Membantu Bersama', 'Sosial Emosional', 'Anak ikut kerja bakti mini kelas: menyapu, menyusun, dan membereskan.', '🤝'],
            [37, 2, 'Negaraku', 'Indonesia Kebanggaanku', 'Seni', 'Anak menyanyikan lagu nasional sederhana dan mengenal bendera merah putih.', '🇮🇩'],
            [38, 2, 'Budaya Sunda', 'Adat & Bahasa Sunda', 'Bahasa', 'Anak mengenal sapaan Sunda, makanan khas, dan mainan tradisional.', '🎭'],
            [39, 2, 'Siap Naik Kelas', 'Semangat Menjadi Kakak Kelas', 'Sosial Emosional', 'Anak menceritakan kebanggaan dan persiapan menempuh kelas berikutnya.', '🎒'],
            [40, 2, 'Syukur Penutup', 'Alhamdulillah Setahun Belajar', 'Nilai Agama & Moral', 'Anak menceritakan perkembangannya setahun dan berdoa syukur bersama.', '🤲'],
        ];
        $qPt = $pdo->prepare('INSERT INTO peta_tema (minggu, semester, tema, sub_tema, fokus, capaian, emoji) VALUES (?,?,?,?,?,?,?)');
        foreach ($peta as $p) {
            $qPt->execute($p);
        }
    }

    // ---------- BANK 100+ AKTIVITAS (#57) — 108 aktivitas terkurasi ----------
    if ((int)$pdo->query('SELECT COUNT(*) FROM aktivitas')->fetchColumn() === 0) {
        // [judul, kategori, kelompok, tingkat, dimensi, alat, langkah, capaian, emoji, di_rumah]
        $aktivitas = [
            // --- Iman & Adab ---
            ['Wudhu Berurutan Bersama', 'Iman & Adab', 'semua', 1, 'Nilai Agama & Moral', 'Air bersih, gayung kecil', 'Anak menirukan urutan wudhu sambil menyebut tiap langkah, lalu berdoa sebelum masuk kelas.', 'Anak hafal urutan wudhu dan tekun melakukannya.', '🚰', 1],
            ['Kartu Kalimat Thayyibah', 'Iman & Adab', 'semua', 2, 'Nilai Agama & Moral', 'Kartu gambar kalimat thayyibah', 'Anak memilih kartu (alhamdulillah, subhanallah, masya Allah) dan menggunakannya saat pas kejadian hari itu.', 'Anak memakai kalimat thayyibah dalam situasi nyata.', '🎴', 1],
            ['Adab Makan ala Warung Mini', 'Iman & Adab', 'A', 1, 'Nilai Agama & Moral', 'Piring mainan, makanan tiruan', 'Anak berdoa sebelum makan, makan dengan tangan kanan, tidak bicara dengan mulut penuh, dan berdoa selesai makan.', 'Anak mempraktikkan adab makan dari awal hingga akhir.', '🍽️', 1],
            ['Menyapa Seperti Nabi', 'Iman & Adab', 'semua', 1, 'Nilai Agama & Moral', 'Tanpa alat', 'Anak berlatih salam, jabat tangan, dan menjawab salam dengan senyum membentuk lingkaran sapa.', 'Anak menyapa dengan salam dan senyum tanpa diminta.', '🤝', 0],
            ['Kisah Nabi Minggu Ini', 'Iman & Adab', 'semua', 2, 'Nilai Agama & Moral', 'Buku kisah nabi bergambar', 'Guru membacakan satu kisah nabi, anak menceritakan kembali bagian favoritnya dengan bahasa sendiri.', 'Anak menyebut satu pelajaran baik dari kisah nabi.', '📖', 1],
            ['Kejujuran Koin Emas', 'Iman & Adab', 'B', 2, 'Nilai Agama & Moral', 'Koin mainan, kotak amanah', 'Setiap anak menyimpan koin titipan satu hari; yang mengembalikan utuh mendapat stempel amanah.', 'Anak merawat titipan dan mengembalikannya utuh.', '🪙', 0],
            ['Doa Sebelum Tidur di Rumah', 'Iman & Adab', 'semua', 1, 'Nilai Agama & Moral', 'Kartu doa tidur', 'Keluarga membantu anak membaca doa tidur dan mencentang kartu setiap malam selama sepekan.', 'Anak membiasakan doa tidur tanpa diingatkan.', '🌙', 1],
            ['Berzikir Saat Berjalan', 'Iman & Adab', 'semua', 2, 'Nilai Agama & Moral', 'Tanpa alat', 'Saat antre atau berjalan di halaman, anak berzikir subhanallah sambil menghitung jari 33 kali.', 'Anak tenang dan hafal zikir harian.', '👣', 1],
            ['Teman Shalat Mini', 'Iman & Adab', 'B', 2, 'Nilai Agama & Moral', 'Sajadah kecil', 'Anak berpasangan menirukan gerak shalat berurutan bergantian sebagai imam kecil dan makmum.', 'Anak menirukan gerak shalat dengan tertib.', '🕋', 0],
            ['Peta Tempat Ibadah', 'Iman & Adab', 'B', 3, 'Nilai Agama & Moral', 'Gambar masjid dan tempat ibadah lain', 'Anak mengelompokkan gambar tempat ibadah dan menyebut nama serta adabnya dengan hormat.', 'Anak menghormati tempat ibadah dan adabnya.', '🗺️', 0],
            ['Hadits Mini Cinta Bersih', 'Iman & Adab', 'B', 3, 'Nilai Agama & Moral', 'Kartu hadits pendek bergambar', 'Anak menghafal satu hadits pendek tentang cinta bersih dan mengaitkannya dengan cuci tangan sebelum makan.', 'Anak hafal satu hadits pendek dan praktiknya.', '💛', 0],
            ['Pohon Amal Kelas', 'Iman & Adab', 'semua', 2, 'Nilai Agama & Moral', 'Pohon karton, daftar tempel', 'Setiap amal baik hari itu ditulis di daftar tempel; kelas melihat pohon amalnya makin rimbun tiap pekan.', 'Anak bangga beramal dan meneladan teman.', '🌳', 0],

            // --- Bahasa ---
            ['Tebak Nama Benda di Kantong', 'Bahasa', 'A', 1, 'Bahasa', 'Kantong rahasia, benda aman', 'Anak meraba benda dalam kantong lalu menebak namanya dan menyebut suara awalnya.', 'Anak mengenali suara awal nama benda.', '🎒', 1],
            ['Cerita Berantai Kelas', 'Bahasa', 'B', 3, 'Bahasa', 'Tanpa alat', 'Guru membuka satu kalimat, tiap anak menambah satu kalimat sampai jadi cerita kelas utuh.', 'Anak menyusun kalimat runtut dan mendengarkan teman.', '🧵', 0],
            ['Lomba Lari Kartu Huruf', 'Bahasa', 'A', 1, 'Bahasa', 'Kartu huruf besar', 'Guru menyebut huruf, anak berlari menjumpai kartu yang tepat lalu menyebut kata yang berawalan huruf itu.', 'Anak cepat mengenal bentuk huruf.', '🏃', 0],
            ['Rangkai Suku Kata', 'Bahasa', 'A', 2, 'Bahasa', 'Kartu suku kata', 'Anak menyusun dua kartu suku kata menjadi kata sederhana: bu-ku, ma-ta, sa-pi.', 'Anak merangkai suku kata menjadi kata.', '🔤', 1],
            ['Sirkus Cerita Gambar', 'Bahasa', 'semua', 2, 'Bahasa', 'Kartu gambar adegan', 'Anak memilih satu gambar dan bercerita tiga kalimat: siapa, di mana, sedang apa.', 'Anak bercerita tiga kalimat runtut.', '🖼️', 1],
            ['Pojok Baca Pasangan', 'Bahasa', 'semua', 1, 'Bahasa', 'Buku gambar kelas', 'Anak berdua membaca gambar bergantian: satu menunjuk, satu menyebut, lalu bertukar peran.', 'Anak gemar membaca gambar bersama teman.', '📚', 0],
            ['Tepuk Suku Kata', 'Bahasa', 'A', 1, 'Bahasa', 'Tanpa alat', 'Guru menyebut kata, anak menepuk jumlah suku katanya: ma-ta (dua tepuk), pi-sang (dua).', 'Anak memecah kata menjadi suku kata.', '👏', 1],
            ['Surat untuk Ibu Guru', 'Bahasa', 'B', 3, 'Bahasa', 'Kertas, crayon', 'Anak menulis surat gambar untuk guru lalu mempresentasikan isinya satu kalimat.', 'Anak menggambarkan ide dan menyampaikannya.', '💌', 0],
            ['Lomba Kata Ekspresi', 'Bahasa', 'semua', 2, 'Bahasa', 'Tanpa alat', 'Guru menyebut kata emosi, anak mengucapkannya dengan ekspresi dan nada yang cocok.', 'Anak mengenali nada bicara dan emosi.', '🎭', 1],
            ['Berburu Kartu Kata', 'Bahasa', 'B', 2, 'Bahasa', 'Kartu kata pendek', 'Anak berburu kartu kata dan menempelkannya pada benda yang benar di kelas.', 'Anak mengaitkan tulisan dengan benda nyata.', '🔍', 0],
            ['Wayang Jari Keluarga', 'Bahasa', 'A', 1, 'Bahasa', 'Panggung kardus, spidol wajah', 'Anak menampilkan wayang jari keluarganya dan mengenalkan tiap anggota dalam kalimat sederhana.', 'Anak berbicara di depan kelas dengan tenang.', '🖐️', 1],
            ['Tebak Bunyi di Sekitar', 'Bahasa', 'A', 1, 'Bahasa', 'Bunyi sekitar kelas', 'Anak menutup mata, mendengarkan bunyi sekitar (kipas, burung, kendaraan) lalu menamakannya.', 'Anak peka mendengar dan menyebut bunyi.', '👂', 1],

            // --- Numerasi ---
            ['Tangga Angka Lompat', 'Numerasi', 'A', 1, 'Kognitif', 'Tangga angka karton di lantai', 'Anak melompat di tangga angka sambil membilang naik 1-10, turun 10-1 bergantian.', 'Anak membilang maju dan mundur dengan gerak.', '🔢', 0],
            ['Warung Buah Koin Kertas', 'Numerasi', 'B', 2, 'Kognitif', 'Buah tiruan, koin kertas', 'Anak berbelanja buah dengan koin, menghitung sisa koin dan jumlah buah yang dibawa pulang.', 'Anak menghitung jumlah dan sisa dengan benda.', '🛒', 0],
            ['Pola Batik Karton', 'Numerasi', 'B', 2, 'Kognitif', 'Kartu pola batik Tasikmalaya', 'Anak melanjutkan pola warna batik sederhana ABAB lalu membuat pola versinya sendiri.', 'Anak menyusun dan melanjutkan pola.', '🧵', 1],
            ['Kotak Berat dan Ringan', 'Numerasi', 'A', 1, 'Kognitif', 'Dua kotak isi berbeda', 'Anak mengangkat dua kotak dan membandingkan mana yang lebih berat lalu mengurutkan tiga kotak.', 'Anak membandingkan berat dan mengurutkan.', '⚖️', 1],
            ['Taman Bentuk Geometri', 'Numerasi', 'A', 1, 'Kognitif', 'Bentuk geometri kayu', 'Anak menyusun rumah dan pohon dari lingkaran, segitiga, dan persegi sambil menyebut namanya.', 'Anak menyusun gambar dari bentuk geometri.', '🔺', 1],
            ['Urutan Tinggi Pendek', 'Numerasi', 'A', 1, 'Kognitif', 'Tanpa alat', 'Anak berpasangan membandingkan tinggi badan lalu berdiri berurut dari yang terpendek.', 'Anak mengurutkan tinggi dan memakai kata tinggi-pendek.', '📏', 0],
            ['Jam Kegiatanku', 'Numerasi', 'B', 3, 'Kognitif', 'Jam kertas berjarum', 'Anak menggeser jarum jam ke waktu kegiatan: jam 8 pagi belajar, jam 10 makan buah.', 'Anak mengaitkan waktu dengan kegiatan harian.', '🕐', 0],
            ['Sepuluh Kartu Anak Ayam', 'Numerasi', 'A', 1, 'Kognitif', 'Kartu anak ayam', 'Anak mengurutkan 10 kartu anak ayam sambil menyanyikan berhitung mundur dari sepuluh.', 'Anak berhitung mundur 10-1 dengan senang.', '🐣', 1],
            ['Kancing Berpasangan Angka', 'Numerasi', 'A', 2, 'Kognitif', 'Kancing warna, kartu angka', 'Anak memasangkan kancing sebanyak angka pada kartu: kartu 3 diisi 3 kancing merah.', 'Anak mengaitkan bilangan dengan banyaknya benda.', '🔘', 1],
            ['Sandal Karton Ukuran', 'Numerasi', 'A', 2, 'Kognitif', 'Sandal karton beragam ukuran', 'Anak mengurutkan sandal karton dari terkecil ke terbesar dan menyebut urutannya.', 'Anak mengurutkan ukuran panjang.', '🩴', 1],
            ['Berburu Angka di Kelas', 'Numerasi', 'semua', 2, 'Kognitif', 'Stiker angka tersembunyi', 'Anak mencari angka yang disembunyikan guru lalu menunjuk benda sebanyak angka yang ia temukan.', 'Anak mengaitkan angka dengan banyaknya benda.', '🕵️', 0],
            ['Bagi Kue Rata', 'Numerasi', 'B', 3, 'Kognitif', 'Kue plastisin, pisau plastik', 'Anak membagi kue plastisin dua dan tiga bagian sebesar mungkin untuk tiap teman.', 'Anak memahami pembagian yang adil sederhana.', '🎂', 0],

            // --- Sains ---
            ['Sikat Gigi Cangkang Telur', 'Sains', 'semua', 2, 'Kognitif', 'Cangkang telur, sikat gigi, pasta gigi', 'Cangkang telur direndam teh semalam; anak menyikat dan melihat bedanya dengan yang tidak disikat.', 'Anak memahami pentingnya menyikat gigi.', '🥚', 1],
            ['Kecambah di Botol Bening', 'Sains', 'B', 2, 'Kognitif', 'Botol bening, kapas, kacang hijau', 'Anak menempel kacang pada kapas basah di botol bening dan mengamati tunas tiap hari seminggu.', 'Anak mengamati pertumbuhan dari biji.', '🫘', 1],
            ['Selamatkan Mainan dari Es', 'Sains', 'A', 1, 'Kognitif', 'Es beku berisi mainan kecil', 'Mainan dibekukan dalam es; anak memikirkan cara melelehkan paling cepat tanpa memukul.', 'Anak mencoba ide mencairkan es dengan aman.', '🧊', 1],
            ['Panggung Bayangan Senter', 'Sains', 'A', 1, 'Kognitif', 'Senter, boneka karton', 'Di ruang redup, anak membuat bayangan hewan dan mengubah ukurannya dengan jarak senter.', 'Anak memahami cahaya membuat bayangan.', '🔦', 1],
            ['Tenggelam atau Mengapung', 'Sains', 'A', 1, 'Kognitif', 'Bak air kecil, benda aman', 'Anak menebak benda tenggelam atau mengapung lalu menguji dan menempel hasilnya di papan.', 'Anak menguji dugaan dan mencatat hasil.', '🛁', 1],
            ['Magnet Pemburu Klip', 'Sains', 'B', 2, 'Kognitif', 'Magnet kecil, klip, benda campur', 'Anak menyusupkan magnet melalui kertas untuk mengangkat klip dan mencari benda yang tertarik.', 'Anak menemukan benda yang ditarik magnet.', '🧲', 1],
            ['Hujan dalam Gelas', 'Sains', 'B', 2, 'Kognitif', 'Gelas bening, busa sabun, air pewarna', 'Busa sabun di atas air; tetes pewarna jatuh menembus busa seperti hujan — dipandu pendamping.', 'Anak melihat peristiwa hujan versi mini.', '🌧️', 1],
            ['Pelangi dalam Gelas', 'Sains', 'B', 3, 'Kognitif', 'Gelas bening, sirup beda warna', 'Pendamping menuang sirup paling manis paling bawah; anak menyebut warna dan urutannya.', 'Anak mengamati lapisan warna tersusun.', '🌈', 1],
            ['Balon Berdansa Listrik', 'Sains', 'A', 1, 'Kognitif', 'Balon, kain wol', 'Anak menggosok balon ke kain lalu menempelkannya di dinding atau membuat rambut kertas berdiri.', 'Anak melihat listrik statis sederhana.', '🎈', 1],
            ['Telepon Gelas Tali', 'Sains', 'B', 3, 'Kognitif', 'Dua gelas, tali benang panjang', 'Tali diikat ke dua gelas; ditarik lurus, anak berbisik dan temannya mendengar getarannya.', 'Anak menemukan suara berjalan lewat tali.', '📞', 1],
            ['Susu Warna Berputar', 'Sains', 'B', 2, 'Kognitif', 'Susu, piring, pewarna makanan, sabun cair', 'Tetes pewarna di susu; sentuh sabun cair di tengah dan warna berputar indah — dipandu pendamping.', 'Anak menyaksikan warna bergerak oleh sabun.', '🥛', 1],
            ['Perahu Kertas Jagoan', 'Sains', 'A', 2, 'Kognitif', 'Kertas, bak air, kelereng', 'Anak membuat perahu kertas lalu menguji berapa kelereng yang masih membuatnya mengapung.', 'Anak menguji daya muat perahu sederhana.', '⛵', 1],

            // --- Seni ---
            ['Lukisan Jari Keluargaku', 'Seni', 'A', 1, 'Seni', 'Cat jari, kertas besar', 'Anak mencetak jari menjadi lingkaran besar lalu menambahkan wajah ceria tiap anggota keluarga.', 'Anak mengekspresikan keluarga lewat cat jari.', '🖌️', 1],
            ['Origami Kupu-kupu', 'Seni', 'B', 2, 'Seni', 'Kertas origami warna', 'Anak melipat kertas jadi kupu-kupu dan menghias sayapnya dengan pola bebas.', 'Anak melipat dengan teliti dan menghias karya.', '🦋', 1],
            ['Mozaik Warna Karton', 'Seni', 'B', 3, 'Seni', 'Kacang/kancing warna, lem aman, karton', 'Anak menempel bahan warna membentuk gambar rumah atau bunga di karton.', 'Anak menyusun gambar dari bahan nyata.', '🧱', 0],
            ['Giring-Giring Buatan Sendiri', 'Seni', 'semua', 1, 'Seni', 'Dua gelas plastik, biji kering, selotip', 'Anak membuat giring-giring dari dua gelas dan biji kering lalu membunyikan ritme cepat dan lambat.', 'Anak membuat dan memainkan alat musik sederhana.', '🪇', 1],
            ['Tari Sunda Mini', 'Seni', 'B', 2, 'Seni', 'Musik degung ringan', 'Anak menirukan gerak tangan tari Sunda sederhana sambil menyapa "sampurasun".', 'Anak menampilkan gerak tari daerah dengan bangga.', '💃', 0],
            ['Kolase Koran Bekas', 'Seni', 'semua', 2, 'Seni', 'Koran bekas sobekan, lem, karton', 'Anak menyobek dan menempel koran membentuk huruf awal namanya.', 'Anak membentuk huruf dari kolase.', '📰', 1],
            ['Cetakan Daun Cantik', 'Seni', 'A', 1, 'Seni', 'Daun berbeda bentuk, cat, kertas', 'Anak mencetak daun dengan cat dan membaca bentuk urat daun yang muncul.', 'Anak mengenal bentuk daun lewat cetakan.', '🍃', 1],
            ['Bendera Mini Merah Putih', 'Seni', 'B', 2, 'Seni', 'Kertas merah putih, tali, stik es krim', 'Anak membuat bendera mini untuk menghias kelas menjelang hari kemerdekaan.', 'Anak membuat karya bertema nasional.', '🇮🇩', 1],
            ['Boneka Kaos Kaki', 'Seni', 'B', 3, 'Seni', 'Kaos kaki, kancing, isoli', 'Anak membuat boneka kaos kaki sederhana dan memberinya nama serta watak.', 'Anak mencipta karya tiga dimensi sederhana.', '🧦', 1],
            ['Mural Bersama Teman', 'Seni', 'semua', 2, 'Seni', 'Kertas gulung besar, crayon', 'Kelas menggambar satu tema besar bersama: setiap anak satu bagian, hasilnya satu mural.', 'Anak berkolaborasi dalam karya besar.', '🖍️', 0],
            ['Topeng Binatang Karton', 'Seni', 'A', 1, 'Seni', 'Karton, tali, spidol', 'Anak membuat topeng binatang lalu menirukan suara dan geraknya.', 'Anak berkarya dan berperan sebagai binatang.', '🦊', 1],
            ['Menara Kardus Kelas', 'Seni', 'semua', 3, 'Seni', 'Kardus bekas kecil', 'Anak menyusun kardus menjadi kota mini kelas dan menamai tiap menara.', 'Anak merancang bangunan dari bahan bekas.', '🏰', 0],

            // --- Motorik Halus ---
            ['Meronce Manik-Manik', 'Motorik Halus', 'A', 2, 'Fisik Motorik', 'Manik besar, tali', 'Anak meronce manik mengikuti pola warna guru lalu merancang polanya sendiri.', 'Anak meronce sesuai pola dengan mantap.', '📿', 1],
            ['Jemuran Kain Mini', 'Motorik Halus', 'A', 1, 'Fisik Motorik', 'Jepit kayu, kain kecil, tali', 'Anak menjepit kain ke tali jemuran mini sesuai warna yang disebut.', 'Anak menjepit dengan jempol dan telunjuk kuat.', '🧺', 1],
            ['Kelereng Sendok Estafet', 'Motorik Halus', 'B', 2, 'Fisik Motorik', 'Sendok, kelereng, mangkuk', 'Anak memindahkan kelereng dengan sendok dari mangkuk ke mangkuk tanpa jatuh.', 'Anak mengendalikan tangan dengan presisi.', '🥄', 1],
            ['Gunting Jalur Bergelombang', 'Motorik Halus', 'B', 2, 'Fisik Motorik', 'Gunting aman, kertas bergaris', 'Anak menggunting mengikuti jalur lurus lalu bergelombang dengan aman.', 'Anak menggunting mengikuti garis.', '✂️', 1],
            ['Jahit Kartu Huruf', 'Motorik Halus', 'A', 1, 'Fisik Motorik', 'Karton berlubang, benang warna', 'Anak menjahit karton berlubang dengan benang membentuk huruf awal namanya.', 'Anak melatih koordinasi mata dan tangan.', '🧶', 1],
            ['Stiker Jejak Bintang', 'Motorik Halus', 'A', 1, 'Fisik Motorik', 'Stiker bintang, papan titik', 'Anak menempel stiker mengikuti jejak titik membentuk bulan dan bintang.', 'Anak menempel kecil dengan teliti.', '⭐', 1],
            ['Tutup Botol Pasangan', 'Motorik Halus', 'A', 2, 'Fisik Motorik', 'Botol beragam ukuran', 'Anak membuka dan menutup botol sesuai ukuran tutupnya secara bergantian.', 'Anak memutar tutup dengan jari semakin cekatan.', '🧴', 1],
            ['Lukisan Titik Cotton Bud', 'Motorik Halus', 'A', 1, 'Fisik Motorik', 'Cotton bud, cat, kertas', 'Anak mewarnai gambar dengan titik-titik cotton bud membentuk bunga.', 'Anak menitik cat dengan sabar.', '🌸', 1],
            ['Adonan Huruf Rapi', 'Motorik Halus', 'B', 2, 'Fisik Motorik', 'Plastisin', 'Anak memilin adonan membentuk huruf hijaiyah atau alfabet sesuai huruf minggu ini.', 'Anak membentuk huruf dengan otot jari.', '🌀', 1],
            ['Kancing Baju Latihan', 'Motorik Halus', 'B', 3, 'Fisik Motorik', 'Papan latihan kancing baju', 'Anak melatih membuka dan mengancing papan latihan baju berpasangan.', 'Anak mengancing baju sendiri dengan mandiri.', '👕', 1],
            ['Menara Balok Tipis', 'Motorik Halus', 'A', 2, 'Fisik Motorik', 'Balok kecil', 'Anak menyusun menara balok kecil setinggi mungkin tanpa roboh, dihitung bersama.', 'Anak menyeimbangkan tangan saat menyusun.', '🧱', 1],
            ['Mengikis Sabun Aman', 'Motorik Halus', 'B', 3, 'Fisik Motorik', 'Sabun padat, pengikis kayu aman', 'Dipandu penuh, anak mengikis sabun dengan pengikis kayu aman mengikuti garis.', 'Anak mengendalikan alat dengan arahan pendamping.', '🧼', 0],

            // --- Motorik Kasar ---
            ['Lompat Lingkaran Warna', 'Motorik Kasar', 'A', 1, 'Fisik Motorik', 'Lingkaran lantai warna', 'Anak melompat lingkaran sesuai warna yang disebut guru tanpa menyentuh garis.', 'Anak melompat dengan keseimbangan bagus.', '🟢', 0],
            ['Jalan di Atas Tali', 'Motorik Kasar', 'semua', 1, 'Fisik Motorik', 'Tali di lantai', 'Anak berjalan di atas tali lurus lalu zig-zag dengan tangan di samping menjaga keseimbangan.', 'Anak berjalan di jalur sempit dengan mantap.', '➰', 0],
            ['Lempar Bola ke Keranjang', 'Motorik Kasar', 'B', 2, 'Fisik Motorik', 'Bola kecil, keranjang', 'Anak melempar bola ke keranjang dari jarak bertahap dan mencatat rekor kelasnya.', 'Anak melempar dengan target yang makin akurat.', '🏀', 0],
            ['Estafet Sendok Bola Pingpong', 'Motorik Kasar', 'B', 2, 'Fisik Motorik', 'Sendok, bola pingpong', 'Anak berestafet membawa bola di sendok tanpa jatuh, jalan dan lari bergantian.', 'Anak bergerak cepat dengan kendali baik.', '🥢', 0],
            ['Senam Ceria Lagu Anak', 'Motorik Kasar', 'semua', 1, 'Fisik Motorik', 'Lagu senam anak', 'Anak mengikuti senam lagu populer anak sambil menirukan gerak guru dengan semangat.', 'Anak mengikuti rangkaian senam penuh semangat.', '🤸', 1],
            ['Merangkak Gua Karton', 'Motorik Kasar', 'A', 1, 'Fisik Motorik', 'Gua dari karton atau kursi', 'Anak merangkak menembus gua karton dan keluar dari sisi lain tanpa menyenggol dindingnya.', 'Anak merangkak dengan koordinasi bagus.', '🕳️', 0],
            ['Sentuh Bagian Tubuh', 'Motorik Kasar', 'A', 1, 'Fisik Motorik', 'Tanpa alat', 'Guru menyebut bagian tubuh, anak menyentuhnya cepat sambil berdiri di satu kaki kadang-kadang.', 'Anak cepat merespons dan menjaga keseimbangan.', '🖐️', 1],
            ['Tendang Gerbang Botol', 'Motorik Kasar', 'B', 2, 'Fisik Motorik', 'Bola, botol susun', 'Anak menendang bola menyasar gerbang botol dari jarak dekat lalu makin jauh.', 'Anak menendang dengan arah yang terarah.', '⚽', 0],
            ['Balon Tak Jatuh', 'Motorik Kasar', 'semua', 1, 'Fisik Motorik', 'Balon', 'Anak menepuk balon agar tak jatuh ke lantai, dihitung berapa kali tepukan bertahan.', 'Anak bergerak dinamis menjaga balon tetap naik.', '🎈', 1],
            ['Ikan-Ikan Berenang', 'Motorik Kasar', 'semua', 1, 'Fisik Motorik', 'Tanpa alat', 'Anak berbaris menirukan ikan berenang mengikuti kepala baris, belok kanan-kiri mengikuti aba-aba.', 'Anak berbaris dan mengikuti arah dengan tertib.', '🐟', 0],
            ['Tarik Sarung Bantal', 'Motorik Kasar', 'B', 3, 'Fisik Motorik', 'Sarung bantal ringan', 'Anak berdua menarik sarung bantal ringan dengan tenaga seimbang, yang kalah beri pujian.', 'Anak bermain tanding dengan tenaga terkendali.', '🪢', 0],
            ['Yoga Pohon dan Perahu', 'Motorik Kasar', 'semua', 2, 'Fisik Motorik', 'Matras', 'Anak menirukan pose yoga sederhana: pohon (berdiri satu kaki) dan perahu (duduk lempeng).', 'Anak menahan pose sederhana dengan tenang.', '🧘', 1],

            // --- Alam & Lingkungan ---
            ['Biji Jagung di Gelas', 'Alam & Lingkungan', 'B', 2, 'Kognitif', 'Gelas, tanah, biji jagung', 'Anak menanam biji jagung di gelas bertuliskan namanya dan menyiram tiap hari sekolah.', 'Anak merawat tanaman dan mencatat pertumbuhannya.', '🌽', 0],
            ['Berburu Bentuk Daun', 'Alam & Lingkungan', 'semua', 1, 'Kognitif', 'Halaman sekolah, kantong kecil', 'Anak mengumpulkan tiga daun berbeda bentuk dan menyebut perbedaannya di kelas.', 'Anak mengamati variasi bentuk daun.', '🍂', 0],
            ['Wisata Halaman: Siapa yang Tinggal di Sana', 'Alam & Lingkungan', 'semua', 1, 'Kognitif', 'Kaca pembesar', 'Anak menjelajah halaman dengan kaca pembesar mencari semut, kupu-kupu, dan cacing tanpa menyentuh.', 'Anak mengamati makhluk hidup dengan hormat.', '🐞', 0],
            ['Hemat Air Ahli Kecil', 'Alam & Lingkungan', 'semua', 1, 'Sosial Emosional', 'Keran air', 'Anak berlatih menutup keran saat selesai dan menyiram tanaman secukupnya saja.', 'Anak membiasakan hemat air di sekolah.', '💧', 1],
            ['Memilah Sampah Kelas', 'Alam & Lingkungan', 'B', 2, 'Kognitif', 'Tong basah dan kering mini', 'Anak membuang sampah ke tong yang tepat dan mencatat banyaknya sampah basah hari ini.', 'Anak memilah sampah basah dan kering.', '🗑️', 0],
            ['Jejak Kaki di Alam', 'Alam & Lingkungan', 'A', 1, 'Fisik Motorik', 'Halaman, pasir, rumput', 'Anak berjalan di rumput, pasir, dan tanah sambil menyebut rasanya: lembut, kasar, sejuk.', 'Anak mengenal tekstur alam dengan tubuhnya.', '🦶', 0],
            ['Mencari Teduh Matahari', 'Alam & Lingkungan', 'A', 1, 'Kognitif', 'Halaman pagi', 'Anak mencari tempat teduh dan menyebut kenapa teduh: matahari tidak langsung menyinari.', 'Anak memahami bayangan benda besar.', '🌤️', 0],
            ['Papan Cuaca Kelas', 'Alam & Lingkungan', 'semua', 1, 'Kognitif', 'Papan cuaca kartu', 'Tiap pagi anak bergantian menandai cuaca hari itu di papan kelas sambil menjelaskan alasannya.', 'Anak membaca cuaca dan melaporkannya.', '🌦️', 0],
            ['Jurnal Bintang Malam', 'Alam & Lingkungan', 'B', 2, 'Kognitif', 'Langit malam, pendamping keluarga', 'Keluarga menemani anak melihat bintang dan menggambar bentuk yang mereka lihat untuk dibawa ke kelas.', 'Anak mengamati langit malam bersama keluarga.', '🌌', 1],
            ['Dari Kebun ke Meja Makan', 'Alam & Lingkungan', 'B', 2, 'Kognitif', 'Sayur segar', 'Anak mengenal sayur segar dari kebun, mencium aromanya, lalu mencicipi hidangan bersama.', 'Anak menghargai proses makanan dari kebun.', '🥗', 0],
            ['Kandang Semut Sementara', 'Alam & Lingkungan', 'B', 3, 'Kognitif', 'Gelas bening, tanah, daun', 'Anak membuat tempat semut sementara, mengamati jalannya sebentar, lalu melepaskannya kembali.', 'Anak mengamati semut lalu melepaskannya dengan hormat.', '🐜', 0],
            ['Panen Kebun Kita Bersama', 'Alam & Lingkungan', 'semua', 2, 'Sosial Emosional', 'Kebun sekolah', 'Anak ikut memanen hasil kebun sekolah, membersihkannya, dan berbagi rata dengan kelas.', 'Anak menikmati hasil kerja bersama dan berbagi.', '🧺', 0],

            // --- Sosial & Emosi ---
            ['Kotak Perasaan Kartu', 'Sosial & Emosi', 'semua', 1, 'Sosial Emosional', 'Kartu wajah emosi', 'Anak memilih kartu emosi pagi itu dan bercerita singkat kenapa ia merasa begitu.', 'Anak menyebut perasaannya dengan kata yang tepat.', '🎭', 1],
            ['Tukar Mainan Satu Jam', 'Sosial & Emosi', 'semua', 1, 'Sosial Emosional', 'Mainan milik anak', 'Anak menukar mainan dengan teman selama satu jam lalu mengembalikan utuh dengan ucapan terima kasih.', 'Anak merawat milik teman dan berbagi dengan senang.', '🔄', 0],
            ['Panggilan Sayang', 'Sosial & Emosi', 'A', 1, 'Sosial Emosional', 'Tanpa alat', 'Anak berlatih memanggil teman dengan panggilan sayang dan teman menjawab dengan senyum.', 'Anak menghargai teman lewat panggilan yang baik.', '🤗', 0],
            ['Estafet Sabar Antre', 'Sosial & Emosi', 'semua', 1, 'Sosial Emosional', 'Stempel, papan antrean', 'Permainan antre: anak mengantre menerima stempel, menunggu dengan tenang tanpa menyerobot.', 'Anak menunggu giliran dengan sabar.', '🧘‍♂️', 0],
            ['Kartu Tolong dan Terima Kasih', 'Sosial & Emosi', 'A', 1, 'Sosial Emosional', 'Kartu ungkapan', 'Anak memakai kartu "tolong" dan "terima kasih" saat meminta dan menerima bantuan hari itu.', 'Anak berbahasa sopan saat berinteraksi.', '🙏', 1],
            ['Membantu Guru Kecil', 'Sosial & Emosi', 'B', 2, 'Sosial Emosional', 'Tanpa alat', 'Anak bergilir menjadi "guru kecil": membagikan alat, mengingatkan teman, dan membuka doa.', 'Anak bertanggung jawab dengan bangga.', '🧑‍🏫', 0],
            ['Puzzle Berdua', 'Sosial & Emosi', 'semua', 2, 'Sosial Emosional', 'Puzzle besar', 'Anak berdua menyusun puzzle dengan berbagi giliran tanpa bertengkar.', 'Anak bekerja sama menyelesaikan tugas bersama.', '🧩', 1],
            ['Tepuk Semangat Teman', 'Sosial & Emosi', 'semua', 1, 'Sosial Emosional', 'Tanpa alat', 'Setiap anak memberi pujian satu teman: "Kamu hebat karena…" lalu kelas menepuk semangat.', 'Anak memuji teman dengan kata yang jujur.', '👏', 0],
            ['Maaf dan Terima Maaf', 'Sosial & Emosi', 'semua', 2, 'Sosial Emosional', 'Tanpa alat', 'Permainan jembatan: anak yang bersenggolan meminta maaf dan melanjutkan bermain damai.', 'Anak meminta dan menerima maaf dengan mudah.', '🤲', 0],
            ['Ngobrol Pagi: Baru dari Rumah', 'Sosial & Emosi', 'semua', 1, 'Bahasa', 'Tanpa alat', 'Lingkar pagi: anak menceritakan satu hal di rumahnya semalam, teman mendengarkan dengan tenang.', 'Anak bercerita dan mendengarkan dengan hormat.', '🌅', 0],
            ['Kartu Janji Sayang Bumi', 'Sosial & Emosi', 'B', 3, 'Sosial Emosional', 'Kartu janji, crayon', 'Anak berjanji satu aksi sayang bumi dan menggambar janjinya di kartu janji kecil.', 'Anak menunjukkan kepedulian pada lingkungan.', '🌍', 1],
            ['Petugas Harian Kelas', 'Sosial & Emosi', 'B', 2, 'Sosial Emosional', 'Papan tugas kelas', 'Anak bergantian menjadi penjaga papan, pembuka pintu, dan penata buku sesuai jadwal kelas.', 'Anak menjalankan tugas kelas dengan disiplin.', '📋', 0],
        ];

        // Kurasi pakar PAUD: 2/3 konten awal dinyatakan DIKURASI, sisanya
        // MENUNGGU untuk memamerkan alur persetujuan dua mata di Zona Kepala.
        $qAc = $pdo->prepare('INSERT INTO aktivitas (id, judul, kategori, kelompok, tingkat, dimensi, alat, langkah, capaian, emoji, di_rumah, kurasi, kurasi_oleh, kurasi_catatan, kurasi_tanggal) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $nKurasiAwal = 0;
        foreach ($aktivitas as $a) {
            $status = (++$nKurasiAwal % 3 === 0) ? 'MENUNGGU' : 'DIKURASI';
            $qAc->execute([
                uid(), $a[0], $a[1], $a[2], $a[3], $a[4], $a[5], $a[6], $a[7], $a[8], $a[9],
                $status,
                $status === 'DIKURASI' ? 'Tim Kurasi PAUD' : '',
                $status === 'DIKURASI' ? 'Sesuai perkembangan usia dan aman untuk anak.' : '',
                $status === 'DIKURASI' ? hari_ini() : '',
            ]);
        }
    }

    // ---------- KONTEN IMAN & ADAB (#58) — 6 kisah nabi + 12 adab harian ----------
    if ((int)$pdo->query('SELECT COUNT(*) FROM konten_islami')->fetchColumn() === 0) {
        $islami = [
            // --- KISAH PARA NABI (6) ---
            ['KISAH', 'Nabi Adam: Manusia Pertama', '🌤️', 'Nabi Adam adalah manusia pertama yang dibuat Allah dari tanah. Allah mengajari Adam nama-nama benda yang belum pernah ada. Para malaikat takjub, tapi iblis sombong dan tidak mau menuruti perintah Allah. Ananda, ilmu membuat kita lebih dekat dengan Allah — jadilah anak yang suka belajar seperti Nabi Adam.', 'Rajin belajar dan tidak sombong membuat Allah sayang.', 1],
            ['KISAH', 'Nabi Nuh dan Kapal Besar', '🚢', 'Nabi Nuh berdakwah bertahun-tahun, tetapi hanya sedikit yang percaya. Allah menyuruhnya membuat kapal besar. Anak-anak kecil di kampung Nuh ikut membawa papan kayu! Saat banjir datang, kapal itu menyelamatkan Nuh, keluarganya, dan binatang-binatang. Banjir berhenti, semua bersyukur di atas kapal.', 'Mendengarkan nasihat baik menyelamatkan kita.', 2],
            ['KISAH', 'Nabi Ibrahim dan Langit Berbintang', '⭐', 'Nabi Ibrahim mencari Tuhan yang sebenarnya. Malam hari, ia melihat bintang yang terang banyak sekali. Tetapi bintang bisa hilang saat pagi. Bulan pun bisa hilang. Akhirnya ia memahami: hanya Allah yang selalu ada! Nabi Ibrahim menjadi orang yang paling mencintai Allah.', 'Hanya Allah yang kita sembah, tidak ada lainnya.', 2],
            ['KISAH', 'Nabi Yusuf dan Jaket Cantik', '👕', 'Nabi Yusuf punya jaket cantik pemberian ayah. Kakak-kakaknya iri hati lalu membuangnya ke sumur. Tetapi Yusuf tidak marah dan tetap berbuat baik. Bertahun-tahun kemudian, Yusuf menjadi pejabat besar di Mesir dan memaafkan kakak-kakaknya dengan lapang dada.', 'Memaafkan membuat hati kita ringan dan bahagia.', 2],
            ['KISAH', 'Nabi Musa dan Air Laut Terbelah', '🌊', 'Nabi Musa dan kaumnya dikejar oleh Raja yang sombong. Di depan mereka laut biru lebar, di belakang musuh datang! Anak-anak khawatir, tapi Musa tenang berdoa. Allah membelah laut menjadi dua, kaumnya berjalan di jalur kering. Ketika musuh mengejar, laut kembali menutup. Allah menyelamatkan orang-orang beriman.', 'Bertawakal kepada Allah saat kesulitan.', 3],
            ['KISAH', 'Nabi Yunus di Perut Ikan', '🐋', 'Nabi Yunus berlayar di kapal, lalu jatuh ke laut dan ditelan ikan raksasa. Di dalam perut ikan yang gelap, ia tidak putus asa. Ia berzikir: "Tidak ada Tuhan selain Engkau, Mahasuci Engkau, sesungguhnya aku berada dalam keadaan zalim diri sendiri." Allah mendengar dan menyelamatkannya.', 'Berzikir dan tidak putus asa — Allah selalu mendengar.', 3],

            // --- ADAB HARIAN (12) ---
            ['ADAB', 'Adab Makan dan Minum', '🍽️', 'Sebelum makan, baca doa: "Bismillah". Makan dengan tangan kanan, dari bagian terdekat. Makan secukupnya, jangan boros. Setelah selesai, ucapkan "Alhamdulillah". Kalau makan bersama, tunggu semua teman siap dan tidak mencuri gerak.', 'Bismillah sebelum, alhamdulillah setelah, tangan kanan, secukupnya.', 1],
            ['ADAB', 'Adab Tidur', '🌙', 'Sebelum tidur, wudhu dulu, lalu tidur di miring kanan dengan tangan di bawah pipi. Baca doa tidur: "Bismillahika wajjahtu wajhi...". Jangan tidur dalam keadaan marah. Bangun tidur baca doa bangun dan bersihkan tempat tidur.', 'Tidur di miring kanan, doa sebelum dan sesudah tidur.', 1],
            ['ADAB', 'Adab Masuk Kamar Mandi', '🚪', 'Masuk kamar mandi dengan kaki kiri sambil baca "Bismillah, Allahumma inni a\'udzu bika minal khubutsi wal khabaits". Jangan menghadap kiblat saat buang air. Keluar dengan kaki kanan dan baca doa keluar. Setelahnya cuci tangan bersih.', 'Masuk kaki kiri, keluar kaki kanan, jaga kiblat, cuci tangan.', 2],
            ['ADAB', 'Adab Bersin dan Menguap', '🤧', 'Saat bersin, tutup mulut dengan tangan dan ucapkan "Alhamdulillah". Teman menjawab "Yarhamukallah". Saat menguap, tahan sebisa mungkin dan tutup mulut — menguap lebar itu dari setan dan membuat kita terlihat malas.', 'Bersin: alhamdulillah. Menguap: tahan dan tutup mulut.', 1],
            ['ADAB', 'Adab Berbicara', '💬', 'Bicara yang benar dan baik. Jangan berbicara kasar, menyindir, atau berteriak. Gunakan kata: tolong, terima kasih, maaf. Berbicara dengan suara jelas saat dibutuhkan dan diam dengan baik saat orang lain berbicara.', 'Kata baik dan suara sopan membuat disukai teman.', 1],
            ['ADAB', 'Adab Kepada Orang Tua', '👨‍👩‍👧', 'Berbicara lembut kepada Ayah dan Ibu, tidak membentak. Panggil dengan sebutan yang manis: "Ayah", "Ibu". Dukung dengan senyum dan tawarkan bantuan. Doakan orang tua: "Rabbir hamhuma kama rabbayani shaghira".', 'Bicara lembut, bantu dengan senyum, doakan orang tua.', 1],
            ['ADAB', 'Adab Kepada Guru', '👩‍🏫', 'Guru mengajari kita banyak hal — lebih berhak dihormati. Sambut guru dengan salam, berdiri saat masuk, duduk dengan tertib. Dengarkan saat guru bicara, tanya dengan sopan, dan jangan berbicara mengalahkan guru.', 'Salam, duduk tertib, dengarkan, tanya dengan sopan.', 1],
            ['ADAB', 'Adab Bersalam dan Berjabat', '🤝', 'Saat bertemu teman, ucapkan salam lebih dulu: "Assalamu\'alaikum". Tawarkan jabat tangan hangat. Teman menjawab "Wa\'alaikumussalam". Yang datang memberi salam, yang duduk menjawab — dua-duanya mendapat pahala.', 'Memberi salam lebih dulu dan menjawabnya dengan senyum.', 1],
            ['ADAB', 'Adab Masuk dan Keluar Rumah', '🏠', 'Sebelum masuk rumah, lihat dulu dan ucapkan salam — bisa untuk anggota keluarga meski tidak terlihat. Masuk dengan kaki kanan dan baca doa masuk. Saat keluar rumah, baca doa keluar dan pamit kepada orang tua.', 'Salam, kaki kanan, baca doa, pamit kepada orang tua.', 2],
            ['ADAB', 'Adab Berpamitan', '👋', 'Kalau mau keluar atau berpindah tempat, pamit dulu: "Ibu, Aisyah mau ke toilet ya". Jangan pergi tanpa pamit agar tidak membuat orang khawatir. Setelah kembali, kabari bahwa sudah pulang.', 'Pamit dulu sebelum pergi agar orang tidak khawatir.', 1],
            ['ADAB', 'Adab Meminta Izin Masuk', '🚦', 'Sebelum masuk kamar orang lain, ketuk pintu tiga kali lembut sambil membaca doa masuk. Kalau tidak dijawab, tunggu sebentar, jangan langsung masuk. Anak sholeh tidak melihat isi kamar orang tanpa izin.', 'Ketuk pintu lembut, tunggu izin, tidak mengintip.', 2],
            ['ADAB', 'Adab Kepada Teman yang Sakit', '🩹', 'Kalau ada teman yang sakit atau jatuh, kita menyapanya: "Apa kamu baik-baik saja?". Ajak orang dewasa menolong. Kalau teman tinggal di rumah karena sakit, kita berdoa untuknya dan bisa mengirim pesan semangat.', 'Menanyakan kabar, memanggil orang dewasa, berdoa untuk teman.', 2],
        ];
        $qIs = $pdo->prepare('INSERT INTO konten_islami (id, jenis, judul, emoji, isi, hikmah, tingkat, kurasi, kurasi_oleh, kurasi_catatan, kurasi_tanggal) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
        foreach ($islami as $i => $k) {
            $status = ($i % 4 === 3) ? 'MENUNGGU' : 'DIKURASI';
            $qIs->execute([
                uid(), $k[0], $k[1], $k[2], $k[3], $k[4], $k[5], $status,
                $status === 'DIKURASI' ? 'Tim Kurasi PAUD' : '',
                $status === 'DIKURASI' ? 'Bahasa ramah anak dan sesuai usia.' : '',
                $status === 'DIKURASI' ? hari_ini() : '',
            ]);
        }
    }

    // ---------- SAINS MINI AMAN (#59) — 12 eksperimen ----------
    if ((int)$pdo->query('SELECT COUNT(*) FROM sains_mini')->fetchColumn() === 0) {
        $sains = [
            ['Pelangi dalam Gelas', '🌈', 'Gelas bening, sirup tiga rasa beda warna', '1) Pendamping menuang sirup paling manis paling bawah. 2) Sirup kedua dituang perlahan lewat sendok. 3) Sirup terakhir paling atas. 4) Anak menyebut urutan warna dari bawah ke atas.', 'Warna-warni tersusun rapi seperti pelangi dalam gelas!', 'Sedia di atas lap kain; tidak diminum — hanya untuk melihat.', 'Kognitif', 2],
            ['Hujan dalam Gelas', '🌧️', 'Gelas bening, air, busa sabun cair, pewarna makanan', '1) Busa sabun diletakkan di atas air dalam gelas. 2) Tetesi busa dengan pewarna biru. 3) Anak memperhatikan tetes turun menembus busa. 4) Sebutkan: awan penuh air lalu turun hujan!', 'Tetesan biru jatuh dari busa — hujan versi meja makan.', 'Dipandu pendamping; pewarna tidak diminum.', 'Kognitif', 2],
            ['Tenggelam atau Mengapung', '🛁', 'Bak air kecil, sendok, batu kecil, buah jeruk, kunci, kertas', '1) Anak menebak tiap benda tenggelam atau mengapung. 2) Uji satu per satu sambil berteriak senang. 3) Pisahkan hasil ke dua wadah. 4) Temukan: jeruk mengapung, kunci tenggelam!', 'Dugaan bisa benar atau salah — mencoba adalah cara belajar.', 'Keringkan tangan setelah selesai; air tidak diminum.', 'Kognitif', 1],
            ['Magnet Pemburu Klip', '🧲', 'Magnet, klip kertas, sendok plastik, kancing, kertas', '1) Klip disebar di meja. 2) Magnet diselipkan di bawah kertas — klip berjalan tanpa disentuh! 3) Uji benda lain: sendok plastik, kancing. 4) Catat mana yang tertarik.', 'Baja tertarik magnet, plastik tidak — magnet punya kekuatan rahasia.', 'Magnet jangan dekat HP atau kartu.', 'Kognitif', 2],
            ['Balon Berdansa Listrik', '🎈', 'Balon, kain wol/rambut, kertas rambut kecil', '1) Balon ditiup dan diketok. 2) Gosok balon ke kain atau rambut sepuluh kali. 3) Tempelkan balon ke dinding — ia bertahan! 4) Dekatkan ke potong kertas: rambut kertas ikut berdiri.', 'Gosokan kecil membuat balon menarik benda ringan — listrik statis.', 'Balon jangan ditelan; buang setelah permainan.', 'Kognitif', 1],
            ['Panggung Bayangan Senter', '🔦', 'Senter, ruangan redup, tangan dan boneka karton', '1) Ruangan diredupkan. 2) Anak membuat bayangan burung dengan tangan. 3) Boneka karton diarahkan ke senter — bayangan besar muncul di dinding. 4) Dekatkan/menjauhkan: bayangan berubah ukuran.', 'Cahaya tertutup benda membuat bayangan; jarak mengubah ukurannya.', 'Jangan arahkan senter ke mata.', 'Kognitif', 1],
            ['Perahu Kertas Jagoan', '⛵', 'Kertas, bak air, kelereng kecil', '1) Anak melipat perahu kertas. 2) Letakkan di air — mengapung! 3) Masukkan kelereng satu per satu. 4) Hitung berapa kelereng sebelum perahu terbenam, catat rekor.', 'Perahu bisa muat beban — sampai batas tertentu ia tenggelam.', 'Air tumpah di lap; kertas basah dibuang ke tong.', 'Kognitif', 2],
            ['Es yang Bersembunyi', '🧊', 'Mainan kecil dibekukan dalam es, air hangat dalam mangkuk, sendok', '1) Mainan diselamatkan dari balok es! 2) Anak mencoba: menyentuh es, merendam di air hangat, meniup. 3) Bandingkan cara mana paling cepat. 4) Yang paling cepat menang.', 'Es mencair jadi air saat hangat — panas mengalahkan dingin.', 'Air hangat hanya hangat (bukan panas); dipandu pendamping.', 'Kognitif', 1],
            ['Kecambah di Botol Bening', '🫘', 'Botol bening, kapas, kacang hijau, air', '1) Kapas dibasahi di dasar botol. 2) Kacang hijau ditempel di kapas. 3) Setiap pagi anak mengamati dan menyiram sedikit. 4) Seminggu: tunas muncul — gambarkan perkembangannya!', 'Biji kecil bisa tumbuh jadi tanaman dengan air dan cahaya.', 'Botol tidak diminum; cuci tangan setelah bermain tanah/air.', 'Kognitif', 2],
            ['Sikat Gigi Cangkang Telur', '🦷', 'Cangkang telur bersih, teh basah, gelas teh, sikat gigi, pasta gigi', '1) Cangkang telur direndam teh semalam sampai berubah warna. 2) Satu cangkang disikat dengan pasta gigi, satu tidak. 3) Bandingkan warnanya. 4) Gigi kita juga bisa berlubang kalau tidak disikat!', 'Sikat gigi menjauhkan warna dan kotoran — sama seperti di gigi kita.', 'Cangkang dan teh tidak dimakan; hanya untuk eksperimen.', 'Kognitif', 2],
            ['Telepon Gelas Tali', '📞', 'Dua gelas kertas, tali benang panjang, pensil', '1) Tali menembus dasar dua gelas, diikat pensil kecil. 2) Tali ditarik lurus dan kencang. 3) Satu anak berbisik di gelasnya, temannya menyimak di gelas satunya. 4) Suara berjalan lewat tali!', 'Suara adalah getaran — getaran berjalan lewat tali ke telinga teman.', 'Tali ditarik tidak terlalu kuat agar tidak melukai.', 'Kognitif', 3],
            ['Susu Warna Berputar', '🥛', 'Susu cair di piring, pewarna makanan, sabun cair, cotton bud', '1) Susu dituang di piring. 2) Teteskan pewarna dua-tiga warna. 3) Cotton bud dicelup sabun cair lalu disentuhkan ke tengah. 4) Warna berputar membentuk bunga ajaib!', 'Sabun menggerakkan lemak susu — warna ikut berputar indah.', 'Susu eksperimen tidak diminum; cuci tangan setelahnya.', 'Kognitif', 2],
        ];
        $qSa = $pdo->prepare('INSERT INTO sains_mini (id, judul, emoji, alat, langkah, keajaiban, aman, dimensi, tingkat, kurasi, kurasi_oleh, kurasi_catatan, kurasi_tanggal) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
        foreach ($sains as $i => $s) {
            $status = ($i % 4 === 2) ? 'MENUNGGU' : 'DIKURASI';
            $qSa->execute([
                uid(), $s[0], $s[1], $s[2], $s[3], $s[4], $s[5], $s[6], $s[7], $status,
                $status === 'DIKURASI' ? 'Tim Kurasi PAUD' : '',
                $status === 'DIKURASI' ? 'Aman untuk anak usia dini dengan pendamping.' : '',
                $status === 'DIKURASI' ? hari_ini() : '',
            ]);
        }
    }

    // ---------- E-BOOK CERITA INTERAKTIF (#60) — 12 buku ----------
    if ((int)$pdo->query('SELECT COUNT(*) FROM ebook_cerita')->fetchColumn() === 0) {
        $ebook = [
            ['Kancil Cerdik di Bak Air', 'Tolong-menolong', '🦌', [
                ['🌳', 'Di pinggir kebun, Kancil merasa haus sekali. Air bak air jauh di dasar bak, tangannya tidak sampai.'],
                ['🐘', 'Gajah besar lewat sambil tersenyum. "Aku bisa membantumu, Kancil!"'],
                ['🦌', '"Aku punya ide," kata Kancil. Ia melompat ke punggung Gajah dan menggenggam belalainya.'],
                ['💧', 'Gajah menyelam pelan-pelan. Air naik — Kancil langsung minum sekencang-kencangnya.'],
                ['🍊', 'Gajah pun haus. Kancil memetik buah jeruk manis dan memberikannya kepada Gajah.'],
                ['🤝', 'Mereka tersenyum bersama. Tolong-menolong membuat hari keduanya ceria!'],
            ], 'Tolong-menolong berbalas — kebaikan selalu kembali.', 1],
            ['Semut Suli Rajin Bekerja', 'Kerja keras', '🐜', [
                ['🌤️', 'Pagi-pagi Semut Suli sudah berjalan membawa beras besar di punggungnya.'],
                ['🦗', 'Belalang Badai rebah saja di rumput. "Kenapa sibuk sekali? Rebah saja!"'],
                ['🐜', 'Suli tersenyum, "Musim hujan akan datang. Perbekalan harus siap dari sekarang."'],
                ['🌧️', 'Musim hujan datang. Badai tak punya makanan, perutnya bunyi keroncongan.'],
                ['🍚', 'Suli mengajak Badai masuk sarangnya. Persediaan beras dibagi rata bersama.'],
                ['🧹', 'Musim cerah kembali. Badai ikut bekerja — kerja keras membuat hidup enak!'],
            ], 'Kerja keras dari sekarang, hidup tenang nanti — dan berbagi dengan yang kurang.', 1],
            ['Titipan Tujuh Kurma', 'Amanah & jujur', '🌴', [
                ['🧕', 'Ibu nenek mempercayai Farhan menjaga tujuh kurma manis untuk dibawa pulang.'],
                ['😋', 'Di jalan, perut Farhan bunyi. Kurmanya begitu manis dan menggoda sekali.'],
                ['🤔', '"Satu saja mungkin tidak apa-apa…" batinnya. Tetapi Farhan ingat: titipan adalah amanah.'],
                ['🏠', 'Farhan menahan diri dan membawa tujuh kurma utuh sampai di rumah nenek.'],
                ['🧓', 'Nenek tersenyum lebar, "Amanah memang Farhan anak yang bisa dipercaya!"'],
                ['🌴', 'Nenek memberi dua kurma sebagai hadiah kejujuran. Lebih manis dari sebelumnya!'],
            ], 'Menjaga titipan membuat kita dipercaya — kejujuran selalu manis.', 2],
            ['Bintang Kecil Takut Gelap', 'Berani & doa', '⭐', [
                ['🌙', 'Malam di kampung gelap. Salsabila merasa takut lalu menyelimut badannya.'],
                ['😨', 'Bunyi langit-langit membuatnya mengecil. Ingin menangis, tapi ia ingat sesuatu.'],
                ['🤲', 'Ibu pernah mengajarkan doa tidur. Salsabila membacanya sambil berwudhu.'],
                ['⭐', 'Mata terbuka sedikit — dari jendela terlihat bintang banyak mengedip manis.'],
                ['👩', 'Ibu datang, "Tidak perlu takut, Allah menjaga kita. Ibu ada di sebelahmu."'],
                ['😴', 'Salsabila tersenyum dan tertidur pulas. Doa membuat gelap terasa nyaman.'],
            ], 'Doa membuat hati tenang — tidak perlu takut gelap, Allah menjaga kita.', 1],
            ['Ikan Emas yang Jujur', 'Kejujuran', '🐟', [
                ['🎣', 'Danau tenang di pagi hari. Sami memancing bersama Ayahnya dengan antusias.'],
                ['🐠', 'Pancingnya getar! Sami menarik — seekor ikan emas kecil tergantung di ujungnya.'],
                ['🥇', 'Teman-teman ikut bersorak, "Sami dapat ikan!" Tetapi ikan itu sangat kecil, belum pantas diambil.'],
                ['💧', 'Sami melepaskan ikan emas itu kembali ke danau dengan hati ringan.'],
                ['🎣', 'Ternyata pancing kedua menyambar ikan besar yang layak dibawa pulang!'],
                ['👨‍👧', 'Ayah mengangguk bangga, "Yang jujur dan sabar, rejinya Allah gantikan lebih baik."'],
            ], 'Jujur dan sabar — Allah gantikan dengan yang lebih baik.', 2],
            ['Pohon Mangga Baik Hati', 'Berbagi', '🥭', [
                ['🌳', 'Di belakang sekolah tumbuh pohon mangga tua yang daunnya rindang sekali.'],
                ['🐦', 'Burung membuat sarang, anak-anak bermain di bawahnya, semut berlindung di akarnya.'],
                ['☀️', 'Musim buah datang. Mangga matang menggantung kuning memanggil semua tamu.'],
                ['🧺', 'Anak-anak memetik bersama dan membagi rata: untuk teman, guru, dan burung juga!'],
                ['🙏', 'Pohon mangga senang. Memberi tidak membuatnya kurang — ia justru makin dicintai.'],
                ['🥭', 'Tahun berikutnya, buahnya makin banyak. Berbagi membuat segalanya bertambah.'],
            ], 'Berbagi membuat kita makin dicintai dan makin banyak kebaikan.', 1],
            ['Anak Kambing dan Jembatan', 'Sabar & saling mengalah', '🐐', [
                ['🌉', 'Jembatan kayu sempit di atas sungai. Dari timur datang Kambing Putih.'],
                ['🎋', 'Dari barat datang Kambing Hitam membawa jerami untuk makan malamnya.'],
                ['😤', '"Aku duluan!" kata keduanya bersamaan. Jembatan bergoyang kencang — bahaya!'],
                ['💡', 'Kambing Putih berpikir: kalau saling dorong, keduanya jatuh ke sungai.'],
                ['🌿', '"Silakan dahulu, Kak," kata Kambing Putih sopan. Kambing Hitam pun tersipu.'],
                ['🌅', 'Keduanya menyeberang dengan tenang. Saling mengalah membuat jalan mudah.'],
            ], 'Saling mengalah bukan berarti kalah — itu tanda hati yang besar.', 2],
            ['Hujan Pertama di Kebun Pak Tani', 'Syukur', '🌧️', [
                ['☀️', 'Lama sekali tidak hujan. Tanah retak, daun sayur di kebun Pak Tani menguning.'],
                ['🥬', 'Sayur-sayur letih sekali. Pak Tani, Aya, dan anak-anak berdoa bersama minta hujan.'],
                ['☁️', 'Suatu sore, langit gelap. Guruh pelan terdengar — semua menoleh ke langit.'],
                ['🌧️', 'Tetes pertama jatuh! Anak-anak teriak girang, "Hujan! Alhamdulillah, hujan!"'],
                ['🌱', 'Seminggu kemudian kebun hijau segar. Sayur tumbuh, tanah terasa lembut.'],
                ['🤲', 'Pak Tani tersenyum, "Allah Maha Pendengar — doa kita dijawab. Mari bersyukur!"'],
            ], 'Hujan adalah rahmat Allah — bersyukur dan hemat memakainya.', 1],
            ['Mainan Kembali ke Rumahnya', 'Tanggung jawab', '🧸', [
                ['🧸', 'Sore di rumah Alifa. Boneka, mobil, dan balok berserakan di lantai ruangan.'],
                ['😵', 'Ibu hampir tersandung balok. "Astaghfirullah," Alifa lari menyongsong Ibu.'],
                ['🧺', 'Alifa menyediakan keranjang mainan. "Aku yang merapikan, Ibu. Mainan pulang ke rumahnya."'],
                ['🚗', 'Satu per satu mobil masuk garisnya, boneka duduk manis di raknya, balok disusun rapi.'],
                ['✨', 'Lantai jadi bersih. Ibu memeluk Alifa, "Masya Allah, anak Ibu bisa diandalkan!"'],
                ['🌙', 'Malam itu Alifa tidur nyenyak. Rumah rapi, hati pun lega dan senang.'],
            ], 'Merapikan mainan adalah amanah kecil yang membuat hati Ibu bahagia.', 1],
            ['Kicau Cilik Kembali Terbang', 'Kasih sayang', '🐤', [
                ['🌪️', 'Angin kencang semalaman. Pagi harinya, seekor anak burung tergeletak di bawah pohon kamper.'],
                ['😢', 'Kicau Cilik gemetar. Kucing kampung berjalan mendekat pelan-pelan… bahaya!'],
                ['🧕', "Euis lari cepat, mengusir kucing dengan hormat, lalu mengangkat Kicau Cilik lembut dengan dua tangan."],
                ['🪺', 'Euis dan Ayah meletakkannya kembali ke sarang di ranting rendah. Ibu burung terbang mendekat.'],
                ['👀', 'Dari jendela, Euis mengamati. Ibu burung menyuapi Kicau Cilik — keduanya sehat kembali!'],
                ['🕊️', 'Beberapa hari kemudian, Kicau Cilik berlatih terbang. Kasih sayang menyelamatkan nyawa kecil.'],
            ], 'Menolong hewan kecil adalah tanda hati yang lembut dan disayang Allah.', 2],
            ['Hari Naik Kelas', 'Semangat & doa', '🎒', [
                ['📅', 'Bulan Juni tiba. Ruang kelas berhias kertas warna — hari naik kelas RA Al-Munawwaroh!'],
                ['🎤', 'Setiap anak maju satu per satu. Guru menyebut capaian baiknya di depan kelas.'],
                ['👧', 'Giliran Adzka. Kakinya gemetar sedikit, tapi ia mengambil napas panjang dan tersenyum.'],
                ['🌟', '"Terima kasih Ibu Guru, terima kasih teman-teman," katanya. Kelas bertepuk tangan paling meriah!'],
                ['🎓', 'Guru menyerahkan piagam. Adzka mencium pipi Ibu Guru dan membaca doa penutup bersama.'],
                ['🚀', 'Besok aku jadi kakak kelas, batin Adzka. Semangat baru, doa baru, cerita baru!'],
            ], 'Berkembang setahun penuh — syukuri, doakan, dan lanjutkan dengan semangat.', 2],
            ['Doa Si Kecil di Masjid', 'Adab masjid', '🕌', [
                ['🕌', 'Jumat pagi, Rafi mengikuti Ayah berjalan ke masjid kampung dengan langkah ringan.'],
                ['🚪', 'Di pintu, Rafi masuk dengan kaki kanan sambil berdoa pelan yang Ibu ajarkan.'],
                ['🤫', 'Sebelum shalat, Rafi bermain-main sedikit. Ayah menepuk pelan, "Masjid tempat tenang, Nak."'],
                ['🧎', 'Rafi duduk rapi di samping Ayah. Ia menirukan takbir dan gerak shalat sebisanya.'],
                ['🤲', 'Selesai shalat, Rafi mengangkat dua tangan, "Ya Allah, jadikan aku anak yang baik ya."'],
                ['💛', 'Ayah menggandeng Rafi pulang. Hati kecilnya penuh — masjid terasa seperti rumah kedua.'],
            ], 'Masjid tempat tenang dan istimewa — jaga adabnya sejak kecil.', 2],
        ];

        $qEb = $pdo->prepare('INSERT INTO ebook_cerita (id, judul, tema, emoji, halaman, makna, tingkat, kurasi, kurasi_oleh, kurasi_catatan, kurasi_tanggal) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
        foreach ($ebook as $i => $b) {
            $status = ($i % 4 === 1) ? 'MENUNGGU' : 'DIKURASI';
            $qEb->execute([
                uid(), $b[0], $b[1], $b[2],
                json_encode($b[3], JSON_UNESCAPED_UNICODE),
                $b[4], $b[5], $status,
                $status === 'DIKURASI' ? 'Tim Kurasi PAUD' : '',
                $status === 'DIKURASI' ? 'Cerita bernilai, bahasa lembut, sesuai usia.' : '',
                $status === 'DIKURASI' ? hari_ini() : '',
            ]);
        }
    }

    // ---------- MUSIK & SENI DIGITAL (#63) — bank lagu + gerakan ----------
    // Galeri karya anak tetap memakai tabel `karya` (Fase 2).
    if ((int)$pdo->query('SELECT COUNT(*) FROM bank_lagu')->fetchColumn() === 0) {
        // [judul, tema, emoji, bait (baris dipisah \n), gerakan]
        $lagu = [
            ['Salam Pagi Ceria', 'Salam & adab', '👋', "Pagi ceria di sekolahku\nAku datang dengan senyumku\nAssalamu'alaikum kubawa\nTemanku jawab selamat pagi ya", "1) Lambaikan tangan kanan-kiri sambil berjalan melingkar.\n2) Sentuh pipi saat bait senyum.\n3) Jabat tangan teman saat bait salam.\n4) Tepuk tangan dua kali di akhir lagu."],
            ['Aku Anak Sholeh', 'Iman & doa', '🕌', "Aku anak sholeh sholehah\nSayang ayah sayang ibu\nBaca doa pagi dan petang\nAllah jaga selalu aku", "1) Tunjuk diri sendiri saat bait pertama.\n2) Bentuk hati dengan dua tangan saat \"sayang\".\n3) Gerakan tangan seperti membaca doa.\n4) Angkat dua tangan ke atas saat bait akhir."],
            ['Cuci Tangan Ceria', 'Kesehatan', '🧼', "Sebelum makan cuci tangan\nSabun digosok balik-balikan\nJari sela tidak lupakan\nKuman-kuman kamu tidak ada teman", "1) Gosok telapak tangan samping ke samping.\n2) Jalin jari saat bait sela.\n3) Sorak-sorai saat bait akhir.\n4) Semua selesai dengan kibasan \"bersih!\"."],
            ['Tanam Sayur di Kebun', 'Alam & kebun', '🌱', "Tanam tanam tanam sayur\nSiram siram jangan lupa\nNanti tumbuh daun daunnya\nPanen panen alhamdulillah", "1) Gerakan mencangkul dan menanam saat bait tanam.\n2) Gerakan menuang air dari gayung kecil.\n3) Dua tangan naik perlahan seperti daun tumbuh.\n4) Gerakan memetik dan angkat dua jempol saat panen."],
            ['Hujan Turun, Syukur Kita', 'Alam & syukur', '🌧️', "Hujan turun pakai payung\nTanah basah tanahnya subur\nIkan senang di sungainya\nPetani tersenyum bersyukurnya", "1) Buka-tutup payung dengan dua tangan.\n2) Getarkan jari turun seperti tetes hujan.\n3) Gerakan ikan berenang dengan tangan.\n4) Bentuk senyum lebar dan tepuk tangan."],
            ['Berhitung Bintang Tujuh', 'Numerasi', '⭐', "Satu dua tiga bintangku\nEmpat lima makin bertambah\nEnam tujuh penuh di langit\nHitung hitung sambil menyanyi", "1) Tunjukkan jari sesuai angka tiap baris.\n2) Titik-titik langit dengan jari.\n3) Lompat kecil di angka tujuh.\n4) Tepuk tujuh kali bersama di akhir."],
            ['Nama-Nama Sahabatku', 'Sosial', '🤝', "Aku punya sahabat manis\nNamanya Aisyah dan Maryam\nBermain bersama tidak bertengkar\nBagi-bagi kue dua-duanya senang", "1) Bentuk lingkaran sambil berpegangan tangan.\n2) Sebutkan nama teman bergantian saat bait kedua.\n3) Ayunkan tangan ke kanan-kiri saat bait ketiga.\n4) Beri tepuk semangat ke teman di samping."],
            ['Sampai Jumpa Besok', 'Penutup', '👋', "Matahari mulai capeknya\nAku pamit pulang dulu\nAlhamdulillah hari ini\nSampai jumpa besok dengan senyummu", "1) Gerakan matahari turun dengan dua tangan melengkung.\n2) Lambaikan tangan pamit.\n3) Tapuk dada dua kali saat syukur.\n4) Lambai tangan besar sambil melenggang keluar barisan."],
        ];

        $qLg = $pdo->prepare('INSERT INTO bank_lagu (id, judul, tema, emoji, bait, gerakan, kurasi, kurasi_oleh, kurasi_catatan, kurasi_tanggal) VALUES (?,?,?,?,?,?,?,?,?,?)');
        foreach ($lagu as $i => $l) {
            $status = ($i % 4 === 2) ? 'MENUNGGU' : 'DIKURASI';
            $qLg->execute([
                uid(), $l[0], $l[1], $l[2], $l[3], $l[4], $status,
                $status === 'DIKURASI' ? 'Tim Kurasi PAUD' : '',
                $status === 'DIKURASI' ? 'Lagu asli, nada ramah anak, gerak aman.' : '',
                $status === 'DIKURASI' ? hari_ini() : '',
            ]);
        }
    }

    // Proyek Alam & Kebun (#62): tabel `kebun` berisi jejak per anak —
    // diisi saat anak memulai tanamnya sendiri, bukan dari seed.
    // Capaian Otomatis dari Bermain (#65): tabel `capaian_bermain` juga
    // terisi dari aktivitas anak, bukan dari seed.
}

/**
 * Fase 9 — Warisan & Replikasi (Roadmap #89–#99): konten statis idempoten.
 * - 7 pasal Piagam Warisan Digital (#91)
 * - 10 kartu Benchmark Internasional (#97) — praktik umum yang lazim
 *   dirujuk, diberi label sebagai rujukan selektif bukan klaim ilmiah
 *   (prinsip Evidence-Aware RAM-001).
 * - 3 momen arsip institusi FAKTUAL dari riwayat rilis proyek (#90).
 * Idempoten: hanya mengisi tabel yang masih kosong; data sekolah asli
 * tidak pernah tersentuh.
 */
function seed_fase9(PDO $pdo): void
{
    // ----- #91 Piagam Warisan Digital (7 pasal) -----
    if (tabel_ada('piagam_pasal') && (int)$pdo->query('SELECT COUNT(*) FROM piagam_pasal')->fetchColumn() === 0) {
        $piagam = [
            ['Anak Utama — Child First', 'Kepentingan terbaik, keselamatan, martabat, dan perkembangan anak selalu mengungguli target pertumbuhan, pencitraan, maupun keuntungan — di generasi pengelola mana pun.'],
            ['Iman, Adab, Ilmu, Ihsan, Rahmah', 'Jati diri Islam dihidupkan lewat keteladanan dan kebiasaan harian, bukan slogan. Nilai universal dan pendidikan nasional dihormati bersama-sama.'],
            ['Bermain adalah belajar', 'Perkembangan mengikuti tahap usianya. Tidak ada percepatan akademik yang mengorbankan rasa aman, kebahagiaan, dan hak bermain anak.'],
            ['Amanah data & privasi anak', 'Data anak milik anak dan keluarganya. Dikumpulkan sebatas perlu, dijaga penuh, tidak dijual, dan dapat dihapus atas permintaan keluarga.'],
            ['Jujur kepada bukti', 'Klaim dampak mengikuti bukti; asumsi dilabeli asumsi; evaluasi dilaporkan apa adanya — baik dan buruknya — kepada keluarga dan pemerintah.'],
            ['Kemitraan, bukan transaksi', 'Keluarga, guru, komunitas, dan pemerintah adalah mitra memuliakan anak. Komunikasi dua arah, penghormatan, dan tindak lanjut adalah budaya.'],
            ['Berbagi & mewariskan', 'Ilmu, sistem, dan praktik baik dibagikan agar RA lain dapat bereplikasi berkualitas. Warisan diukur dari manfaatnya bagi anak di tempat lain, bukan dari ukuran satu lembaga.'],
        ];
        $q = $pdo->prepare('INSERT INTO piagam_pasal (id, nomor, judul, isi, diubah_oleh) VALUES (?,?,?,?,?)');
        foreach ($piagam as $i => $p) {
            $q->execute([uid(), $i + 1, $p[0], $p[1], 'Draf awal sistem (disunting kepala sekolah)']);
        }
    }

    // ----- #97 Benchmark Internasional (10 kartu rujukan selektif) -----
    if (tabel_ada('benchmark_negara') && (int)$pdo->query('SELECT COUNT(*) FROM benchmark_negara')->fetchColumn() === 0) {
        $negara = [
            ['ID', 'Indonesia (Kurikulum Merdeka PAUD)', '🇮🇩', 'Capaian Perkembangan Anak fokus pada 8 elemen; Profil Pelajar Pancasila; konteks madrasah/RA memakai KMA 450/1503 tentang kurikulum berbasis karakter.', 'Bagaimana RA kami menjadi rujukan terbaik bagi RA tetangga — bukan sebaliknya terus meniru?'],
            ['FI', 'Finlandia', '🇫🇮', 'Bermain sebagai inti kurikulum pendidikan awal; tanpa tes formal usia dini; guru ECEC berpendidikan tinggi dan diberi kepercayaan profesional.', 'Waktu bermain anak kami terlindungi dari tekanan akademik, atau diam-diam tergeser?'],
            ['JP', 'Jepang', '🇯🇵', 'Budaya omoiyari (empati) dan kemandirian harian: anak mengurus barang, membersihkan ruang belajar, dan mengurus adik kelas dalam satu sekolah.', 'Kebiasaan mandiri dan empati apa yang bisa kami biasakan tanpa terasa beban?'],
            ['NZ', 'Selandia Baru (Te Whāriki)', '🇳🇿', 'Kurikulum berdiri di atas lima benang: kesejahteraan, kebermaknaan, kontribusi, komunikasi, dan eksplorasi; suara anak & partisipasi keluarga tinggi.', 'Bagaimana anak kami benar-benar diberi suara dalam program, bukan sekadar diarahkan?'],
            ['SE', 'Swedia', '🇸🇪', 'Pendidikan luar ruangan di cuaca apa pun (friluftsliv); demokrasi dini: anak ikut memutuskan aktivitas kelompoknya.', 'Apakah anak kami bermain di alam secara rutin, apa pun cuacanya?'],
            ['SG', 'Singapura (NEL Framework)', '🇸🇬', 'Keseimbangan "belajar melalui bermain" resmi di K1–K2; nilai, akhlak, dan kewargaan ditanamkan lewat pengalaman, bukan hafalan.', 'Nilai apa yang dipraktikkan anak setiap hari, bukan sekadar dihafal di panggung?'],
            ['KR', 'Korea Selatan (Nuri)', '🇰🇷', 'Kurikulum Nuri menekankan kesejahteraan anak & bermain; adab hormat kepada guru dan sesepuh tetap hidup dalam relasi sehari-hari.', 'Bagaimana menggabungkan adab lokal dengan kesejahteraan anak tanpa saling meniadakan?'],
            ['EE', 'Estonia', '🇪🇪', 'Belajar melalui bermain di kelompok campur usia; ekosistem digital ramah anak namun seimbang dengan aktivitas nyata; kualitas guru tinggi.', 'Teknologi kapan benar-benar membantu anak kami, dan kapan hanya menjadi hiasan?'],
            ['CA', 'Kanada', '🇨🇦', "Pedagogy of care — kepedulian sebagai pendekatan pedagogis; inklusi dan keberagaman menjadi desain program, bukan tambahan.", 'Inklusi anak berkebutuhan khusus sudah menjadi desain kelas kami, atau masih pengecualian?'],
            ['MY', 'Malaysia (PERMATA/KSPK)', '🇲🇾', 'Kurikulum PERMATA Negara 0–4 tahun dan KSPK 4–6 tahun; pendidikan Islam awal terpadu — konteks budaya paling dekat dengan RA.', 'Praktik tetangga terdekat apa yang bisa langsung kami pinjam dan sesuaikan pekan ini?'],
        ];
        $q = $pdo->prepare('INSERT INTO benchmark_negara (id, kode, negara, bendera, praktik, pertanyaan, urutan) VALUES (?,?,?,?,?,?,?)');
        foreach ($negara as $i => $n) {
            $q->execute([uid(), $n[0], $n[1], $n[2], $n[3], $n[4], $i + 1]);
        }
    }

    // ----- #90 Arsip Institusi Digital — momen FAKTUAL dari riwayat proyek -----
    if (tabel_ada('arsip_kejadian') && (int)$pdo->query('SELECT COUNT(*) FROM arsip_kejadian')->fetchColumn() === 0) {
        $arsip = [
            ['2026-11-27', 'Rilis', 'Peluncuran supra-sistem RA AL-MUNAWWAROH v1.0.0', 'Fase 1 (Fondasi & Identitas Digital) dirilis: situs publik, Zona Anak, Zona Guru, Zona Kepala Sekolah, wizard instalasi cPanel, dan 13 tabel basis data.', 1],
            ['2026-12-08', 'Rilis', 'Fase 7 — Mesin Munawaroh AI Pendamping', 'AI pendamping 100% lokal diperkenalkan (Roadmap #67–#77): asisten jurnal guru, ringkasan mingguan, sinyal dini lembut, FAQ keluarga, chatbot PPDB — tanpa data anak keluar sekolah.', 1],
            ['2026-12-12', 'Keamanan', 'Fase 8 — Keamanan & Skala (Roadmap #78–#88)', 'Login berlapis 2FA TOTP, enkripsi AES-256 kontak PPDB, jejak audit penuh, backup harian terkompresi, rate limiting, dan SOP insiden keamanan. Lulus 49/49 uji integrasi dan 24/24 uji unit.', 1],
            ['2026-12-27', 'Brand', 'Artwork logo seal emerald-gold final disahkan pemilik brand', 'Logo v1.1 register — seal bulat emerald-gold dengan tulisan TUNAS ISLAMI — dipasang di seluruh jalur aset resmi (master, transparan, print, reversed, favicon, app icon).', 1],
            ['2026-12-27', 'Rilis', 'v2.0.0 — Fase 9 Warisan & Replikasi (Roadmap #89–#99)', 'Supra-sistem generasi kedua: ekspor & portabilitas data, arsip institusi digital, piagam warisan, mode replikasi sekolah, laporan dampak tahunan, jejaring alumni, open API mitra, sertifikasi mutu digital, benchmark internasional, dewan penasihat digital, dan tinjauan strategis v2.0.', 1],
        ];
        $q = $pdo->prepare('INSERT INTO arsip_kejadian (id, tanggal, jenis, judul, narasi, publik, pemilik) VALUES (?,?,?,?,?,?,?)');
        foreach ($arsip as $a) {
            $q->execute([uid(), $a[0], $a[1], $a[2], $a[3], $a[4], 'PT Digital Bisnis Manajemen']);
        }
    }

    // #92 Mode Replikasi Sekolah, #93 Laporan Dampak, #94 Jejaring Alumni,
    // #95 Open API Mitra, #96 Sertifikasi Mutu, #98 Dewan Penasihat, dan
    // #99 Tinjauan Strategis memakai data nyata sekolah — tidak diberi seed
    // fiktif agar landing publik tidak pernah menampilkan testimoni/karya karangan.
}

/**
 * 10 Sistem Dunia — rujukan selektif praktik digital PAUD dunia.
 * v2.0.1: memperbaiki bug seed lama (kolom `kekuatan` tidak pernah terisi —
 * teks adaptasi tertukar dengan emoji). Struktur kini lengkap:
 * [nama, negara, sistem, kekuatan, adaptasi, emoji].
 *
 * @param bool $timpa true = hapus data lama lalu isi ulang (mode perbaikan
 *                    migrasi); false = hanya isi tabel yang masih kosong.
 */
function seed_sistem_dunia(PDO $pdo, bool $timpa = false): void
{
    if (!tabel_ada('sistem_dunia')) return;
    if (!$timpa && (int)$pdo->query('SELECT COUNT(*) FROM sistem_dunia')->fetchColumn() > 0) return;
    if ($timpa) {
        $pdo->exec('DELETE FROM sistem_dunia');
    }
    $sistem = [
        ['Khan Academy Kids', 'Amerika Serikat', 'Aplikasi belajar gratis usia 2-8 dengan pendekatan whole-child', 'Kurikulum whole-child lengkap — literasi, numerasi, sosial-emosional — sepenuhnya gratis, tanpa iklan, dan tanpa tekanan nilai.', 'Materi permainan Zona Anak yang ringan, gratis, tanpa iklan, dan tanpa tekanan nilai.', '🐻'],
        ['ABCmouse', 'Amerika Serikat', 'Learning path bertahap 10 level dengan hadiah tiket', 'Jalur belajar bertingkat dan sistem hadiah yang konsisten menumbuhkan kebiasaan berlatih.', 'Jalur misi bertingkat dan sistem bintang Zona Anak yang menumbuhkan semangat berlatih tanpa tekanan.', '🐭'],
        ['Seesaw', 'Amerika Serikat', 'Portofolio digital siswa + keterlibatan keluarga aktif', 'Portofolio digital dua arah yang membuat keluarga benar-benar melihat proses belajar, bukan sekadar hasil.', 'Portofolio observasi per anak yang bisa dilihat keluarga (Fase 4).', '📔'],
        ['ClassDojo', 'Amerika Serikat', 'Poin perilaku positif dan komunikasi kelas dua arah', 'Pelacakan perilaku positif berbasis kelas dengan komunikasi guru-keluarga yang cepat dan ramah.', 'Bintang adab harian serta pengumuman sekolah yang terarah dan sopan.', '🐉'],
        ['Brightwheel', 'Amerika Serikat', 'Manajemen TK: presensi, tagihan, laporan harian terintegrasi', 'Operasional kelas terintegrasi dalam satu aplikasi — presensi hingga laporan harian.', 'Presensi 1-klik guru dan rekap otomatis untuk kepala sekolah.', '🎒'],
        ['Frog VLE', 'Malaysia', 'Platform belajar virtual nasional untuk sekolah', 'Learning platform nasional yang seragam dan terstandar lintas sekolah.', 'Materi digital terkurasi per kelas yang mudah dipakai guru.', '🐸'],
        ['Tapestry / EYFS', 'Inggris', 'Observasi perkembangan berbasis framework resmi EYFS', 'Jurnal observasi perkembangan yang rapi, terstruktur, dan bermakna secara pedagogis.', 'Jurnal observasi 6 dimensi STPPA yang sesuai kurikulum Indonesia.', '🌳'],
        ['Montessori Compass', 'Amerika Serikat', 'Pencatatan progres Montessori real-time tanpa kertas', 'Pencatatan progres real-time yang menyatu dengan lingkungan belajar yang disiapkan.', 'Pencatatan capaian yang terjadi alami saat anak bermain.', '🔔'],
        ['Lillio (HiMama)', 'Kanada', 'Laporan harian + foto untuk keluarga', 'Alur laporan harian sekolah-ke-rumah yang rapi dan menyayangi privasi anak.', 'Laporan harian anak dan galeri dengan izin publikasi keluarga (Fase 4).', '☀️'],
        ['Wilma', 'Finlandia', 'Portal kesejahteraan & komunikasi sekolah ala Finlandia', 'Portal ringkas yang mengutamakan kesejahteraan anak dan guru, bukan administrasi berat.', 'Prinsip kesejahteraan guru dan mode layar sehat 20 menit.', '🌌'],
    ];
    $qW = $pdo->prepare('INSERT INTO sistem_dunia (id, nama, negara, sistem, kekuatan, adaptasi, emoji) VALUES (?,?,?,?,?,?,?)');
    foreach ($sistem as $i => $s) {
        $qW->execute([$i + 1, $s[0], $s[1], $s[2], $s[3], $s[4], $s[5]]);
    }
}
