# Brand & Philosophy Release Inventory v0.2

This inventory covers the outputs from the first logo concept through the double-W revision and the 16-page philosophy document. It distinguishes content committed to this branch from binary design files that are still local.

## Included in this Git branch / PR

| Artifact | Repository path | State |
|---|---|---|
| RAM-021 module README | `21-BRAND-COMMUNICATION-STORYTELLING/README.md` | Committed |
| RAM-021 brand philosophy and governance | `21-BRAND-COMMUNICATION-STORYTELLING/RAM-021_BRAND_COMMUNICATION_STORYTELLING_OS.md` | Committed |
| Brand standards text | `21-BRAND-COMMUNICATION-STORYTELLING/BRAND-STANDARDS-v0.1.md` | Committed |
| Exact searchable text extraction of the 16-page philosophy DOCX | `21-BRAND-COMMUNICATION-STORYTELLING/source-text/RA_AL-MUNAWWAROH_Master_Philosophy_Architecture_v0.2.txt` | Committed |
| Exact searchable text extraction of the 2-page Brand Standards PDF | `21-BRAND-COMMUNICATION-STORYTELLING/source-text/RA_AL-MUNAWWAROH_brand_standards_v0.1.txt` | Committed |
| Editable primary logo SVG | `21-BRAND-COMMUNICATION-STORYTELLING/assets/ra-al-munawwaroh-master.svg` | Committed |
| Editable app icon SVG | `21-BRAND-COMMUNICATION-STORYTELLING/assets/ra-al-munawwaroh-app-icon.svg` | Committed |
| Monochrome emblem SVG concept | `21-BRAND-COMMUNICATION-STORYTELLING/assets/ra-al-munawwaroh-monochrome.svg` | Committed |
| Asset usage notes | `21-BRAND-COMMUNICATION-STORYTELLING/assets/README.md` | Committed |
| Release inventory | `21-BRAND-COMMUNICATION-STORYTELLING/RELEASE-INVENTORY-v0.2.md` | Committed |

The searchable text files are text extractions of the original PDF/DOCX. Page layout and some formatting are not preserved; use the original binary documents for exact print layout.

## Binary deliverables prepared locally but not committed

The following final files exist in the working session:

- `RA_AL-MUNAWWAROH_master_logo_ivory.png`
- `RA_AL-MUNAWWAROH_master_logo_transparent.png`
- `RA_AL-MUNAWWAROH_logo_mark.png`
- `RA_AL-MUNAWWAROH_app_icon.png`
- `RA_AL-MUNAWWAROH_DJKI_label_preview.jpg`
- `RA_AL-MUNAWWAROH_brand_standards_v0.1.pdf`
- `RA_AL-MUNAWWAROH_Master_Philosophy_Architecture_v0.2.pdf`
- `RA_AL-MUNAWWAROH_Master_Philosophy_Architecture_v0.2.docx`
- `RA_AL-MUNAWWAROH_brand_kit_v0.1.zip`
- `RA_AL-MUNAWWAROH_GitHub_Release_v0.2.zip`

The first-round generated visual explorations are also retained locally:
- `a_clean_minimalist_vector_logo_on_a_creamy_off_wh.png`
- `a_clean_professional_branding_presentation_board.png`
- `a_clean_professional_brand_identity_board_logo.png`
- `a_clean_professional_brand_identity_presentation.png`
- `a_clean_vector_logo_on_a_cream_off_white_backgroun.png`

The original user-supplied visual reference is:
- `b2fbd697-4fbb-4334-bee1-b01a3334e988.webp`

Generated contact sheets and page-render PNGs are QA previews of the PDFs, not additional logo masters.

**Important transfer limitation:** the GitHub connector available for this PR supports text commits and SVG source, but does not expose a direct binary-file upload from this session's local storage. Therefore the PNG, JPG, PDF, DOCX, ZIP, and reference image above are not committed. This file explicitly records that fact so no one mistakes the editable SVG/text sources for a complete binary transfer. Transfer those files through a normal Git client, GitHub web upload, or another approved binary-capable path before calling the archive complete.

## Naming and approval cautions

