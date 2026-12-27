<?php
/**
 * RA AL-MUNAWWAROH OS — SKEMA TABEL
 * Mendukung MySQL/MariaDB (produksi) dan SQLite (demo).
 * Tidak perlu diedit; install.php yang menjalankan ini.
 */

declare(strict_types=1);

/**
 * Satu-satunya sumber kebenaran versi aplikasi (v1.9.2).
 * Dipakai: seed (instalasi baru), migrasi versi (pastikan_fase8/fase9),
 * status.php (fallback), dan tampilan installer.
 * Saat naik versi, cukup ubah angka di sini — pengaturan.versi di database
 * otomatis disinkronkan saat situs dibuka.
 */
function versi_aplikasi(): string
{
    return '2.0.1';
}

/** Kolom waktu pembuatan per driver. */
function tanda_waktu(string $kolom): string
{
    global $DB_DRIVER;
    if ($DB_DRIVER === 'sqlite') {
        return "{$kolom} TEXT DEFAULT (datetime('now','localtime'))";
    }
    return "{$kolom} DATETIME DEFAULT CURRENT_TIMESTAMP";
}

function skema_tabel(): array
{
    $w = fn(string $k) => tanda_waktu($k);
    return [
        'guru' => "CREATE TABLE guru (
            id VARCHAR(32) PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            username VARCHAR(50) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            peran VARCHAR(30) NOT NULL,
            posisi VARCHAR(50) DEFAULT '',
            emoji VARCHAR(16) DEFAULT '👩‍🏫',
            aktif INTEGER DEFAULT 1,
            {$w('dibuat_pada')}
        )",

        'siswa' => "CREATE TABLE siswa (
            id VARCHAR(32) PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            kelompok VARCHAR(5) NOT NULL,
            kelas VARCHAR(30) NOT NULL,
            wali VARCHAR(100) DEFAULT '',
            tahun_lahir INTEGER,
            bintang INTEGER DEFAULT 0,
            emoji VARCHAR(16) DEFAULT '🧒',
            guru_id VARCHAR(32),
            kode_keluarga VARCHAR(12) DEFAULT '',
            aktif INTEGER DEFAULT 1,
            {$w('dibuat_pada')}
        )",

        'absensi' => "CREATE TABLE absensi (
            id VARCHAR(32) PRIMARY KEY,
            siswa_id VARCHAR(32) NOT NULL,
            tanggal DATE NOT NULL,
            status VARCHAR(10) NOT NULL,
            catatan VARCHAR(200) DEFAULT '',
            penulis VARCHAR(100) DEFAULT '',
            {$w('dibuat_pada')},
            UNIQUE (siswa_id, tanggal)
        )",

        'observasi' => "CREATE TABLE observasi (
            id VARCHAR(32) PRIMARY KEY,
            siswa_id VARCHAR(32) NOT NULL,
            tanggal DATE NOT NULL,
            dimensi VARCHAR(60) NOT NULL,
            catatan TEXT NOT NULL,
            bintang INTEGER DEFAULT 0,
            penulis VARCHAR(100) DEFAULT '',
            capaian VARCHAR(12) DEFAULT '',
            tindak_lanjut TEXT DEFAULT '',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_obs_siswa ON observasi (siswa_id, tanggal)",

        'pengumuman' => "CREATE TABLE pengumuman (
            id VARCHAR(32) PRIMARY KEY,
            judul VARCHAR(200) NOT NULL,
            isi TEXT NOT NULL,
            audiens VARCHAR(20) DEFAULT 'semua',
            prioritas VARCHAR(10) DEFAULT 'biasa',
            penulis VARCHAR(100) DEFAULT '',
            tanggal DATE NOT NULL,
            {$w('dibuat_pada')}
        )",

        'prestasi' => "CREATE TABLE prestasi (
            id VARCHAR(32) PRIMARY KEY,
            siswa_id VARCHAR(32) NOT NULL,
            judul VARCHAR(200) NOT NULL,
            emoji VARCHAR(16) DEFAULT '🏅',
            tanggal DATE NOT NULL,
            {$w('dibuat_pada')}
        )",

        'doa' => "CREATE TABLE doa (
            id VARCHAR(32) PRIMARY KEY,
            judul VARCHAR(100) NOT NULL,
            teks_arab TEXT,
            teks_latin TEXT,
            arti TEXT,
            urutan INTEGER DEFAULT 0
        )",

        'doa_track' => "CREATE TABLE doa_track (
            siswa_id VARCHAR(32) NOT NULL,
            tanggal DATE NOT NULL,
            doa_id VARCHAR(32) NOT NULL,
            {$w('dicatat_pada')},
            PRIMARY KEY (siswa_id, tanggal, doa_id)
        )",

        'materi' => "CREATE TABLE materi (
            id VARCHAR(32) PRIMARY KEY,
            judul VARCHAR(150) NOT NULL,
            jenis VARCHAR(30) NOT NULL,
            mapel VARCHAR(30) NOT NULL,
            kelompok VARCHAR(10) DEFAULT 'semua',
            emoji VARCHAR(16) DEFAULT '📚',
            isi TEXT NOT NULL,
            {$w('dibuat_pada')}
        )",

        'sistem_dunia' => "CREATE TABLE sistem_dunia (
            id INTEGER PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            negara VARCHAR(50) NOT NULL,
            sistem VARCHAR(120) NOT NULL,
            kekuatan TEXT NOT NULL,
            adaptasi TEXT NOT NULL,
            emoji VARCHAR(16)
        )",

        'roadmap_99' => "CREATE TABLE roadmap_99 (
            id INTEGER PRIMARY KEY,
            fase INTEGER NOT NULL,
            nama_fase VARCHAR(80) NOT NULL,
            judul VARCHAR(200) NOT NULL,
            deskripsi TEXT NOT NULL,
            hasil TEXT NOT NULL,
            pemilik VARCHAR(80) NOT NULL,
            status VARCHAR(12) DEFAULT 'TERJADWAL',
            jadwal DATE NOT NULL
        )",

        'pengaturan' => "CREATE TABLE pengaturan (
            kunci VARCHAR(50) PRIMARY KEY,
            nilai TEXT
        )",

        // Fase 2 — Roadmap #20 "Portofolio Karya Sederhana":
        // karya anak dikirim dari Zona Anak, ditinjau guru, lalu diterbitkan.
        'karya' => "CREATE TABLE karya (
            id VARCHAR(32) PRIMARY KEY,
            siswa_id VARCHAR(32) NOT NULL,
            judul VARCHAR(150) NOT NULL,
            emoji VARCHAR(16) DEFAULT '🎨',
            isi TEXT NOT NULL,
            status VARCHAR(12) DEFAULT 'MENUNGGU',
            peninjau VARCHAR(100) DEFAULT '',
            tanggal DATE NOT NULL,
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_karya_siswa ON karya (siswa_id, status)",

        // Fase 3 — Roadmap #27 "RPPH Mingguan": satu rencana mingguan (rppm)
        // berisi 5 rencana harian (rpph, Senin–Jumat).
        'rppm' => "CREATE TABLE rppm (
            id VARCHAR(32) PRIMARY KEY,
            kelompok VARCHAR(2) NOT NULL,
            semester VARCHAR(2) NOT NULL,
            tahun_ajaran VARCHAR(12) NOT NULL,
            tema VARCHAR(100) NOT NULL,
            sub_tema VARCHAR(150) DEFAULT '',
            minggu_mulai DATE NOT NULL,
            minggu_selesai DATE NOT NULL,
            catatan TEXT DEFAULT '',
            status VARCHAR(10) DEFAULT 'DRAF',
            penulis VARCHAR(100) DEFAULT '',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_rppm_minggu ON rppm (minggu_mulai DESC)",

        'rpph' => "CREATE TABLE rpph (
            id VARCHAR(32) PRIMARY KEY,
            rppm_id VARCHAR(32) NOT NULL,
            hari INTEGER NOT NULL,
            tanggal DATE NOT NULL,
            pembuka TEXT DEFAULT '',
            inti TEXT DEFAULT '',
            istirahat TEXT DEFAULT '',
            penutup TEXT DEFAULT '',
            UNIQUE (rppm_id, hari)
        )",

        // Fase 3 — Roadmap #31 "Evaluasi Semester Otomatis": snapshot rapor
        // per siswa per semester; disusun dari data, difinalisasi guru.
        'laporan' => "CREATE TABLE laporan (
            id VARCHAR(32) PRIMARY KEY,
            siswa_id VARCHAR(32) NOT NULL,
            semester VARCHAR(2) NOT NULL,
            tahun_ajaran VARCHAR(12) NOT NULL,
            data TEXT NOT NULL,
            catatan_guru TEXT DEFAULT '',
            status VARCHAR(10) DEFAULT 'DRAF',
            penyusun VARCHAR(100) DEFAULT '',
            diperbarui DATE DEFAULT '',
            UNIQUE (siswa_id, semester, tahun_ajaran)
        )",

        // Fase 4 — Roadmap #38 "Pesan Dua Arah": percakapan guru ↔ keluarga
        // per anak. dibaca = 1 berarti sudah dibaca pihak PENERIMA pesan
        // (lawan arah pengirim: keluarga membaca pesan guru, sebaliknya).
        'pesan' => "CREATE TABLE pesan (
            id VARCHAR(32) PRIMARY KEY,
            siswa_id VARCHAR(32) NOT NULL,
            pengirim VARCHAR(10) NOT NULL,
            nama VARCHAR(100) NOT NULL,
            isi TEXT NOT NULL,
            dibaca INTEGER DEFAULT 0,
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_pesan_siswa ON pesan (siswa_id, dibuat_pada)",

        // Fase 5 — Roadmap #41 "PPDB Online v1": pendaftaran peserta didik
        // baru dari halaman publik. no_daftar menjadi rahasia kecil pemohon
        // untuk melacak status tanpa perlu akun.
        'ppdb' => "CREATE TABLE ppdb (
            id VARCHAR(32) PRIMARY KEY,
            no_daftar VARCHAR(20) NOT NULL UNIQUE,
            nama_anak VARCHAR(100) NOT NULL,
            jenis_kelamin VARCHAR(1) NOT NULL,
            tanggal_lahir DATE NOT NULL,
            kelompok VARCHAR(1) NOT NULL,
            nama_wali VARCHAR(100) NOT NULL,
            hubungan VARCHAR(30) DEFAULT 'Wali',
            telepon VARCHAR(20) NOT NULL,
            alamat TEXT NOT NULL,
            catatan TEXT DEFAULT '',
            gelombang INTEGER DEFAULT 1,
            status VARCHAR(12) DEFAULT 'MENUNGGU',
            catatan_verifikasi TEXT DEFAULT '',
            verifikator VARCHAR(100) DEFAULT '',
            siswa_id VARCHAR(32) DEFAULT '',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_ppdb_status ON ppdb (status, dibuat_pada)",

        // Fase 5 — Roadmap #53 "Papan Risiko": register risiko lembaga.
        // skor = kemungkinan (1-5) x dampak (1-5); 1-4 rendah, 5-9 sedang,
        // 10-14 tinggi, 15-25 kritis (lihat level_risiko() di functions).
        'risiko' => "CREATE TABLE risiko (
            id VARCHAR(32) PRIMARY KEY,
            kode VARCHAR(10) NOT NULL,
            kategori VARCHAR(30) NOT NULL,
            judul VARCHAR(150) NOT NULL,
            deskripsi TEXT NOT NULL,
            kemungkinan INTEGER NOT NULL,
            dampak INTEGER NOT NULL,
            skor INTEGER NOT NULL,
            mitigasi TEXT NOT NULL,
            pemilik VARCHAR(100) NOT NULL,
            tenggat DATE NOT NULL,
            status VARCHAR(12) DEFAULT 'AKTIF',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_risiko_status ON risiko (status, skor)",

        // Fase 6 — Roadmap #56 "Peta Kurikulum Tematik": peta tema mingguan
        // satu tahun ajaran (40 minggu efektif), tiap minggu terhubung
        // fokus dimensi STPPA dan capaian pembelajaran.
        'peta_tema' => "CREATE TABLE peta_tema (
            minggu INTEGER PRIMARY KEY,
            semester INTEGER NOT NULL,
            tema VARCHAR(100) NOT NULL,
            sub_tema VARCHAR(150) NOT NULL,
            fokus VARCHAR(80) NOT NULL,
            capaian TEXT NOT NULL,
            emoji VARCHAR(16) DEFAULT '🌱'
        )",

        // Fase 6 — Roadmap #57 "Bank 100+ Aktivitas": permainan terkurasi
        // per usia (kelompok A/B), dimensi STPPA, dan tingkat diferensiasi
        // (1 pemula, 2 biasa, 3 menantang). di_rumah=1 artinya dapat
        // dilakukan di rumah sehingga tampil di Zona Anak & Keluarga.
        'aktivitas' => "CREATE TABLE aktivitas (
            id VARCHAR(32) PRIMARY KEY,
            judul VARCHAR(150) NOT NULL,
            kategori VARCHAR(30) NOT NULL,
            kelompok VARCHAR(10) DEFAULT 'semua',
            tingkat INTEGER DEFAULT 2,
            dimensi VARCHAR(60) NOT NULL,
            alat TEXT DEFAULT '',
            langkah TEXT NOT NULL,
            capaian TEXT DEFAULT '',
            emoji VARCHAR(16) DEFAULT '🧩',
            di_rumah INTEGER DEFAULT 0,
            kurasi VARCHAR(12) DEFAULT 'MENUNGGU',
            kurasi_oleh VARCHAR(100) DEFAULT '',
            kurasi_catatan TEXT DEFAULT '',
            kurasi_tanggal DATE DEFAULT '',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_aktivitas_kurasi ON aktivitas (kurasi, kategori)",

        // Fase 6 — Roadmap #58 "Konten Iman & Adab": kisah para nabi (KISAH)
        // dan adab harian (ADAB) dengan bahasa lembut untuk anak.
        'konten_islami' => "CREATE TABLE konten_islami (
            id VARCHAR(32) PRIMARY KEY,
            jenis VARCHAR(10) NOT NULL,
            judul VARCHAR(150) NOT NULL,
            emoji VARCHAR(16) DEFAULT '🕋',
            isi TEXT NOT NULL,
            hikmah TEXT DEFAULT '',
            tingkat INTEGER DEFAULT 1,
            kurasi VARCHAR(12) DEFAULT 'MENUNGGU',
            kurasi_oleh VARCHAR(100) DEFAULT '',
            kurasi_catatan TEXT DEFAULT '',
            kurasi_tanggal DATE DEFAULT '',
            {$w('dibuat_pada')}
        )",

        // Fase 6 — Roadmap #59 "Sains Mini Aman": 12 eksperimen sederhana
        // yang aman dan menakjubkan, selalu bersama pendamping dewasa.
        'sains_mini' => "CREATE TABLE sains_mini (
            id VARCHAR(32) PRIMARY KEY,
            judul VARCHAR(150) NOT NULL,
            emoji VARCHAR(16) DEFAULT '🔬',
            alat TEXT NOT NULL,
            langkah TEXT NOT NULL,
            keajaiban TEXT NOT NULL,
            aman TEXT DEFAULT '',
            dimensi VARCHAR(60) NOT NULL,
            tingkat INTEGER DEFAULT 2,
            kurasi VARCHAR(12) DEFAULT 'MENUNGGU',
            kurasi_oleh VARCHAR(100) DEFAULT '',
            kurasi_catatan TEXT DEFAULT '',
            kurasi_tanggal DATE DEFAULT '',
            {$w('dibuat_pada')}
        )",

        // Fase 6 — Roadmap #60 "E-book Cerita Interaktif": 12 buku digital;
        // kolom halaman menyimpan JSON [{e: emoji, t: teks}, ...] dan
        // dibacakan lewat Web Speech API di perangkat (tanpa berkas audio).
        'ebook_cerita' => "CREATE TABLE ebook_cerita (
            id VARCHAR(32) PRIMARY KEY,
            judul VARCHAR(150) NOT NULL,
            tema VARCHAR(50) DEFAULT '',
            emoji VARCHAR(16) DEFAULT '📘',
            halaman TEXT NOT NULL,
            makna TEXT DEFAULT '',
            tingkat INTEGER DEFAULT 1,
            kurasi VARCHAR(12) DEFAULT 'MENUNGGU',
            kurasi_oleh VARCHAR(100) DEFAULT '',
            kurasi_catatan TEXT DEFAULT '',
            kurasi_tanggal DATE DEFAULT '',
            {$w('dibuat_pada')}
        )",

        // Fase 6 — Roadmap #63 "Musik & Seni Digital": bank lagu anak dengan
        // petunjuk gerakan; galeri karya tetap memakai tabel `karya`.
        'bank_lagu' => "CREATE TABLE bank_lagu (
            id VARCHAR(32) PRIMARY KEY,
            judul VARCHAR(150) NOT NULL,
            tema VARCHAR(50) DEFAULT '',
            emoji VARCHAR(16) DEFAULT '🎵',
            bait TEXT NOT NULL,
            gerakan TEXT NOT NULL,
            kurasi VARCHAR(12) DEFAULT 'MENUNGGU',
            kurasi_oleh VARCHAR(100) DEFAULT '',
            kurasi_catatan TEXT DEFAULT '',
            kurasi_tanggal DATE DEFAULT '',
            {$w('dibuat_pada')}
        )",

        // Fase 6 — Roadmap #65 "Capaian Otomatis dari Bermain": jejak bermain
        // anak tercatat sendiri saat menyelesaikan aktivitas/e-book/sains/kebun.
        // ref menyimpan id konten untuk pembatasan bintang sekali per hari.
        'capaian_bermain' => "CREATE TABLE capaian_bermain (
            id VARCHAR(32) PRIMARY KEY,
            siswa_id VARCHAR(32) NOT NULL,
            tanggal DATE NOT NULL,
            sumber VARCHAR(12) NOT NULL,
            ref VARCHAR(32) DEFAULT '',
            judul VARCHAR(150) NOT NULL,
            dimensi VARCHAR(60) DEFAULT '',
            catatan TEXT DEFAULT '',
            bintang INTEGER DEFAULT 0,
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_cb_siswa ON capaian_bermain (siswa_id, tanggal)",

        // Fase 6 — Roadmap #62 "Proyek Alam & Kebun": kebun ceria per anak —
        // tanam, siram harian, panen, dan doa syukur. tahap: 0 bibit,
        // 1 tunas, 2 tumbuh, 3 siap panen, 4 sudah panen.
        'kebun' => "CREATE TABLE kebun (
            siswa_id VARCHAR(32) PRIMARY KEY,
            tanaman VARCHAR(30) DEFAULT '',
            emoji VARCHAR(16) DEFAULT '🌱',
            tahap INTEGER DEFAULT 0,
            siram INTEGER DEFAULT 0,
            siram_hariini DATE DEFAULT '',
            panen INTEGER DEFAULT 0,
            syukur INTEGER DEFAULT 0,
            tanam_tanggal DATE DEFAULT '',
            {$w('dibuat_pada')}
        )",

        // Fase 7 — Roadmap #69 "FAQ Pintar Keluarga" + #72 "Chatbot PPDB":
        // basis pengetahuan terkurasi yang dipadankan mesin AI lokal.
        // kategori: PPDB / Sekolah / Keluarga / Kesehatan.
        'faq' => "CREATE TABLE faq (
            id VARCHAR(32) PRIMARY KEY,
            kategori VARCHAR(20) NOT NULL,
            pertanyaan VARCHAR(200) NOT NULL,
            jawaban TEXT NOT NULL,
            kata_kunci TEXT DEFAULT '',
            urutan INTEGER DEFAULT 0,
            {$w('dibuat_pada')}
        )",

        // Fase 7 — Roadmap #74 "Review Keamanan Konten AI": gerbang manusia.
        // Setiap keluaran mesin AI tercatat di sini. status: DRAF (pribadi
        // guru) → MENUNGGU (diajukan) → DISETUJUI (tayang) / DITOLAK
        // (kembali dengan catatan). Konten tayang wajib punya peninjau.
        'ai_keluaran' => "CREATE TABLE ai_keluaran (
            id VARCHAR(32) PRIMARY KEY,
            jenis VARCHAR(30) NOT NULL,
            siswa_id VARCHAR(32) DEFAULT '',
            konteks VARCHAR(200) DEFAULT '',
            isi TEXT NOT NULL,
            status VARCHAR(12) DEFAULT 'DRAF',
            pembuat VARCHAR(100) DEFAULT '',
            peninjau VARCHAR(100) DEFAULT '',
            catatan TEXT DEFAULT '',
            tanggal DATE NOT NULL,
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_ai_status ON ai_keluaran (status, tanggal)
        ; CREATE INDEX idx_ai_siswa ON ai_keluaran (siswa_id)",

        // Fase 7 — Roadmap #77 "Audit AI Berkala": hasil pemeriksaan enam
        // gerbang Piagam AI Etis tiap kuartal (skor 0–100, temuan JSON).
        'audit_ai' => "CREATE TABLE audit_ai (
            id VARCHAR(32) PRIMARY KEY,
            kuartal VARCHAR(10) NOT NULL,
            tanggal DATE NOT NULL,
            pemeriksa VARCHAR(100) NOT NULL,
            skor INTEGER DEFAULT 0,
            temuan TEXT NOT NULL,
            catatan TEXT DEFAULT '',
            status VARCHAR(12) DEFAULT 'SELESAI',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_audit_kuartal ON audit_ai (kuartal, tanggal)",

        // ===== FASE 8 — KEAMANAN & SKALA (Roadmap #78–#88) =====
        'dua_faktor' => "CREATE TABLE dua_faktor (
            guru_id VARCHAR(32) PRIMARY KEY,
            rahasia VARCHAR(64) NOT NULL,
            aktif INTEGER DEFAULT 0,
            kode_cadangan TEXT DEFAULT '[]',
            {$w('dibuat_pada')}
        )",

        'jejak_audit' => "CREATE TABLE jejak_audit (
            id VARCHAR(32) PRIMARY KEY,
            waktu VARCHAR(19) NOT NULL,
            pengguna_id VARCHAR(32) DEFAULT '',
            pengguna VARCHAR(100) DEFAULT '',
            peran VARCHAR(30) DEFAULT '',
            aksi VARCHAR(60) NOT NULL,
            entitas VARCHAR(100) DEFAULT '',
            detail VARCHAR(500) DEFAULT '',
            ip VARCHAR(45) DEFAULT '',
            agen VARCHAR(200) DEFAULT ''
        )
        ; CREATE INDEX idx_audit_waktu ON jejak_audit (waktu)
        ; CREATE INDEX idx_audit_aksi ON jejak_audit (aksi)",

        'pembatas_rate' => "CREATE TABLE pembatas_rate (
            kunci VARCHAR(40) NOT NULL,
            ip VARCHAR(45) NOT NULL,
            waktu INTEGER NOT NULL
        )
        ; CREATE INDEX idx_rate_kunci ON pembatas_rate (kunci, waktu)",

        'catatan_backup' => "CREATE TABLE catatan_backup (
            id VARCHAR(32) PRIMARY KEY,
            nama VARCHAR(80) NOT NULL,
            ukuran INTEGER DEFAULT 0,
            tabel INTEGER DEFAULT 0,
            baris INTEGER DEFAULT 0,
            dibuat_oleh VARCHAR(100) DEFAULT '',
            {$w('dibuat_pada')}
        )",

        'persetujuan_privasi' => "CREATE TABLE persetujuan_privasi (
            id VARCHAR(32) PRIMARY KEY,
            siswa_id VARCHAR(32) NOT NULL,
            jenis VARCHAR(10) NOT NULL,
            status VARCHAR(10) NOT NULL,
            waktu VARCHAR(19) NOT NULL,
            dicatat_oleh VARCHAR(100) DEFAULT '',
            catatan VARCHAR(200) DEFAULT ''
        )
        ; CREATE INDEX idx_privasi_siswa ON persetujuan_privasi (siswa_id, jenis)",

        // ===== FASE 9 — WARISAN & REPLIKASI (Roadmap #89–#99) =====

        // #89 Ekspor & Portabilitas Data — tanpa tabel: ekspor dibangun
        // langsung dari tabel inti (lihat aksi ekspor_data/ekspor_csv).

        // #90 Arsip Institusi Digital — memori kelembagaan 100 tahun.
        // publik=1 tampil di landing (momen yang boleh dibaca umum).
        'arsip_kejadian' => "CREATE TABLE arsip_kejadian (
            id VARCHAR(32) PRIMARY KEY,
            tanggal DATE NOT NULL,
            jenis VARCHAR(30) NOT NULL,
            judul VARCHAR(150) NOT NULL,
            narasi TEXT NOT NULL,
            publik INTEGER DEFAULT 0,
            pemilik VARCHAR(100) DEFAULT '',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_arsip_tanggal ON arsip_kejadian (tanggal)
        ; CREATE INDEX idx_arsip_publik ON arsip_kejadian (publik, tanggal)",

        // #91 Piagam Warisan Digital — nilai yang wajib dijaga lintas
        // generasi pengelola; pasal dapat disunting kepala sekolah.
        'piagam_pasal' => "CREATE TABLE piagam_pasal (
            id VARCHAR(32) PRIMARY KEY,
            nomor INTEGER NOT NULL,
            judul VARCHAR(120) NOT NULL,
            isi TEXT NOT NULL,
            diubah_oleh VARCHAR(100) DEFAULT '',
            {$w('dibuat_pada')}
        )",

        // #94 Jejaring Alumni — kontak wali tersimpan TERENKRIPSI (AES-256,
        // pola sama dengan PPDB). status: MENUNGGU → TERKONFIRMASI / DITOLAK.
        // Hanya nama + tahun alumni TERKONFIRMASI yang tampil publik.
        'alumni' => "CREATE TABLE alumni (
            id VARCHAR(32) PRIMARY KEY,
            nama_anak VARCHAR(100) NOT NULL,
            tahun_lulus VARCHAR(9) NOT NULL,
            nama_wali VARCHAR(100) NOT NULL,
            telepon VARCHAR(255) DEFAULT '',
            pesan TEXT DEFAULT '',
            status VARCHAR(16) DEFAULT 'MENUNGGU',
            verifikator VARCHAR(100) DEFAULT '',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_alumni_status ON alumni (status, tahun_lulus)",

        // #95 Open API Mitra — token integrasi aman untuk mitra terpilih.
        // Token asli hanya tampil SEKALI saat dibuat; database menyimpan hash.
        'mitra_api' => "CREATE TABLE mitra_api (
            id VARCHAR(32) PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            token_hash VARCHAR(64) NOT NULL,
            aktif INTEGER DEFAULT 1,
            terakhir_pakai VARCHAR(19) DEFAULT '',
            {$w('dibuat_pada')}
        )",

        // #96 Sertifikasi Mutu Digital — penilaian mandiri 8 butir tiap
        // kuartal; skor otomatis digabung dengan skor keamanan sistem.
        'mutu_kuartal' => "CREATE TABLE mutu_kuartal (
            id VARCHAR(32) PRIMARY KEY,
            kuartal VARCHAR(12) NOT NULL,
            tahun INTEGER NOT NULL,
            butir TEXT NOT NULL,
            skor INTEGER DEFAULT 0,
            catatan TEXT DEFAULT '',
            penilai VARCHAR(100) DEFAULT '',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_mutu_kuartal ON mutu_kuartal (tahun, kuartal)",

        // #97 Benchmark Internasional — kartu praktik terbaik 10 negara +
        // catatan refleksi & tindak lanjut kepala sekolah.
        'benchmark_negara' => "CREATE TABLE benchmark_negara (
            id VARCHAR(32) PRIMARY KEY,
            kode VARCHAR(4) NOT NULL,
            negara VARCHAR(50) NOT NULL,
            bendera VARCHAR(8) DEFAULT '',
            praktik TEXT NOT NULL,
            pertanyaan TEXT NOT NULL,
            urutan INTEGER DEFAULT 0,
            {$w('dibuat_pada')}
        )",

        'benchmark_catatan' => "CREATE TABLE benchmark_catatan (
            id VARCHAR(32) PRIMARY KEY,
            kode_negara VARCHAR(4) NOT NULL,
            tanggal DATE NOT NULL,
            temuan TEXT NOT NULL,
            tindak_lanjut TEXT NOT NULL,
            pembuat VARCHAR(100) DEFAULT '',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_bench_negara ON benchmark_catatan (kode_negara, tanggal)",

        // #93 Laporan Dampak Tahunan — snapshot statistik otomatis per
        // tahun ajaran (disimpan sebagai JSON agar jujur & teraudit).
        'dampak_tahunan' => "CREATE TABLE dampak_tahunan (
            id VARCHAR(32) PRIMARY KEY,
            tahun_ajaran VARCHAR(9) NOT NULL,
            semester INTEGER NOT NULL DEFAULT 0,
            data_json TEXT NOT NULL,
            narasi TEXT DEFAULT '',
            penyusun VARCHAR(100) DEFAULT '',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_dampak_ajaran ON dampak_tahunan (tahun_ajaran)",

        // #98 Dewan Penasihat Digital — pakar lintas bidang yang mendampingi
        // lembaga; aktif=0 berarti selesai masa bakti (bukan dihapus).
        'dewan_penasihat' => "CREATE TABLE dewan_penasihat (
            id VARCHAR(32) PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            keahlian VARCHAR(120) NOT NULL,
            afiliasi VARCHAR(120) DEFAULT '',
            peran VARCHAR(120) DEFAULT '',
            aktif INTEGER DEFAULT 1,
            {$w('dibuat_pada')}
        )",

        'dewan_notulen' => "CREATE TABLE dewan_notulen (
            id VARCHAR(32) PRIMARY KEY,
            tanggal DATE NOT NULL,
            agenda VARCHAR(150) NOT NULL,
            ringkasan TEXT NOT NULL,
            rekomendasi TEXT DEFAULT '',
            pembuat VARCHAR(100) DEFAULT '',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_notulen_tanggal ON dewan_notulen (tanggal)",

        // #99 Tinjauan Strategis & v2.0 — refleksi tahunan menuju generasi
        // kedua supra-sistem (satu baris aktif: terbaru).
        'tinjauan_strategis' => "CREATE TABLE tinjauan_strategis (
            id VARCHAR(32) PRIMARY KEY,
            tahun INTEGER NOT NULL,
            refleksi TEXT NOT NULL,
            pelajaran TEXT DEFAULT '',
            arah_v2 TEXT DEFAULT '',
            penyusun VARCHAR(100) DEFAULT '',
            {$w('dibuat_pada')}
        )
        ; CREATE INDEX idx_tinjauan_tahun ON tinjauan_strategis (tahun)",
    ];
}

