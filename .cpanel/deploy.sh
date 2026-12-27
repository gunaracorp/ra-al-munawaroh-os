#!/bin/bash
# ═══════════════════════════════════════════════════════════════
# RA AL-MUNAWWAROH OS — deploy 25-DIGITAL/app-web → public_html (v1)
# ═══════════════════════════════════════════════════════════════
# KHUSUS REPO OS: hanya folder aplikasi web 25-DIGITAL/app-web/ yang
# ditayangkan — dokumen OS lainnya (00–25-*) TIDAK PERNAH di-deploy.
#
# Aman untuk instalasi produksi. TIDAK menyentuh:
#   config.php          (kredensial DB hasil installer — diedit manual)
#   data/backup/        (backup harian .sql.gz produksi)
#   data/*.sqlite*      (database SQLite mode demo/lokal)
#   .git/               (repo internal)
#   install.php         bila SUDAH Anda hapus setelah instalasi,
#                       deploy tidak menghidupkannya kembali.
# Tanda deploy sukses: $DEST/.last-deploy.txt (terblokir .htaccess,
# hanya terbaca lewat cPanel File Manager).
#
# Sebelum menulis rilis baru, public_html diarsipkan ke
# $HOME/ra-almunawwaroh-releases/<YYYYMMDD-HHMMSS>/ (tanpa folder
# runtime), retensi 5 rilis. Pemulihan: /bin/bash .cpanel/rollback.sh [id]
#
# Dipakai oleh TIER 1 (.cpanel.yml), TIER 2 (autopull.sh cron), dan
# dapat dijalankan manual: /bin/bash .cpanel/deploy.sh
set -euo pipefail

REPO="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SRC="$REPO/25-DIGITAL/app-web"
DEST="$HOME/public_html"
REL="$HOME/ra-almunawwaroh-releases"

if [ ! -f "$SRC/index.php" ]; then
    echo "deploy: $SRC/index.php tidak ditemukan — struktur repo OS berubah?"; exit 1
fi

cd "$REPO"
mkdir -p "$DEST"

COMMIT="$(git rev-parse --short HEAD 2>/dev/null || echo unknown)"

# ═══ Status install.php SEBELUM deploy (installer tidak boleh bangkit) ═══
INSTALL_ADA_SEBELUMNYA=0
[ -f "$DEST/install.php" ] && INSTALL_ADA_SEBELUMNYA=1

# ═══ Arsipkan rilis aktif SEBELUM deploy (rollback 1-klik) ═══
if [ -f "$DEST/index.php" ] && [ -f "$DEST/includes/db.php" ]; then
    TS="$(date +%Y%m%d-%H%M%S)"
    SNAP="$REL/$TS"
    mkdir -p "$SNAP"
    if command -v rsync >/dev/null 2>&1; then
        rsync -a \
            --exclude='.git/' \
            --exclude='.github/' \
            --exclude='.cpanel/' \
            --exclude='.cpanel.yml' \
            --exclude='config.php' \
            --exclude='data/backup/' \
            --exclude='*.sqlite' \
            --exclude='*.sqlite-journal' \
            --exclude='*.sqlite-wal' \
            --exclude='*.sqlite-shm' \
            --exclude='.last-deploy.txt' \
            --exclude='.last-rollback.txt' \
            "$DEST/" "$SNAP/"
    else
        # Fallback tanpa rsync — salin eksplisit per item (tanpa wildcard)
        for item in index.php api.php cron.php status.php install.php .htaccess assets includes data; do
            [ -e "$DEST/$item" ] || continue
            if [ -d "$DEST/$item" ]; then
                mkdir -p "$SNAP/$item"
                cp -a "$DEST/$item/." "$SNAP/$item/"
            else
                cp -a "$DEST/$item" "$SNAP/$item"
            fi
        done
        rm -f "$SNAP/config.php" "$SNAP/data/backup/"*.sql.gz "$SNAP/data/"*.sqlite* 2>/dev/null || true
    fi
    printf 'RA AL-MUNAWWAROH arsip rilis %s (sebelum deploy commit %s)\n' "$TS" "$COMMIT" > "$SNAP/.release-info.txt"
    # Retensi: simpan 5 arsip terbaru
    ls -1d "$REL"/20* 2>/dev/null | sort -r | tail -n +6 | while read -r old; do
        rm -rf "$old"
    done || true
    echo "deploy: rilis aktif diarsipkan → ra-almunawwaroh-releases/$TS (rollback: .cpanel/rollback.sh $TS)"