- Repository source documents use **RA AL-MUNAWAROH** (single W) in several places.
- The requested visual wordmark uses **RA AL-MUNAWWAROH** (double W).
- Verify the legal spelling and trademark owner against the foundation deed and official records before approving or filing.
- No trademark registration, religious endorsement, or accessibility certification is claimed.
- The existing application CSS and runtime have not been changed.


## Consolidated local archive

A ZIP containing the original PDFs/DOCX, logo PNG exports, app icon, DJKI preview, original brand-kit and release bundles, first-round concept images, original user-provided reference image, README, and SHA-256 manifest has been prepared locally as `RA_AL-MUNAWWAROH_COMPLETE_ARCHIVE_v0.3.zip`. It is validated as a readable ZIP archive, but it is **not uploaded to GitHub**; it is supplied as a download to transfer through a binary-capable Git workflow.

---

## Pembaruan v1.6.1 — 13 Desember 2026: logo resmi diterima dan diterapkan

- Logo resmi lembaga (pratinjau label DJKI, JPEG 1024×512) **diterima dan dikomit** ke
  `21-BRAND-COMMUNICATION/03-ASSETS/logo/RA_AL-MUNAWWAROH_DJKI_label_preview.jpg`.
- Derivat siap-aplikasi (banner `logo-resmi.png`, lambang `logo-mark.png`, favicon 32/192,
  apple-touch-icon 180) dikomit di `25-DIGITAL/app-web/assets/img/` dan dipasang di
  seluruh titik branding aplikasi web (navbar, orbit hero, gerbang portal, header 4 zona,
  footer, sertifikat anak, halaman instalasi, README) — rilis aplikasi v1.6.1.
- SVG yang sudah terkomit di folder `assets/` tetap berstatus **rekonstruksi konsep**,
  bukan master resmi; master vektor resmi dari desainer masih menunggu.
- Catatan: berkas "Binary deliverables prepared locally" di atas kini sebagian sudah
  tergantikan oleh set resmi yang terkomit — daftar tetap dipertahankan untuk jejak.

---

## Pembaruan v1.7.0 — 13 Desember 2026: re-brand total palet resmi + master transparan

- **Master logo transparan resmi** (`RA_AL-MUNAWWAROH_master_logo_transparent.png`,
  RGBA 1648×432) diterima dan dikomit ke `21-BRAND-COMMUNICATION/03-ASSETS/logo/`,
  bersama master ivory, logo mark, app icon, dan brand board. Brand Standards v0.1
  (PDF) dan Master Philosophy v0.2 (PDF) dikomit ke `03-ASSETS/docs/`.
- **Aplikasi web v1.7.0 "Taman Terang Munawwaroh"**: tema gelap futuristik diganti
  tema terang palet resmi (Ivory #F7F3E9 / Emerald #07594F / Champagne Gold #D4B16A /
  Sage #91B5A6) di seluruh `omnibrand.css`, `app.js`, `index.php`, `install.php`,
  dan warna level risiko di `functions.php`.
- Dokumen "Binary deliverables prepared locally" kini sebagian besar SUDAH terkomit
  (lihat ASSET-REGISTER v1.7.0); daftar lama tetap dipertahankan untuk jejak.

---

## Pembaruan v1.8.0 — 13 Desember 2026: Fase 8 Keamanan & Skala (Roadmap #78–#88)

- **Tidak ada perubahan aset brand** — palet resmi v1.7.0 (Emerald/Champagne
  Gold/Sage/Ivory) dan seluruh aset logo master tetap dipakai apa adanya.
- **Aplikasi web v1.8.0 "Keamanan & Skala"**: berkas baru `includes/keamanan.php`,
  `cron.php`, `status.php`, `SOP-INSIDEN-KEAMANAN.txt`; 5 tabel basis data baru
  (dua_faktor, jejak_audit, pembatas_rate, catatan_backup, persetujuan_privasi);
  seksi publik "Kebijakan Privasi & Perlindungan Data Anak"; HTTPS penuh + header
  keamanan modern di `.htaccess`. Rincian lengkap di `CHANGELOG.md` [1.8.0].
- **Pengujian**: 49/49 uji integrasi (instalasi bersih → seluruh alur keamanan
  via HTTP, SQLite) + 24/24 uji unit (TOTP RFC 6238, AES-256, kode cadangan)
  + uji visual browser (landing, PPDB, 2FA, Pusat Keamanan) — semua lulus.