/**
 * Fase 5 — migrasi tambahan yang aman untuk instalasi lama (v1.3.0).
 * Aditif & idempoten: tabel `ppdb` dan `risiko` dibuat bila belum ada.
 * Data lama tidak pernah diubah/dihapus. Dipanggil dari api.php &
 * index.php — sekali per proses.
 */
function pastikan_fase5(): void
{
    static $sudah = false;
    if ($sudah) return;
    $sudah = true;

    $pdo = db();

    if (!tabel_ada('siswa')) {
        return; // belum terpasang sama sekali — install.php yang mengurus
    }

    if (!tabel_ada('ppdb')) {
        $pdo->exec("CREATE TABLE ppdb (
            id VARCHAR(32) PRIMARY KEY,
            no_daftar VARCHAR(20) NOT NULL UNIQUE,
            nama_anak VARCHAR(100) NOT NULL,
            jenis_kelamin VARCHAR(1) NOT NULL,
            tanggal_lahir DATE NOT NULL,
            kelompok VARCHAR(1) NOT NULL,
            nama_wali VARCHAR(100) NOT NULL,
            hubungan VARCHAR(30) DEFAULT 'Wali',
            telepon VARCHAR(20) NOT NULL,
            alamat TEXT NOT NULL,
            catatan TEXT DEFAULT '',
            gelombang INTEGER DEFAULT 1,
            status VARCHAR(12) DEFAULT 'MENUNGGU',
            catatan_verifikasi TEXT DEFAULT '',
            verifikator VARCHAR(100) DEFAULT '',
            siswa_id VARCHAR(32) DEFAULT '',
            " . tanda_waktu('dibuat_pada') . "
        )");
        try {
            $pdo->exec('CREATE INDEX idx_ppdb_status ON ppdb (status, dibuat_pada)');
        } catch (Throwable $e) {
            // indeks duplikat/tidak didukung — bukan masalah
        }
    }

    if (!tabel_ada('risiko')) {
        $pdo->exec("CREATE TABLE risiko (
            id VARCHAR(32) PRIMARY KEY,
            kode VARCHAR(10) NOT NULL,
            kategori VARCHAR(30) NOT NULL,
            judul VARCHAR(150) NOT NULL,
            deskripsi TEXT NOT NULL,
            kemungkinan INTEGER NOT NULL,
            dampak INTEGER NOT NULL,
            skor INTEGER NOT NULL,
            mitigasi TEXT NOT NULL,
            pemilik VARCHAR(100) NOT NULL,
            tenggat DATE NOT NULL,
            status VARCHAR(12) DEFAULT 'AKTIF',
            " . tanda_waktu('dibuat_pada') . "
        )");
        try {
            $pdo->exec('CREATE INDEX idx_risiko_status ON risiko (status, skor)');
        } catch (Throwable $e) {
            // indeks duplikat/tidak didukung — bukan masalah
        }
    }
}