fi

printf 'RA AL-MUNAWWAROH deploy PRODUKSI (%s) | commit %s | sumber: 25-DIGITAL/app-web\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$COMMIT" > "$DEST/.last-deploy.txt"

# ═══ Salin versi baru → public_html ═══
if command -v rsync >/dev/null 2>&1; then
    rsync -a \
        --exclude='.git/' \
        --exclude='.github/' \
        --exclude='.cpanel/' \
        --exclude='.cpanel.yml' \
        --exclude='config.php' \
        --exclude='data/backup/' \
        --exclude='*.sqlite' \
        --exclude='*.sqlite-journal' \
        --exclude='*.sqlite-wal' \
        --exclude='*.sqlite-shm' \
        --exclude='*.md' \
        --exclude='*.txt' \
        --exclude='VERSION' \
        --exclude='.last-deploy.txt' \
        --exclude='.last-rollback.txt' \
        "$SRC/" "$DEST/"
    MODE="rsync"
else
    # Fallback tanpa rsync: salin EKSPLISIT per item (tanpa wildcard!)
    cd "$SRC"
    for item in index.php api.php cron.php status.php install.php .htaccess assets includes data; do
        [ -e "$item" ] || continue
        if [ -d "$item" ]; then
            mkdir -p "$DEST/$item"
            cp -a "$item/." "$DEST/$item/"
        else
            cp -a "$item" "$DEST/"
        fi
    done
    MODE="cp-fallback"
fi

# ═══ Jaga kebijakan "hapus install.php setelah instalasi" ═══
if [ "$INSTALL_ADA_SEBELUMNYA" = "0" ] && [ -f "$DEST/install.php" ]; then
    rm -f "$DEST/install.php"
    echo "deploy: install.php dijaga tetap terhapus (sistem sudah terpasang sebelumnya)."
fi

# ═══ v2 — Konfigurasi & instalasi otomatis (pemilik tidak perlu setup manual) ═══
# a) config.php server dipasang dari repo BILA hilang ATAU masih berisi
#    sandi placeholder template ("passwordDatabaseAnda"). Setelah pemilik
#    mengedit config sendiri, penanda placeholder hilang → tidak pernah
#    ditimpa lagi oleh deploy.
if [ ! -f "$DEST/config.php" ] || grep -q 'passwordDatabaseAnda' "$DEST/config.php" 2>/dev/null; then
    cp -a "$SRC/config.php" "$DEST/config.php"
    echo "deploy: config.php produksi dipasang/diperbarui dari repo."
fi

# b) Instalasi basis data sekali jalan via CLI (idempoten):
#    berjalan hanya bila penanda data/.terpasang belum ada dan install.php
#    masih ada di server. Sukses → install.php dihapus (kebijakan keamanan).
PHP_BIN="$(command -v php 2>/dev/null || command -v /usr/local/bin/php 2>/dev/null || command -v php8.3 2>/dev/null || command -v php82 2>/dev/null || true)"
if [ -n "$PHP_BIN" ] && [ -f "$DEST/install.php" ] && [ ! -f "$DEST/data/.terpasang" ]; then
    mkdir -p "$DEST/data"
    if "$PHP_BIN" "$DEST/install.php" --pasang >> "$DEST/data/log-install.txt" 2>&1; then
        rm -f "$DEST/install.php"
        echo "deploy: basis data TERPASANG otomatis via CLI (log: data/log-install.txt)."
    else
        echo "deploy: installer CLI gagal — buka https://almunawwaroh.web.id/install.php di browser sekali (log: data/log-install.txt)."
    fi
fi

echo "DEPLOY OK | mode $MODE | commit $COMMIT | $SRC → $DEST"
echo "Uji sehat: buka https://almunawwaroh.web.id/status.php — harus {\"status\":\"ok\"}."
