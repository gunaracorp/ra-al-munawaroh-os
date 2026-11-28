<?php
/**
 * RA AL-MUNAWWAROH OS — SKEMA TABEL
 * Mendukung MySQL/MariaDB (produksi) dan SQLite (demo).
 * Tidak perlu diedit; install.php yang menjalankan ini.
 */

declare(strict_types=1);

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
    ];
}