/**
 * Fase 6 — migrasi tambahan yang aman untuk instalasi lama (v1.4.0).
 * Aditif & idempoten: delapan tabel kurikulum & konten dibuat bila belum
 * ada, lalu konten statis (peta 40 minggu, bank aktivitas, e-book, lagu,
 * sains, konten islami) diisi bila masih kosong. Data lama tak tersentuh.
 * Dipanggil dari api.php & index.php — sekali per proses.
 */
function pastikan_fase6(): void
{
    static $sudah = false;
    if ($sudah) return;
    $sudah = true;

    $pdo = db();

    if (!tabel_ada('siswa')) {
        return; // belum terpasang sama sekali — install.php yang mengurus
    }

    // Satu tabel penanda: bila `peta_tema` ada dan berisi, seluruh Fase 6
    // (tabel + konten) sudah terpasang — biaya nol per proses berikutnya.
    if (tabel_ada('peta_tema')) {
        $n = (int)$pdo->query('SELECT COUNT(*) FROM peta_tema')->fetchColumn();
        if ($n > 0) return;
    }

    // Definisi CREATE TABLE Fase 6 diambil langsung dari skema resmi,
    // konten statis diisi hanya untuk tabel yang masih kosong.
    require_once __DIR__ . '/seed.php'; // agar seed_konten_fase6() tersedia
    foreach (['peta_tema', 'aktivitas', 'konten_islami', 'sains_mini', 'ebook_cerita', 'bank_lagu', 'capaian_bermain', 'kebun'] as $nama) {
        if (tabel_ada($nama)) continue;
        // satu entri bisa berisi beberapa perintah (tabel + indeks) — pisah aman
        foreach (array_filter(array_map('trim', explode(';', skema_tabel()[$nama]))) as $perintah) {
            if ($perintah !== '') {
                $pdo->exec($perintah);
            }
        }
    }
    seed_konten_fase6($pdo);
}

