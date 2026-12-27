#!/bin/bash
# ═══════════════════════════════════════════════════════════════
# RA AL-MUNAWWAROH OS — Rollback 1-klik
# ═══════════════════════════════════════════════════════════════
# Memulihkan public_html dari arsip rilis yang dibuat otomatis oleh
# .cpanel/deploy.sh (folder $HOME/ra-almunawwaroh-releases/<timestamp>).
#
# Pemakaian di terminal cPanel:
#   /bin/bash .cpanel/rollback.sh          ← daftar arsip + pakai terbaru bila yakin
#   /bin/bash .cpanel/rollback.sh 20261218-101500   ← restore rilis spesifik
#   /bin/bash .cpanel/rollback.sh --ya     ← restore TERBARU tanpa konfirmasi
#
# Aman: config.php, data/backup/, data/*.sqlite* dan .git/ TIDAK PERNAH
# ditimpa oleh restore. install.php juga tidak pernah dihidupkan kembali.
set -euo pipefail

DEST="$HOME/public_html"
REL="$HOME/ra-almunawwaroh-releases"

if [ ! -d "$REL" ]; then
    echo "rollback: belum ada arsip — deploy.sh baru membuat arsip pada deploy berikutnya."
    exit 1
fi

# Daftar arsip terurut terbaru → terlama
mapfile -t SNAP < <(ls -1d "$REL"/20* 2>/dev/null | sort -r || true)
if [ "${#SNAP[@]}" -eq 0 ]; then
    echo "rollback: arsip kosong."
    exit 1
fi

echo "Arsip rilis tersedia (terbaru dulu):"
i=1
for s in "${SNAP[@]}"; do
    info="$(cat "$s/.release-info.txt" 2>/dev/null || echo '(tanpa info)')"
    echo "  [$i] $(basename "$s") — $info"
    i=$((i + 1))
done

TARGET=""
case "${1:-}" in
    --ya) TARGET="${SNAP[0]}" ;;
    "")
        echo ""
        # read bisa gagal (EOF/closed stdin) — jangan biarkan set -e mematikan skrip
        pick=""
        read -r -p "Nomor arsip untuk di-restore [1-${#SNAP[@]}] (kosongkan = batal): " pick || true
        [ -z "$pick" ] && { echo "rollback: dibatalkan."; exit 0; }
        if ! [[ "$pick" =~ ^[0-9]+$ ]] || [ "$pick" -lt 1 ] || [ "$pick" -gt "${#SNAP[@]}" ]; then
            echo "rollback: nomor tidak valid."; exit 1
        fi
        TARGET="${SNAP[$((pick - 1))]}"
        ;;
    *)
        T="$REL/$1"
        [ -d "$T" ] || { echo "rollback: arsip '$1' tidak ditemukan."; exit 1; }
        TARGET="$T"
        ;;
esac

echo ""
echo "Restore $(basename "$TARGET") → $DEST"
# Coba arsip SEBELUMNYA juga ikut dibuat agar setelah rollback masih bisa maju lagi
NOWTS="$(date +%Y%m%d-%H%M%S)"
if [ -f "$DEST/index.php" ]; then
    PRE="$REL/$NOWTS-pre-rollback"
    mkdir -p "$PRE"
    if command -v rsync >/dev/null 2>&1; then
        rsync -a --exclude='.git/' --exclude='.github/' --exclude='.cpanel/' --exclude='.cpanel.yml' \
            --exclude='config.php' --exclude='*.sqlite' --exclude='*.sqlite-journal' \
            --exclude='*.sqlite-wal' --exclude='*.sqlite-shm' --exclude='data/backup/' \
            --exclude='.last-deploy.txt' --exclude='.last-rollback.txt' \
            "$DEST/" "$PRE/" && printf 'RA AL-MUNAWWAROH snapshot pre-rollback %s\n' "$NOWTS" > "$PRE/.release-info.txt"
    else
        # Fallback tanpa rsync — salin eksplisit lalu buang berkas terlindungi
        # (mirror persis excludes rsync: config.php & database produksi)
        for item in index.php api.php cron.php status.php install.php .htaccess assets includes data; do
            [ -e "$DEST/$item" ] || continue
            if [ -d "$DEST/$item" ]; then
                mkdir -p "$PRE/$item"
                cp -a "$DEST/$item/." "$PRE/$item/"
            else
                cp -a "$DEST/$item" "$PRE/$item"
            fi
        done
        rm -f "$PRE/config.php" "$PRE/data/backup/"*.sql.gz "$PRE/data/"*.sqlite* 2>/dev/null || true
        printf 'RA AL-MUNAWWAROH snapshot pre-rollback %s\n' "$NOWTS" > "$PRE/.release-info.txt"
    fi
fi

if command -v rsync >/dev/null 2>&1; then
    rsync -a \
        --exclude='config.php' \
        --exclude='*.sqlite' \
        --exclude='*.sqlite-journal' \
        --exclude='*.sqlite-wal' \
        --exclude='*.sqlite-shm' \
        --exclude='data/backup/' \
        --exclude='install.php' \
        --exclude='.last-deploy.txt' \
        --exclude='.last-rollback.txt' \
        "$TARGET/" "$DEST/"
else
    # Fallback tanpa rsync — mirror PERSIS excludes rsync di atas:
    # config.php, *.sqlite* & data/backup/ produksi TIDAK PERNAH ditimpa.
    for item in index.php api.php cron.php status.php .htaccess assets includes; do
        [ -e "$TARGET/$item" ] || continue
        if [ -d "$TARGET/$item" ]; then
            mkdir -p "$DEST/$item"
            cp -a "$TARGET/$item/." "$DEST/$item/"
        else
            cp -a "$TARGET/$item" "$DEST/"
        fi
    done
    # data/ disalin per-anak dengan proteksi database & backup produksi
    if [ -d "$TARGET/data" ]; then
        mkdir -p "$DEST/data"
        for child in "$TARGET/data/"* "$TARGET/data/".[!.]*; do
            [ -e "$child" ] || continue
            base="$(basename "$child")"
            case "$base" in
                backup|*.sqlite|*.sqlite-journal|*.sqlite-wal|*.sqlite-shm) continue ;;
            esac
            if [ -d "$child" ]; then
                mkdir -p "$DEST/data/$base"
                cp -a "$child/." "$DEST/data/$base/"
            else
                cp -a "$child" "$DEST/data/"
            fi
        done
    fi
fi

printf 'RA AL-MUNAWWAROH rollback %s → rilis %s\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$(basename "$TARGET")" > "$DEST/.last-rollback.txt"
echo ""
echo "ROLLBACK OK → $(basename "$TARGET")"
echo "Uji sehat: buka https://almunawwaroh.web.id/status.php — versi & database harus 'ok'."
echo "Catatan: config.php & database TIDAK disentuh; rollback hanya berlaku utk file aplikasi."