/**
 * Fase 7 — migrasi tambahan yang aman untuk instalasi lama (v1.5.0).
 * Aditif & idempoten: tiga tabel AI Pendamping (faq, ai_keluaran,
 * audit_ai) dibuat bila belum ada, lalu basis FAQ diisi bila masih
 * kosong. Data lama tidak pernah diubah/dihapus. Dipanggil dari
 * api.php & index.php — sekali per proses.
 */
function pastikan_fase7(): void
{
    static $sudah = false;
    if ($sudah) return;
    $sudah = true;

    $pdo = db();

    if (!tabel_ada('siswa')) {
        return; // belum terpasang sama sekali — install.php yang mengurus
    }

    // Satu tabel penanda: bila `faq` ada dan berisi, seluruh Fase 7
    // (tabel + basis FAQ) sudah terpasang — biaya nol per proses berikutnya.
    if (tabel_ada('faq')) {
        $n = (int)$pdo->query('SELECT COUNT(*) FROM faq')->fetchColumn();
        if ($n > 0) return;
    }

    // Definisi CREATE TABLE Fase 7 diambil langsung dari skema resmi.
    foreach (['faq', 'ai_keluaran', 'audit_ai'] as $nama) {
        if (tabel_ada($nama)) continue;
        // satu entri bisa berisi beberapa perintah (tabel + indeks) — pisah aman
        foreach (array_filter(array_map('trim', explode(';', skema_tabel()[$nama]))) as $perintah) {
            if ($perintah !== '') {
                $pdo->exec($perintah);
            }
        }
    }

    // isi basis FAQ bila masih kosong (idempoten)
    require_once __DIR__ . '/seed.php'; // agar seed_faq() tersedia
    $n = (int)$pdo->query('SELECT COUNT(*) FROM faq')->fetchColumn();
    if ($n === 0) {
        seed_faq($pdo);
    }
}

/**
 * Fase 8 — migrasi tambahan yang aman untuk instalasi lama (v1.8.0).
 * Aditif & idempoten: lima tabel keamanan (dua_faktor, jejak_audit,
 * pembatas_rate, catatan_backup, persetujuan_privasi) dibuat bila belum
 * ada, lalu kontak PPDB lama dienkripsi sekali jalan. Data lama tidak
 * pernah diubah/dihapus selain enkripsi kontak. Dipanggil dari api.php,
 * index.php & cron.php — sekali per proses.
 */
function pastikan_fase8(): void
{
    static $sudah = false;
    if ($sudah) return;
    $sudah = true;

    $pdo = db();

    if (!tabel_ada('siswa')) {
        return; // belum terpasang sama sekali — install.php yang mengurus
    }

    $semuaAda = true;
    foreach (['dua_faktor', 'jejak_audit', 'pembatas_rate', 'catatan_backup', 'persetujuan_privasi'] as $nama) {
        if (!tabel_ada($nama)) $semuaAda = false;
    }
    if (!$semuaAda) {
        foreach (['dua_faktor', 'jejak_audit', 'pembatas_rate', 'catatan_backup', 'persetujuan_privasi'] as $nama) {
            if (tabel_ada($nama)) continue;
            foreach (array_filter(array_map('trim', explode(';', skema_tabel()[$nama]))) as $perintah) {
                if ($perintah !== '') {
                    $pdo->exec($perintah);
                }
            }
        }
    }

    // enkripsi kontak PPDB yang masih polos (sekali jalan, idempoten)
    if (tabel_ada('ppdb')) {
        try {
            enkripsi_ppdb_jalan($pdo);
        } catch (Throwable $e) {
            // bila openssl tidak tersedia — dilewati, dicatat skor keamanan
        }
    }

    // v1.9.2 — sinkronkan versi aplikasi di pengaturan (bug fix: versi
    // sebelumnya terkunci di 1.8.0 karena tidak pernah dinaikkan oleh
    // migrasi mana pun; status.php membaca nilai ini).
    global $DB_DRIVER;
    try {
        if ($DB_DRIVER === 'sqlite') {
            $sqlVersi = "INSERT INTO pengaturan (kunci, nilai) VALUES ('versi', ?) "
                      . "ON CONFLICT(kunci) DO UPDATE SET nilai = excluded.nilai";
        } else {
            $sqlVersi = "INSERT INTO pengaturan (kunci, nilai) VALUES ('versi', ?) "
                      . "ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)";
        }
        $pdo->prepare($sqlVersi)->execute([versi_aplikasi()]);
    } catch (Throwable $e) {
        // tabel pengaturan belum ada / sqlite lama tanpa ON CONFLICT —
        // dijamin tidak pernah memutus halaman; versi fallback dipakai
    }
}

/**
 * Fase 4 — migrasi tambahan yang aman untuk instalasi lama (v1.2.0).
 * Sifatnya aditif & idempoten: tabel `pesan` dibuat bila belum ada,
 * kolom `siswa.kode_keluarga` ditambah bila belum ada, dan kode akses
 * keluarga diisi untuk siswa yang belum punya. Data lama tidak pernah
 * diubah/dihapus. Dipanggil dari api.php & index.php — sekali per proses.
 */
function pastikan_fase4(): void
{
    static $sudah = false;
    if ($sudah) return;
    $sudah = true;

    global $DB_DRIVER;
    $pdo = db();

    if (!tabel_ada('siswa')) {
        return; // belum terpasang sama sekali — install.php yang mengurus
    }

    // 1) tabel pesan
    if (!tabel_ada('pesan')) {
        $pdo->exec("CREATE TABLE pesan (
            id VARCHAR(32) PRIMARY KEY,
            siswa_id VARCHAR(32) NOT NULL,
            pengirim VARCHAR(10) NOT NULL,
            nama VARCHAR(100) NOT NULL,
            isi TEXT NOT NULL,
            dibaca INTEGER DEFAULT 0,
            " . tanda_waktu('dibuat_pada') . "
        )");
        try {
            $pdo->exec('CREATE INDEX idx_pesan_siswa ON pesan (siswa_id, dibuat_pada)');
        } catch (Throwable $e) {
            // indeks duplikat/tidak didukung — bukan masalah
        }
    }

    // 2) kolom kode_keluarga pada siswa
    $kolomAda = false;
    if ($DB_DRIVER === 'sqlite') {
        foreach ($pdo->query('PRAGMA table_info(siswa)') as $kol) {
            if (mb_strtolower((string)$kol['name']) === 'kode_keluarga') $kolomAda = true;
        }
    } else {
        $q = $pdo->prepare("SHOW COLUMNS FROM siswa LIKE 'kode_keluarga'");
        $q->execute();
        $kolomAda = $q->fetch() !== false;
    }
    if (!$kolomAda) {
        $pdo->exec("ALTER TABLE siswa ADD COLUMN kode_keluarga VARCHAR(12) NOT NULL DEFAULT ''");
    }

    // 3) isi kode untuk siswa yang belum punya (acak & unik)
    $q = $pdo->query("SELECT id FROM siswa WHERE kode_keluarga IS NULL OR kode_keluarga = ''");
    $tanpaKode = $q->fetchAll(PDO::FETCH_COLUMN);
    if ($tanpaKode) {
        $ada = $pdo->query('SELECT kode_keluarga FROM siswa WHERE kode_keluarga IS NOT NULL AND kode_keluarga <> \'\'')->fetchAll(PDO::FETCH_COLUMN);
        $dipakai = array_map('strtoupper', $ada);
        $qIsi = $pdo->prepare('UPDATE siswa SET kode_keluarga = ? WHERE id = ?');
        foreach ($tanpaKode as $idSiswa) {
            do {
                $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                $kode = '';
                for ($i = 0; $i < 6; $i++) {
                    $kode .= $huruf[random_int(0, strlen($huruf) - 1)];
                }
            } while (in_array($kode, $dipakai, true));
            $dipakai[] = $kode;
            $qIsi->execute([$kode, $idSiswa]);
        }
    }
}

/**
 * Fase 9 — migrasi tambahan yang aman untuk instalasi lama (v2.0.0).
 * Aditif & idempoten: sepuluh tabel Warisan & Replikasi (arsip_kejadian,
 * piagam_pasal, alumni, mitra_api, mutu_kuartal, benchmark_negara,
 * benchmark_catatan, dampak_tahunan, dewan_penasihat, dewan_notulen,
 * tinjauan_strategis) dibuat bila belum ada; konten statis (7 pasal
 * piagam, 10 kartu benchmark, arsip momen faktual) diisi bila masih
 * kosong. Data lama tidak pernah diubah/dihapus. Dipanggil dari
 * api.php & index.php — sekali per proses.
 */
function pastikan_fase9(): void
{
    static $sudah = false;
    if ($sudah) return;
    $sudah = true;

    $pdo = db();

    if (!tabel_ada('siswa')) {
        return; // belum terpasang sama sekali — install.php yang mengurus
    }

    // Satu tabel penanda: bila `piagam_pasal` ada dan berisi, seluruh Fase 9
    // (tabel + konten statis) sudah terpasang — biaya nol per proses berikutnya.
    if (tabel_ada('piagam_pasal')) {
        $n = (int)$pdo->query('SELECT COUNT(*) FROM piagam_pasal')->fetchColumn();
        if ($n > 0) {
            fasen9_perbaiki_sistem_dunia($pdo); // v2.0.1 — perbaikan data bug seed
            fasen9_sinkron_roadmap($pdo);
            return;
        }
    }

    // Definisi CREATE TABLE Fase 9 diambil langsung dari skema resmi.
    require_once __DIR__ . '/seed.php'; // agar seed_fase9() tersedia
    $tabelFase9 = ['arsip_kejadian', 'piagam_pasal', 'alumni', 'mitra_api',
        'mutu_kuartal', 'benchmark_negara', 'benchmark_catatan',
        'dampak_tahunan', 'dewan_penasihat', 'dewan_notulen', 'tinjauan_strategis'];
    foreach ($tabelFase9 as $nama) {
        if (tabel_ada($nama)) continue;
        // satu entri bisa berisi beberapa perintah (tabel + indeks) — pisah aman
        foreach (array_filter(array_map('trim', explode(';', skema_tabel()[$nama]))) as $perintah) {
            if ($perintah !== '') {
                $pdo->exec($perintah);
            }
        }
    }

    seed_fase9($pdo);
    fasen9_sinkron_roadmap($pdo);
}

/**
 * v2.0.1 — Perbaikan data `sistem_dunia` untuk instalasi lama: bug seed
 * awal membuat kolom `adaptasi` berisi emoji dan `emoji` kosong (teks
 * `kekuatan` tidak pernah ada). Bila pola kerusakan itu terdeteksi,
 * seluruh 10 baris diisi ulang dari seed yang sudah benar. Idempoten:
 * data yang benar tidak pernah disentuh.
 */
function fasen9_perbaiki_sistem_dunia(PDO $pdo): void
{
    try {
        if (!tabel_ada('sistem_dunia')) return;
        $n = (int)$pdo->query("SELECT COUNT(*) FROM sistem_dunia
            WHERE emoji IS NULL OR emoji = '' OR adaptasi IS NULL OR adaptasi = ''")->fetchColumn();
        if ($n === 0) return;
        require_once __DIR__ . '/seed.php'; // agar seed_sistem_dunia() tersedia
        seed_sistem_dunia($pdo, true);
    } catch (Throwable $e) {
        // perbaikan data tidak boleh memutus halaman
    }
}

/**
 * Sinkronisasi status pelacak Roadmap 99 dengan keadaan aplikasi v2.0.0:
 * langkah #1–#88 (Fase 1–8) kini benar-benar hidup dalam kode, sehingga
 * statusnya dinaikkan menjadi SELESAI; langkah #89 (Fase 9) BERJALAN.
 * Idempoten & tidak pernah menurunkan status SELESAI yang ditandai manual.
 */
function fasen9_sinkron_roadmap(PDO $pdo): void
{
    try {
        if (!tabel_ada('roadmap_99')) return;
        $pdo->exec("UPDATE roadmap_99 SET status = 'SELESAI' WHERE id <= 88 AND status <> 'SELESAI'");
        $pdo->exec("UPDATE roadmap_99 SET status = 'BERJALAN' WHERE id = 89 AND status <> 'SELESAI'");
    } catch (Throwable $e) {
        // pelacak tidak boleh memutus halaman
    }
}
