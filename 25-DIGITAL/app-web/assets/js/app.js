/* ============================================================
   RA AL-MUNAWWAROH OS — LOGIKA APLIKASI
   Zona Anak · Zona Guru · Zona Kepala Sekolah · Zona Keluarga
   + PPDB Online Publik, Papan Risiko, Laporan Bulanan (Fase 5)
   Vanilla JS murni — ringan untuk ponsel & shared hosting.
   ============================================================ */
"use strict";

// ---------- util ----------
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const esc = (s) => String(s ?? "").replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
function toast(pesan, jelek = false) {
  $("#toastWadah").innerHTML = `<div class="toast ${jelek ? "gagal" : ""}">${pesan}</div>`;
  setTimeout(() => { $("#toastWadah").innerHTML = ""; }, 3100);
}

async function api(aksi, isi = null) {
  const opsi = { method: "POST", headers: { "Content-Type": "application/json" } };
  if (isi) opsi.body = JSON.stringify(isi);
  const res = await fetch("api.php?aksi=" + encodeURIComponent(aksi), opsi);
  const json = await res.json().catch(() => ({ ok: false, pesan: "Respons server tidak valid." }));
  if (!json.ok) throw new Error(json.pesan || "Terjadi kesalahan.");
  return json.data;
}

// ---------- konten statis ----------
const SIKLUS = ["OBSERVE", "WONDER", "QUESTION", "EXPLORE", "EXPLAIN", "PRACTICE", "CREATE", "TEST", "REFLECT", "TRANSFER", "SERVE"];
const SIKLUS_ID = ["Amati", "Kagumi", "Bertanya", "Jelajahi", "Pahami", "Berlatih", "Mencipta", "Menguji", "Refleksi", "Menerapkan", "Melayani"];
const RAM = [
  ["RAM-000", "Master Control"], ["RAM-001", "Konstitusi"], ["RAM-002", "Model Manusia"],
  ["RAM-003", "Arsitektur Ilmu"], ["RAM-004", "Kurikulum"], ["RAM-005", "Pedagogi"],
  ["RAM-006", "Asesmen & Bukti"], ["RAM-007", "Guru"], ["RAM-008", "Keluarga"],
  ["RAM-009", "Perkembangan Anak"], ["RAM-010", "Lingkungan"], ["RAM-011", "Teknologi & AI"],
  ["RAM-012", "Riset & Inovasi"], ["RAM-013", "Tata Kelola"], ["RAM-014", "Operasional & Mutu"],
  ["RAM-015", "Keuangan"], ["RAM-016", "SDM & Budaya"], ["RAM-017", "Perlindungan Anak"],
  ["RAM-018", "Kesehatan"], ["RAM-019", "Komunitas"], ["RAM-020", "Risiko & Ketahanan"],
  ["RAM-021", "Merek & Cerita"], ["RAM-022", "Kemitraan"], ["RAM-023", "Replikasi"],
  ["RAM-024", "Warisan 100 Th"],
];
const HIJAIYAH = [["ا", "alif"], ["ب", "ba"], ["ت", "ta"], ["ث", "tsa"], ["ج", "jim"], ["ح", "ha"], ["خ", "kho"], ["د", "dal"], ["ذ", "dzal"], ["ر", "ra"], ["ز", "zay"], ["س", "sin"], ["ش", "syin"], ["ص", "shod"], ["ض", "dhod"], ["ط", "tho"]];
const EMOJI_BENDA = ["🍎", "🍊", "🍌", "🌸", "⭐", "🎈", "🍓", "🐥", "🌿", "🍇"];
const MEMO_EMOJI = ["🕌", "⭐", "🌙", "🚀", "🌈", "🌸", "🍀", "🐬"];
const EMOJI_KARYA = ["🎨", "🌈", "🏰", "🌸", "🚗", "🐦", "✨", "🌿"];

// Fase 2 — Roadmap #22 "Penilaian Mini Tanpa Tekanan": kuis ceria campuran.
const KUIS_BANK = [
  { soal: "Manakah buah yang berwarna KUNING?", opsi: ["🍎", "🍌", "🍇"], benar: 1 },
  { soal: "Manakah benda berwarna MERAH?", opsi: ["🍓", "🍊", "🍋"], benar: 0 },
  { soal: "Manakah yang berwarna HIJAU?", opsi: ["🌿", "🎈", "🌸"], benar: 0 },
  { soal: "Kalau teman jatuh, sebaiknya kita...", opsi: ["Menertawakan", "Menolongnya", "Berlari pergi"], benar: 1 },
  { soal: "Sebelum makan kita membaca...", opsi: ["Doa", "Lagu", "Pantun"], benar: 0 },
  { soal: "Manakah bentuk SEGITIGA?", opsi: ["🔺", "⬛", "⚪"], benar: 0 },
  { soal: "Manakah bentuk LINGKARAN?", opsi: ["⬛", "🔺", "⚪"], benar: 2 },
  { soal: "Atap rumah biasanya berbentuk...", opsi: ["⚪ lingkaran", "🔺 segitiga", "⬛ persegi"], benar: 1 },
  { soal: "Berapa banyak bintang ini? ⭐⭐⭐⭐", opsi: ["3", "4", "5"], benar: 1 },
  { soal: "Berapa banyak balon ini? 🎈🎈🎈", opsi: ["2", "3", "4"], benar: 1 },
  { soal: "Berapa banyak bunga ini? 🌸🌸", opsi: ["2", "3", "1"], benar: 0 },
  { soal: "Manakah huruf BA?", opsi: ["ا", "ب", "ت"], benar: 1 },
  { soal: "Manakah huruf ALIF?", opsi: ["ا", "ج", "د"], benar: 0 },
  { soal: "Manakah huruf TA?", opsi: ["ر", "س", "ت"], benar: 2 },
  { soal: "Habis bermain, mainannya kita...", opsi: ["Biar berserakan", "Buang ke jendela", "Rapikan kembali"], benar: 2 },
  { soal: "Bertemu guru pagi hari, kita mengucap...", opsi: ["Assalamu'alaikum", "Dah ah", "Aduh"], benar: 0 },
  { soal: "Manakah hewan yang bersayap?", opsi: ["🐥", "🐢", "🐧"], benar: 0 },
  { soal: "Manakah hewan yang bisa terbang?", opsi: ["🐟", "🦋", "🦁"], benar: 1 },
];

// ---------- state ----------
let mode = "publik";
let anakData = null;
let guruData = null;
let kepalaData = null;
let keluargaData = null;      // Fase 4 — Zona Keluarga
let benangAktif = null;       // Fase 4 — benang pesan yang dibuka guru
let sesiBermain = { game: null };
let timerLayar = null;

// ============================================================
//                      RENDER LANDING
// ============================================================
function renderLanding() {
  // siklus MUNAWAROH
  $("#siklusTrack").innerHTML = SIKLUS.map((s, i) => `
    <div class="siklus-langkah" style="animation-delay:${i * 0.07}s">
      <i>${i + 1}</i>${s}<span style="color:var(--redup);font-weight:600;font-size:.75rem">${SIKLUS_ID[i]}</span>
    </div>`).join("");

  // RAM-360
  $("#ramGrid").innerHTML = RAM.map((r) => `<div class="ram-sel"><b>${r[0]}</b>${r[1]}</div>`).join("");
}

async function renderDunia() {
  try {
    const d = await api("publik");
    $("#gridDunia").innerHTML = d.sistem_dunia.map((s) => `
      <div class="kaca sis-dunia">
        <span class="negara">${esc(s.negara)}</span>
        <h3><span style="font-size:1.6rem">${esc(s.emoji)}</span> ${esc(s.nama)}</h3>
        <p class="kekuatan">${esc(s.sistem)}. ${esc(s.kekuatan)}</p>
        <p class="adaptasi"><b>Adaptasi Munawaroh →</b> ${esc(s.adaptasi)}</p>
      </div>`).join("");
  } catch (e) { /* diamkan: bagian landing tetap tampil */ }
}

// ============================================================
//                      PORTAL & MODAL
// ============================================================
function bukaModal(html) {
  $("#modalWadah").innerHTML = `
    <div class="modal-selimut" id="selimutModal">
      <div class="modal-kotak">${html}</div>
    </div>`;
  $("#selimutModal").addEventListener("click", (ev) => {
    if (ev.target.id === "selimutModal") tutupModal();
  });
  document.addEventListener("keydown", tutupModalEsc);
}
function tutupModalEsc(ev) { if (ev.key === "Escape") tutupModal(); }
function tutupModal() {
  $("#modalWadah").innerHTML = "";
  document.removeEventListener("keydown", tutupModalEsc);
}

function gerbangPortal() {
  bukaModal(`
    <img class="logo-gerbang" src="assets/img/logo-mark-transparan.png" alt="Logo resmi RA Al-Munawwaroh">
    <h3>✦ Masuk Portal Cerdas</h3>
    <p class="sub">Pilih peran Ananda — setiap zona dirancang khusus untuk kenyamanan pemakainya.</p>
    <div class="pilih-anak">
      <button onclick="portalAnak()">
        <span class="emo">😇</span><span class="nm">Zona Anak</span>
        <span style="display:block;color:var(--redup);font-size:.7rem;font-weight:400">Bermain &amp; belajar</span>
      </button>
      <button onclick="portalStaf('guru')">
        <span class="emo">👩‍🏫</span><span class="nm">Zona Guru</span>
        <span style="display:block;color:var(--redup);font-size:.7rem;font-weight:400">Presensi &amp; jurnal</span>
      </button>
      <button onclick="portalStaf('kepala')">
        <span class="emo">👑</span><span class="nm">Zona Kepala Sekolah</span>
        <span style="display:block;color:var(--redup);font-size:.7rem;font-weight:400">Dashboard &amp; roadmap</span>
      </button>
      <button onclick="portalKeluarga()">
        <span class="emo">👨‍👩‍👧</span><span class="nm">Zona Keluarga</span>
        <span style="display:block;color:var(--redup);font-size:.7rem;font-weight:400">Rapor & kabar anak</span>
      </button>
    </div>
    <p class="sub" style="margin-top:16px;margin-bottom:0;font-size:.72rem;text-align:center">
      Kunjungan anonim tidak menggantikan persetujuan keluarga atas data anak.
    </p>`);
}

// ---------- portal anak ----------
async function portalAnak() {
  try {
    const d = await api("daftar_siswa");
    bukaModal(`
      <h3>😇 Siapa nama Ananda?</h3>
      <p class="sub">Pilih namamu, lalu mari bermain dan mengumpulkan bintang!</p>
      <div class="pilih-anak">
        ${d.siswa.map((s) => `
          <button onclick="masukAnak('${esc(s.id)}')">
            <span class="emo">${esc(s.emoji)}</span>
            <span class="nm">${esc(s.nama)}</span>
            <span style="display:block;color:var(--cyan);font-size:.66rem;font-weight:400">Kelas ${esc(s.kelas)}</span>
          </button>`).join("")}
      </div>
      <button class="tombol tombol-kaca tombol-mini" style="width:100%;margin-top:14px" onclick="gerbangPortal()">← Kembali</button>`);
  } catch (e) { toast(esc(e.message), true); }
}

async function masukAnak(id) {
  try {
    await api("login_anak", { siswa_id: id });
    tutupModal();
    mulaiZona("anak");
  } catch (e) { toast(esc(e.message), true); }
}

// ---------- portal keluarga (Fase 4 — Roadmap #34) ----------
async function portalKeluarga() {
  try {
    const d = await api("daftar_siswa");
    bukaModal(`
      <h3>👨‍👩‍👧 Zona Keluarga — Pilih Ananda</h3>
      <p class="sub">Lalu masukkan kode keluarga dari sekolah untuk melihat kabar, rapor, dan berpesan dengan guru.</p>
      <div class="pilih-anak">
        ${d.siswa.map((s) => `
          <button onclick="formKodeKeluarga('${esc(s.id)}','${esc(s.emoji)}','${esc(s.nama)}')">
            <span class="emo">${esc(s.emoji)}</span>
            <span class="nm">${esc(s.nama)}</span>
            <span style="display:block;color:var(--cyan);font-size:.66rem;font-weight:400">Kelas ${esc(s.kelas)}</span>
          </button>`).join("")}
      </div>
      <button class="tombol tombol-kaca tombol-mini" style="width:100%;margin-top:14px" onclick="gerbangPortal()">← Kembali</button>`);
  } catch (e) { toast(esc(e.message), true); }
}

function formKodeKeluarga(id, emoji, nama) {
  bukaModal(`
    <h3>${emoji} Keluarga ${esc(nama)}</h3>
    <p class="sub">Ketik kode keluarga yang diberikan sekolah (6 karakter).</p>
    <form id="frmKeluarga" onsubmit="return masukKeluarga(event,'${esc(id)}')">
      <div class="kolom">
        <label>Kode keluarga</label>
        <input id="kodeKeluarga" maxlength="12" autocomplete="off" style="text-transform:uppercase;letter-spacing:.2em" required autofocus>
      </div>
      <button class="tombol tombol-utama" style="width:100%" type="submit">Masuk Zona Keluarga</button>
    </form>
    <p class="sub" style="margin-top:14px;margin-bottom:0;font-size:.74rem">
      Demo: Aisyah Putri — <b>MUNA26</b> · Maryam Azka — <b>AZKA63</b>
    </p>
    <button class="tombol tombol-kaca tombol-mini" style="width:100%;margin-top:12px" onclick="gerbangPortal()">← Kembali</button>`);
}

async function masukKeluarga(ev, id) {
  ev.preventDefault();
  try {
    await api("login_keluarga", { siswa_id: id, kode: $("#kodeKeluarga").value.trim() });
    tutupModal();
    mulaiZona("keluarga");
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

// ---------- PPDB Online publik (Fase 5 — Roadmap #41) ----------
function bukaFormPpdb() {
  const th = new Date().getFullYear();
  bukaModal(`
    <h3>📝 PPDB Online ${th}/${th + 1}</h3>
    <p class="sub">Gelombang 1 — kuota terbatas. Isi formulir ini, lalu simpan nomor
    pendaftaran Ananda untuk melacak statusnya tanpa perlu akun.</p>
    <form id="frmPpdb" onsubmit="return kirimPpdb(event)">
      <div class="kolom">
        <label>Nama lengkap anak *</label>
        <input id="ppdbNama" maxlength="100" required placeholder="cth: Faiz Abdurrahman" autofocus>
      </div>
      <div class="grid-2" style="gap:10px">
        <div class="kolom">
          <label>Jenis kelamin *</label>
          <select id="ppdbKelamin" required>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
          </select>
        </div>
        <div class="kolom">
          <label>Tanggal lahir *</label>
          <input id="ppdbLahir" type="date" required>
        </div>
      </div>
      <div class="kolom">
        <label>Kelompok yang dituju *</label>
        <select id="ppdbKelompok" required>
          <option value="A">Kelompok A — usia 4 tahun (Kelas Anggur)</option>
          <option value="B">Kelompok B — usia 5 tahun (Kelas Melon)</option>
        </select>
      </div>
      <div class="grid-2" style="gap:10px">
        <div class="kolom">
          <label>Nama wali *</label>
          <input id="ppdbWali" maxlength="100" required placeholder="cth: Bpk. Sofyan Abdurrahman">
        </div>
        <div class="kolom">
          <label>Hubungan *</label>
          <select id="ppdbHubungan">
            <option>Ayah</option><option>Ibu</option><option>Wali</option>
          </select>
        </div>
      </div>
      <div class="kolom">
        <label>No. telepon / WhatsApp *</label>
        <input id="ppdbTelepon" maxlength="20" required placeholder="08xxxxxxxxxx" inputmode="tel">
      </div>
      <div class="kolom">
        <label>Alamat lengkap *</label>
        <textarea id="ppdbAlamat" maxlength="400" required placeholder="Kampung, RT/RW, Desa, Kecamatan"></textarea>
      </div>
      <div class="kolom">
        <label>Catatan untuk sekolah (opsional)</label>
        <textarea id="ppdbCatatan" maxlength="500" style="min-height:60px" placeholder="cth: kakaknya alumni RA AL-MUNAWWAROH"></textarea>
      </div>
      <input id="ppdbSitus" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="kolom" style="background:rgba(7,89,79,.05);border:1px solid rgba(11,111,96,.25);border-radius:12px;padding:12px">
        <label style="display:flex;gap:10px;align-items:flex-start;cursor:pointer">
          <input id="ppdbSetuju" type="checkbox" required style="width:18px;height:18px;margin-top:2px">
          <span style="font-size:.8rem;line-height:1.6">Saya selaku wali <b>menyetujui Kebijakan Privasi &amp; Perlindungan
          Data Anak</b> RA AL-MUNAWWAROH — data Ananda disimpan terenkripsi, hanya untuk
          proses PPDB dan kepentingan pendidikan, dan tidak dibagikan ke pihak luar.</span>
        </label>
      </div>
      <button class="tombol tombol-utama" style="width:100%" type="submit">🚀 Kirim Pendaftaran</button>
    </form>
    <p class="sub" style="margin-top:12px;margin-bottom:0;font-size:.72rem">
      Baca ringkasannya di seksi <a href="#privasi" onclick="tutupModal()" style="color:var(--emerald)">Kebijakan Privasi</a> di halaman utama.</p>`);
}

async function kirimPpdb(ev) {
  ev.preventDefault();
  const btn = ev.target.querySelector('button[type="submit"]');
  if (btn) btn.disabled = true;
  try {
    const d = await api("daftar_ppdb", {
      nama_anak: $("#ppdbNama").value.trim(),
      jenis_kelamin: $("#ppdbKelamin").value,
      tanggal_lahir: $("#ppdbLahir").value,
      kelompok: $("#ppdbKelompok").value,
      nama_wali: $("#ppdbWali").value.trim(),
      hubungan: $("#ppdbHubungan").value,
      telepon: $("#ppdbTelepon").value.trim(),
      alamat: $("#ppdbAlamat").value.trim(),
      catatan: $("#ppdbCatatan").value.trim(),
      situs_web: $("#ppdbSitus").value,
      setuju_privasi: $("#ppdbSetuju").checked ? 1 : 0,
    });
    bukaModal(`
      <h3>✅ Pendaftaran Tercatat</h3>
      <p class="sub">Simpan nomor ini — satu-satunya kunci melacak status pendaftaran Ananda.</p>
      <div class="kaca" style="text-align:center;border-color:rgba(11,111,96,.5)">
        <p style="color:var(--redup);font-size:.78rem;margin-bottom:6px">NOMOR PENDAFTARAN</p>
        <b style="font-size:1.6rem;letter-spacing:.12em;color:var(--emerald)">${esc(d.no_daftar)}</b>
        <p style="color:var(--redup);font-size:.8rem;margin-top:10px">${esc(d.nama_anak)} · Kelompok ${esc(d.kelompok)}</p>
      </div>
      <p class="sub" style="font-size:.78rem">Sekolah menghubungi wali melalui nomor telepon
      yang dicantumkan dalam 2–3 hari kerja. Status juga dapat dilacak sendiri kapan saja.</p>
      <div class="grid-2" style="gap:10px">
        <button class="tombol tombol-utama" onclick="bukaLacakPpdb('${esc(d.no_daftar)}')">🔎 Lacak Status</button>
        <button class="tombol tombol-kaca" onclick="tutupModal()">Selesai</button>
      </div>`);
  } catch (e) {
    toast(esc(e.message), true);
    if (btn) btn.disabled = false;
  }
  return false;
}

function bukaLacakPpdb(isiAwal = "") {
  bukaModal(`
    <h3>🔎 Lacak Status PPDB</h3>
    <p class="sub">Masukkan nomor pendaftaran (contoh: PPDB-2026-001).</p>
    <form id="frmLacak" onsubmit="return lacakPpdb(event)">
      <div class="kolom">
        <label>Nomor pendaftaran</label>
        <input id="lacakNo" maxlength="20" required value="${esc(isiAwal)}" style="text-transform:uppercase;letter-spacing:.08em" autofocus>
      </div>
      <button class="tombol tombol-utama" style="width:100%" type="submit">Lacak Sekarang</button>
    </form>`);
  if (isiAwal) $("#lacakNo").focus();
}

const PIL_PPDB = {
  MENUNGGU: ["pil-kuning", "⏳"],
  PROSES: ["pil-biru", "🔍"],
  DITERIMA: ["pil-hijau", "🎉"],
  DITOLAK: ["pil-merah", "✉"],
};

async function lacakPpdb(ev) {
  ev.preventDefault();
  try {
    const d = await api("lacak_ppdb", { no_daftar: $("#lacakNo").value.trim() });
    const [pilCls, pilEmo] = PIL_PPDB[d.status] || ["pil-kuning", "⏳"];
    const langkah = ["MENUNGGU", "PROSES", "DITERIMA"];
    const posisi = langkah.indexOf(d.status);
    bukaModal(`
      <h3>Hasil Pelacakan</h3>
      <div class="kaca">
        <div class="baris-atas">
          <div>
            <b style="font-size:1.02rem">${esc(d.nama_anak)}</b>
            <p class="ket" style="color:var(--redup);font-size:.78rem;margin-top:2px">Kelompok ${esc(d.kelompok)} · wali ${esc(d.wali)}</p>
          </div>
          <span class="pil ${pilCls}">${pilEmo} ${esc(d.status_label)}</span>
        </div>
        ${d.status === "DITOLAK" ? "" : `
        <div style="display:flex;gap:6px;margin:14px 0 6px">
          ${langkah.map((l, i) => {
            const selesai = posisi >= i && d.status !== "DITOLAK";
            return `<span style="flex:1;text-align:center;font-size:.68rem;padding:7px 2px;border-radius:9px;
              ${selesai ? "background:rgba(11,111,96,.1);color:var(--emerald);border:1px solid rgba(11,111,96,.45)" : "color:var(--redup);border:1px dashed var(--garis)"}">${selesai ? "✔ " : ""}${["Tercatat", "Diproses", "Hasil"][i]}</span>`;
          }).join("")}
        </div>`}
        ${d.catatan ? `<p style="font-size:.82rem;color:var(--teks);margin-top:12px"><b>Catatan sekolah:</b><br>${esc(d.catatan)}</p>` : ""}
        ${d.sudah_murid ? `<p style="font-size:.8rem;color:var(--emerald);margin-top:12px">🎓 Ananda sudah terdaftar sebagai murid — kode keluarga dapat diambil di kantor sekolah.</p>` : ""}
      </div>
      <p class="sub" style="font-size:.72rem">Terdaftar: ${esc(String(d.didaftar || ""))}</p>
      <button class="tombol tombol-kaca" style="width:100%" onclick="tutupModal()">Tutup</button>`);
  } catch (e) {
    toast(esc(e.message), true);
  }
  return false;
}

// ---------- portal staf ----------
function portalStaf(peran) {
  const judul = peran === "kepala" ? "👑 Zona Kepala Sekolah" : "👩‍🏫 Zona Guru";
  bukaModal(`
    <h3>${judul}</h3>
    <p class="sub">Masuk dengan nama pengguna dan sandi sekolah.</p>
    <form id="frmStaf" onsubmit="return masukStaf(event,'${peran}')">
      <div class="kolom">
        <label>Nama pengguna</label>
        <input id="stafUser" autocomplete="username" required autofocus>
      </div>
      <div class="kolom">
        <label>Sandi</label>
        <input id="stafPass" type="password" autocomplete="current-password" required>
      </div>
      <button class="tombol tombol-utama" style="width:100%" type="submit">Masuk</button>
    </form>
    <p class="sub" style="margin-top:14px;margin-bottom:0;font-size:.74rem">
      Demo: kepala / munawwaroh26 · rina / rina2026 · fitri / fitri2026
    </p>
    <button class="tombol tombol-kaca tombol-mini" style="width:100%;margin-top:12px" onclick="gerbangPortal()">← Kembali</button>`);
}

async function masukStaf(ev, peran) {
  ev.preventDefault();
  try {
    const d = await api("login_staf", {
      username: $("#stafUser").value.trim(),
      password: $("#stafPass").value,
    });
    tutupModal();
    // Fase 8 — langkah kedua bila akun memakai login berlapis (2FA)
    if (d.butuh_kode) {
      tampilKode2fa(d, peran);
      return false;
    }
    arahkanZona(d, peran);
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

/** Fase 8 — arahkan staf ke zona yang sesuai setelah login sukses. */
function arahkanZona(d, peran) {
  if (peran === "kepala" && d.peran !== "kepala") {
    toast("Akun ini bukan kepala sekolah — mengalihkan ke Zona Guru 👩‍🏫");
    mulaiZona("guru");
  } else if (peran === "guru" && d.peran === "kepala") {
    toast("Selamat datang Kepala Sekolah — membuka Zona Kepala 👑");
    mulaiZona("kepala");
  } else {
    mulaiZona(d.peran === "kepala" ? "kepala" : "guru");
  }
}

/** Fase 8 — layar kode verifikasi kedua (6 digit authenticator / kode cadangan). */
function tampilKode2fa(d, peran) {
  bukaModal(`
    <h3>🔐 Verifikasi Dua Langkah</h3>
    <p class="sub">Halo ${esc(d.nama || "")} — sandi benar. Sekarang masukkan kode 6 digit
    dari aplikasi authenticator di ponsel Anda. Kode berganti tiap 30 detik.<br>
    <span style="font-size:.72rem">Ponsel tertinggal? Pakai salah satu <b>kode cadangan</b>
    8 karakter (huruf besar) sebagai pengganti.</span></p>
    <form id="frm2faKode" onsubmit="return masukStafKode(event,'${peran}')">
      <div class="kolom">
        <label>Kode verifikasi</label>
        <input id="kode2fa" inputmode="numeric" maxlength="8" required autofocus
          placeholder="000000" style="text-align:center;font-size:1.5rem;letter-spacing:.35em">
      </div>
      <button class="tombol tombol-utama" style="width:100%" type="submit">Masuk</button>
    </form>
    <button class="tombol tombol-kaca tombol-mini" style="width:100%;margin-top:12px" onclick="portalStaf('${peran}')">← Ganti akun</button>`);
}

async function masukStafKode(ev, peran) {
  ev.preventDefault();
  try {
    const d = await api("login_staf_kode", { kode: $("#kode2fa").value.trim() });
    tutupModal();
    arahkanZona(d, peran);
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

async function keluar() {
  try { await api("logout"); } catch {}
  mode = "publik";
  document.body.classList.remove("mode-zona");
  anakData = guruData = kepalaData = keluargaData = null;
  benangAktif = null;
  if (timerLayar) { clearTimeout(timerLayar); timerLayar = null; }
  tampilkanPublik();
}

// ============================================================
//                      PENGGANTI TAMPILAN
// ============================================================
function tampilkanPublik() {
  const t = $("#tampilan");
  t.className = "tampilan-publik";
  t.innerHTML = LANDING_HTML;
  renderLanding();
  renderDunia();
  pasangPendengarPublik();
  window.scrollTo(0, 0);
}

function pasangPendengarPublik() {
  $("#btnPortal").onclick = gerbangPortal;
  const heroBtn = $("#btnPortalHero");
  if (heroBtn) heroBtn.onclick = gerbangPortal;
  const rBtn = $("#btnRoadmapLengkap");
  if (rBtn) rBtn.onclick = bukaRoadmapModal;
  // Fase 5 — pintu PPDB Online dari seksi Pendaftaran
  const pDaftar = $("#btnPpdbDaftar");
  if (pDaftar) pDaftar.onclick = bukaFormPpdb;
  const pLacak = $("#btnPpdbLacak");
  if (pLacak) pLacak.onclick = () => bukaLacakPpdb("");
  // Fase 9 — pintu Jejaring Alumni dari seksi Warisan
  const btnAlumni = $("#btnAlumniDaftar");
  if (btnAlumni) btnAlumni.onclick = bukaAlumni;
}

async function mulaiZona(peran) {
  mode = peran;
  document.body.classList.add("mode-zona");
  window.scrollTo(0, 0);
  if (peran === "anak") {
    anakData = await api("data_anak");
    renderAnak();
    mulaiTimerLayar();
  } else if (peran === "guru") {
    guruData = await api("data_guru");
    renderGuru();
  } else if (peran === "kepala") {
    kepalaData = await api("data_kepala");
    renderKepala();
  } else if (peran === "keluarga") {
    keluargaData = await api("data_keluarga");
    renderKeluarga();
  }
}

// ============================================================
//                      ZONA ANAK
// ============================================================
let anakTab = "beranda";

function renderAnak() {
  const a = anakData;
  $("#tampilan").className = "zona-anak";
  $("#tampilan").innerHTML = `
    <div class="zona-top">
      <div class="konten zona-dalam">
        <a class="merek" onclick="keluar()" style="cursor:pointer">
          <img class="logo" src="assets/img/logo-mark-transparan.png" alt="Logo resmi RA Al-Munawwaroh">
          <span><b>RA AL-MUNAWWAROH</b><small>Zona Anak</small></span>
        </a>
        <div class="zona-tab">
          <button data-t="beranda" class="${anakTab === "beranda" ? "aktif" : ""}" onclick="anakPindah('beranda')">${tAnak("tab_beranda")}</button>
          <button data-t="main" class="${anakTab === "main" ? "aktif" : ""}" onclick="anakPindah('main')">${tAnak("tab_main")}</button>
          <button data-t="doa" class="${anakTab === "doa" ? "aktif" : ""}" onclick="anakPindah('doa')">${tAnak("tab_doa")}</button>
          <button data-t="baca" class="${anakTab === "baca" ? "aktif" : ""}" onclick="anakPindah('baca')">${tAnak("tab_baca")}</button>
          <button data-t="iman" class="${anakTab === "iman" ? "aktif" : ""}" onclick="anakPindah('iman')">${tAnak("tab_iman")}</button>
          <button data-t="sains" class="${anakTab === "sains" ? "aktif" : ""}" onclick="anakPindah('sains')">${tAnak("tab_sains")}</button>
          <button data-t="lagu" class="${anakTab === "lagu" ? "aktif" : ""}" onclick="anakPindah('lagu')">${tAnak("tab_lagu")}</button>
          <button data-t="kebun" class="${anakTab === "kebun" ? "aktif" : ""}" onclick="anakPindah('kebun')">${tAnak("tab_kebun")}</button>
          <button data-t="karya" class="${anakTab === "karya" ? "aktif" : ""}" onclick="anakPindah('karya')">${tAnak("tab_karya")}</button>
        </div>
        <div class="bahasa-pick" role="group" aria-label="Pilih bahasa">
          ${BAHASA_LIST.map((b) => `<button class="bahasa-chip ${bahasaAnak === b[0] ? "aktif" : ""}" onclick="gantiBahasaAnak('${b[0]}')" title="${b[1]}">${b[2]}</button>`).join("")}
        </div>
        <button class="tombol tombol-kaca tombol-mini" onclick="keluar()">${tAnak("keluar")}</button>
      </div>
    </div>
    <div class="konten" id="anakKonten" ${bahasaAnak === "ar" ? 'dir="rtl"' : ""}></div>`;
  renderAnakTab();
}

function anakPindah(tab) {
  anakTab = tab;
  $$(".zona-tab button").forEach((b) => b.classList.toggle("aktif", b.dataset.t === tab));
  renderAnakTab();
}

function htmlLevelAnak() {
  const a = anakData;
  const lv = a.level || { gelar: "Sahabat Baru", emoji: "🌱", no: 1, progres: 0, sisa_bintang: 25, berikutnya: { gelar: "Penjelajah Cilik", emoji: "🐣" } };
  const sertifikatAda = (a.prestasi || []).some((p) => p.emoji === "🎓");
  return `
    <div class="kaca level-panel spektrum">
      <div class="level-atas">
        <span class="level-emo">${esc(lv.emoji)}</span>
        <div class="level-info">
          <b>Level ${lv.no} · ${esc(lv.gelar)}</b>
          <span>⭐ ${a.bintang} bintang terkumpul</span>
        </div>
        ${sertifikatAda ? `<button class="tombol tombol-kaca tombol-mini" onclick="bukaSertifikatTerakhir()">🎓 Sertifikat</button>` : ""}
      </div>
      <div class="relay"><i style="width:${lv.progres}%"></i></div>
      ${lv.berikutnya
        ? `<p class="level-ket">${lv.sisa_bintang} bintang lagi menuju <b>${esc(lv.berikutnya.emoji)} ${esc(lv.berikutnya.gelar)}</b> — sertifikat menanti Ananda!</p>`
        : `<p class="level-ket">Masya Allah! Ananda telah mencapai gelar tertinggi <b>Legenda Munawwaroh 👑</b>.</p>`}
    </div>`;
}

function renderAnakTab() {
  const a = anakData;
  const w = $("#anakKonten");
  if (anakTab === "beranda") {
    w.innerHTML = `
      <div class="anak-salam">
        <div class="anak-emoji">${esc(a.profil.emoji)}</div>
        <h2>Assalamu'alaikum, ${esc(a.profil.nama)}! 👋</h2>
        <p>Kelas ${esc(a.profil.kelas)} · Mari bermain dan belajar hari ini!</p>
        <div class="bintang-panel" id="panelBintang">⭐ <b>${a.bintang}</b> Bintang Ananda</div>
      </div>
      ${htmlLevelAnak()}
      <div class="grid-3">
        <div class="kaca kartu-permainan spektrum" onclick="anakPindah('main')">
          <span class="ikon">🎮</span><h3>Ayo Bermain!</h3>
          <p>Berhitung, hijaiyah, memori, kuis</p>
        </div>
        <div class="kaca kartu-permainan spektrum" onclick="anakPindah('doa')">
          <span class="ikon">🤲</span><h3>Doa Harian</h3>
          <p>Centang doa hari ini +1 bintang</p>
        </div>
        <div class="kaca kartu-permainan spektrum" onclick="anakPindah('baca')">
          <span class="ikon">📖</span><h3>Baca E-book</h3>
          <p>Cerita bersuara + kisah nabi</p>
        </div>
        <div class="kaca kartu-permainan spektrum" onclick="anakPindah('kebun')">
          <span class="ikon">🌱</span><h3>Kebun Ceria</h3>
          <p>Tanam, siram, panen, bersyukur</p>
        </div>
        <div class="kaca kartu-permainan spektrum" onclick="anakPindah('karya')">
          <span class="ikon">🎨</span><h3>Karya Saya</h3>
          <p>Kirim karya, bisa dapat lencana</p>
        </div>
      </div>
      <div class="grid-2" style="margin-top:22px">
        <div class="kaca">
          <h3 style="margin-bottom:12px">🏅 Lencana Ananda</h3>
          ${a.prestasi.length ? a.prestasi.map((p) => `
            <div class="doa-baris ${p.emoji === "🎓" ? "bisa-klik" : ""}" ${p.emoji === "🎓" ? `onclick="bukaSertifikatTerakhir()" style="cursor:pointer"` : ""}>
              <span style="font-size:1.6rem">${esc(p.emoji)}</span>
              <div class="info"><b>${esc(p.judul)}</b><span>${tanggal(p.tanggal, false)}</span></div>
            </div>`).join("") : `<p style="color:var(--redup);font-size:.9rem">Mainkan permainan dan centang doa untuk mengumpulkan lencana pertamamu! ✨</p>`}
        </div>
        <div class="kaca">
          <h3 style="margin-bottom:12px">💡 Saran Sehat</h3>
          <p style="color:var(--redup);font-size:.9rem;line-height:1.8">
            Bermain 20 menit, lalu istirahatkan mata dengan melihat jauh 👀<br>
            Minum air putih 💧 · Gerak dan menyanyi 🎵 · Bercerita dengan keluarga 🤍
          </p>
        </div>
      </div>`;
  } else if (anakTab === "main") {
    if (!sesiBermain.game) {
      w.innerHTML = `
        <div class="kop-judul" style="margin-top:10px">
          <span class="senar">Pilih Permainan</span>
          <h2>🎮 Ayo Bermain!</h2>
        </div>
        <div class="grid-3">
          <div class="kaca kartu-permainan spektrum" onclick="mulaiGame('hitung')">
            <span class="ikon">🍎</span><h3>Berhitung Ceria</h3><p>Hitung benda bersama</p>
          </div>
          <div class="kaca kartu-permainan spektrum" onclick="mulaiGame('hijaiyah')">
            <span class="ikon">🕌</span><h3>Hijaiyah Match</h3><p>Temukan hurufnya</p>
          </div>
          <div class="kaca kartu-permainan spektrum" onclick="mulaiGame('memo')">
            <span class="ikon">🧠</span><h3>Memori Cerdas</h3><p>Padankan kartu kembar</p>
          </div>
          <div class="kaca kartu-permainan spektrum" onclick="mulaiGame('kuis')">
            <span class="ikon">💡</span><h3>Kuis Cerdas</h3><p>Warna, bentuk, adab & hitung</p>
          </div>
        </div>`;
    } else {
      renderGameArea();
    }
  } else if (anakTab === "doa") {
    const selesaiHariIni = a.doa.filter((d) => d.sudah == 1).length;
    w.innerHTML = `
      <div class="kop-judul" style="margin-top:10px">
        <span class="senar">Misi Hari Ini</span>
        <h2>🤲 Doa Harian</h2>
        <p>Centang doa yang sudah Ananda ucapkan — setiap doa bernilai ⭐ 1 bintang!</p>
        <p style="margin-top:10px"><span class="pil pil-hijau">${selesaiHariIni}/${a.doa.length} selesai hari ini</span></p>
      </div>
      ${a.doa.map((d) => `
        <div class="kaca" style="margin-bottom:12px">
          <div class="doa-baris" style="border:0;background:transparent;padding:0;margin-bottom:12px">
            <div class="info"><b>${esc(d.judul)}</b></div>
            <button class="centang ${d.sudah == 1 ? "on" : ""}" ${d.sudah == 1 ? "disabled" : ""}
              onclick="centangDoa('${esc(d.id)}')" title="Centang">✓</button>
          </div>
          <p class="arab" style="font-size:1.3rem;text-align:right;line-height:2.1;margin-bottom:8px">${esc(d.teks_arab)}</p>
          <p style="color:var(--cyan);font-size:.8rem;margin-bottom:4px">${esc(d.teks_latin)}</p>
          <p style="color:var(--redup);font-size:.85rem">"${esc(d.arti)}"</p>
        </div>`).join("")}`;
  } else if (anakTab === "karya") {
    renderKaryaAnak();
  } else if (anakTab === "baca" || anakTab === "iman" || anakTab === "sains" || anakTab === "lagu" || anakTab === "kebun") {
    // Fase 6 — konten kurikulum dimuat sekali lalu dipakai bersama.
    w.innerHTML = `<div class="kop-judul" style="margin-top:10px"><span class="senar">Memuat</span><h2>🌱 Menyiapkan konten…</h2></div>`;
    ensureKontenAnak()
      .then(() => {
        if (anakTab === "baca") renderBacaAnak();
        else if (anakTab === "iman") renderImanAnak();
        else if (anakTab === "sains") renderSainsAnak();
        else if (anakTab === "lagu") renderLaguAnak();
        else if (anakTab === "kebun") renderKebunAnak();
      })
      .catch((e) => { toast(esc(e.message), true); });
  }
}

// ============================================================
//   KURIKULUM & KONTEN ZONA ANAK (Fase 6 — Roadmap #56–#66)
// ============================================================
let kontenAnak = null;                       // cache data_konten_anak
let ebookSesi = { buku: null, halaman: 0 };  // pembaca e-book
let pilihTanaman = "Bayam";                  // pemilih bibit kebun

/** Muat konten Fase 6 (sekali, kecuali dipaksa segarkan). */
async function ensureKontenAnak(paksa = false) {
  if (!kontenAnak || paksa) kontenAnak = await api("data_konten_anak");
  return kontenAnak;
}

/** Pemilih tingkat diferensiasi (#66) sebagai pil warna. */
function pilTingkatAnak(t) {
  const ting = Number(t) || 1;
  const map = { 1: ["pil-hijau", "🌱 Pemula"], 2: ["pil-ungu", "⭐ Sesuai Usia"], 3: ["pil-kuning", "🚀 Menantang"] };
  const p = map[ting] || map[2];
  return `<span class="pil ${p[0]}">${p[1]}</span>`;
}

function pilKurasiLabel() {
  return `<span class="pil pil-hijau">✅ Terkurasi pakar</span>`;
}

/** Capaian otomatis (Roadmap #65) — kirim penyelesaian konten. */
async function selesaiKonten(jenis, ref, judul, dimensi = "") {
  try {
    const r = await api("selesai_konten", { jenis, ref, judul, dimensi });
    if (r.baru) {
      anakData.bintang = r.bintang;
      anakData.level = r.level;
      const panel = $("#panelBintang");
      if (panel) panel.innerHTML = `⭐ <b>${r.bintang}</b> Bintang Ananda`;
      toast(`⭐ +1 bintang untuk "${judul}". Masya Allah!`);
      if (r.level_naik && r.sertifikat) bukaSertifikat(r.sertifikat, true);
    } else {
      toast("Konten ini sudah dicatat hari ini. Kembali lagi besok ya! 💛");
    }
  } catch (e) { toast(esc(e.message), true); }
}

// ---------- tab BACA: e-book cerita interaktif (#60) ----------
function renderBacaAnak() {
  const w = $("#anakKonten");
  const k = kontenAnak;
  const materiSisa = (anakData.materi || []);
  w.innerHTML = `
    <div class="kop-judul" style="margin-top:10px">
      <span class="senar">Pojok Baca</span>
      <h2>📖 E-book Cerita Interaktif</h2>
      <p>Buka bukunya, sentuh halaman, dan minta Ananda mendengarkan suara cerita!</p>
    </div>
    <div class="grid-3">
      ${(k.ebook || []).map((b) => `
        <div class="kaca kartu-permainan spektrum" onclick="bukaEbook('${esc(b.id)}')">
          <span class="ikon">${esc(b.emoji)}</span><h3>${esc(b.judul)}</h3>
          <p>${esc(b.tema)} · ${(b.halaman || []).length} halaman</p>
          ${pilTingkatAnak(b.tingkat)}
        </div>`).join("")}
    </div>
    ${materiSisa.length ? `
    <div class="kop-judul" style="margin-top:26px">
      <span class="senar">Koleksi Sekolah</span>
      <h2>🧺 Cerita &amp; Lagu dari Ibu Guru</h2>
    </div>
    <div class="grid-3">
      ${materiSisa.map((m, i) => `
        <div class="kaca materi-kartu" onclick="bacaMateri(${i})" style="cursor:pointer">
          <span class="em">${esc(m.emoji)}</span>
          <b>${esc(m.judul)}</b>
          <span class="jn">${m.jenis === "lagu" ? "Lagu" : "Cerita"} · ${esc(m.mapel)}</span>
        </div>`).join("")}
    </div>` : ""}`;
}

function bukaEbook(id) {
  const b = (kontenAnak.ebook || []).find((x) => x.id === id);
  if (!b) return;
  ebookSesi = { buku: b, halaman: 0 };
  tampilkanHalamanEbook();
}

function tampilkanHalamanEbook() {
  const b = ebookSesi.buku;
  const hal = (b.halaman || []);
  const i = ebookSesi.halaman;
  const terakhir = i >= hal.length - 1;
  bukaModal(`
    <h3>${esc(b.emoji)} ${esc(b.judul)}</h3>
    <p class="sub">Halaman ${i + 1} dari ${hal.length} · ${esc(b.tema)}</p>
    <div class="ebook-halaman">
      <span class="ebook-emoji">${esc(hal[i] ? hal[i][0] : "📖")}</span>
      <p class="ebook-teks">${esc(hal[i] ? hal[i][1] : "")}</p>
    </div>
    <div class="ebook-nav">
      <button class="tombol tombol-kaca tombol-mini" ${i === 0 ? "disabled" : ""} onclick="pindahHalamanEbook(-1)">← Sebelumnya</button>
      <button class="tombol tombol-kaca tombol-mini" onclick="bicaraHalamanEbook()">🔊 Bacakan</button>
      <button class="tombol tombol-kaca tombol-mini" ${terakhir ? "disabled" : ""} onclick="pindahHalamanEbook(1)">Berikutnya →</button>
    </div>
    ${terakhir ? `
      <p class="makna-ebook">💛 ${esc(b.makna || "")}</p>
      <button class="tombol tombol-utama" style="width:100%" onclick="tutupModal(); selesaiKonten('EBOOK','${esc(b.id)}','${esc(b.judul).replace(/'/g, "")}')">Selesai Membaca! 👏</button>`
      : `<button class="tombol tombol-utama" style="width:100%;opacity:.55" disabled>Baca sampai halaman terakhir untuk bintang ⭐</button>`}`);
}

function pindahHalamanEbook(arah) {
  const b = ebookSesi.buku;
  const jumlah = (b.halaman || []).length;
  ebookSesi.halaman = Math.max(0, Math.min(jumlah - 1, ebookSesi.halaman + arah));
  berhentiBicara();
  tampilkanHalamanEbook();
}

function bicaraHalamanEbook() {
  const b = ebookSesi.buku;
  const hal = (b.halaman || [])[ebookSesi.halaman];
  if (!hal || !window.speechSynthesis) { toast("Fitur suara tidak tersedia di perangkat ini."); return; }
  berhentiBicara();
  const ucapan = new SpeechSynthesisUtterance(hal[1]);
  ucapan.lang = "id-ID";
  ucapan.rate = 0.92;
  window.speechSynthesis.speak(ucapan);
}

function berhentiBicara() {
  if (window.speechSynthesis) window.speechSynthesis.cancel();
}

// ---------- tab IMAN: kisah nabi & adab harian (#58) ----------
function renderImanAnak() {
  const w = $("#anakKonten");
  const k = kontenAnak;
  w.innerHTML = `
    <div class="kop-judul" style="margin-top:10px">
      <span class="senar">Konten Iman &amp; Adab</span>
      <h2>🕌 Kisah Nabi &amp; Adab Harian</h2>
      <p>Cerita para nabi dan adab setiap hari — dengarkan, lihat, dan praktikkan!</p>
    </div>
    <h3 style="margin:18px 0 12px">🕋 Kisah Para Nabi</h3>
    <div class="grid-3">
      ${(k.kisah || []).map((s) => `
        <div class="kaca kartu-permainan spektrum" onclick="bukaKisah('${esc(s.id)}')">
          <span class="ikon">${esc(s.emoji)}</span><h3>${esc(s.judul)}</h3>
          <p>Hikmah di dalamnya</p>
          ${pilTingkatAnak(s.tingkat)}
        </div>`).join("")}
    </div>
    <h3 style="margin:26px 0 12px">🤲 Adab Harian</h3>
    <div class="grid-3">
      ${(k.adab || []).map((s) => `
        <div class="kaca kartu-permainan spektrum" onclick="bukaAdab('${esc(s.id)}')">
          <span class="ikon">${esc(s.emoji)}</span><h3>${esc(s.judul)}</h3>
          <p>Adab Ananda setiap hari</p>
          ${pilTingkatAnak(s.tingkat)}
        </div>`).join("")}
    </div>`;
}

function bukaKisah(id) {
  const s = (kontenAnak.kisah || []).find((x) => x.id === id);
  if (!s) return;
  bukaModal(`
    <h3>${esc(s.emoji)} ${esc(s.judul)}</h3>
    <p class="sub">Kisah para nabi — ditulis lembut untuk Ananda</p>
    <div class="kaca" style="font-size:.95rem;line-height:1.9">${esc(s.isi)}</div>
    <p class="makna-ebook">💛 ${esc(s.hikmah || "")}</p>
    <button class="tombol tombol-utama" style="width:100%;margin-top:16px" onclick="tutupModal(); selesaiKonten('KISAH','${esc(s.id)}','${esc(s.judul).replace(/'/g, "")}','Nilai Agama &amp; Moral')">Sudah Dibaca! ⭐</button>`);
}

function bukaAdab(id) {
  const s = (kontenAnak.adab || []).find((x) => x.id === id);
  if (!s) return;
  bukaModal(`
    <h3>${esc(s.emoji)} ${esc(s.judul)}</h3>
    <p class="sub">Adab harian Ananda</p>
    <div class="kaca" style="font-size:.95rem;line-height:1.9">${esc(s.isi)}</div>
    <p class="makna-ebook">💛 ${esc(s.hikmah || "")}</p>
    <button class="tombol tombol-utama" style="width:100%;margin-top:16px" onclick="tutupModal(); selesaiKonten('ADAB','${esc(s.id)}','${esc(s.judul).replace(/'/g, "")}','Nilai Agama &amp; Moral')">Aku Praktikkan! ⭐</button>`);
}

// ---------- tab SAINS: eksperimen mini aman (#59) ----------
function renderSainsAnak() {
  const w = $("#anakKonten");
  const k = kontenAnak;
  w.innerHTML = `
    <div class="kop-judul" style="margin-top:10px">
      <span class="senar">Sains Mini Aman</span>
      <h2>🔬 Eksperimen Menakjubkan</h2>
      <p>Selalu bersama Bapak/Ibu atau Ibu Guru, ya. Ayo berketaksjuban dengan ciptaan Allah!</p>
    </div>
    <div class="grid-3">
      ${(k.sains || []).map((s) => `
        <div class="kaca kartu-permainan spektrum" onclick="bukaSains('${esc(s.id)}')">
          <span class="ikon">${esc(s.emoji)}</span><h3>${esc(s.judul)}</h3>
          <p>${esc(s.dimensi)}</p>
          ${pilTingkatAnak(s.tingkat)}
        </div>`).join("")}
    </div>`;
}

function bukaSains(id) {
  const s = (kontenAnak.sains || []).find((x) => x.id === id);
  if (!s) return;
  bukaModal(`
    <h3>${esc(s.emoji)} ${esc(s.judul)}</h3>
    <p class="sub">Eksperimen mini — ${esc(s.dimensi)}</p>
    <div class="kaca" style="margin-bottom:10px">
      <b style="color:var(--cyan)">🧰 Alat:</b>
      <p style="font-size:.9rem;line-height:1.8">${esc(s.alat)}</p>
      <b style="color:var(--cyan)">🧪 Langkah:</b>
      <p style="font-size:.9rem;line-height:1.8">${esc(s.langkah)}</p>
      <b style="color:var(--emerald)">✨ Keajaiban:</b>
      <p style="font-size:.9rem;line-height:1.8">${esc(s.keajaiban)}</p>
    </div>
    <p style="font-size:.8rem;color:var(--amber);margin-bottom:12px">⚠ ${esc(s.aman || "Bersama pendamping dewasa.")}</p>
    <button class="tombol tombol-utama" style="width:100%" onclick="tutupModal(); selesaiKonten('SAINS','${esc(s.id)}','${esc(s.judul).replace(/'/g, "")}','${esc(s.dimensi)}')">Eksperimen Selesai! ⭐</button>`);
}

// ---------- tab LAGU: bank lagu & gerak (#63) ----------
function renderLaguAnak() {
  const w = $("#anakKonten");
  const k = kontenAnak;
  w.innerHTML = `
    <div class="kop-judul" style="margin-top:10px">
      <span class="senar">Musik &amp; Seni</span>
      <h2>🎵 Lagu &amp; Gerak Ceria</h2>
      <p>Nyanyikan sambil bergerak — minta teman atau keluarga ikut menyanyi!</p>
    </div>
    <div class="grid-3">
      ${(k.lagu || []).map((l) => `
        <div class="kaca kartu-permainan spektrum" onclick="bukaLagu('${esc(l.id)}')">
          <span class="ikon">${esc(l.emoji)}</span><h3>${esc(l.judul)}</h3>
          <p>${esc(l.tema)}</p>
        </div>`).join("")}
    </div>`;
}

function bukaLagu(id) {
  const l = (kontenAnak.lagu || []).find((x) => x.id === id);
  if (!l) return;
  const bait = String(l.bait || "").split("\n").map((s) => `<p style="margin-bottom:6px">${esc(s)}</p>`).join("");
  const gerak = String(l.gerakan || "").split("\n").map((s) => `<p style="margin-bottom:4px">${esc(s)}</p>`).join("");
  bukaModal(`
    <h3>${esc(l.emoji)} ${esc(l.judul)}</h3>
    <p class="sub">Lagu &amp; gerak — ${esc(l.tema)}</p>
    <div class="kaca" style="margin-bottom:10px">
      <b style="color:var(--cyan)">🎶 Lirik:</b>
      <div style="margin-top:6px">${bait}</div>
      <b style="color:var(--emerald)">💃 Gerakan:</b>
      <div style="margin-top:6px">${gerak}</div>
    </div>
    <button class="tombol tombol-utama" style="width:100%" onclick="tutupModal(); selesaiKonten('LAGU','${esc(l.id)}','${esc(l.judul).replace(/'/g, "")}','Seni')">Sudah Dinyanyikan! ⭐</button>`);
}

// ---------- tab KEBUN: proyek alam per anak (#62) ----------
function renderKebunAnak() {
  const w = $("#anakKonten");
  const k = kontenAnak;
  const kb = k.kebun;
  const tahapInfo = k.tahap_kebun || {};
  // Kebun belum ada, atau siklus sudah selesai (dipanen + bersyukur) →
  // tampilkan kartu menanam bibit baru.
  const siapTanam = !kb || ((Number(kb.tahap) || 0) >= 4 && kb.syukur === 1);

  let isi = "";
  if (siapTanam) {
    isi = `
      <div class="kaca spektrum" style="max-width:560px;margin:0 auto">
        <h3 style="margin-bottom:8px">🌰 Tanam Bibit Pertamamu!</h3>
        <p style="color:var(--redup);font-size:.9rem;margin-bottom:14px">
          Pilih satu tanaman, tanam di Kebun Ceria, siram setiap hari, dan panen hasilnya sambil berdoa syukur.
        </p>
        <div class="emoji-pilih" style="margin-bottom:14px">
          ${(k.tanaman || []).map((t) => `
            <button type="button" class="${pilihTanaman === t ? "aktif" : ""}" onclick="pilihTanamanAnak('${esc(t)}')">${emojiTanamanAnak(t)} ${esc(t)}</button>`).join("")}
        </div>
        <button class="tombol tombol-utama" style="width:100%" onclick="kebunAksi('tanam')">🌱 Tanam Sekarang</button>
      </div>`;
  } else {
    const tahap = Number(kb.tahap) || 0;
    const info = tahapInfo[tahap] || { label: "?", emoji: "🌱", pesan: "" };
    const selesai = tahap >= 4;
    const siramBesok = kb.siram_hariini === anakData.hari_ini;
    const berikutSiram = Math.max(0, (tahap + 1) * 2 - (Number(kb.siram) || 0));
    isi = `
      <div class="kaca spektrum" style="max-width:560px;margin:0 auto;text-align:center">
        <div style="font-size:4.4rem;line-height:1.2;margin-bottom:6px">${esc(info.emoji)}</div>
        <h3>${esc(emojiTanamanAnak(kb.tanaman))} ${esc(kb.tanaman)} — ${esc(info.label)}</h3>
        <p style="color:var(--redup);font-size:.9rem;margin-bottom:6px">${esc(info.pesan)}</p>
        ${selesai ? `<p class="pil pil-hijau">🧺 Dipanen ${kb.panen ? "✓" : ""} · Doa syukur ${kb.syukur ? "✓" : "menunggu"}</p>`
          : `<p class="ket" style="margin-bottom:10px">Menyiram ${kb.siram}× · ${berikutSiram} siraman lagi menuju tahap berikutnya</p>`}
        <div class="relay" style="margin:12px 0"><i style="width:${Math.min(100, (tahap + (selesai ? 1 : 0)) * 20)}%"></i></div>
        <div style="display:grid;gap:10px;margin-top:12px">
          ${!selesai ? `<button class="tombol tombol-utama" ${siramBesok ? "disabled style=\"opacity:.55\"" : ""} onclick="kebunAksi('siram')">💧 Siram Hari Ini ${siramBesok ? "(sudah)" : ""}</button>` : ""}
          ${tahap === 3 ? `<button class="tombol tombol-utama" onclick="kebunAksi('panen')">🧺 Panen Hasil! (+3⭐)</button>` : ""}
          ${selesai && !kb.syukur ? `<button class="tombol tombol-utama" onclick="kebunAksi('syukur')">🤲 Doa Syukur (+2⭐)</button>` : ""}
        </div>
        <p style="font-size:.78rem;color:var(--redup);margin-top:12px">Setiap tahap tumbuh dicatat sebagai capaian bermain Ananda 📔</p>
      </div>
      <div class="kaca" style="max-width:560px;margin:16px auto 0">
        <h3 style="margin-bottom:10px">🌳 Tahapan Tumbuh</h3>
        ${[0, 1, 2, 3, 4].map((n) => {
          const t = tahapInfo[n] || {};
          return `<div class="doa-baris" style="${n === tahap ? "background:rgba(11,111,96,.08);border-radius:10px" : ""}">
            <span style="font-size:1.5rem">${esc(t.emoji || "🌱")}</span>
            <div class="info"><b>${esc(t.label || "")}</b><span>${esc(t.pesan || "")}</span></div>
            ${n <= tahap ? '<span class="pil pil-hijau">✓</span>' : ""}
          </div>`;
        }).join("")}
      </div>`;
  }

  w.innerHTML = `
    <div class="kop-judul" style="margin-top:10px">
      <span class="senar">Proyek Alam &amp; Kebun</span>
      <h2>🌱 Kebun Ceria Ananda</h2>
      <p>Tanam, rawat, panen, dan bersyukur — belajar sabar dari tanaman ciptaan Allah.</p>
    </div>
    ${isi}`;
}

function emojiTanamanAnak(nama) {
  const map = { "Bayam": "🌿", "Kangkung": "🍃", "Timun": "🥒", "Tomat Ceri": "🍅", "Cabai Kecil": "🌶️", "Bunga Matahari": "🌻" };
  return map[nama] || "🌱";
}

function pilihTanamanAnak(nama) {
  pilihTanaman = nama;
  $$(".emoji-pilih button").forEach((b) => b.classList.toggle("aktif", b.textContent.includes(nama)));
}

async function kebunAksi(aksi) {
  try {
    const r = await api("aksi_kebun", { aksi, tanaman: pilihTanaman });
    toast(esc(r.pesan || "Berhasil!"));
    anakData = await api("data_anak");
    await ensureKontenAnak(true);
    if (r.level_naik && r.sertifikat) bukaSertifikat(r.sertifikat, true);
    renderAnakTab();
  } catch (e) { toast(esc(e.message), true); }
}

function bacaMateri(i) {
  const m = anakData.materi[i];
  if (!m) return;
  bukaModal(`
    <h3>${esc(m.emoji)} ${esc(m.judul)}</h3>
    <p class="sub">${m.jenis === "lagu" ? "Lagu" : "Cerita"} untuk Ananda</p>
    <div class="kaca" style="font-size:.95rem;line-height:1.9">${esc(m.isi)}</div>
    <button class="tombol tombol-utama" style="width:100%;margin-top:16px" onclick="tutupModal()">Selesai! 👏</button>`);
}

// ============================================================
//                      KARYA ANAK (Fase 2)
// ============================================================
let karyaEmojiPilih = "🎨";

function renderKaryaAnak() {
  const a = anakData;
  const w = $("#anakKonten");
  const menunggu = (a.karya || []).filter((k) => k.status === "MENUNGGU").length;
  w.innerHTML = `
    <div class="kop-judul" style="margin-top:10px">
      <span class="senar">Portofolio Ananda</span>
      <h2>🎨 Karya Saya</h2>
      <p>Kirim karyamu — Ibu Guru akan meninjaunya. Karya yang diterbitkan mendapat 🎨 lencana dan +5 bintang!</p>
    </div>
    <div class="grid-2">
      <div class="kaca spektrum">
        <h3 style="margin-bottom:14px">✨ Ceritakan Karya Baru</h3>
        <form onsubmit="return kirimKarya(event)">
          <div class="kolom">
            <label>Judul karya</label>
            <input id="karyaJudul" required maxlength="150" placeholder="Contoh: Lukisan Keluargaku">
          </div>
          <div class="kolom">
            <label>Pilih gambar (sentuh salah satu)</label>
            <div class="emoji-pilih">
              ${EMOJI_KARYA.map((e) => `
                <button type="button" class="${karyaEmojiPilih === e ? "aktif" : ""}" onclick="pilihEmojiKarya('${e}')">${e}</button>`).join("")}
            </div>
          </div>
          <div class="kolom">
            <label>Ceritakan karyamu</label>
            <textarea id="karyaIsi" required maxlength="1000" placeholder="Contoh: Aku menggambar rumah kami. Ada Ayah, Ibu, dan aku bermain di halaman..."></textarea>
          </div>
          <button class="tombol tombol-utama" style="width:100%" type="submit">🚀 Kirim ke Ibu Guru</button>
        </form>
      </div>
      <div class="kaca">
        <h3 style="margin-bottom:14px">🗂 Karya Ananda ${menunggu ? `<span class="pil pil-kuning">${menunggu} menunggu</span>` : ""}</h3>
        ${(a.karya || []).length ? (a.karya).map((k) => `
          <div class="kartu-karya">
            <span class="em">${esc(k.emoji)}</span>
            <div class="info">
              <b>${esc(k.judul)}</b>
              <p>${esc(k.isi.length > 110 ? k.isi.slice(0, 110) + "…" : k.isi)}</p>
              <span class="ket">${tanggal(k.tanggal, false)}${k.peninjau ? " · " + esc(k.peninjau) : ""}</span>
            </div>
            ${k.status === "DISETUJUI" ? '<span class="pil pil-hijau">✅ Terbit</span>'
              : k.status === "MENUNGGU" ? '<span class="pil pil-kuning">⏳ Dicek</span>'
              : '<span class="pil pil-merah">💌 Coba lagi</span>'}
          </div>`).join("") : `<p style="color:var(--redup);font-size:.9rem">Belum ada karya. Kirim karya pertamamu di form sebelah kiri ya, Ananda! ✨</p>`}
      </div>
    </div>`;
}

function pilihEmojiKarya(e) {
  karyaEmojiPilih = e;
  $$(".emoji-pilih button").forEach((b) => b.classList.toggle("aktif", b.textContent === e));
}

async function kirimKarya(ev) {
  ev.preventDefault();
  try {
    await api("kirim_karya", {
      judul: $("#karyaJudul").value,
      isi: $("#karyaIsi").value,
      emoji: karyaEmojiPilih,
    });
    toast("Karya terkirim! Tunggu Ibu Guru meninjaunya ya 🎨");
    anakData = await api("data_anak");
    renderAnakTab();
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

// ============================================================
//                      SERTIFIKAT DIGITAL (Fase 2)
// ============================================================
function bukaSertifikat(s, naikLevel = false) {
  if (!s) return;
  bukaModal(`
    <div class="sertifikat" id="sertifikatCetak">
      <div class="sert-hias"></div>
      <img class="sert-logo" src="assets/img/logo-mark-transparan.png" alt="Logo resmi RA AL-MUNAWWAROH">
      <p class="sert-bismillah">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>
      <p class="sert-kop">RAUDHATUL ATHFAL AL-MUNAWWAROH</p>
      <p class="sert-alamat">Kampung Gunung Guntur, Desa Padasuka, Kec. Sukarame, Kab. Tasikmalaya · almunawwaroh.web.id</p>
      <h3 class="sert-judul">${naikLevel ? "SERTIFIKAT NAIK GELAR" : "SERTIFIKAT BINTANG MUNAWWAROH"}</h3>
      <p class="sert-diberikan">Dengan bangga diberikan kepada</p>
      <p class="sert-nama">${esc(s.nama)}</p>
      <p class="sert-kelas">Kelas ${esc(s.kelas)}</p>
      <p class="sert-isi">karena telah mencapai gelar <b>${esc(s.level_emoji || "🎓")} ${esc(s.gelar)}</b><br>
      dengan total <b>⭐ ${s.bintang} bintang</b> kebaikan dan belajar.</p>
      <div class="sert-ttd">
        <div>
          <p class="sert-kota">Tasikmalaya, ${tanggal(s.tanggal)}</p>
          <p class="sert-nama-ttd">Hj. Euis Komariah, S.Pd.AUD</p>
          <p class="sert-jabatan">Kepala RA AL-MUNAWWAROH</p>
        </div>
        <div class="sert-cap"><img src="assets/img/logo-mark-transparan.png" alt=""><span>RA AL-MUNAWWAROH</span></div>
      </div>
    </div>
    <div style="display:flex;gap:10px;margin-top:16px">
      <button class="tombol tombol-utama" style="flex:1" onclick="cetakSertifikat()">🖨 Cetak / Simpan PDF</button>
      <button class="tombol tombol-kaca" style="flex:1" onclick="tutupModal()">Tutup</button>
    </div>`);
  const kotak = document.querySelector(".modal-kotak");
  if (kotak) kotak.classList.add("modal-sertifikat");
}

function bukaSertifikatTerakhir() {
  const a = anakData;
  if (!a) return;
  const p = (a.prestasi || []).find((x) => x.emoji === "🎓");
  if (!p) return;
  bukaSertifikat({
    judul: p.judul, tanggal: p.tanggal,
    nama: a.profil.nama, kelas: a.profil.kelas,
    bintang: a.bintang,
    gelar: (p.judul || "").replace("Sertifikat ", ""),
    level_emoji: (a.level || {}).emoji || "🎓",
  });
}

function cetakSertifikat() {
  document.body.classList.add("mode-cetak");
  window.print();
  setTimeout(() => document.body.classList.remove("mode-cetak"), 800);
}

async function centangDoa(id) {
  try {
    const d = await api("toggle_doa", { doa_id: id });
    anakData.bintang = d.bintang;
    if (d.level) anakData.level = d.level;
    const doa = anakData.doa.find((x) => x.id === id);
    if (doa) doa.sudah = 1;
    toast("Masya Allah! Doa tercatat, +⭐ 1 bintang");
    renderAnakTab();
    terimaBintang(d);
  } catch (e) { toast(esc(e.message), true); }
}

function popBintang() {
  const p = $("#panelBintang");
  if (p) {
    p.querySelector("b").textContent = anakData.bintang;
    p.classList.remove("pop"); void p.offsetWidth; p.classList.add("pop");
  }
}

/** Terima hasil bintang dari server — perbarui panel, level, dan sertifikat bila naik gelar. */
function terimaBintang(d) {
  if (!d) return;
  if (typeof d.bintang === "number") anakData.bintang = d.bintang;
  if (d.level) anakData.level = d.level;
  popBintang();
  if (d.level_naik && d.sertifikat) {
    setTimeout(() => bukaSertifikat(d.sertifikat, true), 700);
  }
}

// ---------- timer layar sehat ----------
function mulaiTimerLayar() {
  if (timerLayar) clearTimeout(timerLayar);
  timerLayar = setTimeout(() => {
    bukaModal(`
      <div style="text-align:center">
        <div style="font-size:3rem;margin-bottom:12px">👀🌳</div>
        <h3>Waktu Istirahat Mata!</h3>
        <p class="sub">Ananda sudah bermain 20 menit. Lihat benda jauh, gerakkan badan,
        dan minum air putih dulu ya. Bermain bisa dilanjut setelah istirahat.</p>
        <button class="tombol tombol-utama" style="width:100%" onclick="tutupModal(); mulaiTimerLayar()">Baik, aku istirahat!</button>
      </div>`);
  }, 20 * 60 * 1000);
}

// ============================================================
//                      PERMAINAN
// ============================================================
function mulaiGame(jenis) {
  if (jenis === "kuis") {
    sesiBermain = { game: "kuis", skor: 0, ronde: 0, total: 8, soal: acakArray(KUIS_BANK).slice(0, 8) };
  } else {
    sesiBermain = { game: jenis, skor: 0, ronde: 0, total: 8 };
  }
  if (jenis === "memo") siapMemo();
  else if (jenis !== "kuis") soalBaru();
  renderAnakTab();
}

function acak(min, max) { return Math.floor(Math.random() * (max - min + 1)) + min; }
function acakArray(a) { return a.map((x) => [Math.random(), x]).sort((p, q) => p[0] - q[0]).map((p) => p[1]); }

function soalBaru() {
  const g = sesiBermain;
  if (g.game === "hitung") {
    g.jawaban = acak(1, 10);
    g.emoji = EMOJI_BENDA[acak(0, EMOJI_BENDA.length - 1)];
    const kandidat = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10].filter((n) => n !== g.jawaban);
    const salah = acakArray(kandidat).slice(0, 2);
    g.opsi = acakArray([g.jawaban, salah[0], salah[1]]);
  } else if (g.game === "hijaiyah") {
    const pilihan = acakArray(HIJAIYAH).slice(0, 3);
    g.benar = pilihan[acak(0, 2)];
    g.opsi = pilihan;
  }
  if (sesiBermain.game) renderGameArea();
}

function renderGameArea() {
  const g = sesiBermain;
  const nama = g.game === "hitung" ? "🍎 Berhitung Ceria" : g.game === "hijaiyah" ? "🕌 Hijaiyah Match" : g.game === "kuis" ? "💡 Kuis Cerdas" : "🧠 Memori Cerdas";
  const kotak = $("#anakKonten");
  if (!kotak) return;

  if (g.game === "memo") {
    kotak.innerHTML = `
      <div class="kop-judul" style="margin-top:10px">
        <span class="senar">${nama}</span>
        <h2>Padankan 3 Pasang Kartu</h2>
      </div>
      <div class="game-area kaca spektrum">
        <p class="game-umpan">Buka dua kartu yang sama!</p>
        <div class="memo-grid">${g.kartu.map((k, i) => `
          <button class="memo-kartu ${k.terbuka ? "terbuka" : ""}" onclick="bukaMemo(${i})">${k.terbuka ? k.emo : "🌸"}</button>`).join("")}
        </div>
        <p class="game-umpan" style="color:var(--amber)">Pasangan ketemu: <span class="game-skor">${g.skor}</span>/3</p>
        <button class="tombol tombol-kaca tombol-mini" onclick="mulaiGame('memo')">🔄 Ulangi</button>
      </div>
      <button class="tombol tombol-kaca tombol-mini" style="margin-top:14px" onclick="sesiBermain={game:null};renderAnakTab()">← Pilih permainan lain</button>`;
    return;
  }

  if (g.game === "kuis") {
    const s = g.soal[Math.min(g.ronde, g.soal.length - 1)];
    kotak.innerHTML = `
      <div class="kop-judul" style="margin-top:10px">
        <span class="senar">${nama}</span>
        <h2>Ronde ${Math.min(g.ronde + 1, g.total)} dari ${g.total}</h2>
      </div>
      <div class="game-area kaca spektrum">
        <p class="game-umpan" style="font-size:1.25rem">${esc(s.soal)}</p>
        <div class="game-opsi">${s.opsi.map((o, i) => `
          <button class="${o.length <= 2 ? "kuis-emoji" : ""}" onclick="jawabKuis(${i})">${esc(o)}</button>`).join("")}</div>
        <p class="game-umpan" id="umpanGame"></p>
        <p class="game-umpan" style="color:var(--amber)">⭐ <span class="game-skor">${g.skor}</span></p>
        <button class="tombol tombol-kaca tombol-mini" onclick="sesiBermain={game:null};renderAnakTab()">← Berhenti</button>
      </div>`;
    return;
  }

  kotak.innerHTML = `
    <div class="kop-judul" style="margin-top:10px">
      <span class="senar">${nama}</span>
      <h2>Ronde ${Math.min(g.ronde + 1, g.total)} dari ${g.total}</h2>
    </div>
    <div class="game-area kaca spektrum">
      ${g.game === "hitung" ? `
        <p class="game-umpan">Ada berapa banyak?</p>
        <div class="game-soal">${g.emoji.repeat(g.jawaban)}</div>
        <div class="game-opsi">${g.opsi.map((o) => `<button onclick="jawab(${o})">${o}</button>`).join("")}</div>
      ` : `
        <p class="game-umpan">Manakah huruf <b>${g.benar[1]}</b>?</p>
        <div class="game-opsi">${g.opsi.map((o, i) => `<button style="font-size:2.2rem" onclick="jawab(${i})">${o[0]}</button>`).join("")}</div>
      `}
      <p class="game-umpan" id="umpanGame"></p>
      <p class="game-umpan" style="color:var(--amber)">⭐ <span class="game-skor">${g.skor}</span></p>
      <button class="tombol tombol-kaca tombol-mini" onclick="sesiBermain={game:null};renderAnakTab()">← Berhenti</button>
    </div>`;
}

function jawab(nilai) {
  const g = sesiBermain;
  const benar = g.game === "hitung" ? nilai === g.jawaban : g.opsi[nilai] === g.benar;
  const tombol = $$(".game-opsi button")[g.game === "hitung" ? g.opsi.indexOf(nilai) : nilai];
  if (tombol) tombol.classList.add(benar ? "benar" : "salah");
  const u = $("#umpanGame");
  if (benar) {
    g.skor++;
    if (u) { u.textContent = "Hebat! 🎉"; u.className = "game-umpan ok"; }
  } else {
    if (u) { u.textContent = "Ayo coba lagi ya 😊"; u.className = "game-umpan no"; }
  }
  g.ronde++;
  setTimeout(() => {
    if (g.ronde >= g.total) tamatGame();
    else soalBaru();
  }, 700);
}

function jawabKuis(i) {
  const g = sesiBermain;
  const s = g.soal[Math.min(g.ronde, g.soal.length - 1)];
  const benar = i === s.benar;
  const tombol = $$(".game-opsi button")[i];
  if (tombol) tombol.classList.add(benar ? "benar" : "salah");
  const u = $("#umpanGame");
  if (benar) {
    g.skor++;
    if (u) { u.textContent = "Hebat! 🎉"; u.className = "game-umpan ok"; }
  } else {
    if (u) { u.textContent = "Ayo coba lagi ya 😊"; u.className = "game-umpan no"; }
  }
  g.ronde++;
  setTimeout(() => {
    if (g.ronde >= g.total) tamatGame();
    else renderGameArea();
  }, 800);
}

function siapMemo() {
  const pilihan = acakArray(MEMO_EMOJI).slice(0, 3);
  const kartu = acakArray([...pilihan, ...pilihan]).map((emo) => ({ emo, terbuka: false, ketemu: false }));
  sesiBermain = { game: "memo", skor: 0, kartu, buka1: -1, kunci: false, total: 3 };
}

function bukaMemo(i) {
  const g = sesiBermain;
  if (g.kunci) return;
  const k = g.kartu[i];
  if (k.terbuka || k.ketemu) return;
  k.terbuka = true;
  if (g.buka1 === -1) { g.buka1 = i; renderGameArea(); return; }
  const pertama = g.kartu[g.buka1];
  if (pertama.emo === k.emo) {
    pertama.ketemu = k.ketemu = true;
    g.skor++;
    g.buka1 = -1;
    renderGameArea();
    if (g.skor >= 3) setTimeout(tamatGame, 900);
  } else {
    g.kunci = true;
    renderGameArea();
    setTimeout(() => {
      pertama.terbuka = k.terbuka = false;
      g.buka1 = -1; g.kunci = false;
      renderGameArea();
    }, 800);
  }
}

async function tamatGame() {
  const g = sesiBermain;
  const hasil = g.game === "memo" ? g.skor : g.skor;
  const bintang = Math.max(1, Math.min(5, hasil));
  try {
    const d = await api("simpan_bintang", { jumlah: bintang, alasan: "Selesai " + g.game });
    anakData.bintang = d.bintang;
    if (d.level) anakData.level = d.level;
    terimaBintang(d);
  } catch {}
  sesiBermain = { game: null };
  bukaModal(`
    <div style="text-align:center">
      <div style="font-size:3rem;margin-bottom:10px">🏆</div>
      <h3>Alhamdulillah, Selesai!</h3>
      <p class="sub">Ananda bermain dengan cermat dan tekun.</p>
      <div class="bintang-panel" style="margin:14px auto">⭐ +${bintang} Bintang</div>
      <div style="display:flex;gap:10px">
        <button class="tombol tombol-kaca tombol-mini" style="flex:1" onclick="tutupModal();anakPindah('beranda')">🏠 Beranda</button>
        <button class="tombol tombol-utama tombol-mini" style="flex:1" onclick="tutupModal();anakPindah('main')">🎮 Main Lagi</button>
      </div>
    </div>`);
  renderAnakTab();
}

// ============================================================
//        FASE 4 — ZONA KELUARGA TERHUBUNG
// ============================================================
let keluargaTab = "beranda";

/** Format waktu pesan "YYYY-MM-DD HH:MM:SS" → "09.30" hari ini / "28 Nov · 09.30". */
function waktuPesan(iso) {
  if (!iso) return "";
  const t = new Date(String(iso).replace(" ", "T"));
  if (isNaN(t)) return String(iso);
  const jam = `${String(t.getHours()).padStart(2, "0")}.${String(t.getMinutes()).padStart(2, "0")}`;
  if (t.toDateString() === new Date().toDateString()) return jam;
  return `${tanggal(String(iso).slice(0, 10), false)} · ${jam}`;
}

/** Gelembung chat — "milik" bila pengirim = sisi pemakai, "lawan" bila sebaliknya. */
function gelembungPesan(p, sisi) {
  const milik = p.pengirim === sisi;
  return `
    <div class="gelembung ${milik ? "milik" : "lawan"}">
      <div class="isi">${esc(p.isi)}</div>
      <div class="meta">${esc(p.nama)} · ${waktuPesan(p.dibuat_pada)}</div>
    </div>`;
}

function pilKehadiran(status) {
  const map = {
    HADIR: ["hadir", "✔ Hadir"], SAKIT: ["sakit", "🌡 Sakit"],
    IZIN: ["izin", "📝 Izin"], ALPHA: ["alpha", "✖ Alpa"],
  };
  if (map[status]) return `<span class="tombol-status ${map[status][0]}">${map[status][1]}</span>`;
  return `<span class="tombol-status">⏳ Belum tercatat</span>`;
}

function renderKeluarga() {
  const d = keluargaData;
  $("#tampilan").className = "";
  $("#tampilan").innerHTML = `
    <div class="zona-top">
      <div class="konten zona-dalam">
        <a class="merek" onclick="keluar()" style="cursor:pointer">
          <img class="logo" src="assets/img/logo-mark-transparan.png" alt="Logo resmi RA Al-Munawwaroh">
          <span><b>RA AL-MUNAWWAROH</b><small>Zona Keluarga</small></span>
        </a>
        <div class="zona-tab">
          <button data-t="beranda" class="aktif" onclick="keluargaPindah('beranda')">🏠 Beranda</button>
          <button data-t="rapor" onclick="keluargaPindah('rapor')">📊 Rapor</button>
          <button data-t="pesan" onclick="keluargaPindah('pesan')">💬 Pesan${d.pesan_belum ? ` <span class="pil pil-merah">${d.pesan_belum}</span>` : ""}</button>
          <button data-t="rumah" onclick="keluargaPindah('rumah')">🏡 Aktivitas Rumah</button>
          <button data-t="akademi" onclick="keluargaPindah('akademi')">📚 Akademi</button>
          <button data-t="faq" onclick="keluargaPindah('faq')">💬 FAQ Pintar</button>
        </div>
        <button class="tombol tombol-kaca tombol-mini" onclick="keluar()">Keluar</button>
      </div>
    </div>
    <div class="konten" style="padding:26px 0 60px" id="keluargaKonten"></div>`;
  renderKeluargaTab();
}

function keluargaPindah(tab) {
  keluargaTab = tab;
  $$(".zona-tab button").forEach((b) => b.classList.toggle("aktif", b.dataset.t === tab));
  renderKeluargaTab();
}

function renderKeluargaTab() {
  if (keluargaTab === "beranda") {
    renderKeluargaBeranda();
  } else if (keluargaTab === "rapor") {
    renderKeluargaRapor();
  } else if (keluargaTab === "pesan") {
    renderKeluargaPesan();
    // buka kotak pesan → pesan guru dianggap dibaca (Roadmap #38)
    if (keluargaData.pesan_belum) {
      api("baca_pesan", {}).catch(() => {});
      keluargaData.pesan_belum = 0;
      (keluargaData.pesan || []).forEach((p) => { if (p.pengirim === "guru") p.dibaca = 1; });
      const btn = document.querySelector('.zona-tab button[data-t="pesan"]');
      if (btn) btn.innerHTML = "💬 Pesan";
    }
  } else if (keluargaTab === "akademi") {
    renderKeluargaAkademi();
  } else if (keluargaTab === "rumah") {
    renderRumahKeluarga();
  } else if (keluargaTab === "faq") {
    renderFaqKeluarga();
  }
}

function renderKeluargaBeranda() {
  const d = keluargaData;
  const w = $("#keluargaKonten");
  const lvl = d.profil.level || {};
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Keluarga Terhubung</span>
      <h2>${esc(d.profil.emoji)} Kabar ${esc(d.profil.nama)}</h2>
      <p>Kelas ${esc(d.profil.kelas)} (Kelompok ${esc(d.profil.kelompok)}) · Wali: ${esc(d.profil.wali || "—")} · ${tanggal(d.hari_ini)}</p>
    </div>

    <div class="kaca spektrum" style="margin-bottom:20px;display:flex;gap:18px;align-items:center;flex-wrap:wrap">
      <div style="display:flex;align-items:center;gap:14px">
        <span style="font-size:2.6rem">${esc(d.profil.emoji)}</span>
        <div>
          <b style="font-size:1.1rem">${esc(d.profil.nama)}</b>
          <div style="color:var(--redup);font-size:.85rem">${esc(lvl.gelar || "Sahabat Baru")} ${esc(lvl.emoji || "🌱")} · ⭐ ${d.profil.bintang} bintang</div>
        </div>
      </div>
      <div style="flex:1;min-width:200px">
        ${lvl.berikutnya ? `
        <div class="fase-bar">
          <div class="atas"><b>Menuju ${esc(lvl.berikutnya.gelar)} ${esc(lvl.berikutnya.emoji)}</b><span>${lvl.sisa_bintang} bintang lagi</span></div>
          <div class="relay"><i style="width:${lvl.progres}%"></i></div>
        </div>` : `<p style="color:var(--redup);font-size:.85rem">Gelar tertinggi tercapai 👑</p>`}
      </div>
      <div>${pilKehadiran(d.absensi_hari_ini ? d.absensi_hari_ini.status : "")}</div>
    </div>

    <div class="grid-2">
      <div class="kaca">
        <h3 style="margin-bottom:12px">🗓 Tema Minggu Ini</h3>
        ${d.tema_minggu_ini ? `
          <p style="font-size:1.05rem"><b>${esc(d.tema_minggu_ini.tema)}</b></p>
          <p style="color:var(--redup);font-size:.9rem">${esc(d.tema_minggu_ini.sub_tema || "")}</p>
          <p class="ket" style="margin-top:8px">${tanggal(d.tema_minggu_ini.minggu_mulai, false)} – ${tanggal(d.tema_minggu_ini.minggu_selesai, false)} · RPPH ${esc(d.tema_minggu_ini.status)}</p>` : `<p style="color:var(--redup)">Tema pekan ini belum diumumkan.</p>`}
      </div>
      <div class="kaca">
        <h3 style="margin-bottom:12px">📅 Riwayat Kehadiran — 10 Hari Sekolah</h3>
        <div class="riwayat-hari">
          ${(d.riwayat_kehadiran || []).map((r) => `
            <div class="rh ${r.status === "HADIR" ? "hadir" : r.status === "-" ? "kosong" : "absen"}" title="${tanggal(r.tanggal)}">
              <b>${r.status === "-" ? "·" : r.status[0] + r.status[1]}</b>
              <span>${tanggal(r.tanggal, false).slice(0, 6)}</span>
            </div>`).join("")}
        </div>
        <p class="ket" style="margin-top:12px">Semester ${esc(d.semester)}: <b style="color:var(--emerald)">${d.kehadiran.HADIR}</b> hadir ·
          ${d.kehadiran.SAKIT} sakit · ${d.kehadiran.IZIN} izin · ${d.kehadiran.ALPHA} alpa — <b style="color:var(--emerald)">${d.kehadiran.persen}%</b></p>
      </div>

      <div class="kaca">
        <h3 style="margin-bottom:12px">📓 Catatan Guru Terbaru</h3>
        ${(d.observasi || []).length ? d.observasi.map((o) => `
          <div class="kartu-karya" style="margin-bottom:10px">
            <span class="em">${o.capaian ? "⭐" : "📝"}</span>
            <div class="info">
              <b>${esc(o.dimensi)}${o.capaian ? ` <span class="pil ${CAPAIAN_WARNA[o.capaian] || "pil-biru"}" style="margin-left:6px">${esc(o.capaian)}</span>` : ""}</b>
              <span class="ket">${esc(o.catatan)}</span>
              <span class="ket" style="color:var(--redup);display:block;font-size:.72rem">${esc(o.penulis)} · ${tanggal(o.tanggal, false)}${o.tindak_lanjut ? ` · 🌱 ${esc(o.tindak_lanjut)}` : ""}</span>
            </div>
          </div>`).join("") : `<p style="color:var(--redup)">Belum ada catatan baru.</p>`}
      </div>
      <div class="kaca">
        <h3 style="margin-bottom:12px">🎨 Karya & Prestasi Ananda</h3>
        ${(d.karya || []).length ? d.karya.map((k) => `
          <div class="kartu-karya" style="margin-bottom:10px">
            <span class="em">${esc(k.emoji)}</span>
            <div class="info">
              <b>${esc(k.judul)}</b>
              <span class="ket">${k.status === "DISETUJUI" ? "✨ terbit untuk keluarga" : k.status === "MENUNGGU" ? "⏳ menunggu tinjauan guru" : "✎ dianjurkan latihan lagi"} · ${tanggal(k.tanggal, false)}</span>
            </div>
          </div>`).join("") : `<p style="color:var(--redup)">Belum ada karya terkirim.</p>`}
        ${(d.prestasi || []).length ? `<h4 style="margin:14px 0 8px;color:var(--redup)">🏅 Prestasi</h4>${d.prestasi.map((p) => `<p style="font-size:.86rem;margin-bottom:6px">${esc(p.emoji)} ${esc(p.judul)} · <span style="color:var(--redup)">${tanggal(p.tanggal, false)}</span></p>`).join("")}` : ""}
      </div>
    </div>

    ${(d.pengumuman || []).length ? `
    <div class="kaca" style="margin-top:18px">
      <h3 style="margin-bottom:14px">📢 Pengumuman Sekolah</h3>
      ${(d.pengumuman || []).map((p) => `
        <div class="kartu-karya" style="margin-bottom:10px">
          <span class="em">${p.prioritas === "penting" ? "❗" : "📣"}</span>
          <div class="info">
            <b>${esc(p.judul)}</b>
            <span class="ket">${esc((p.isi || "").slice(0, 160))}…</span>
            <span class="ket" style="color:var(--redup);display:block;font-size:.72rem">${esc(p.penulis)} · ${tanggal(p.tanggal, false)}</span>
          </div>
        </div>`).join("")}
    </div>` : ""}`;
}

function renderKeluargaRapor() {
  const d = keluargaData;
  const w = $("#keluargaKonten");
  const r = d.rapor;
  if (!r) {
    w.innerHTML = `
      <div class="kop-judul">
        <span class="senar">Rapor Semester Digital</span>
        <h2>📊 Rapor Ananda</h2>
      </div>
      <div class="kaca" style="text-align:center;padding:44px 20px">
        <p style="font-size:2.4rem">🌱</p>
        <p style="color:var(--redup)">Rapor semester ${esc(d.semester)} (${esc(d.tahun_ajaran)}) belum diterbitkan.<br>
        Guru menyusun rapor dari catatan observasi sepanjang semester, lalu menerbitkannya di sini.</p>
      </div>`;
    return;
  }
  const data = r.data || {};
  const cap = data.capaian || {};
  const nar = data.narasi || {};
  const dims = Object.keys(cap);
  const kehadiran = data.kehadiran || {};
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Rapor Semester Digital</span>
      <h2>📊 Rapor Semester ${esc(r.semester)} · ${esc(r.tahun_ajaran)}</h2>
      <p>Disusun ${esc(r.penyusun || "guru kelas")} · diperbarui ${tanggal(r.diperbarui, false)}</p>
    </div>
    <div class="kpi-grid">
      <div class="kaca kpi spektrum"><span class="ikon">✅</span><b>${kehadiran.HADIR || 0}</b><span>Hari Hadir</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">📊</span><b>${kehadiran.persen || 0}%</b><span>Kehadiran</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">⭐</span><b>${data.bintang || 0}</b><span>Bintang Adab</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">🎨</span><b>${data.karya_terbit || 0}</b><span>Karya Terbit</span></div>
    </div>
    <div class="kaca" style="margin-bottom:18px">
      <h3 style="margin-bottom:6px">🌟 Capaian 6 Dimensi Perkembangan (STPPA)</h3>
      ${dims.map((dm) => `
        <div style="display:flex;gap:12px;align-items:flex-start;padding:10px 0;border-bottom:1px solid var(--garis)">
          <span class="pil ${CAPAIAN_WARNA[cap[dm]] || "pil-kuning"}">${esc(cap[dm] || "—")}</span>
          <div style="flex:1">
            <b style="font-size:.92rem">${esc(dm)}</b>
            <p style="color:var(--redup);font-size:.82rem;margin-top:2px">${esc(nar[dm] || "")}</p>
          </div>
        </div>`).join("")}
    </div>
    <div class="grid-2">
      <div class="kaca">
        <h3 style="margin-bottom:10px">💌 Catatan Guru untuk Keluarga</h3>
        <p style="color:var(--redup);font-size:.9rem;line-height:1.8">${esc(r.catatan_guru || "—")}</p>
        ${(data.prestasi || []).length ? `<h4 style="margin:16px 0 8px;color:var(--redup)">🏅 Prestasi Semester</h4>
          ${data.prestasi.map((p) => `<p style="font-size:.86rem;margin-bottom:6px">${esc(p.emoji)} ${esc(p.judul)} · <span style="color:var(--redup)">${tanggal(p.tanggal, false)}</span></p>`).join("")}` : ""}
      </div>
      <div class="kaca spektrum" style="display:flex;flex-direction:column;justify-content:center;align-items:center;gap:12px;text-align:center">
        <p style="font-size:2.6rem">🖨</p>
        <p style="color:var(--redup)">Cetak rapor resmi berkop sekolah —<br>siap menjadi arsip keluarga.</p>
        <button class="tombol tombol-spektrum" onclick="cetakRaporKeluarga()">🖨 Cetak / Simpan PDF</button>
      </div>
    </div>`;
}

function cetakRaporKeluarga() {
  const d = keluargaData;
  if (!d.rapor) return;
  const dims = Object.keys((d.rapor.data || {}).capaian || {});
  bukaModal(dokumenRaporHtml(d.rapor, dims) + `
    <button class="tombol tombol-utama" style="width:100%;margin-top:14px" onclick="cetakDokumen()">🖨 Cetak / Simpan PDF</button>`);
}

function renderKeluargaPesan() {
  const d = keluargaData;
  const w = $("#keluargaKonten");
  const daftar = d.pesan || [];
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Komunikasi Dua Arah</span>
      <h2>💬 Pesan dengan Guru</h2>
      <p>Obrolan terjaga dalam sistem sekolah. Hormati jam istirahat guru — pesan di luar jam layanan akan dibalas saat bertugas.</p>
    </div>
    <div class="kaca" style="padding:18px">
      <div class="obrolan" id="obrolanKeluarga">
        ${daftar.length ? daftar.map((p) => gelembungPesan(p, "keluarga")).join("") : `<p style="color:var(--redup);text-align:center;padding:26px 0">Belum ada pesan. Sapa guru Ananda lewat kotak di bawah 🌸</p>`}
      </div>
      <form onsubmit="return kirimPesanKeluarga(event)" class="form-pesan">
        <input id="pesanKeluargaIsi" placeholder="Tulis pesan untuk guru Ananda…" maxlength="1000" required>
        <button class="tombol tombol-utama" type="submit">Kirim</button>
      </form>
    </div>`;
  const kotak = $("#obrolanKeluarga");
  if (kotak) kotak.scrollTop = kotak.scrollHeight;
}

async function kirimPesanKeluarga(ev) {
  ev.preventDefault();
  const kotak = $("#pesanKeluargaIsi");
  const isi = kotak.value.trim();
  if (!isi) return false;
  try {
    const r = await api("kirim_pesan", { isi });
    kotak.value = "";
    const obrolan = $("#obrolanKeluarga");
    if (obrolan) {
      obrolan.insertAdjacentHTML("beforeend", gelembungPesan({
        pengirim: "keluarga", nama: r.nama, isi,
        dibuat_pada: new Date().toISOString().slice(0, 19).replace("T", " "),
      }, "keluarga"));
      obrolan.scrollTop = obrolan.scrollHeight;
    }
    toast("Pesan terkirim ke guru Ananda ✅");
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

function renderKeluargaAkademi() {
  const d = keluargaData;
  const w = $("#keluargaKonten");
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Akademi Keluarga</span>
      <h2>📚 Tips Pengasuhan & Adab di Rumah</h2>
      <p>Artikel terkurasi — kemitraan rumah dan sekolah untuk tumbuh kembang Ananda (Roadmap #40).</p>
    </div>
    <div class="grid-3">
      ${(d.akademi || []).map((a) => `
        <div class="kaca spektrum">
          <h3 style="margin-bottom:10px">${esc(a.emoji)} ${esc(a.judul)}</h3>
          <p style="color:var(--redup);font-size:.86rem">${esc((a.isi || "").slice(0, 150))}…</p>
          <button class="tombol tombol-kaca tombol-mini" style="margin-top:12px" onclick="bacaArtikelKeluarga('${esc(a.judul)}')">📖 Baca Selengkapnya</button>
        </div>`).join("")}
    </div>`;
}

function bacaArtikelKeluarga(judul) {
  const d = keluargaData;
  const a = (d.akademi || []).find((x) => x.judul === judul);
  if (!a) return;
  bukaModal(`
    <h3>${esc(a.emoji)} ${esc(a.judul)}</h3>
    <div class="kaca" style="font-size:.92rem;line-height:1.85;max-height:60vh;overflow-y:auto">${esc(a.isi)}</div>
    <button class="tombol tombol-utama" style="width:100%;margin-top:14px" onclick="tutupModal()">Tutup</button>`);
}

// ============================================================
//   FASE 6 — AKTIVITAS RUMAH (ZONA KELUARGA, Roadmap #57+#66)
// ============================================================
let rumahData = null;       // cache aktivitas_rumah
let rumahSaring = "semua";  // filter kategori

async function muatRumah(paksa = false) {
  if (!rumahData || paksa) rumahData = await api("aktivitas_rumah");
  return rumahData;
}

async function renderRumahKeluarga() {
  const w = $("#keluargaKonten");
  let r;
  try {
    r = await muatRumah();
  } catch (e) { w.innerHTML = `<div class="kaca">${esc(e.message)}</div>`; return; }

  const kategori = [...new Set((r.aktivitas || []).map((a) => a.kategori))];
  const daftar = (r.aktivitas || []).filter((a) => rumahSaring === "semua" || a.kategori === rumahSaring);

  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Kemitraan di Rumah</span>
      <h2>🏡 Aktivitas Bermain di Rumah</h2>
      <p>Aktivitas terkurasi pakar PAUD, dipilih sesuai kelompok usia Ananda, berlabel tingkat agar keluarga bisa menyesuaikan kesiapan anak.</p>
    </div>
    <div class="kaca" style="margin-bottom:16px">
      <h3 style="margin-bottom:10px">📔 Jejak Capaian Bermain Ananda</h3>
      ${(r.jejak || []).length ? (r.jejak).map((j) => `
        <div class="doa-baris">
          <span style="font-size:1.4rem">${esc(((r.sumber_label || {})[j.sumber] || "⭐").split(" ")[0])}</span>
          <div class="info"><b>${esc(j.judul)}</b><span>${esc((r.sumber_label || {})[j.sumber] || j.sumber)} · ${tanggal(j.tanggal, false)}</span></div>
          <span style="color:var(--amber);font-weight:900">+${j.bintang}⭐</span>
        </div>`).join("") : `<p style="color:var(--redup);font-size:.9rem">Belum ada jejak. Anak mendapatkan jejak otomatis saat menyelesaikan e-book, eksperimen, lagu, atau kebun di Zona Anak.</p>`}
    </div>
    <div class="baris-atas" style="margin-bottom:12px;gap:10px;flex-wrap:wrap">
      <div class="kolom" style="margin-bottom:0;min-width:220px">
        <select id="saringRumah" onchange="saringRumah()">
          <option value="semua">Semua kategori (${(r.aktivitas || []).length})</option>
          ${kategori.map((c) => `<option value="${esc(c)}" ${rumahSaring === c ? "selected" : ""}>${esc(c)}</option>`).join("")}
        </select>
      </div>
    </div>
    ${daftar.length ? daftar.map((a) => `
      <div class="kaca" style="margin-bottom:12px">
        <div class="baris-atas" style="margin-bottom:8px;gap:8px;flex-wrap:wrap">
          <h3 style="font-size:.95rem">${esc(a.emoji)} ${esc(a.judul)}</h3>
          <div style="display:flex;gap:6px;flex-wrap:wrap">
            <span class="pil pil-ungu">${esc(a.kategori)}</span>
            <span class="pil pil-kuning">${{ 1: "🌱 Pemula", 2: "⭐ Sesuai usia", 3: "🚀 Menantang" }[a.tingkat] || "?"}</span>
            <span class="pil pil-hijau">${esc(a.cocok)}</span>
          </div>
        </div>
        <p style="font-size:.85rem;color:var(--redup);margin-bottom:8px"><b>Dimensi:</b> ${esc(a.dimensi)}${a.alat ? ` · <b>Alat:</b> ${esc(a.alat)}` : ""}</p>
        <button class="tombol tombol-kaca tombol-mini" onclick="bukaAktivitasRumah('${esc(a.id)}')">📖 Lihat Langkah Kegiatan</button>
      </div>`).join("") : `<div class="kaca"><p style="color:var(--redup)">Tidak ada aktivitas pada kategori ini.</p></div>`}`;
}

function saringRumah() {
  rumahSaring = $("#saringRumah") ? $("#saringRumah").value : "semua";
  renderRumahKeluarga();
}

function bukaAktivitasRumah(id) {
  const a = ((rumahData || {}).aktivitas || []).find((x) => x.id === id);
  if (!a) return;
  bukaModal(`
    <h3>${esc(a.emoji)} ${esc(a.judul)}</h3>
    <p class="sub">${esc(a.kategori)} · ${esc(a.cocok)} · dimensi ${esc(a.dimensi)}</p>
    <div class="kaca" style="margin-bottom:10px">
      <b style="color:var(--cyan)">🧰 Alat &amp; bahan:</b>
      <p style="font-size:.9rem;line-height:1.8;margin-bottom:10px">${esc(a.alat || "Cukup benda di sekitar rumah")}</p>
      <b style="color:var(--cyan)">🧾 Langkah:</b>
      <p style="font-size:.9rem;line-height:1.8;margin-bottom:10px">${esc(a.langkah)}</p>
      <b style="color:var(--emerald)">🌱 Capaian yang diharapkan:</b>
      <p style="font-size:.9rem;line-height:1.8">${esc(a.capaian || "—")}</p>
    </div>
    <p style="font-size:.8rem;color:var(--amber);margin-bottom:12px">💡 Nilai usaha Ananda, bukan hasilnya. Jejak capaian tercatat otomatis bila aktivitas serupa juga diselesaikan di Zona Anak.</p>
    <button class="tombol tombol-utama" style="width:100%" onclick="tutupModal()">Mantap, kami coba di rumah! 🏡</button>`);
}

// ============================================================
//                      ZONA GURU
// ============================================================
let guruTab = "beranda";
let rppmEdit = null;          // Fase 3: null = daftar, objek = editor RPPH
let portoSiswaId = null;      // Fase 3: siswa terpilih di tab portofolio
let portoKelas = "semua";
let portoData = null;
let raporSemester = null;     // Fase 3: diisi saat tab rapor dibuka
let raporTahun = "";
let raporKelas = "semua";

function renderGuru() {
  const d = guruData;
  $("#tampilan").className = "";
  $("#tampilan").innerHTML = `
    <div class="zona-top">
      <div class="konten zona-dalam">
        <a class="merek" onclick="keluar()" style="cursor:pointer">
          <img class="logo" src="assets/img/logo-mark-transparan.png" alt="Logo resmi RA Al-Munawwaroh">
          <span><b>RA AL-MUNAWWAROH</b><small>Zona Guru</small></span>
        </a>
        <div class="zona-tab">
          <button data-t="beranda" class="aktif" onclick="guruPindah('beranda')">🏠 Beranda</button>
          <button data-t="presensi" onclick="guruPindah('presensi')">✅ Presensi</button>
          <button data-t="observasi" onclick="guruPindah('observasi')">📓 Observasi</button>
          <button data-t="rpph" onclick="guruPindah('rpph')">🗓 RPPH</button>
          <button data-t="portofolio" onclick="guruPindah('portofolio')">🗂 Portofolio</button>
          <button data-t="rapor" onclick="guruPindah('rapor')">📊 Rapor</button>
          <button data-t="pesan" onclick="guruPindah('pesan')">💬 Pesan${(typeof guruData.pesan_belum === "number" && guruData.pesan_belum) ? ` <span class="pil pil-merah">${guruData.pesan_belum}</span>` : ""}</button>
          <button data-t="karya" onclick="guruPindah('karya')">🎨 Karya</button>
          <button data-t="materi" onclick="guruPindah('materi')">📚 Materi</button>
          <button data-t="kurikulum" onclick="guruPindah('kurikulum')">🗺 Kurikulum</button>
          <button data-t="pengumuman" onclick="guruPindah('pengumuman')">📢 Pengumuman</button>
          <button data-t="ai" onclick="guruPindah('ai')">🤖 AI Pendamping</button>
          <button data-t="akun" onclick="guruPindah('akun')">⚙ Akun</button>
        </div>
        <button class="tombol tombol-kaca tombol-mini" onclick="keluar()">Keluar</button>
      </div>
    </div>
    <div class="konten" style="padding:26px 0 60px" id="guruKonten"></div>`;
  renderGuruTab();
}

function guruPindah(tab) {
  guruTab = tab;
  $$(".zona-tab button").forEach((b) => b.classList.toggle("aktif", b.dataset.t === tab));
  renderGuruTab();
}

function renderGuruTab() {
  const d = guruData;
  const w = $("#guruKonten");
  const belumPresensi = d.siswa.length - Object.keys(d.absensi_hari_ini).length;
  const karyaMenunggu = (d.karya || []).filter((k) => k.status === "MENUNGGU").length;

  if (guruTab === "beranda") {
    w.innerHTML = `
      <div class="kop-judul">
        <span class="senar">Selamat bertugas</span>
        <h2>${esc(d.guru.emoji)} ${esc(d.guru.nama)}</h2>
        <p>${esc(d.guru.posisi)} · ${tanggal(d.hari_ini)}</p>
      </div>
      <div class="kpi-grid">
        <div class="kaca kpi"><span class="ikon">🧒</span><b>${d.siswa.length}</b><span>Murid Aktif</span></div>
        <div class="kaca kpi"><span class="ikon">⏳</span><b>${belumPresensi}</b><span>Belum Presensi</span></div>
        <div class="kaca kpi"><span class="ikon">🎨</span><b>${karyaMenunggu}</b><span>Karya Menunggu</span></div>
        <div class="kaca kpi"><span class="ikon">📓</span><b>${d.observasi.length}</b><span>Observasi Terbaru</span></div>
        <div class="kaca kpi"><span class="ikon">🗓</span><b>${rpphMingguIni(d).length ? rpphMingguIni(d).length : "—"}</b><span>RPPH Minggu Ini</span></div>
        <div class="kaca kpi"><span class="ikon">📊</span><b>${(d.laporan || []).length}/${d.siswa.length}</b><span>Rapor Tersusun</span></div>
        <div class="kaca kpi"><span class="ikon">💬</span><b>${d.pesan_belum || 0}</b><span>Pesan Keluarga Baru</span></div>
        ${d.kurikulum ? `<div class="kaca kpi"><span class="ikon">🗺</span><b>M${d.kurikulum.minggu_aktif}</b><span>Minggu Kurikulum</span></div>
        <div class="kaca kpi"><span class="ikon">🧩</span><b>${d.kurikulum.aktivitas_kurasi}/${d.kurikulum.aktivitas_total}</b><span>Aktivitas Terkurasi</span></div>` : ""}
      </div>
      <div class="grid-2">
        <div class="kaca">
          <h3 style="margin-bottom:14px">📓 Observasi Terbaru</h3>
          <div class="tabel-gulir" style="max-height:320px">
            <table><thead><tr><th>Tanggal</th><th>Anak</th><th>Dimensi</th><th>Catatan</th></tr></thead>
            <tbody>${d.observasi.map((o) => `
              <tr><td>${tanggal(o.tanggal, false)}</td><td><b>${esc(o.siswa)}</b></td>
              <td><span class="pil pil-ungu">${esc(o.dimensi)}</span></td>
              <td style="font-size:.8rem;color:var(--redup)">${esc(o.catatan)}</td></tr>`).join("")}
            </tbody></table>
          </div>
        </div>
        <div class="kaca">
          <h3 style="margin-bottom:14px">⚡ Aksi Cepat</h3>
          <div style="display:grid;gap:10px">
            <button class="tombol tombol-utama tombol-mini" onclick="guruPindah('presensi')">✅ Isi Presensi Hari Ini</button>
            ${karyaMenunggu ? `<button class="tombol tombol-kaca tombol-mini" onclick="guruPindah('karya')">🎨 Tinjau ${karyaMenunggu} Karya Ananda</button>` : ""}
            <button class="tombol tombol-kaca tombol-mini" onclick="guruPindah('rpph')">🗓 Susun RPPH Mingguan</button>
            <button class="tombol tombol-kaca tombol-mini" onclick="guruPindah('kurikulum')">🗺 Peta Kurikulum &amp; Bank Aktivitas</button>
            <button class="tombol tombol-kaca tombol-mini" onclick="guruPindah('observasi')">📓 Tulis Observasi</button>
            <button class="tombol tombol-kaca tombol-mini" onclick="guruPindah('rapor')">📊 Susun Rapor Semester</button>
            ${(d.pesan_belum || 0) ? `<button class="tombol tombol-kaca tombol-mini" onclick="guruPindah('pesan')">💬 Balas ${d.pesan_belum} Pesan Keluarga</button>` : ""}
            <button class="tombol tombol-kaca tombol-mini" onclick="guruPindah('pengumuman')">📢 Buat Pengumuman</button>
          </div>
          <div class="kaca" style="margin-top:16px;background:rgba(7,89,79,.05)">
            <p style="font-size:.82rem;color:var(--redup)">
              💡 Tip: observasi singkat namun spesifik lebih berharga daripada panjang namun umum.
              Tulis apa yang anak <b style="color:var(--emerald)">lakukan</b>, bukan label.
            </p>
          </div>
        </div>
      </div>`;
  } else if (guruTab === "presensi") {
    w.innerHTML = `
      <div class="kop-judul">
        <span class="senar">Presensi Harian</span>
        <h2>✅ Presensi Murid — ${tanggal(d.hari_ini)}</h2>
        <p>Sentuh status setiap murid — tersimpan seketika ke basis data.</p>
      </div>
      <div class="kaca">
        <p id="ringkasPresensi" style="font-size:.85rem;color:var(--redup);margin-bottom:14px"></p>
        <div class="tabel-gulir">
          <table>
            <thead><tr><th>Murid</th><th>Kelas</th><th>Status</th></tr></thead>
            <tbody id="barisPresensi">
              ${d.siswa.map((s) => barisPresensi(s, d.absensi_hari_ini[s.id])).join("")}
            </tbody>
          </table>
        </div>
      </div>
      ${(d.stat_kelas || []).length ? `
      <div class="kaca" style="margin-top:18px">
        <h3 style="margin-bottom:14px">📊 Rekap Kehadiran — 7 Hari Sekolah Terakhir</h3>
        ${(d.stat_kelas || []).map((k) => `
          <div class="fase-bar">
            <div class="atas">
              <b>Kelas ${esc(k.kelas)}</b>
              <span>${k.hadir}/${k.total} catatan hadir · <b style="color:var(--emerald)">${k.persen}%</b></span>
            </div>
            <div class="relay"><i style="width:${Math.round(k.persen)}%"></i></div>
          </div>`).join("")}
      </div>` : ""}`;
    hitungPresensi();
  } else if (guruTab === "observasi") {
    w.innerHTML = `
      <div class="kop-judul">
        <span class="senar">Jurnal Perkembangan</span>
        <h2>📓 Observasi Baru</h2>
        <p>Catatan mengalir ke portofolio & rapor semester Ananda — beri tingkat capaian STPPA agar laporan menyusun diri.</p>
      </div>
      <div class="grid-2">
        <div class="kaca spektrum">
          <form onsubmit="return simpanObservasi(event)">
            <div class="kolom">
              <label>Ananda</label>
              <select id="obsSiswa" required>
                ${d.siswa.map((s) => `<option value="${esc(s.id)}">${esc(s.emoji)} ${esc(s.nama)} (${s.kelas})</option>`).join("")}
              </select>
            </div>
            <div class="kolom">
              <label>Dimensi STPPA</label>
              <select id="obsDimensi">
                ${d.dimensi.map((x) => `<option>${esc(x)}</option>`).join("")}
              </select>
            </div>
            <div class="kolom">
              <label>Catatan (apa yang Ananda lakukan)</label>
              <textarea id="obsCatatan" required placeholder="Contoh: Ananda menyusun balok 10 tinggi tanpa roboh, lalu menyebutkan 'menara'."></textarea>
            </div>
            <div class="kolom">
              <label>Tingkat capaian (STPPA)</label>
              <select id="obsCapaian">
                <option value="">— tanpa capaian —</option>
                ${(d.capaian || []).map((c) => `<option value="${esc(c.kode)}" ${c.kode === "BSH" ? "selected" : ""}>${esc(c.kode)} — ${esc(c.label)}</option>`).join("")}
              </select>
            </div>
            <div class="kolom">
              <label>Tindak lanjut (opsional)</label>
              <input id="obsTindak" placeholder="Contoh: puji di depan kelas; ajak menyusun lebih tinggi besok.">
            </div>
            <div class="kolom">
              <label>Beri bintang adab (0–5)</label>
              <select id="obsBintang">
                <option value="0">0 — tidak sekarang</option>
                <option value="1">⭐ 1</option><option value="2">⭐⭐ 2</option>
                <option value="3" selected>⭐⭐⭐ 3</option><option value="4">⭐⭐⭐⭐ 4</option>
                <option value="5">⭐⭐⭐⭐⭐ 5</option>
              </select>
            </div>
            <button class="tombol tombol-utama" style="width:100%" type="submit">💾 Simpan Observasi</button>
          </form>
        </div>
        <div class="kaca">
          <h3 style="margin-bottom:14px">Riwayat Terbaru</h3>
          <div class="tabel-gulir" style="max-height:420px">
            <table><thead><tr><th>Tgl</th><th>Anak</th><th>Dimensi</th><th>✦</th></tr></thead>
            <tbody id="riwayatObs">
              ${d.observasi.map((o) => `<tr><td>${tanggal(o.tanggal, false)}</td><td>${esc(o.siswa)}</td>
                <td style="font-size:.75rem">${esc(o.dimensi)}</td><td style="color:var(--amber)">${"⭐".repeat(o.bintang)}</td></tr>`).join("")}
            </tbody></table>
          </div>
        </div>
      </div>`;
  } else if (guruTab === "rpph") {
    renderRpphTab();
  } else if (guruTab === "portofolio") {
    renderPortofolioTab();
  } else if (guruTab === "rapor") {
    renderRaporTab();
  } else if (guruTab === "materi") {
    renderMateriGuru();
  } else if (guruTab === "kurikulum") {
    renderKurikulumGuru();
  } else if (guruTab === "karya") {
    renderKaryaGuru();
  } else if (guruTab === "pesan") {
    renderPesanGuru();
  } else if (guruTab === "ai") {
    renderAiGuru();
  } else if (guruTab === "akun") {
    renderAkun("guru");
  } else if (guruTab === "pengumuman") {
    w.innerHTML = `
      <div class="kop-judul">
        <span class="senar">Siaran Sekolah</span>
        <h2>📢 Buat Pengumuman</h2>
      </div>
      <div class="grid-2">
        <div class="kaca spektrum">
          <form onsubmit="return simpanPengumuman(event)">
            <div class="kolom"><label>Judul</label>
              <input id="pnJudul" required maxlength="200" placeholder="Contoh: Kegiatan Manasik Haji Kecil"></div>
            <div class="kolom"><label>Isi pengumuman</label>
              <textarea id="pnIsi" required placeholder="Tulis isi pengumuman dengan bahasa yang hangat dan jelas…"></textarea></div>
            <div class="kolom"><label>Audiens</label>
              <select id="pnAudiens">
                <option value="semua">Semua (publik)</option>
                <option value="keluarga">Keluarga murid</option>
                <option value="guru">Guru &amp; staf</option>
              </select></div>
            <div class="kolom"><label>Prioritas</label>
              <select id="pnPrioritas"><option value="biasa">Biasa</option><option value="penting">Penting</option></select></div>
            <button class="tombol tombol-utama" style="width:100%" type="submit">📣 Kirim Pengumuman</button>
          </form>
        </div>
        <div class="kaca">
          <h3 style="margin-bottom:14px">Pengumuman Terbaru</h3>
          ${d.pengumuman.map((p) => `
            <div class="kaca berita-kartu ${p.prioritas === "penting" ? "penting" : ""}" style="margin-bottom:10px">
              <h3 style="font-size:.92rem">${esc(p.judul)}</h3>
              <p style="font-size:.8rem">${esc(p.isi.substring(0, 120))}…</p>
              <p class="ket">🎤 ${esc(p.penulis)} · ${tanggal(p.tanggal, false)} · ${esc(p.audiens)}</p>
            </div>`).join("")}
        </div>
      </div>`;
  }
}

function barisPresensi(s, status) {
  return `<tr id="baris-${esc(s.id)}">
    <td><b>${esc(s.emoji)} ${esc(s.nama)}</b><br><span style="font-size:.72rem;color:var(--redup)">⭐ ${s.bintang}</span></td>
    <td>${esc(s.kelas)}</td>
    <td>
      <div class="presensi-opsi">
        ${["HADIR", "SAKIT", "IZIN", "ALPHA"].map((st) => `
          <button class="tombol-status ${st.toLowerCase()} ${status === st ? "on" : ""}"
            onclick="setPresensi('${esc(s.id)}','${st}')">${st}</button>`).join("")}
      </div>
    </td>
  </tr>`;
}

function hitungPresensi() {
  const total = guruData.siswa.length;
  const isi = Object.keys(guruData.absensi_hari_ini).length;
  const hadir = Object.values(guruData.absensi_hari_ini).filter((x) => x === "HADIR").length;
  $("#ringkasPresensi").innerHTML = `Terisi <b style="color:var(--emerald)">${isi}/${total}</b> · Hadir <b style="color:var(--emerald)">${hadir}</b> murid`;
}

async function setPresensi(id, status) {
  try {
    await api("simpan_absensi", { siswa_id: id, status, tanggal: guruData.hari_ini });
    guruData.absensi_hari_ini[id] = status;
    const baris = $(`#baris-${CSS.escape(id)}`);
    if (baris) {
      $$(".tombol-status", baris).forEach((b) => {
        b.classList.toggle("on", b.textContent === status);
      });
    }
    hitungPresensi();
  } catch (e) { toast(esc(e.message), true); }
}

// ============================================================
//                      KARYA & AKUN (Fase 2)
// ============================================================
function renderKaryaGuru() {
  const d = guruData;
  const menunggu = (d.karya || []).filter((k) => k.status === "MENUNGGU");
  const riwayat = (d.karya || []).filter((k) => k.status !== "MENUNGGU");
  $("#guruKonten").innerHTML = `
    <div class="kop-judul">
      <span class="senar">Portofolio Ananda</span>
      <h2>🎨 Tinjau Karya Murid</h2>
      <p>Karya yang diterbitkan memberi Ananda lencana 🎨 dan +5 bintang. Menolak tidak menghapus — Ananda dianjurkan mencoba lagi.</p>
    </div>
    <div class="kaca spektrum" style="margin-bottom:20px">
      <h3 style="margin-bottom:14px">⏳ Menunggu Keputusan ${menunggu.length ? `<span class="pil pil-kuning">${menunggu.length}</span>` : '<span class="pil pil-hijau">semua beres ✨</span>'}</h3>
      ${menunggu.length ? menunggu.map((k) => kartuKaryaStaf(k, true)).join("")
        : `<p style="color:var(--redup);font-size:.9rem">Tidak ada karya yang menunggu. Alhamdulillah!</p>`}
    </div>
    <div class="kaca">
      <h3 style="margin-bottom:14px">🗂 Sudah Diputuskan</h3>
      ${riwayat.length ? riwayat.map((k) => kartuKaryaStaf(k, false)).join("")
        : `<p style="color:var(--redup);font-size:.9rem">Belum ada keputusan karya.</p>`}
    </div>`;
}

function kartuKaryaStaf(k, bisaPutuskan) {
  return `
  <div class="kartu-karya">
    <span class="em">${esc(k.emoji)}</span>
    <div class="info">
      <b>${esc(k.judul)}</b>
      <p>${esc(k.isi.length > 160 ? k.isi.slice(0, 160) + "…" : k.isi)}</p>
      <span class="ket">${esc(k.siswa_emoji)} ${esc(k.siswa)} · Kelas ${esc(k.kelas)} · ${tanggal(k.tanggal, false)}${k.peninjau ? " · " + esc(k.peninjau) : ""}</span>
    </div>
    ${bisaPutuskan ? `
      <div class="aksi">
        <button class="tombol-status hadir" onclick="putuskanKarya('${esc(k.id)}','DISETUJUI')">✔ Terbitkan</button>
        <button class="tombol-status alpha" onclick="putuskanKarya('${esc(k.id)}','DITOLAK')">✎ Anjur ulang</button>
      </div>` : (k.status === "DISETUJUI" ? '<span class="pil pil-hijau">✅ Terbit</span>' : '<span class="pil pil-merah">💌 Dianjurkan ulang</span>')}
  </div>`;
}

async function putuskanKarya(id, keputusan) {
  const label = keputusan === "DISETUJUI" ? "terbitkan" : "anjurkan ulang";
  if (!confirm(`Yakin ${label} karya ini?`)) return;
  try {
    const d = await api("putuskan_karya", { karya_id: id, keputusan });
    toast(keputusan === "DISETUJUI"
      ? `Karya "${d.judul}" diterbitkan — Ananda mendapat +5 ⭐ dan lencana 🎨`
      : `Karya "${d.judul}" dianjurkan untuk dicoba lagi 💌`);
    if (mode === "kepala") {
      kepalaData = await api("data_kepala");
      renderKepalaTab();
    } else {
      guruData = await api("data_guru");
      renderGuruTab();
    }
  } catch (e) { toast(esc(e.message), true); }
}

// ============================================================
//        FASE 4 — PESAN DUA ARAH (SISI GURU)
// ============================================================
function renderPesanGuru() {
  const d = guruData;
  const w = $("#guruKonten");
  const benang = d.pesan || [];
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Pesan Dua Arah</span>
      <h2>💬 Pesan Keluarga</h2>
      <p>Satu benang per murid — keluarga mengirim dari Zona Keluarga; balas dengan hangat dan profesional.</p>
    </div>
    ${benang.length ? benang.map((b) => `
      <div class="kaca kartu-karya" style="margin-bottom:12px;cursor:pointer" onclick="bukaBenang('${esc(b.siswa_id)}')">
        <span class="em">${esc(b.siswa_emoji)}</span>
        <div class="info">
          <b>${esc(b.siswa)}${b.belum ? ` <span class="pil pil-merah">${b.belum} baru</span>` : ""}</b>
          <span class="ket">${esc(b.terakhir.nama)}: ${esc((b.terakhir.isi || "").slice(0, 90))}${(b.terakhir.isi || "").length > 90 ? "…" : ""}</span>
          <span class="ket" style="color:var(--redup);display:block;font-size:.72rem">Kelas ${esc(b.kelas)} · Wali ${esc(b.wali || "—")} · ${waktuPesan(b.terakhir.dibuat_pada)}</span>
        </div>
        <div class="aksi"><span class="tombol-status hadir">Buka 💬</span></div>
      </div>`).join("") : `
    <div class="kaca">
      <p style="color:var(--redup);text-align:center;padding:26px 0">Belum ada pesan dari keluarga.
      Keluarga dapat menyapa Ananda lewat Zona Keluarga 🌱</p>
    </div>`}`;
}

async function bukaBenang(siswaId) {
  try {
    const d = await api("pesan_benang", { siswa_id: siswaId });
    // benang dibuka → pesan keluarga dianggap dibaca; segarkan daftar & lencana
    guruData = await api("data_guru");
    const s = d.siswa;
    bukaModal(`
      <h3>${esc(s.emoji)} Keluarga ${esc(s.nama)}</h3>
      <p class="sub">Kelas ${esc(s.kelas)} · Wali: ${esc(s.wali || "—")}</p>
      <div class="obrolan" id="obrolanGuru">
        ${(d.pesan || []).length ? d.pesan.map((p) => gelembungPesan(p, "guru")).join("") : `<p style="color:var(--redup);text-align:center;padding:20px 0">Belum ada pesan — mulai sapaan hangat pertama.</p>`}
      </div>
      <form onsubmit="return kirimPesanGuru(event,'${esc(siswaId)}')" class="form-pesan">
        <input id="pesanGuruIsi" placeholder="Balas keluarga…" maxlength="1000" required>
        <button class="tombol tombol-utama" type="submit">Kirim</button>
      </form>`);
    const kotak = $("#obrolanGuru");
    if (kotak) kotak.scrollTop = kotak.scrollHeight;
    // perbarui lencana "belum" pada bar tab & daftar di bawah modal
    const btn = document.querySelector('.zona-tab button[data-t="pesan"]');
    if (btn) btn.innerHTML = `💬 Pesan${(guruData.pesan_belum || 0) ? ` <span class="pil pil-merah">${guruData.pesan_belum}</span>` : ""}`;
    if (guruTab === "pesan") renderPesanGuru();
  } catch (e) { toast(esc(e.message), true); }
}

async function kirimPesanGuru(ev, siswaId) {
  ev.preventDefault();
  const kotak = $("#pesanGuruIsi");
  const isi = kotak.value.trim();
  if (!isi) return false;
  try {
    await api("kirim_pesan", { siswa_id: siswaId, isi });
    kotak.value = "";
    const obrolan = $("#obrolanGuru");
    if (obrolan) {
      obrolan.insertAdjacentHTML("beforeend", gelembungPesan({
        pengirim: "guru", nama: guruData.guru.nama, isi,
        dibuat_pada: new Date().toISOString().slice(0, 19).replace("T", " "),
      }, "guru"));
      obrolan.scrollTop = obrolan.scrollHeight;
    }
    toast("Pesan terkirim ke keluarga ✅");
    guruData = await api("data_guru").catch(() => guruData);
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

/** Tab akun staf (guru & kepala) — ganti sandi memakai API ubah_sandi. */
function renderAkun() {
  const d = mode === "kepala" ? kepalaData : guruData;
  const nama = mode === "kepala" ? (d ? d.kepala.nama : "") : (d ? d.guru.nama : "");
  const emoji = mode === "kepala" ? (d ? d.kepala.emoji : "👑") : (d ? d.guru.emoji : "👩‍🏫");
  const posisi = mode === "kepala" ? "Kepala Sekolah" : (d ? d.guru.posisi : "");
  $("#guruKonten") && ($("#guruKonten").innerHTML = htmlAkun(nama, posisi, emoji));
  const k = $("#kepalaKonten");
  if (k) k.innerHTML = htmlAkun(nama, posisi, emoji);
  muat2fa();
}

function htmlAkun(nama, posisi, emoji) {
  return `
    <div class="kop-judul">
      <span class="senar">Keamanan Akun</span>
      <h2>⚙ Akun Saya</h2>
    </div>
    <div class="grid-2">
      <div class="kaca spektrum">
        <div class="doa-baris" style="border:0;background:transparent;padding:0;margin-bottom:16px">
          <span style="font-size:2.2rem">${esc(emoji)}</span>
          <div class="info"><b>${esc(nama)}</b><span>${esc(posisi)}</span></div>
        </div>
        <form onsubmit="return ubahSandi(event)">
          <div class="kolom">
            <label>Sandi lama</label>
            <input id="akunLama" type="password" autocomplete="current-password" required>
          </div>
          <div class="kolom">
            <label>Sandi baru (min. 8 karakter)</label>
            <input id="akunBaru" type="password" autocomplete="new-password" minlength="8" required>
          </div>
          <div class="kolom">
            <label>Ulangi sandi baru</label>
            <input id="akunBaru2" type="password" autocomplete="new-password" minlength="8" required>
          </div>
          <button class="tombol tombol-utama" style="width:100%" type="submit">🔒 Perbarui Sandi</button>
        </form>
      </div>
      <div class="kaca">
        <h3 style="margin-bottom:14px">🛡 Praktik Aman</h3>
        <p style="color:var(--redup);font-size:.9rem;line-height:2">
          ✔ Sandi minimal 8 karakter, hindari tanggal lahir.<br>
          ✔ Jangan berbagi akun — masing-masing satu akun.<br>
          ✔ Keluar (✕ Keluar) setelah selesai bertugas.<br>
          ✔ Curigai tautan yang meniru almunawwaroh.web.id.<br>
          ✔ Data anak adalah amanah — hanya untuk kepentingan pendidikan.
        </p>
      </div>
    </div>
    <div class="kaca" id="kartu2fa" style="margin-top:22px">
      <p style="color:var(--redup)">Memuat status login berlapis…</p>
    </div>`;
}

// ============================================================
//      FASE 8 — LOGIN BERLAPIS 2FA (pengaturan akun staf)
// ============================================================
async function muat2fa() {
  const el = $("#kartu2fa");
  if (!el) return;
  try {
    const d = await api("2fa_status");
    el.innerHTML = `
      <div class="baris-atas">
        <h3 style="font-size:.98rem">🔐 Login Berlapis (2FA) — Verifikasi Dua Langkah</h3>
        <span class="pil ${d.aktif ? "pil-hijau" : "pil-kuning"}">${d.aktif ? "AKTIF" : "BELUM AKTIF"}</span>
      </div>
      <p style="font-size:.84rem;color:var(--redup);line-height:1.8;margin-bottom:14px">
        Dengan 2FA, sandi yang benar saja tidak cukup — orang lain harus juga memegang
        ponsel Anda untuk menghasilkan kode 6 digit yang berganti tiap 30 detik.
        ${d.aktif ? `Aktif di akun ini · kode cadangan tersisa: <b>${d.sisa_cadangan}/10</b>.` : "Sangat disarankan untuk akun kepala sekolah dan guru."}
      </p>
      ${d.aktif ? `
        <button class="tombol tombol-kaca tombol-mini" onclick="bukaMatikan2fa()">Matikan 2FA</button>` : `
        <button class="tombol tombol-utama" onclick="mulai2fa()">🔐 Aktifkan 2FA Sekarang</button>`}`;
  } catch (e) {
    el.innerHTML = `<p style="color:var(--redup);font-size:.85rem">Status 2FA tidak dapat dimuat (${esc(e.message)}).</p>`;
  }
}

async function mulai2fa() {
  try {
    const d = await api("2fa_mulai");
    bukaModal(`
      <h3>🔐 Langkah 1 dari 2 — Pasang di Ponsel</h3>
      <p class="sub">${esc(d.langkah || "")}</p>
      <div class="kaca" style="text-align:center;border-color:rgba(184,146,63,.5)">
        <p style="color:var(--redup);font-size:.76rem;margin-bottom:8px">KUNCI RAHASIA (ketik manual, tanpa spasi)</p>
        <b id="rahasia2fa" style="font-size:1.15rem;letter-spacing:.14em;color:var(--emerald);word-break:break-all">${esc(d.rahasia)}</b>
        <br><button class="tombol tombol-kaca tombol-mini" style="margin-top:12px" onclick="salinTeks('rahasia2fa')">📋 Salin Kunci</button>
      </div>
      <form onsubmit="return konfirmasi2fa(event)">
        <div class="kolom">
          <label>Masukkan kode 6 digit yang tampil di aplikasi *</label>
          <input id="kodeKonfirm2fa" inputmode="numeric" maxlength="6" required autofocus
            style="text-align:center;font-size:1.4rem;letter-spacing:.35em" placeholder="000000">
        </div>
        <button class="tombol tombol-utama" style="width:100%" type="submit">Verifikasi &amp; Aktifkan</button>
      </form>
      <p class="sub" style="font-size:.72rem;margin-top:10px">Waktu ponsel harus akurat (otomatis dari jaringan).
      Setelah aktif, Anda menerima 10 kode cadangan sekali pakai.</p>`);
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

async function konfirmasi2fa(ev) {
  ev.preventDefault();
  try {
    const d = await api("2fa_konfirmasi", { kode: $("#kodeKonfirm2fa").value.trim() });
    bukaModal(`
      <h3>🎉 2FA Aktif — Simpan Kode Cadangan</h3>
      <p class="sub">Sepuluh kode di bawah masing-masing <b>sekali pakai</b> untuk masuk bila
      ponsel tertinggal. Salin/tulis dan simpan di tempat aman.</p>
      <div class="kaca" style="text-align:center;border-color:rgba(11,111,96,.5)">
        <div id="daftarCadangan" style="font-family:monospace;font-size:1rem;line-height:2;color:var(--emerald)">
          ${d.cadangan.map((k) => esc(k)).join(" · ")}
        </div>
        <button class="tombol tombol-kaca tombol-mini" style="margin-top:12px" onclick="salinTeks('daftarCadangan')">📋 Salin Semua</button>
      </div>
      <button class="tombol tombol-utama" style="width:100%" onclick="tutupModal();renderAkun()">Sudah Kusimpan — Selesai</button>`);
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

function bukaMatikan2fa() {
  bukaModal(`
    <h3>⚠ Matikan 2FA?</h3>
    <p class="sub">Masuk memerlukan konfirmasi ganda: sandi akun + kode authenticator yang berlaku.</p>
    <form onsubmit="return matikan2fa(event)">
      <div class="kolom"><label>Sandi akun</label><input id="m2faSandi" type="password" required></div>
      <div class="kolom"><label>Kode authenticator sekarang</label><input id="m2faKode" inputmode="numeric" maxlength="6" required></div>
      <button class="tombol tombol-status alpha" style="width:100%" type="submit">Matikan 2FA</button>
    </form>
    <button class="tombol tombol-kaca tombol-mini" style="width:100%;margin-top:12px" onclick="tutupModal()">Batal</button>`);
}

async function matikan2fa(ev) {
  ev.preventDefault();
  try {
    await api("2fa_matikan", { sandi: $("#m2faSandi").value, kode: $("#m2faKode").value.trim() });
    tutupModal();
    toast("2FA dimatikan — pertimbangkan mengaktifkan kembali 🔓");
    renderAkun();
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

/** Salin teks elemen ke papan klip (fallback manual bila API tak tersedia). */
function salinTeks(idElemen) {
  const el = document.getElementById(idElemen);
  if (!el) return;
  const t = el.textContent.trim();
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(t).then(() => toast("Disalin ke papan klip 📋"), () => toast("Teks: " + t));
  } else {
    toast("Salin manual: " + t);
  }
}

async function ubahSandi(ev) {
  ev.preventDefault();
  if ($("#akunBaru").value !== $("#akunBaru2").value) {
    toast("Sandi baru dan ulangannya belum sama.", true);
    return false;
  }
  try {
    await api("ubah_sandi", { sandi_lama: $("#akunLama").value, sandi_baru: $("#akunBaru").value });
    toast("Sandi diperbarui — jazaakumullah khairan 🔒");
    renderAkun();
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

async function simpanObservasi(ev) {
  ev.preventDefault();
  try {
    await api("simpan_observasi", {
      siswa_id: $("#obsSiswa").value,
      dimensi: $("#obsDimensi").value,
      catatan: $("#obsCatatan").value,
      bintang: parseInt($("#obsBintang").value, 10),
      capaian: $("#obsCapaian") ? $("#obsCapaian").value : "",
      tindak_lanjut: $("#obsTindak") ? $("#obsTindak").value : "",
    });
    toast("Observasi tersimpan — tercatat di portofolio & rapor Ananda 🤍");
    guruData = await api("data_guru");
    renderGuruTab();
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

async function simpanPengumuman(ev) {
  ev.preventDefault();
  try {
    await api("simpan_pengumuman", {
      judul: $("#pnJudul").value, isi: $("#pnIsi").value,
      audiens: $("#pnAudiens").value, prioritas: $("#pnPrioritas").value,
    });
    toast("Pengumuman terkirim 📣");
    guruData = await api("data_guru");
    renderGuruTab();
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

// ============================================================
//         FASE 3 — RPPH MINGGUAN (Zona Guru Produktif)
// ============================================================
const HARI_RPPH = ["", "Senin", "Selasa", "Rabu", "Kamis", "Jumat"];
const CAPAIAN_WARNA = { BB: "pil-merah", MB: "pil-kuning", BSH: "pil-biru", BSB: "pil-hijau" };

function pilCapaian(kode) {
  return kode ? `<span class="pil ${CAPAIAN_WARNA[kode] || "pil-biru"}">${kode}</span>` : '<span class="pil" style="opacity:.55">—</span>';
}
function pilCapaianPanjang(kode) {
  const c = (guruData.capaian || []).find((x) => x.kode === kode);
  return kode ? `<span class="pil ${CAPAIAN_WARNA[kode] || "pil-biru"}" title="${esc(c ? c.label : "")}">${kode} · ${esc(c ? c.label : "")}</span>` : '<span class="pil" style="opacity:.55">belum diamati</span>';
}

/** RPPH milik minggu berjalan (untuk KPI beranda). */
function rpphMingguIni(d) {
  return (d.rppm || []).filter((r) => r.minggu_mulai === (d.senin_ini || ""));
}

function formatISO(t) {
  return `${t.getFullYear()}-${String(t.getMonth() + 1).padStart(2, "0")}-${String(t.getDate()).padStart(2, "0")}`;
}
function tambahHariJS(iso, n) {
  const t = new Date(iso + "T00:00:00");
  t.setDate(t.getDate() + n);
  return formatISO(t);
}
function tanggalPendek(iso) {
  const t = new Date(iso + "T00:00:00");
  if (isNaN(t)) return iso;
  return `${t.getDate()} ${NAMA_BULAN[t.getMonth() + 1]} ${t.getFullYear()}`;
}
function semesterJS() { return new Date().getMonth() + 1 >= 7 ? 1 : 2; }

function rppmBaru() {
  const d = guruData;
  return {
    id: "",
    kelompok: "A",
    semester: String(semesterJS()),
    tahun_ajaran: d.tahun_ajaran || "2026/2027",
    tema: "",
    sub_tema: "",
    minggu_mulai: tambahHariJS(d.senin_ini || d.hari_ini, 7),
    catatan: "",
    status: "DRAF",
    hari: { 1: hariBaruRpph(), 2: hariBaruRpph(), 3: hariBaruRpph(), 4: hariBaruRpph(), 5: hariBaruRpph() },
  };
}
function hariBaruRpph() {
  return {
    pembuka: "Lingkaran pagi: salam, doa bersama, lagu ceria, dan berkenalan dengan tema.",
    inti: [],
    istirahat: "Snack sehat, bermain bebas di halaman, ke toilet bergantian.",
    penutup: "Refleksi kegiatan hari ini, doa pulang, dan bersalaman.",
  };
}

function renderRpphTab() {
  if (rppmEdit) renderRpphEditor();
  else renderRpphDaftar();
}

function renderRpphDaftar() {
  const d = guruData;
  const w = $("#guruKonten");
  if (!w) return;
  const daftar = d.rppm || [];
  const mingguIni = rpphMingguIni(d);
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Fase 3 · Zona Guru Produktif</span>
      <h2>🗓 RPPH Mingguan</h2>
      <p>Rencana kegiatan harian Senin–Jumat per tema — tersimpan rapi, siap dicetak, dan tinggal disalin untuk minggu berikutnya.</p>
    </div>
    <div class="grid-2" style="margin-bottom:22px">
      <div class="kaca spektrum" style="display:flex;gap:16px;align-items:center;flex-wrap:wrap">
        <div style="flex:1;min-width:220px">
          <h3 style="font-size:.95rem;margin-bottom:6px">Minggu ini (${tanggalPendek(d.senin_ini || d.hari_ini)})</h3>
          ${mingguIni.length
            ? `<p style="color:var(--redup);font-size:.85rem">${mingguIni.map((r) => `<span class="pil ${r.status === "FINAL" ? "pil-hijau" : "pil-kuning"}">${esc(r.tema)} · ${r.status}</span>`).join(" ")}</p>`
            : `<p style="color:var(--redup);font-size:.85rem">Belum ada RPPH untuk minggu ini — ayo susun sekarang.</p>`}
        </div>
        <button class="tombol tombol-utama tombol-mini" onclick="bukaEditorBaru()">➕ Susun Minggu Baru</button>
      </div>
      <div class="kaca" style="background:rgba(36,120,138,.06)">
        <p style="font-size:.82rem;color:var(--redup);line-height:1.8">
          💡 <b style="color:var(--teks)">Irama harian RA:</b> pembuka ±10′ · kegiatan inti ±60′ (bermain terpusat)
          · istirahat ±30′ · penutup ±15′. Kaitkan tiap kegiatan dengan dimensi STPPA agar
          observasi dan rapor semester menyusun sendiri.
        </p>
      </div>
    </div>
    ${daftar.length ? daftar.map((r) => kartuRppm(r)).join("")
      : `<div class="kaca" style="text-align:center;padding:34px"><p style="color:var(--redup)">Belum ada RPPH tersimpan. Tekan <b>Susun Minggu Baru</b> untuk memulai.</p></div>`}`;
}

function kartuRppm(r) {
  const d = guruData;
  const final = r.status === "FINAL";
  return `
    <div class="langkah-baris rppm-kartu">
      <span class="no">🗓</span>
      <div class="isi">
        <b>${esc(r.tema)} ${r.sub_tema ? `— ${esc(r.sub_tema)}` : ""}</b>
        <p>${tanggalPendek(r.minggu_mulai)} s.d. ${tanggalPendek(r.minggu_selesai)} · ${r.hari_terisi}/5 hari terisi · ${esc(r.penulis)}</p>
        <p style="margin-top:4px">
          <span class="pil ${r.kelompok === "A" ? "pil-hijau" : "pil-biru"}">Kelompok ${esc(r.kelompok)}</span>
          <span class="pil pil-ungu">Sem. ${esc(r.semester)} · ${esc(r.tahun_ajaran)}</span>
        </p>
      </div>
      <div class="meta">
        <span class="pil ${final ? "pil-hijau" : "pil-kuning"}">${esc(r.status)}</span>
        <span class="tgl">📅 ${tanggalPendek(r.minggu_mulai)}</span>
        <div class="rppm-aksi">
          <button class="tombol-status hadir" onclick="bukaEditorRppm('${esc(r.id)}')">✎ Sunting</button>
          <button class="tombol-status izin" onclick="cetakRppm('${esc(r.id)}')">🖨 Cetak</button>
          <button class="tombol-status ${final ? "alpha" : "hadir"}" onclick="toggleFinalRppm('${esc(r.id)}','${final ? "DRAF" : "FINAL"}')">${final ? "↩ Buka" : "✓ Final"}</button>
          <button class="tombol-status sakit" onclick="salinRppm('${esc(r.id)}')">⧉ Salin</button>
          <button class="tombol-status alpha" onclick="hapusRppm('${esc(r.id)}')">✕</button>
        </div>
      </div>
    </div>`;
}

function renderRpphEditor() {
  const e = rppmEdit;
  const w = $("#guruKonten");
  if (!w || !e) return;
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">${e.id ? "Sunting RPPH" : "RPPH Baru"}</span>
      <h2>🗓 ${esc(e.tema || "Tema minggu belum diisi")}</h2>
    </div>
    <div class="kaca spektrum" style="margin-bottom:18px">
      <datalist id="metodeRpph">${["Bermain bebas", "Bermain terbimbing", "Eksplorasi", "Bercerita", "Demonstrasi", "Praktik langsung", "Proyek kelompok", "Bernyanyi & gerak"].map((m) => `<option value="${m}">`).join("")}</datalist>
      <div class="grid-2">
        <div class="kolom"><label>Kelompok usia</label>
          <select onchange="rppmEdit.kelompok=this.value">
            <option value="A" ${e.kelompok === "A" ? "selected" : ""}>A — Kelas Anggur (4–5 th)</option>
            <option value="B" ${e.kelompok === "B" ? "selected" : ""}>B — Kelas Melon (5–6 th)</option>
          </select></div>
        <div class="kolom"><label>Semester</label>
          <select onchange="rppmEdit.semester=this.value">
            <option value="1" ${e.semester === "1" ? "selected" : ""}>1 — Juli s.d. Desember</option>
            <option value="2" ${e.semester === "2" ? "selected" : ""}>2 — Januari s.d. Juni</option>
          </select></div>
        <div class="kolom"><label>Tahun ajaran</label>
          <input value="${esc(e.tahun_ajaran)}" placeholder="2026/2027" oninput="rppmEdit.tahun_ajaran=this.value"></div>
        <div class="kolom"><label>Senin minggu</label>
          <input type="date" value="${esc(e.minggu_mulai)}" onchange="ubahMingguRppm(this.value)"></div>
        <div class="kolom"><label>Tema</label>
          <input value="${esc(e.tema)}" placeholder="Contoh: Diriku" oninput="rppmEdit.tema=this.value"></div>
        <div class="kolom"><label>Sub tema</label>
          <input value="${esc(e.sub_tema)}" placeholder="Contoh: Anggota Tubuhku" oninput="rppmEdit.sub_tema=this.value"></div>
      </div>
      <div class="kolom"><label>Catatan minggu (opsional)</label>
        <textarea rows="2" oninput="rppmEdit.catatan=this.value" placeholder="Misal: fokus penguatan adab makan untuk beberapa Ananda…">${esc(e.catatan)}</textarea></div>
    </div>
    ${[1, 2, 3, 4, 5].map((h) => kartuHariRpph(h)).join("")}
    <div class="baris-atas" style="margin-top:24px">
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button class="tombol tombol-kaca tombol-mini" onclick="tutupEditorRppm()">← Daftar</button>
        ${e.id ? `<button class="tombol tombol-kaca tombol-mini" onclick="cetakRppm('${esc(e.id)}')">🖨 Cetak</button>` : ""}
        <button class="tombol tombol-kaca tombol-mini" onclick="simpanRppm(false)">💾 Simpan Draf</button>
        <button class="tombol tombol-utama tombol-mini" onclick="simpanRppm(true)">✅ Finalisasi</button>
      </div>
      <span class="pil ${e.status === "FINAL" ? "pil-hijau" : "pil-kuning"}">${esc(e.status || "DRAF")}</span>
    </div>`;
}

function kartuHariRpph(h) {
  const e = rppmEdit;
  const hari = e.hari[h];
  const tgl = tanggalPendek(tambahHariJS(e.minggu_mulai, h - 1));
  return `
    <div class="kaca rpph-hari">
      <div class="baris-atas">
        <h3 style="font-size:.98rem">📅 ${HARI_RPPH[h]} <span class="rpph-tgl">${esc(tgl)}</span></h3>
        <span class="pil pil-ungu">${hari.inti.length} kegiatan inti</span>
      </div>
      <div class="kolom"><label>Kegiatan pembuka — ±10 menit</label>
        <textarea rows="2" oninput="rppmEdit.hari[${h}].pembuka=this.value">${esc(hari.pembuka)}</textarea></div>
      <div class="kolom" style="margin-bottom:8px"><label>Kegiatan inti — ±60 menit</label></div>
      ${hari.inti.map((k, i) => kartuKegiatanRpph(h, i)).join("")}
      <button class="tombol tombol-kaca tombol-mini" ${hari.inti.length >= 5 ? "disabled" : ""} onclick="tambahKegiatanRpph(${h})">➕ Tambah Kegiatan</button>
      <div class="grid-2" style="margin-top:14px">
        <div class="kolom"><label>Istirahat — ±30 menit</label>
          <input value="${esc(hari.istirahat)}" oninput="rppmEdit.hari[${h}].istirahat=this.value"></div>
        <div class="kolom"><label>Kegiatan penutup — ±15 menit</label>
          <input value="${esc(hari.penutup)}" oninput="rppmEdit.hari[${h}].penutup=this.value"></div>
      </div>
    </div>`;
}

function kartuKegiatanRpph(h, i) {
  const k = rppmEdit.hari[h].inti[i];
  return `
    <div class="kegiatan-kartu">
      <div class="kolom"><label>Kegiatan ${i + 1}</label>
        <input value="${esc(k.nama)}" oninput="rppmEdit.hari[${h}].inti[${i}].nama=this.value" placeholder="Contoh: Menyusun balok menjadi menara tinggi"></div>
      <div class="kegiatan-grid">
        <div class="kolom"><label>Dimensi STPPA</label>
          <select onchange="rppmEdit.hari[${h}].inti[${i}].dimensi=this.value">
            <option value="">— pilih —</option>
            ${(guruData.dimensi || []).map((x) => `<option ${k.dimensi === x ? "selected" : ""}>${esc(x)}</option>`).join("")}
          </select></div>
        <div class="kolom"><label>Metode</label>
          <input list="metodeRpph" value="${esc(k.metode)}" oninput="rppmEdit.hari[${h}].inti[${i}].metode=this.value" placeholder="Bermain terbimbing…"></div>
        <div class="kolom"><label>Menit</label>
          <input type="number" min="5" max="90" value="${k.menit || ""}" oninput="rppmEdit.hari[${h}].inti[${i}].menit=parseInt(this.value,10)||0"></div>
      </div>
      <div class="kolom"><label>Media / alat</label>
        <div style="display:flex;gap:8px">
          <input style="flex:1" value="${esc(k.media)}" oninput="rppmEdit.hari[${h}].inti[${i}].media=this.value" placeholder="Balok, kartu gambar, adonan…">
          <button class="tombol-status alpha" title="Hapus kegiatan" onclick="hapusKegiatanRpph(${h},${i})">✕</button>
        </div></div>
    </div>`;
}

function ubahMingguRppm(v) {
  if (!v) return;
  rppmEdit.minggu_mulai = v;
  renderRpphEditor();
}
function tambahKegiatanRpph(h) {
  rppmEdit.hari[h].inti.push({ nama: "", dimensi: "", metode: "", media: "", menit: 20 });
  renderRpphEditor();
}
function hapusKegiatanRpph(h, i) {  // v1.4.0: nama fungsi diselaraskan dengan tombol (bug Fase 3)
  rppmEdit.hari[h].inti.splice(i, 1);
  renderRpphEditor();
}
function tutupEditorRppm() {
  rppmEdit = null;
  renderRpphTab();
}
function bukaEditorBaru() {
  rppmEdit = rppmBaru();
  renderRpphTab();
}

async function bukaEditorRppm(id) {
  try {
    const d = await api("detail_rppm", { id });
    const r = d.rppm;
    rppmEdit = {
      id: r.id, kelompok: r.kelompok, semester: String(r.semester), tahun_ajaran: r.tahun_ajaran,
      tema: r.tema, sub_tema: r.sub_tema || "", minggu_mulai: r.minggu_mulai, catatan: r.catatan || "",
      status: r.status,
      hari: {},
    };
    for (let h = 1; h <= 5; h++) {
      const x = d.hari[h];
      rppmEdit.hari[h] = x
        ? { pembuka: x.pembuka || "", inti: (x.inti || []).map((k) => ({
            nama: k.nama || "", dimensi: k.dimensi || "", metode: k.metode || "", media: k.media || "", menit: +k.menit || 0,
          })), istirahat: x.istirahat || "", penutup: x.penutup || "" }
        : hariBaruRpph();
    }
    renderRpphTab();
  } catch (e) { toast(esc(e.message), true); }
}

async function simpanRppm(final) {
  const e = rppmEdit;
  if (!e) return;
  if (!e.tema.trim()) { toast("Tema minggu wajib diisi.", true); return; }
  if (!/^\d{4}\/\d{4}$/.test(e.tahun_ajaran.trim())) { toast("Format tahun ajaran: 2026/2027", true); return; }
  const body = {
    id: e.id, kelompok: e.kelompok, semester: e.semester, tahun_ajaran: e.tahun_ajaran.trim(),
    tema: e.tema, sub_tema: e.sub_tema, minggu_mulai: e.minggu_mulai, catatan: e.catatan,
    hari: [1, 2, 3, 4, 5].map((h) => ({
      hari: h,
      pembuka: e.hari[h].pembuka,
      inti: e.hari[h].inti.filter((k) => k.nama.trim() !== ""),
      istirahat: e.hari[h].istirahat,
      penutup: e.hari[h].penutup,
    })),
  };
  if (final) body.status = "FINAL";
  try {
    const d = await api("simpan_rppm", body);
    toast(final ? "RPPH difinalisasi — RPPH FINAL terkunci sunting, buka kembali bila perlu." : "Draf RPPH tersimpan 💾");
    rppmEdit = null;
    guruData = await api("data_guru");
    renderGuruTab();
  } catch (e2) { toast(esc(e2.message), true); }
}

async function toggleFinalRppm(id, status) {
  try {
    await api("final_rppm", { id, status });
    toast(status === "FINAL" ? "RPPH difinalisasi ✅" : "RPPH dibuka kembali menjadi draf.");
    guruData = await api("data_guru");
    renderRpphTab();
  } catch (e) { toast(esc(e.message), true); }
}

async function salinRppm(id) {
  try {
    const d = await api("salin_rppm", { id });
    toast(`RPPH disalin untuk minggu ${tanggalPendek(d.minggu_mulai)} — silakan disunting 🗓`);
    guruData = await api("data_guru");
    renderRpphTab();
  } catch (e) { toast(esc(e.message), true); }
}

async function hapusRppm(id) {
  if (!confirm("Hapus RPPH minggu ini beserta seluruh kegiatannya? Tindakan ini tidak bisa dibatalkan.")) return;
  try {
    await api("hapus_rppm", { id });
    toast("RPPH dihapus.");
    guruData = await api("data_guru");
    renderRpphTab();
  } catch (e) { toast(esc(e.message), true); }
}

async function cetakRppm(id) {
  try {
    const d = await api("detail_rppm", { id });
    bukaModal(dokumenRpphHtml(d) + `
      <div style="display:flex;gap:10px;margin-top:16px">
        <button class="tombol tombol-utama" style="flex:1" onclick="cetakDokumen()">🖨 Cetak / Simpan PDF</button>
        <button class="tombol tombol-kaca" style="flex:1" onclick="tutupModal()">Tutup</button>
      </div>`);
    const kotak = document.querySelector(".modal-kotak");
    if (kotak) kotak.classList.add("modal-dokumen");
  } catch (e) { toast(esc(e.message), true); }
}

function cetakDokumen() {
  document.body.classList.add("mode-cetak");
  window.print();
  setTimeout(() => document.body.classList.remove("mode-cetak"), 800);
}

function dokumenRpphHtml(d) {
  const r = d.rppm;
  return `
  <div class="dokumen" id="dokCetak">
    <p class="dok-sekolah">RAUDHATUL ATHFAL AL-MUNAWWAROH</p>
    <p class="dok-alamat">Kampung Gunung Guntur, Desa Padasuka, Kec. Sukarame, Kab. Tasikmalaya · almunawwaroh.web.id</p>
    <h3 class="dok-judul">RENCANA PELAKSANAAN PEMBELAJARAN HARIAN (RPPH) — MINGGUAN</h3>
    <table class="dok-tabel dok-identitas">
      <tr><td>Kelompok</td><td>: ${esc(r.kelompok)} (${r.kelompok === "A" ? "Anggur" : "Melon"})</td><td>Semester</td><td>: ${esc(String(r.semester))} · ${esc(r.tahun_ajaran)}</td></tr>
      <tr><td>Minggu</td><td>: ${tanggalPendek(r.minggu_mulai)} s.d. ${tanggalPendek(r.minggu_selesai)}</td><td>Penyusun</td><td>: ${esc(r.penulis)}</td></tr>
      <tr><td>Tema</td><td>: ${esc(r.tema)}</td><td>Sub Tema</td><td>: ${esc(r.sub_tema || "—")}</td></tr>
    </table>
    ${[1, 2, 3, 4, 5].map((h) => {
      const x = d.hari[h];
      if (!x) return "";
      return `
      <div class="dok-hari">
        <div class="dok-hari-judul">${HARI_RPPH[h]} · ${tanggal(x.tanggal, false)}</div>
        <table class="dok-tabel">
          <tr><th style="width:130px">Kegiatan Pembuka<br><small>± 10 menit</small></th><td>${esc(x.pembuka || "—")}</td></tr>
          <tr><th>Kegiatan Inti<br><small>± 60 menit</small></th><td>${(x.inti || []).length ? x.inti.map((k) => `
            <div class="dok-kegiatan">
              <b>${esc(k.nama)}</b>${k.menit ? ` <span class="dok-menit">${k.menit} menit</span>` : ""}
              ${k.dimensi ? `<span class="dok-dim">${esc(k.dimensi)}</span>` : ""}
              ${k.metode ? `<span class="dok-dim">Metode: ${esc(k.metode)}</span>` : ""}
              ${k.media ? `<span class="dok-dim">Media: ${esc(k.media)}</span>` : ""}
            </div>`).join("") : "—"}</td></tr>
          <tr><th>Istirahat<br><small>± 30 menit</small></th><td>${esc(x.istirahat || "—")}</td></tr>
          <tr><th>Kegiatan Penutup<br><small>± 15 menit</small></th><td>${esc(x.penutup || "—")}</td></tr>
        </table>
      </div>`;
    }).join("")}
    ${r.catatan ? `<p class="dok-catatan"><b>Catatan minggu:</b> ${esc(r.catatan)}</p>` : ""}
    <div class="dok-ttd">
      <div><p class="dok-kecil">Guru Kelas</p><p class="dok-nama-ttd">${esc(r.penulis)}</p></div>
      <div><p class="dok-kecil">Tasikmalaya, ${tanggal(r.minggu_selesai)}</p><p class="dok-nama-ttd">Hj. Euis Komariah, S.Pd.AUD</p><p class="dok-kecil">Kepala RA AL-MUNAWWAROH</p></div>
    </div>
    <p class="dok-credit">Design by Digiman.id — PT Digital Bisnis Manajemen · Licensing by PT Top Konsultan Internasional · Hosting & Domain by Juragan Website</p>
  </div>`;
}

// ============================================================
//      FASE 3 — PORTOFOLIO OBSERVASI (Zona Guru Produktif)
// ============================================================
async function renderPortofolioTab() {
  const d = guruData;
  const w = $("#guruKonten");
  if (!w) return;
  if (!portoSiswaId && d.siswa.length) portoSiswaId = d.siswa[0].id;
  const daftar = d.siswa.filter((s) => portoKelas === "semua" || s.kelas === portoKelas);
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Fase 3 · Zona Guru Produktif</span>
      <h2>🗂 Portofolio Observasi</h2>
      <p>Satu layar memuat seluruh catatan perkembangan Ananda — capaian STPPA, jejak observasi, karya, dan prestasi.</p>
    </div>
    <div class="grid-2 porto-grid">
      <div class="kaca">
        <div class="saring" style="margin-bottom:12px">
          ${["semua", "Anggur", "Melon"].map((k) => `<button class="${portoKelas === k ? "aktif" : ""}" onclick="gantiPortoKelas('${k}')">${k === "semua" ? "Semua Kelas" : k}</button>`).join("")}
        </div>
        <div class="tabel-gulir porto-daftar" style="max-height:600px">
          ${daftar.length ? daftar.map((s) => `
          <button class="porto-siswa ${s.id === portoSiswaId ? "aktif" : ""}" data-id="${esc(s.id)}" onclick="pilihPortoSiswa('${esc(s.id)}')">
            <span class="emo">${esc(s.emoji)}</span>
            <span class="info"><b>${esc(s.nama)}</b><span>Kelas ${esc(s.kelas)} · ⭐ ${s.bintang}</span></span>
          </button>`).join("") : `<p style="color:var(--redup);padding:20px;font-size:.85rem">Tidak ada murid pada filter ini.</p>`}
        </div>
      </div>
      <div id="portoDetail">
        <div class="kaca" style="text-align:center;padding:34px;color:var(--redup)">Memuat portofolio…</div>
      </div>
    </div>`;
  muatPortofolio();
}

function gantiPortoKelas(k) {
  portoKelas = k;
  renderPortofolioTab();
}

async function pilihPortoSiswa(id) {
  portoSiswaId = id;
  $$(".porto-siswa").forEach((b) => b.classList.toggle("aktif", b.dataset.id === id));
  muatPortofolio();
}

async function muatPortofolio() {
  const wadah = $("#portoDetail");
  if (!wadah || !portoSiswaId) return;
  try {
    portoData = await api("portfolio_siswa", { siswa_id: portoSiswaId });
    renderPortoDetail();
  } catch (e) {
    wadah.innerHTML = `<div class="kaca" style="padding:26px;text-align:center"><p style="color:var(--coral)">${esc(e.message)}</p></div>`;
  }
}

function renderPortoDetail() {
  const p = portoData;
  const wadah = $("#portoDetail");
  if (!wadah || !p) return;
  const cap = p.capaian || {};
  wadah.innerHTML = `
    <div class="kaca spektrum porto-kepala">
      <div class="doa-baris" style="border:0;background:transparent;padding:0;margin-bottom:14px">
        <span style="font-size:2.4rem">${esc(p.profil.emoji)}</span>
        <div class="info">
          <b style="font-size:1.05rem">${esc(p.profil.nama)}</b>
          <span>Kelas ${esc(p.profil.kelas)} · Kelompok ${esc(p.profil.kelompok)} · Wali: ${esc(p.profil.wali || "—")}</span>
        </div>
        <div style="text-align:right">
          <div style="font-size:1.5rem">${esc(p.profil.level ? p.profil.level.emoji : "⭐")}</div>
          <b style="color:var(--amber)">⭐ ${p.profil.bintang}</b>
        </div>
      </div>
      <div class="kpi-grid" style="margin-bottom:0">
        <div class="kpi" style="background:transparent;border:0;padding:6px"><span class="ikon">✅</span><b>${p.kehadiran.persen}%</b><span>Hadir (Sem. ${esc(p.semester)})</span></div>
        <div class="kpi" style="background:transparent;border:0;padding:6px"><span class="ikon">📓</span><b>${(p.observasi || []).length}</b><span>Catatan Observasi</span></div>
        <div class="kpi" style="background:transparent;border:0;padding:6px"><span class="ikon">🎨</span><b>${(p.karya || []).length}</b><span>Karya</span></div>
        <div class="kpi" style="background:transparent;border:0;padding:6px"><span class="ikon">🏅</span><b>${(p.prestasi || []).length}</b><span>Prestasi</span></div>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:14px">
        <button class="tombol tombol-utama tombol-mini" onclick="guruPindah('observasi')">✎ Tulis Observasi Baru</button>
        <button class="tombol tombol-kaca tombol-mini" onclick="cetakPortofolio()">🖨 Cetak Portofolio</button>
      </div>
    </div>
    <div class="kaca" style="margin-top:16px">
      <h3 style="margin-bottom:14px">📊 Capaian STPPA — Semester ${esc(p.semester)} ${esc(p.tahun_ajaran)}</h3>
      ${(guruData.dimensi || []).map((dmin) => {
        const c = cap[dmin] || { mode: null, sebaran: {}, jumlah: 0 };
        return `
        <div class="porto-cap-baris">
          <b>${esc(dmin)}</b>
          <div class="porto-cap-tengah">
            ${pilCapaianPanjang(c.mode)}
            <span class="porto-sebaran">${Object.entries(c.sebaran || {}).map(([k, n]) => `${k}:${n}`).join(" · ") || "belum ada data"}</span>
          </div>
          <span class="pil ${c.jumlah ? "pil-biru" : ""}" style="${c.jumlah ? "" : "opacity:.55"}">${c.jumlah} catatan</span>
        </div>`;
      }).join("")}
      <p style="font-size:.72rem;color:var(--redup);margin-top:12px">Keterangan: BB = Belum Berkembang · MB = Mulai Berkembang · BSH = Berkembang Sesuai Harapan · BSB = Berkembang Sangat Baik. Level dihitung dari catatan capaian terbanyak semester ini.</p>
    </div>
    <div class="kaca" style="margin-top:16px">
      <h3 style="margin-bottom:14px">📓 Jejak Observasi</h3>
      <div class="tabel-gulir" style="max-height:460px">
        ${(p.observasi || []).length ? p.observasi.map((o) => `
        <div class="porto-tl-item">
          <div class="porto-tl-tgl">${tanggal(o.tanggal, false)} ${o.capaian ? pilCapaian(o.capaian) : ""}</div>
          <div class="porto-tl-isi">
            <span class="pil pil-ungu">${esc(o.dimensi)}</span>
            <p>${esc(o.catatan)}</p>
            ${o.tindak_lanjut ? `<p class="porto-tindak">↪ Tindak lanjut: ${esc(o.tindak_lanjut)}</p>` : ""}
            <span class="ket">✍ ${esc(o.penulis)}${o.bintang ? " · " + "⭐".repeat(Math.min(o.bintang, 5)) : ""}</span>
          </div>
        </div>`).join("") : `<p style="color:var(--redup);padding:16px;font-size:.88rem">Belum ada catatan observasi untuk Ananda ini semester berjalan.</p>`}
      </div>
    </div>
    ${(p.karya || []).length || (p.prestasi || []).length ? `
    <div class="grid-2" style="margin-top:16px">
      ${(p.karya || []).length ? `
      <div class="kaca">
        <h3 style="margin-bottom:12px">🎨 Karya Ananda</h3>
        ${p.karya.map((k) => `
        <div class="kartu-karya">
          <span class="em">${esc(k.emoji)}</span>
          <div class="info"><b>${esc(k.judul)}</b>
            <span class="ket">${tanggal(k.tanggal, false)} · ${k.status === "DISETUJUI" ? "✅ terbit" : k.status === "MENUNGGU" ? "⏳ dicek" : "💌 coba lagi"}</span></div>
        </div>`).join("")}
      </div>` : ""}
      ${(p.prestasi || []).length ? `
      <div class="kaca">
        <h3 style="margin-bottom:12px">🏅 Prestasi</h3>
        ${p.prestasi.map((x) => `
        <div class="doa-baris">
          <span style="font-size:1.5rem">${esc(x.emoji)}</span>
          <div class="info"><b>${esc(x.judul)}</b><span>${tanggal(x.tanggal, false)}</span></div>
        </div>`).join("")}
      </div>` : ""}
    </div>` : ""}`;
}

async function cetakPortofolio() {
  if (!portoData) return;
  const p = portoData;
  bukaModal(dokumenPortofolioHtml(p) + `
    <div style="display:flex;gap:10px;margin-top:16px">
      <button class="tombol tombol-utama" style="flex:1" onclick="cetakDokumen()">🖨 Cetak / Simpan PDF</button>
      <button class="tombol tombol-kaca" style="flex:1" onclick="tutupModal()">Tutup</button>
    </div>`);
  const kotak = document.querySelector(".modal-kotak");
  if (kotak) kotak.classList.add("modal-dokumen");
}

function dokumenPortofolioHtml(p) {
  return `
  <div class="dokumen" id="dokCetak">
    <p class="dok-sekolah">RAUDHATUL ATHFAL AL-MUNAWWAROH</p>
    <p class="dok-alamat">Kampung Gunung Guntur, Desa Padasuka, Kec. Sukarame, Kab. Tasikmalaya · almunawwaroh.web.id</p>
    <h3 class="dok-judul">PORTOFOLIO PERKEMBANGAN MURID — SEMESTER ${esc(p.semester)} · ${esc(p.tahun_ajaran)}</h3>
    <table class="dok-tabel dok-identitas">
      <tr><td>Nama</td><td>: ${esc(p.profil.nama)}</td><td>Kelas</td><td>: ${esc(p.profil.kelas)} (Kelompok ${esc(p.profil.kelompok)})</td></tr>
      <tr><td>Wali</td><td>: ${esc(p.profil.wali || "—")}</td><td>Bintang</td><td>: ⭐ ${p.profil.bintang}</td></tr>
      <tr><td>Kehadiran</td><td>: ${p.kehadiran.HADIR}/${p.kehadiran.total} hari (${p.kehadiran.persen}%)</td><td>Observasi</td><td>: ${(p.observasi || []).length} catatan</td></tr>
    </table>
    <div class="dok-hari"><div class="dok-hari-judul">Ringkasan Capaian STPPA</div>
      <table class="dok-tabel">
        <tr><th style="width:170px">Dimensi</th><th style="width:60px">Capaian</th><th>Catatan Guru</th></tr>
        ${(guruData.dimensi || []).map((dmin) => {
          const c = (p.capaian || {})[dmin] || { mode: null };
          const narasi = (p.observasi || []).find((o) => o.dimensi === dmin);
          return `<tr><td>${esc(dmin)}</td><td>${c.mode || "—"}</td><td>${narasi ? esc(narasi.catatan) : "—"}</td></tr>`;
        }).join("")}
      </table>
    </div>
    <div class="dok-hari"><div class="dok-hari-judul">Jejak Observasi</div>
      <table class="dok-tabel">
        <tr><th style="width:90px">Tanggal</th><th style="width:130px">Dimensi</th><th style="width:44px">Cap.</th><th>Catatan</th></tr>
        ${(p.observasi || []).slice(0, 30).map((o) => `
          <tr><td>${tanggal(o.tanggal, false)}</td><td>${esc(o.dimensi)}</td><td>${o.capaian || "—"}</td><td>${esc(o.catatan)}</td></tr>`).join("") || '<tr><td colspan="4">Belum ada catatan.</td></tr>'}
      </table>
    </div>
    <div class="dok-ttd">
      <div><p class="dok-kecil">Guru Kelas</p><p class="dok-nama-ttd">${esc(guruData.guru.nama)}</p></div>
      <div><p class="dok-kecil">Tasikmalaya, ${tanggal(guruData.hari_ini)}</p><p class="dok-nama-ttd">Hj. Euis Komariah, S.Pd.AUD</p><p class="dok-kecil">Kepala RA AL-MUNAWWAROH</p></div>
    </div>
    <p class="dok-credit">Design by Digiman.id — PT Digital Bisnis Manajemen · Licensing by PT Top Konsultan Internasional · Hosting & Domain by Juragan Website</p>
  </div>`;
}

// ============================================================
//      FASE 3 — RAPOR SEMESTER (Zona Guru Produktif)
// ============================================================
let raporEditCtx = null;   // { siswa_id, semester, tahun_ajaran, laporan_id }

function renderRaporTab() {
  const d = guruData;
  const w = $("#guruKonten");
  if (!w) return;
  if (raporSemester === null) raporSemester = String(semesterJS());
  if (!raporTahun) raporTahun = d.tahun_ajaran || "2026/2027";
  const siswa = d.siswa.filter((s) => raporKelas === "semua" || s.kelas === raporKelas);
  const lmap = {};
  (d.laporan || []).forEach((l) => { lmap[l.siswa_id + "|" + l.semester + "|" + l.tahun_ajaran] = l; });
  const terbit = (d.laporan || []).filter((l) => l.tahun_ajaran === raporTahun && String(l.semester) === String(raporSemester) && l.status === "TERBIT").length;
  const tersusun = (d.laporan || []).filter((l) => l.tahun_ajaran === raporTahun && String(l.semester) === String(raporSemester)).length;
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Fase 3 · Zona Guru Produktif</span>
      <h2>📊 Laporan Perkembangan Semester</h2>
      <p>Evaluasi 6 dimensi STPPA dan kehadiran disusun otomatis dari data sekolah — guru menyunting narasi, lalu menerbitkan.</p>
    </div>
    <div class="kaca spektrum" style="margin-bottom:18px">
      <div class="baris-atas" style="margin-bottom:14px">
        <div class="saring">
          ${[1, 2].map((s) => `<button class="${String(raporSemester) === String(s) ? "aktif" : ""}" onclick="setRaporSemester('${s}')">Semester ${s}</button>`).join("")}
          ${["semua", "Anggur", "Melon"].map((k) => `<button class="${raporKelas === k ? "aktif" : ""}" onclick="setRaporKelas('${k}')">${k === "semua" ? "Semua" : k}</button>`).join("")}
        </div>
        <input class="kolom-input" value="${esc(raporTahun)}" placeholder="2026/2027" onchange="setRaporTahun(this.value)"
          style="padding:9px 14px;border-radius:10px;background:#ffffff;border:1px solid var(--garis);color:var(--teks);outline:none;width:130px">
      </div>
      <p style="font-size:.84rem;color:var(--redup)">
        Semester ${esc(raporSemester)} · ${esc(raporTahun)} — <b style="color:var(--emerald)">${tersusun}/${d.siswa.length}</b> rapor tersusun ·
        <b style="color:var(--cyan)">${terbit}</b> diterbitkan. Rentang data: ${tanggalPendek(semesterRentangMulai())} s.d. ${tanggalPendek(semesterRentangSelesai())}.
      </p>
    </div>
    <div class="kaca">
      <div class="tabel-gulir" style="max-height:560px">
        <table>
          <thead><tr><th>Murid</th><th>Kelas</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            ${siswa.length ? siswa.map((s) => {
              const l = lmap[s.id + "|" + raporSemester + "|" + raporTahun];
              return `<tr>
                <td><b>${esc(s.emoji)} ${esc(s.nama)}</b><br><span style="font-size:.72rem;color:var(--redup)">⭐ ${s.bintang}</span></td>
                <td>${esc(s.kelas)}</td>
                <td>${!l ? '<span class="pil pil-kuning">belum disusun</span>'
                  : l.status === "TERBIT" ? '<span class="pil pil-hijau">✅ TERBIT</span>' : '<span class="pil pil-kuning">⏳ DRAF</span>'}</td>
                <td>${!l
                  ? `<button class="tombol-status hadir" onclick="susunRapor('${esc(s.id)}')">✎ Susun</button>`
                  : `<div class="rppm-aksi">
                      <button class="tombol-status hadir" onclick="bukaRapor('${esc(l.id)}')">✎ Buka</button>
                      <button class="tombol-status izin" onclick="cetakRaporLaporan('${esc(l.id)}')">🖨</button>
                      <button class="tombol-status ${l.status === "TERBIT" ? "alpha" : "sakit"}" onclick="toggleTerbitRapor('${esc(l.id)}','${l.status === "TERBIT" ? "DRAF" : "TERBIT"}')">${l.status === "TERBIT" ? "↩ Tarik" : "🚀 Terbitkan"}</button>
                    </div>`}</td>
              </tr>`;
            }).join("") : '<tr><td colspan="4" style="color:var(--redup)">Tidak ada murid pada filter ini.</td></tr>'}
          </tbody>
        </table>
      </div>
    </div>`;
}

function setRaporSemester(s) { raporSemester = String(s); renderRaporTab(); }
function setRaporKelas(k) { raporKelas = k; renderRaporTab(); }
function setRaporTahun(v) {
  v = v.trim();
  if (!/^\d{4}\/\d{4}$/.test(v)) { toast("Format tahun ajaran: 2026/2027", true); renderRaporTab(); return; }
  raporTahun = v; renderRaporTab();
}
function semesterRentangMulai() {
  const [y] = raporTahun.split("/");
  return String(raporSemester) === "1" ? `${y}-07-01` : `${Number(y) + 1}-01-01`;
}
function semesterRentangSelesai() {
  const [y] = raporTahun.split("/");
  return String(raporSemester) === "1" ? `${y}-12-31` : `${Number(y) + 1}-06-30`;
}

async function susunRapor(siswaId) {
  try {
    const data = await api("susun_laporan", { siswa_id: siswaId, semester: raporSemester, tahun_ajaran: raporTahun });
    bukaModalRapor(data, null, siswaId);
  } catch (e) { toast(esc(e.message), true); }
}

async function bukaRapor(id) {
  try {
    const d = await api("detail_laporan", { id });
    bukaModalRapor(d.laporan.data, d.laporan, d.laporan.siswa_id);
  } catch (e) { toast(esc(e.message), true); }
}

function bukaModalRapor(data, l, siswaId) {
  raporEditCtx = {
    siswa_id: l ? l.siswa_id : (siswaId || ""),
    semester: data.semester,
    tahun_ajaran: data.tahun_ajaran,
    laporan_id: l ? l.id : null,
  };
  const dims = guruData.dimensi || [];
  bukaModal(`
    <h3>📊 Rapor — ${esc(data.profil.nama)}</h3>
    <p class="sub">Semester ${esc(data.semester)} · ${esc(data.tahun_ajaran)} · disusun otomatis dari observasi, presensi, karya &amp; prestasi</p>
    <div class="rapor-ringkas">
      <div><b>${data.kehadiran.persen}%</b><span>Hadir (${data.kehadiran.HADIR}/${data.kehadiran.total} hari)</span></div>
      <div><b>⭐ ${data.bintang}</b><span>Bintang (${esc((data.level || {}).gelar || "Sahabat Baru")})</span></div>
      <div><b>${(data.prestasi || []).length}</b><span>Prestasi semester ini</span></div>
      <div><b>${data.karya_terbit}</b><span>Karya diterbitkan</span></div>
    </div>
    ${dims.map((dmin, i) => `
      <div class="rapor-dimensi">
        <div class="baris-atas" style="margin-bottom:8px">
          <b>${esc(dmin)}</b>
          <select id="rc-${i}" class="rapor-select">
            ${(guruData.capaian || []).map((c) => `<option value="${c.kode}" ${(data.capaian || {})[dmin] === c.kode ? "selected" : ""}>${c.kode} — ${esc(c.label)}</option>`).join("")}
          </select>
        </div>
        <textarea id="rn-${i}" rows="3" placeholder="Narasi perkembangan Ananda pada dimensi ini…">${esc((data.narasi || {})[dmin] || "")}</textarea>
      </div>`).join("")}
    <div class="kolom" style="margin-top:6px"><label>Catatan guru untuk keluarga</label>
      <textarea id="rCatatan" rows="3" placeholder="Pesan hangat untuk Ayah/Bunda…">${esc(data.catatan_guru || "")}</textarea></div>
    <div style="display:flex;gap:10px;margin-top:16px">
      <button class="tombol tombol-utama" style="flex:1" onclick="simpanRapor()">💾 Simpan Rapor</button>
      <button class="tombol tombol-kaca" style="flex:1" onclick="tutupModal()">Tutup</button>
    </div>`);
  const kotak = document.querySelector(".modal-kotak");
  if (kotak) kotak.classList.add("modal-rapor");
}

async function simpanRapor() {
  if (!raporEditCtx || !raporEditCtx.siswa_id) { toast("Konteks rapor hilang — buka ulang.", true); return; }
  const dims = guruData.dimensi || [];
  const capaian = {};
  const narasi = {};
  dims.forEach((dm, i) => {
    const sel = $("#rc-" + i);
    const txt = $("#rn-" + i);
    if (sel && sel.value) capaian[dm] = sel.value;
    if (txt && txt.value.trim()) narasi[dm] = txt.value;
  });
  try {
    await api("simpan_laporan", {
      siswa_id: raporEditCtx.siswa_id,
      semester: raporEditCtx.semester,
      tahun_ajaran: raporEditCtx.tahun_ajaran,
      capaian, narasi,
      catatan_guru: $("#rCatatan") ? $("#rCatatan").value : "",
    });
    toast("Rapor tersimpan sebagai draf — siap diterbitkan kapan pun 📊");
    tutupModal();
    raporEditCtx = null;
    guruData = await api("data_guru");
    renderRaporTab();
  } catch (e) { toast(esc(e.message), true); }
}

async function toggleTerbitRapor(id, status) {
  if (status === "TERBIT" && !confirm("Terbitkan rapor ini? Status masih bisa ditarik kembali menjadi draf.")) return;
  try {
    await api("terbitkan_laporan", { id, status });
    toast(status === "TERBIT" ? "Rapor diterbitkan ✅" : "Rapor ditarik kembali menjadi draf.");
    guruData = await api("data_guru");
    renderRaporTab();
  } catch (e) { toast(esc(e.message), true); }
}

async function cetakRaporLaporan(id) {
  try {
    const d = await api("detail_laporan", { id });
    bukaModal(dokumenRaporHtml(d.laporan) + `
      <div style="display:flex;gap:10px;margin-top:16px">
        <button class="tombol tombol-utama" style="flex:1" onclick="cetakDokumen()">🖨 Cetak / Simpan PDF</button>
        <button class="tombol tombol-kaca" style="flex:1" onclick="tutupModal()">Tutup</button>
      </div>`);
    const kotak = document.querySelector(".modal-kotak");
    if (kotak) kotak.classList.add("modal-dokumen");
  } catch (e) { toast(esc(e.message), true); }
}

function dokumenRaporHtml(l, dimensi = null) {
  const d = l.data || {};
  const dims = dimensi || (guruData ? guruData.dimensi : []) || [];
  const kepala = l.kelas === "Anggur" ? "Rina Marlina, S.Pd" : "Fitri Handayani, S.Pd.AUD";
  return `
  <div class="dokumen" id="dokCetak">
    <p class="dok-sekolah">RAUDHATUL ATHFAL AL-MUNAWWAROH</p>
    <p class="dok-alamat">Kampung Gunung Guntur, Desa Padasuka, Kec. Sukarame, Kab. Tasikmalaya · almunawwaroh.web.id</p>
    <h3 class="dok-judul">LAPORAN PERKEMBANGAN BELAJAR MURID (RAPOR) — SEMESTER ${esc(String(l.semester))} · ${esc(l.tahun_ajaran)}</h3>
    <table class="dok-tabel dok-identitas">
      <tr><td>Nama</td><td>: <b>${esc(d.profil ? d.profil.nama : l.siswa)}</b></td><td>Kelas</td><td>: ${esc(d.profil ? d.profil.kelas : l.kelas)} (Kelompok ${esc(d.profil ? d.profil.kelompok : l.kelompok)})</td></tr>
      <tr><td>Wali</td><td>: ${esc(d.profil && d.profil.wali ? d.profil.wali : "—")}</td><td>Status</td><td>: ${esc(l.status)}</td></tr>
    </table>
    <div class="dok-hari">
      <div class="dok-hari-judul">A. Rekap Kehadiran Semester</div>
      <table class="dok-tabel">
        <tr><th>Hadir</th><th>Sakit</th><th>Izin</th><th>Alpa</th><th>Total Hari</th><th>Persentase</th></tr>
        <tr><td>${(d.kehadiran || {}).HADIR || 0}</td><td>${(d.kehadiran || {}).SAKIT || 0}</td><td>${(d.kehadiran || {}).IZIN || 0}</td><td>${(d.kehadiran || {}).ALPHA || 0}</td><td>${(d.kehadiran || {}).total || 0}</td><td>${(d.kehadiran || {}).persen || 0}%</td></tr>
      </table>
    </div>
    <div class="dok-hari">
      <div class="dok-hari-judul">B. Capaian Perkembangan (STPPA)</div>
      <table class="dok-tabel">
        <tr><th style="width:150px">Dimensi Perkembangan</th><th style="width:66px">Capaian</th><th>Narasi Perkembangan</th></tr>
        ${dims.map((dm) => {
          const kode = ((d.capaian || {})[dm]) || "—";
          const nar = ((d.narasi || {})[dm]) || "—";
          return `<tr><td>${esc(dm)}</td><td style="text-align:center"><b>${esc(kode)}</b></td><td>${esc(nar)}</td></tr>`;
        }).join("")}
      </table>
      <p class="dok-kecil" style="margin-top:6px">Keterangan capaian: BB = Belum Berkembang · MB = Mulai Berkembang · BSH = Berkembang Sesuai Harapan · BSB = Berkembang Sangat Baik.</p>
    </div>
    ${(d.prestasi || []).length ? `
    <div class="dok-hari">
      <div class="dok-hari-judul">C. Prestasi &amp; Apresiasi</div>
      <table class="dok-tabel">
        ${d.prestasi.map((x) => `<tr><td style="width:110px">${tanggal(x.tanggal, false)}</td><td>${esc(x.emoji)} ${esc(x.judul)}</td></tr>`).join("")}
      </table>
    </div>` : ""}
    ${d.catatan_guru ? `
    <div class="dok-hari">
      <div class="dok-hari-judul">${(d.prestasi || []).length ? "D" : "C"}. Catatan Guru</div>
      <p style="font-size:.85rem;line-height:1.8">${esc(d.catatan_guru)}</p>
    </div>` : ""}
    <p style="font-size:.82rem;margin-top:8px">Total bintang kebaikan Ananda: <b>⭐ ${d.bintang || 0}</b>${d.karya_terbit ? ` · karya diterbitkan: <b>${d.karya_terbit}</b>` : ""}</p>
    <div class="dok-ttd">
      <div><p class="dok-kecil">Guru Kelas</p><p class="dok-nama-ttd">${esc(kepala)}</p></div>
      <div><p class="dok-kecil">Tasikmalaya, ${tanggal(l.diperbarui || (d.tanggal || guruData.hari_ini))}</p><p class="dok-nama-ttd">Hj. Euis Komariah, S.Pd.AUD</p><p class="dok-kecil">Kepala RA AL-MUNAWWAROH</p></div>
    </div>
    <p class="dok-credit">Design by Digiman.id — PT Digital Bisnis Manajemen · Licensing by PT Top Konsultan Internasional · Hosting & Domain by Juragan Website</p>
  </div>`;
}

let materiSaring = "semua";
function renderMateriGuru() {
  const d = guruData;
  const jenis = ["semua", "cerita", "aktivitas", "numerasi", "literasi", "lagu"];
  const daftar = d.materi.filter((m) => materiSaring === "semua" || m.jenis === materiSaring);
  $("#guruKonten").innerHTML = `
    <div class="kop-judul">
      <span class="senar">Bank Materi</span>
      <h2>📚 Materi Pembelajaran</h2>
    </div>
    <div class="saring" style="margin-bottom:18px">
      ${jenis.map((j) => `<button class="${materiSaring === j ? "aktif" : ""}" onclick="materiSaring='${j}';renderMateriGuru()">${j}</button>`).join("")}
    </div>
    <div class="grid-3">
      ${daftar.map((m, i) => `
        <div class="kaca materi-kartu" onclick="bacaMateriGuru('${esc(m.judul)}')" style="cursor:pointer">
          <span class="em">${esc(m.emoji)}</span>
          <b>${esc(m.judul)}</b>
          <span class="jn">${esc(m.jenis)} · ${esc(m.mapel)} · Kel. ${esc(m.kelompok)}</span>
          <p>${esc(m.isi)}</p>
        </div>`).join("")}
    </div>`;
}

function bacaMateriGuru(judul) {
  const m = guruData.materi.find((x) => x.judul === judul);
  if (!m) return;
  bukaModal(`
    <h3>${esc(m.emoji)} ${esc(m.judul)}</h3>
    <p class="sub">${esc(m.jenis)} · ${esc(m.mapel)} · Kelompok ${esc(m.kelompok)}</p>
    <div class="kaca" style="font-size:.92rem;line-height:1.85">${esc(m.isi)}</div>
    <button class="tombol tombol-utama" style="width:100%;margin-top:14px" onclick="tutupModal()">Tutup</button>`);
}

// ============================================================
//   FASE 6 — KURIKULUM & KONTEN (ZONA GURU, Roadmap #56-#66)
// ============================================================
let kurikulumData = null;          // cache data_kurikulum (guru & kepala)
let kurikulumSaring = "semua";     // filter kategori aktivitas
let kurikulumStatus = "semua";     // filter status kurasi

async function muatKurikulum(paksa = false) {
  if (!kurikulumData || paksa) kurikulumData = await api("data_kurikulum");
  return kurikulumData;
}

async function renderKurikulumGuru() {
  const w = $("#guruKonten");
  let k;
  try {
    k = await muatKurikulum();
  } catch (e) { w.innerHTML = `<div class="kaca">${esc(e.message)}</div>`; return; }

  const tema = (guruData.kurikulum || {}).tema_minggu || null;
  const daftar = (k.aktivitas || []).filter((a) =>
    (kurikulumSaring === "semua" || a.kategori === kurikulumSaring) &&
    (kurikulumStatus === "semua" || a.kurasi === kurikulumStatus));

  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Kurikulum &amp; Konten</span>
      <h2>🗺 Peta Tematik &amp; Bank 100+ Aktivitas</h2>
      <p>Minggu ke-${k.minggu_aktif} semester ${k.semester_aktif} · ${k.stat.aktivitas} aktivitas · ${k.stat.di_rumah} cocok di rumah · ${k.stat.menunggu} menunggu kurasi pakar.</p>
    </div>
    ${tema ? `
    <div class="kaca spektrum" style="margin-bottom:18px">
      <div class="baris-atas" style="margin-bottom:8px">
        <h3 style="font-size:.98rem">${esc(tema.emoji)} Tema Minggu Ini — M${tema.minggu}: ${esc(tema.tema)} · ${esc(tema.sub_tema)}</h3>
        <button class="tombol-status izin" onclick="bukaPetaSetahun()">🗺 Lihat Peta Setahun</button>
      </div>
      <p style="font-size:.85rem;color:var(--redup)">Fokus ${esc(tema.fokus)} — ${esc(tema.capaian)}</p>
    </div>` : ""}
    <div class="grid-3" style="margin-bottom:18px">
      <div class="kaca kpi"><span class="ikon">🗓</span><b>M${k.minggu_aktif}/40</b><span>Minggu Aktif</span></div>
      <div class="kaca kpi"><span class="ikon">🧩</span><b>${k.stat.aktivitas}</b><span>Bank Aktivitas</span></div>
      <div class="kaca kpi"><span class="ikon">⏳</span><b>${k.stat.menunggu}</b><span>Konten Menunggu Kurasi</span></div>
    </div>
    <div class="baris-atas" style="margin-bottom:12px;gap:10px;flex-wrap:wrap">
      <div class="kolom" style="margin-bottom:0;min-width:220px">
        <select id="saringKurikulumKategori" onchange="saringKurikulum()">
          <option value="semua">Semua kategori</option>
          ${(k.kategori || []).map((c) => `<option value="${esc(c)}" ${kurikulumSaring === c ? "selected" : ""}>${esc(c)} (${(k.per_kategori[c] || 0)})</option>`).join("")}
        </select>
      </div>
      <div class="kolom" style="margin-bottom:0;min-width:180px">
        <select id="saringKurikulumStatus" onchange="saringKurikulum()">
          <option value="semua" ${kurikulumStatus === "semua" ? "selected" : ""}>Semua status</option>
          <option value="DIKURASI" ${kurikulumStatus === "DIKURASI" ? "selected" : ""}>✅ Dikurasi</option>
          <option value="MENUNGGU" ${kurikulumStatus === "MENUNGGU" ? "selected" : ""}>⏳ Menunggu</option>
        </select>
      </div>
      <button class="tombol tombol-utama tombol-mini" style="white-space:nowrap" onclick="bukaTambahAktivitas()">➕ Tambah Aktivitas</button>
    </div>
    ${daftar.length ? daftar.map((a) => `
      <div class="kaca" style="margin-bottom:12px">
        <div class="baris-atas" style="margin-bottom:8px;gap:8px;flex-wrap:wrap">
          <h3 style="font-size:.95rem">${esc(a.emoji)} ${esc(a.judul)}</h3>
          <div style="display:flex;gap:6px;flex-wrap:wrap">
            <span class="pil pil-ungu">${esc(a.kategori)}</span>
            <span class="pil pil-hijau">${esc(a.kelompok)}</span>
            <span class="pil pil-kuning">${{ 1: "🌱 Pemula", 2: "⭐ Sesuai Usia", 3: "🚀 Menantang" }[a.tingkat] || "?"}</span>
            ${a.di_rumah ? '<span class="pil pil-ungu">🏡 Di rumah</span>' : ""}
            ${a.kurasi === "DIKURASI" ? '<span class="pil pil-hijau">✅ Dikurasi</span>' : a.kurasi === "MENUNGGU" ? '<span class="pil pil-kuning">⏳ Menunggu</span>' : '<span class="pil pil-merah">✎ Perlu perbaikan</span>'}
          </div>
        </div>
        <p style="font-size:.85rem;color:var(--redup);margin-bottom:6px"><b>Langkah:</b> ${esc(a.langkah)}</p>
        <p style="font-size:.8rem;color:var(--redup)"><b>Dimensi:</b> ${esc(a.dimensi)}${a.alat ? ` · <b>Alat:</b> ${esc(a.alat)}` : ""}${a.capaian ? ` · <b>Capaian:</b> ${esc(a.capaian)}` : ""}${a.kurasi_catatan ? ` · 🧬 ${esc(a.kurasi_oleh)}: ${esc(a.kurasi_catatan)}` : ""}</p>
      </div>`).join("") : `<div class="kaca"><p style="color:var(--redup)">Tidak ada aktivitas pada filter ini.</p></div>`}`;
}

function saringKurikulum() {
  kurikulumSaring = $("#saringKurikulumKategori") ? $("#saringKurikulumKategori").value : "semua";
  kurikulumStatus = $("#saringKurikulumStatus") ? $("#saringKurikulumStatus").value : "semua";
  renderKurikulumGuru();
}

/** Peta kurikulum setahun (40 minggu) — modal dua semester. */
function bukaPetaSetahun() {
  if (!kurikulumData) return;
  const k = kurikulumData;
  const aktif = k.minggu_aktif;
  const tabel = (semester, label) => `
    <h3 style="margin:14px 0 10px">${label}</h3>
    <div class="tabel-gulir" style="max-height:300px">
      <table>
        <thead><tr><th>Mgg</th><th>Tema</th><th>Sub-tema</th><th>Fokus</th></tr></thead>
        <tbody>
          ${(k.peta || []).filter((p) => Number(p.semester) === semester).map((p) => `
            <tr ${Number(p.minggu) === aktif ? 'style="background:rgba(11,111,96,.1)"' : ""}>
              <td><b>M${p.minggu}</b>${Number(p.minggu) === aktif ? " ⬅" : ""}</td>
              <td>${esc(p.emoji)} ${esc(p.tema)}</td>
              <td style="font-size:.82rem">${esc(p.sub_tema)}</td>
              <td><span class="pil pil-ungu">${esc(p.fokus)}</span></td>
            </tr>`).join("")}
        </tbody>
      </table>
    </div>`;
  bukaModal(`
    <h3>🗺 Peta Kurikulum Tematik — 40 Minggu</h3>
    <p class="sub">Satu tahun ajaran, minggu berjalan ditandai hijau. Tiap minggu terhubung fokus dimensi STPPA dan capaian pembelajaran.</p>
    ${tabel(1, "📗 Semester 1 (Juli–Desember)")}
    ${tabel(2, "📘 Semester 2 (Januari–Juni)")}`);
}

/** Form tambah aktivitas ke bank (Roadmap #57, alur dua mata #64). */
function bukaTambahAktivitas() {
  const k = kurikulumData;
  bukaModal(`
    <h3>➕ Tambah Aktivitas Baru</h3>
    <p class="sub">Aktivitas yang kamu susun masuk antrean <b>kurasi pakar PAUD</b> — terbit untuk anak setelah kepala sekolah menyetujuinya.</p>
    <form onsubmit="return kirimAktivitasBaru(event)">
      <div class="kolom"><label>Judul aktivitas</label>
        <input id="akJudul" required maxlength="150" placeholder="Contoh: Menebak Buah dari Aroma"></div>
      <div class="kolom"><label>Kategori</label>
        <select id="akKategori">${(k.kategori || []).map((c) => `<option value="${esc(c)}">${esc(c)}</option>`).join("")}</select></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div class="kolom"><label>Kelompok usia</label>
          <select id="akKelompok"><option value="semua">Semua kelompok</option><option value="A">Kelompok A (3-4 th)</option><option value="B">Kelompok B (5-6 th)</option></select></div>
        <div class="kolom"><label>Tingkat diferensiasi</label>
          <select id="akTingkat"><option value="1">🌱 Pemula</option><option value="2" selected>⭐ Sesuai usia</option><option value="3">🚀 Menantang</option></select></div>
      </div>
      <div class="kolom"><label>Dimensi STPPA</label>
        <select id="akDimensi">${(k.dimensi || []).map((d) => `<option value="${esc(d)}">${esc(d)}</option>`).join("")}</select></div>
      <div class="kolom"><label>Alat &amp; bahan</label>
        <input id="akAlat" maxlength="300" placeholder="Contoh: buah lokal, kain penutup mata"></div>
      <div class="kolom"><label>Langkah kegiatan</label>
        <textarea id="akLangkah" required placeholder="1) ... 2) ... 3) ..."></textarea></div>
      <div class="kolom"><label>Capaian yang diharapkan</label>
        <input id="akCapaian" maxlength="300" placeholder="Contoh: Anak mengenal aroma buah lokal Tasikmalaya"></div>
      <div class="kolom" style="display:flex;gap:8px;align-items:center">
        <input type="checkbox" id="akRumah" style="width:auto"> <label for="akRumah" style="margin:0">Cocok dilakukan di rumah (tampil di Zona Keluarga)</label>
      </div>
      <button class="tombol tombol-utama" style="width:100%" type="submit">🚀 Ajukan ke Kurasi</button>
    </form>`);
}

async function kirimAktivitasBaru(ev) {
  ev.preventDefault();
  try {
    const r = await api("simpan_aktivitas", {
      judul: $("#akJudul").value,
      kategori: $("#akKategori").value,
      kelompok: $("#akKelompok").value,
      tingkat: Number($("#akTingkat").value),
      dimensi: $("#akDimensi").value,
      alat: $("#akAlat").value,
      langkah: $("#akLangkah").value,
      capaian: $("#akCapaian").value,
      di_rumah: $("#akRumah").checked ? 1 : 0,
    });
    tutupModal();
    toast(r.kurasi === "MENUNGGU"
      ? "Aktivitas terkirim — menunggu kurasi pakar PAUD 🧬"
      : "Aktivitas langsung terkurasi karena ditambahkan kepala sekolah ✅");
    await muatKurikulum(true);
    renderKurikulumGuru();
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

// ============================================================
//                      ZONA KEPALA SEKOLAH
// ============================================================
let kepalaTab = "beranda";
let roadmapSaring = "semua";
let roadmapCari = "";
let roadmapData = null;
let ppdbSaring = "semua";    // Fase 5 — filter tab PPDB
let ppdbData = null;          // Fase 5 — data PPDB kepala
let risikoData = null;        // Fase 5 — data papan risiko
let bulanLaporan = "";        // Fase 5 — bulan laporan bulanan (YYYY-MM)
let laporanBulananData = null;

function renderKepala() {
  const d = kepalaData;
  $("#tampilan").className = "";
  $("#tampilan").innerHTML = `
    <div class="zona-top">
      <div class="konten zona-dalam">
        <a class="merek" onclick="keluar()" style="cursor:pointer">
          <img class="logo" src="assets/img/logo-mark-transparan.png" alt="Logo resmi RA Al-Munawwaroh">
          <span><b>RA AL-MUNAWWAROH</b><small>Zona Kepala Sekolah</small></span>
        </a>
        <div class="zona-tab">
          <button data-t="beranda" class="aktif" onclick="kepalaPindah('beranda')">🏠 Beranda</button>
          <button data-t="kurasi" onclick="kepalaPindah('kurasi')">✅ Kurasi</button>
          <button data-t="ppdb" onclick="kepalaPindah('ppdb')">📝 PPDB</button>
          <button data-t="bulanan" onclick="kepalaPindah('bulanan')">📊 Bulanan</button>
          <button data-t="risiko" onclick="kepalaPindah('risiko')">⚠ Risiko</button>
          <button data-t="roadmap" onclick="kepalaPindah('roadmap')">🗺 Roadmap 99</button>
          <button data-t="pengumuman" onclick="kepalaPindah('pengumuman')">📢 Pengumuman</button>
          <button data-t="guru" onclick="kepalaPindah('guru')">👩‍🏫 Guru</button>
          <button data-t="ai" onclick="kepalaPindah('ai')">🤖 AI Pendamping</button>
          <button data-t="audit" onclick="kepalaPindah('audit')">🛡 Audit</button>
          <button data-t="warisan" onclick="kepalaPindah('warisan')">🏛 Warisan</button>
          <button data-t="keamanan" onclick="kepalaPindah('keamanan')">🔐 Keamanan</button>
          <button data-t="akun" onclick="kepalaPindah('akun')">⚙ Akun</button>
        </div>
        <button class="tombol tombol-kaca tombol-mini" onclick="keluar()">Keluar</button>
      </div>
    </div>
    <div class="konten" style="padding:26px 0 60px" id="kepalaKonten"></div>`;
  renderKepalaTab();
}

function kepalaPindah(tab) {
  kepalaTab = tab;
  $$(".zona-tab button").forEach((b) => b.classList.toggle("aktif", b.dataset.t === tab));
  renderKepalaTab();
}

function renderKepalaTab() {
  const d = kepalaData;
  const w = $("#kepalaKonten");

  if (kepalaTab === "beranda") {
    w.innerHTML = `
      <div class="kop-judul">
        <span class="senar">Pusat Kendali</span>
        <h2>👑 Dashboard Kepala Sekolah</h2>
        <p>${tanggal(d.hari_ini)} · Semua angka hidup dari basis data.</p>
      </div>
      <div class="kpi-grid">
        <div class="kaca kpi spektrum"><span class="ikon">🧒</span><b>${d.kpi.siswa}</b><span>Murid</span></div>
        <div class="kaca kpi spektrum"><span class="ikon">👩‍🏫</span><b>${d.kpi.guru}</b><span>Guru &amp; Staf</span></div>
        <div class="kaca kpi spektrum"><span class="ikon">✅</span><b>${d.kpi.persen_hadir}%</b><span>Hadir Hari Ini</span></div>
        <div class="kaca kpi spektrum"><span class="ikon">⭐</span><b>${d.kpi.bintang}</b><span>Total Bintang</span></div>
        <div class="kaca kpi spektrum"><span class="ikon">🎨</span><b>${d.kpi.karya_disetujui ?? 0}</b><span>Karya Terbit</span></div>
        <div class="kaca kpi spektrum"><span class="ikon">📊</span><b>${d.kpi.rapor_terbit ?? 0}</b><span>Rapor Terbit</span></div>
        <div class="kaca kpi spektrum"><span class="ikon">💬</span><b>${d.kpi.pesan_keluarga ?? 0}</b><span>Benang Keluarga</span></div>
        <div class="kaca kpi spektrum"><span class="ikon">📚</span><b>${d.kpi.materi}</b><span>Materi</span></div>
        <div class="kaca kpi spektrum"><span class="ikon">🧬</span><b>${d.kpi.kurasi_menunggu ?? 0}</b><span>Menunggu Kurasi</span></div>
        <div class="kaca kpi spektrum"><span class="ikon">🧩</span><b>${d.kpi.aktivitas_kurasi ?? 0}</b><span>Aktivitas Terkurasi</span></div>
      </div>
      ${(d.karya_menunggu_daftar || []).length ? `
      <div class="kaca" style="margin-bottom:22px;border-color:rgba(184,146,63,.55)">
        <div class="baris-atas" style="margin-bottom:12px">
          <h3 style="font-size:.98rem">🎨 ${d.kpi.karya_menunggu} Karya Menunggu Persetujuan</h3>
          <span class="pil pil-kuning">gerbang mutu RAM-014</span>
        </div>
        ${(d.karya_menunggu_daftar || []).map((k) => `
          <div class="kartu-karya">
            <span class="em">${esc(k.emoji)}</span>
            <div class="info">
              <b>${esc(k.judul)}</b>
              <span class="ket">${esc(k.siswa)} · Kelas ${esc(k.kelas)} · ${tanggal(k.tanggal, false)}</span>
            </div>
            <div class="aksi">
              <button class="tombol-status hadir" onclick="putuskanKarya('${esc(k.id)}','DISETUJUI')">✔ Terbitkan</button>
              <button class="tombol-status alpha" onclick="putuskanKarya('${esc(k.id)}','DITOLAK')">✎ Anjur ulang</button>
            </div>
          </div>`).join("")}
      </div>` : ""}
      ${(d.kpi.ppdb_menunggu ?? 0) > 0 ? `
      <div class="kaca" style="margin-bottom:22px;border-color:rgba(36,120,138,.45)">
        <div class="baris-atas" style="margin-bottom:8px">
          <h3 style="font-size:.98rem">📝 ${d.kpi.ppdb_menunggu} Pendaftar PPDB Menunggu Tindakan</h3>
          <button class="tombol-status izin" onclick="kepalaPindah('ppdb')">Buka Tab PPDB →</button>
        </div>
        <p style="font-size:.8rem;color:var(--redup)">Verifikasi berkas dan terima calon murid baru — pendaftar diterima otomatis menjadi murid dengan kode keluarga.</p>
      </div>` : ""}
      ${(d.kpi.kurasi_menunggu ?? 0) > 0 ? `
      <div class="kaca" style="margin-bottom:22px;border-color:rgba(110,84,144,.45)">
        <div class="baris-atas" style="margin-bottom:8px">
          <h3 style="font-size:.98rem">🧬 ${d.kpi.kurasi_menunggu} Konten Menunggu Kurasi Pakar PAUD</h3>
          <button class="tombol-status izin" onclick="kepalaPindah('kurasi')">Buka Tab Kurasi →</button>
        </div>
        <p style="font-size:.8rem;color:var(--redup)">Alur persetujuan dua mata RAM-014: konten baru dari guru terbit untuk anak hanya setelah kurasi kepala sekolah.</p>
      </div>` : ""}
      ${(d.kpi.risiko_kritis ?? 0) > 0 || (d.kpi.risiko_lewat ?? 0) > 0 ? `
      <div class="kaca" style="margin-bottom:22px;border-color:rgba(184,84,70,.45)">
        <div class="baris-atas" style="margin-bottom:8px">
          <h3 style="font-size:.98rem">⚠ ${(d.kpi.risiko_kritis ?? 0)} Risiko Kritis${(d.kpi.risiko_lewat ?? 0) > 0 ? ` · ${(d.kpi.risiko_lewat ?? 0)} Lewat Tenggat` : ""}</h3>
          <button class="tombol-status alpha" onclick="kepalaPindah('risiko')">Buka Papan Risiko →</button>
        </div>
        <p style="font-size:.8rem;color:var(--redup)">Tindak lanjut mitigasi RAM-020 menuntut perhatian kepala sekolah.</p>
      </div>` : ""}
      <div class="grid-2">
        <div class="kaca grafik spektrum">
          <h3>📈 Tren Kehadiran — 10 Hari Sekolah</h3>
          ${grafikGaris(d.tren)}
        </div>
        <div class="kaca grafik spektrum">
          <h3>📊 Observasi per Dimensi STPPA</h3>
          ${grafikBatang(d.dimensi)}
        </div>
        <div class="kaca grafik spektrum">
          <h3>🧺 Sebaran Kelas</h3>
          ${grafikDonat(d.kelas)}
        </div>
        <div class="kaca">
          <h3 style="margin-bottom:14px;color:var(--redup)">⭐ Bintang Terbanyak</h3>
          ${d.bintang_teratas.map((s, i) => `
            <div class="doa-baris">
              <b style="color:var(--cyan)">#${i + 1}</b>
              <span style="font-size:1.4rem">${esc(s.emoji)}</span>
              <div class="info"><b>${esc(s.nama)}</b><span>Kelas ${esc(s.kelas)}</span></div>
              <span style="color:var(--amber);font-weight:900">⭐ ${s.bintang}</span>
            </div>`).join("")}
        </div>
      </div>`;
  } else if (kepalaTab === "ppdb") {
    renderPpdbKepala();
  } else if (kepalaTab === "kurasi") {
    renderKurasiKepala();
  } else if (kepalaTab === "risiko") {
    renderRisikoKepala();
  } else if (kepalaTab === "bulanan") {
    renderBulananKepala();
  } else if (kepalaTab === "keamanan") {
    renderKeamanan();
  } else if (kepalaTab === "warisan") {
    renderWarisan();
  } else if (kepalaTab === "roadmap") {
    renderRoadmapKepala();
  } else if (kepalaTab === "pengumuman") {
    w.innerHTML = `
      <div class="kop-judul">
        <span class="senar">Arsip Siaran</span>
        <h2>📢 Seluruh Pengumuman</h2>
      </div>
      ${d.pengumuman.map((p) => `
        <div class="kaca berita-kartu ${p.prioritas === "penting" ? "penting" : ""}" style="margin-bottom:12px">
          <div class="baris-atas">
            <h3 style="font-size:.95rem">${esc(p.judul)}</h3>
            <span class="pil ${p.prioritas === "penting" ? "pil-merah" : "pil-hijau"}">${esc(p.prioritas)}</span>
          </div>
          <p style="font-size:.85rem;color:var(--redup)">${esc(p.isi)}</p>
          <p class="ket">🎤 ${esc(p.penulis)} · ${tanggal(p.tanggal)} · audiens: ${esc(p.audiens)}</p>
        </div>`).join("")}`;
  } else if (kepalaTab === "guru") {
    renderStafTab();
  } else if (kepalaTab === "audit") {
    w.innerHTML = `
      <div class="kop-judul">
        <span class="senar">Kepatuhan & Perlindungan</span>
        <h2>🛡 Daftar Periksa Audit</h2>
        <p>Mengikuti gerbang mutu RAM-017 (perlindungan anak) &amp; RAM-020 (risiko) —
        status hanya naik dengan bukti, bukan niat baik semata.</p>
      </div>
      <div class="kaca" style="margin-bottom:18px">
        <p style="font-size:.85rem;color:var(--redup)">✨ Baru Fase 2: portofolio karya anak kini melewati persetujuan guru sebelum tayang
        (gerbang dua mata — RAM-014), sertifikat digital terbit otomatis saat gelar bintang naik,
        dan penilaian mini tanpa tekanan tersedia di Zona Anak.</p>
      </div>
      ${[
        ["Perlindungan anak (RAM-017) tersusun & ditinjau", "TERJADWAL"],
        ["Perizinan satuan PAUD terverifikasi", "TERJADWAL"],
        ["Kebijakan data & persetujuan keluarga aktif", "TERJADWAL"],
        ["SOP kesehatan & kebersihan tersusun", "TERJADWAL"],
        ["Rencana kesinambungan & latihan darurat", "TERJADWAL"],
        ["Keamanan digital: sandi kuat & sesi aman", "BERJALAN"],
        ["Pemilik & wakil tiap peran ditetapkan", "BERJALAN"],
        ["Kemitraan keluarga dua arah", "TERJADWAL"],
        ["Verifikasi sumber kurikulum (RAM-004)", "TERJADWAL"],
        ["Bukti dampak & evaluasi jujur", "TERJADWAL"],
      ].map(([teks, st]) => `
        <div class="langkah-baris">
          <span class="no">🛡</span>
          <div class="isi"><b>${teks}</b></div>
          <div class="meta"><span class="pil ${st === "BERJALAN" ? "pil-biru" : "pil-kuning"}">${st}</span></div>
        </div>`).join("")}`;
  } else if (kepalaTab === "akun") {
    renderAkun();
  }
}

// ============================================================
//        FASE 4 — MANAJEMEN GURU (ZONA KEPALA, #49)
// ============================================================
function renderStafTab() {
  const d = kepalaData;
  const w = $("#kepalaKonten");
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Manajemen Guru</span>
      <h2>👩‍🏫 Data Staf & Aktivitas 30 Hari</h2>
      <p>Rekap kontribusi tiap staf — observasi, presensi, RPPH, dan pesan keluarga (Roadmap #49).</p>
    </div>
    ${(d.staf || []).map((s) => `
      <div class="kaca kartu-karya" style="margin-bottom:12px">
        <span class="em">${esc(s.emoji)}</span>
        <div class="info">
          <b>${esc(s.nama)}
            ${s.peran === "kepala" ? `<span class="pil pil-ungu" style="margin-left:6px">Kepala Sekolah</span>` : ""}
            ${s.aktif ? "" : `<span class="pil pil-kuning" style="margin-left:6px">nonaktif</span>`}
          </b>
          <span class="ket">${esc(s.posisi)}</span>
          <span class="ket" style="display:block;font-size:.74rem;color:var(--redup)">
            📓 ${s.observasi_30h ?? 0} observasi · ✅ ${s.absensi_30h ?? 0} presensi · 🗓 ${s.rpph_30h ?? 0} RPPH · 💬 ${s.pesan_30h ?? 0} pesan
          </span>
        </div>
        <div class="aksi"><span class="pil ${s.aktif ? "pil-hijau" : "pil-kuning"}">${s.aktif ? "AKTIF" : "TUTUP"}</span></div>
      </div>`).join("")}`;
}

async function renderRoadmapKepala() {
  if (!roadmapData) {
    try { roadmapData = await api("data_roadmap"); } catch (e) { toast(esc(e.message), true); return; }
  }
  const w = $("#kepalaKonten");
  if (!w) return; // pengaman: sesi kepala sudah berakhir
  const r = roadmapData.ringkas;
  const berikut = r.berikutnya;
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Peta Jalan 99 Langkah</span>
      <h2>🗺 Roadmap Peningkatan 2-Harian</h2>
      <p>Progres ${r.selesai}/${r.total} langkah · dimulai 28 November 2026.</p>
    </div>
    ${berikut ? `
    <div class="kaca spektrum" style="margin-bottom:22px">
      <div class="baris-atas">
        <h3>🎯 Upgrade Berikutnya — Langkah #${berikut.no}</h3>
        <span class="pil pil-biru">BERJALAN</span>
      </div>
      <p style="font-size:1.05rem;margin-bottom:6px"><b>${esc(berikut.judul)}</b></p>
      <p style="color:var(--redup);font-size:.88rem">Fase ${berikut.fase} · Hasil: ${esc(berikut.hasil)} · Jadwal: ${tanggal(berikut.jadwal)}</p>
    </div>` : ""}
    <div class="kaca" style="margin-bottom:22px">
      <h3 style="margin-bottom:14px">📊 Progres per Fase</h3>
      <div class="grid-2">
        ${r.fase.map((f) => `
          <div class="fase-bar">
            <div class="atas"><b>Fase ${f.fase} · ${esc(f.nama)}</b><span>${f.selesai}/${f.total}</span></div>
            <div class="relay"><i style="width:${f.total ? Math.round(f.selesai * 100 / f.total) : 0}%"></i></div>
          </div>`).join("")}
      </div>
    </div>
    <div class="baris-atas">
      <input class="kolom-input" id="cariRoadmap" placeholder="🔍 Cari langkah…" value="${esc(roadmapCari)}"
        oninput="roadmapCari=this.value;renderDaftarRoadmap()" style="padding:10px 14px;border-radius:12px;background:#ffffff;border:1px solid var(--garis);color:var(--teks);outline:none;min-width:220px">
      <div class="saring">
        ${["semua", "SELESAI", "BERJALAN", "TERJADWAL", "TERTINGGAL"].map((s) => `
          <button class="${roadmapSaring === s ? "aktif" : ""}" onclick="roadmapSaring='${s}';renderDaftarRoadmap()">${s}</button>`).join("")}
      </div>
    </div>
    <div class="roadmap-daftar" id="daftarRoadmap"></div>`;
  renderDaftarRoadmap();
}

function renderDaftarRoadmap() {
  const wadah = $("#daftarRoadmap");
  if (!wadah || !roadmapData) return;
  const daftar = roadmapData.roadmap.filter((b) => {
    const cocokStatus = roadmapSaring === "semua" || b.status_tampil === roadmapSaring;
    const cocokCari = !roadmapCari ||
      (b.judul + b.nama_fase + b.deskripsi).toLowerCase().includes(roadmapCari.toLowerCase());
    return cocokStatus && cocokCari;
  });
  wadah.innerHTML = daftar.length ? daftar.map((b) => `
    <div class="langkah-baris">
      <span class="no">#${b.id}</span>
      <div class="isi">
        <b>${esc(b.judul)}</b>
        <p>${esc(b.deskripsi)}</p>
        <p style="margin-top:4px"><span class="pil pil-ungu">Fase ${b.fase} · ${esc(b.nama_fase)}</span>
        <span class="pil pil-kuning" style="margin-left:6px">${esc(b.hasil)}</span></p>
      </div>
      <div class="meta">
        <span class="pil ${b.status_tampil === "SELESAI" ? "pil-hijau" : b.status_tampil === "BERJALAN" ? "pil-biru" : b.status_tampil === "TERTINGGAL" ? "pil-merah" : "pil-kuning"}">${b.status_tampil}</span>
        <span class="tgl">📅 ${tanggal(b.jadwal, false)}</span>
        ${b.status_tampil !== "SELESAI" ? `<button class="tombol-status hadir" style="margin-top:8px" onclick="tandaiSelesai(${b.id})">✔ Tandai Selesai</button>` : ""}
      </div>
    </div>`).join("") : `<p style="color:var(--redup);text-align:center;padding:30px">Tidak ada langkah yang cocok.</p>`;
}

async function tandaiSelesai(no) {
  try {
    await api("selesai_langkah", { no });
    roadmapData = await api("data_roadmap");
    kepalaData = await api("data_kepala");
    toast(`Langkah #${no} ditandai selesai ✅`);
    renderRoadmapKepala();
  } catch (e) { toast(esc(e.message), true); }
}

// ============================================================
//                      MODAL ROADMAP PUBLIK
// ============================================================
async function bukaRoadmapModal() {
  try {
    const d = await api("data_roadmap");
    const r = d.ringkas;
    bukaModal(`
      <h3>🗺 Roadmap 99 Langkah</h3>
      <p class="sub">Sembilan fase · proges ${r.selesai}/${r.total} · upgrade setiap 2 hari</p>
      <div class="roadmap-daftar" style="max-height:60vh;overflow-y:auto">
        ${d.roadmap.map((b) => `
          <div class="langkah-baris">
            <span class="no">#${b.id}</span>
            <div class="isi"><b>${esc(b.judul)}</b>
              <p>${esc(b.hasil)}</p></div>
            <div class="meta">
              <span class="pil ${b.status_tampil === "SELESAI" ? "pil-hijau" : b.status_tampil === "BERJALAN" ? "pil-biru" : "pil-kuning"}">${b.status_tampil}</span>
              <span class="tgl">📅 ${tanggal(b.jadwal, false)}</span>
            </div>
          </div>`).join("")}
      </div>
      <button class="tombol tombol-utama" style="width:100%;margin-top:16px" onclick="tutupModal()">Tutup</button>`);
  } catch (e) { toast(esc(e.message), true); }
}

// ============================================================
//   FASE 6 — KURASI PAKAR PAUD (ZONA KEPALA, Roadmap #64)
// ============================================================
let kurasiSaring = "semua";  // filter jenis konten dalam antrean

/** Keputusan kurasi — buka modal catatan lalu kirim ke kurasi_konten. */
function putuskanKurasi(jenis, id, judul, keputusan) {
  bukaModal(`
    <h3>${keputusan === "DIKURASI" ? "✅ Kurasi & Terbitkan" : "✎ Minta Perbaikan"}</h3>
    <p class="sub">${esc(judul)}</p>
    <form onsubmit="return kirimKurasi(event)">
      <input type="hidden" id="krJenis" value="${esc(jenis)}">
      <input type="hidden" id="krId" value="${esc(id)}">
      <input type="hidden" id="krKeputusan" value="${esc(keputusan)}">
      <div class="kolom"><label>Catatan kurasi ${keputusan === "DIKURASI" ? "(opsional)" : "(wajib)"}</label>
        <textarea id="krCatatan" placeholder="${keputusan === "DIKURASI"
          ? "Contoh: sesuai perkembangan usia, bahasa lembut, aman."
          : "Tuliskan bagian yang perlu disunting sebelum diajukan ulang…"}"></textarea></div>
      <button class="tombol tombol-utama" style="width:100%" type="submit">
        ${keputusan === "DIKURASI" ? "✅ Terbitkan untuk Anak" : "✎ Kirim Kembali ke Guru"}
      </button>
    </form>`);
}

async function kirimKurasi(ev) {
  ev.preventDefault();
  try {
    const catatan = $("#krCatatan").value.trim();
    const keputusan = $("#krKeputusan").value;
    if (keputusan !== "DIKURASI" && !catatan) gagalKurasi("Catatan perbaikan wajib diisi.");
    await api("kurasi_konten", {
      jenis: $("#krJenis").value,
      id: $("#krId").value,
      keputusan,
      catatan,
    });
    tutupModal();
    toast(keputusan === "DIKURASI" ? "Konten dikurasi & terbit untuk anak ✅" : "Konten dikembalikan untuk perbaikan ✎");
    await muatKurikulum(true);
    kepalaData = await api("data_kepala");
    renderKurasiKepala();
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

function gagalKurasi(pesan) { throw new Error(pesan); }

async function renderKurasiKepala() {
  const w = $("#kepalaKonten");
  let k;
  try {
    k = await muatKurikulum();
  } catch (e) { w.innerHTML = `<div class="kaca">${esc(e.message)}</div>`; return; }

  const semua = k.menunggu || [];
  const antrean = semua.filter((m) => kurasiSaring === "semua" || m.jenis === kurasiSaring);
  const jenisCount = {};
  semua.forEach((m) => { jenisCount[m.jenis] = (jenisCount[m.jenis] || 0) + 1; });
  const labelJenis = { aktivitas: "🧩 Aktivitas", islami: "🕋 Iman & Adab", sains: "🔬 Sains Mini", ebook: "📖 E-book", lagu: "🎵 Lagu & Gerak" };

  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Gerbang Mutu Konten</span>
      <h2>🧬 Kurasi Pakar PAUD</h2>
      <p>Segala konten belajar (aktivitas, kisah &amp; adab, sains, e-book, lagu) melewati kurasi
      sebelum tampil di Zona Anak — alur persetujuan dua mata RAM-014, Roadmap #64.</p>
    </div>
    <div class="grid-3" style="margin-bottom:18px">
      <div class="kaca kpi spektrum"><span class="ikon">⏳</span><b>${semua.length}</b><span>Menunggu Kurasi</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">🧩</span><b>${k.stat.aktivitas}</b><span>Bank Aktivitas</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">🗺</span><b>M${k.minggu_aktif}/40</b><span>Minggu Kurikulum</span></div>
    </div>
    <div class="baris-atas" style="margin-bottom:12px;gap:10px;flex-wrap:wrap">
      <div class="kolom" style="margin-bottom:0;min-width:240px">
        <select id="saringKurasi" onchange="saringAntreanKurasi()">
          <option value="semua" ${kurasiSaring === "semua" ? "selected" : ""}>Semua jenis (${semua.length})</option>
          ${Object.entries(labelJenis).map(([j, l]) => `<option value="${j}" ${kurasiSaring === j ? "selected" : ""}>${l} (${jenisCount[j] || 0})</option>`).join("")}
        </select>
      </div>
      <button class="tombol tombol-kaca tombol-mini" onclick="bukaPetaSetahun()">🗺 Lihat Peta Tematik 40 Minggu</button>
    </div>
    ${antrean.length ? antrean.map((m) => `
      <div class="kaca" style="margin-bottom:12px;border-color:rgba(110,84,144,.4)">
        <div class="baris-atas" style="margin-bottom:8px;gap:8px;flex-wrap:wrap">
          <h3 style="font-size:.95rem">${esc(m.emoji)} ${esc(m.judul)}</h3>
          <div style="display:flex;gap:6px;flex-wrap:wrap">
            <span class="pil pil-ungu">${esc(labelJenis[m.jenis] || m.label)}</span>
            ${Number(m.tingkat) > 0 ? `<span class="pil pil-kuning">tingkat ${m.tingkat}</span>` : ""}
            ${m.dibuat ? `<span class="pil pil-kuning">oleh ${esc(m.dibuat)}</span>` : ""}
          </div>
        </div>
        <div class="aksi" style="display:flex;gap:8px">
          <button class="tombol-status hadir" onclick="putuskanKurasi('${esc(m.jenis)}','${esc(m.id)}','${esc(m.judul).replace(/['"\\]/g, "")}','DIKURASI')">✔ Kurasi &amp; Terbitkan</button>
          <button class="tombol-status alpha" onclick="putuskanKurasi('${esc(m.jenis)}','${esc(m.id)}','${esc(m.judul).replace(/['"\\]/g, "")}','DITOLAK')">✎ Minta Perbaikan</button>
        </div>
      </div>`).join("") : `<div class="kaca"><p style="color:var(--redup)">🎉 Tidak ada antrean — seluruh konten sudah dikurasi pakar.</p></div>`}`;
}

function saringAntreanKurasi() {
  kurasiSaring = $("#saringKurasi") ? $("#saringKurasi").value : "semua";
  renderKurasiKepala();
}

// ============================================================
//        FASE 5 — PPDB KEPALA SEKOLAH (ROADMAP #41)
// ============================================================
async function renderPpdbKepala() {
  const w = $("#kepalaKonten");
  if (!w) return;
  try { ppdbData = await api("data_ppdb"); } catch (e) { toast(esc(e.message), true); return; }
  gambarPpdbKepala();
}

function setPpdbSaring(v) { ppdbSaring = v; gambarPpdbKepala(); }

function gambarPpdbKepala() {
  const w = $("#kepalaKonten");
  if (!w || !ppdbData) return;
  const s = ppdbData.stat;
  const daftar = ppdbData.daftar.filter((p) =>
    ppdbSaring === "semua" || p.status === ppdbSaring);

  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Penerimaan Peserta Didik Baru</span>
      <h2>📝 Verifikasi PPDB Online</h2>
      <p>Pendaftar dari situs publik almunawwaroh.web.id — pendaftaran diterima
      otomatis menjadi murid dengan kode keluarga.</p>
    </div>
    <div class="kpi-grid">
      <div class="kaca kpi spektrum"><span class="ikon">📥</span><b>${s.total}</b><span>Total Pendaftar</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">⏳</span><b>${s.MENUNGGU}</b><span>Menunggu</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">🔍</span><b>${s.PROSES}</b><span>Diproses</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">🎉</span><b>${s.DITERIMA}</b><span>Diterima</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">🍇</span><b>${ppdbData.kelompok.A}</b><span>Calon Kel. A</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">🍈</span><b>${ppdbData.kelompok.B}</b><span>Calon Kel. B</span></div>
    </div>
    <div class="kaca" style="margin-bottom:22px">
      <div class="baris-atas" style="margin-bottom:0">
        <div class="zona-tab">
          ${[["semua", "Semua"], ["MENUNGGU", "Menunggu"], ["PROSES", "Diproses"], ["DITERIMA", "Diterima"], ["DITOLAK", "Ditolak"]].map(([v, l]) => `
            <button class="${ppdbSaring === v ? "aktif" : ""}" onclick="setPpdbSaring('${v}')">${l}${v !== "semua" ? ` ${s[v] ?? 0}` : ""}</button>`).join("")}
        </div>
      </div>
    </div>
    ${daftar.length ? daftar.map((p) => kartuPpdb(p)).join("") : `
    <div class="kaca"><p style="color:var(--redup)">Tidak ada pendaftar pada filter ini. Formulir publik
    menampung pendaftaran baru setiap saat.</p></div>`}
    <div class="kaca" style="margin-top:22px">
      <p style="font-size:.8rem;color:var(--redup)">💡 Alur: <b>Pendaftar mengisi formulir publik</b> →
      kepala memverifikasi berkas (telepon/wawancara) → <b>Proses</b> saat berkas diperiksa →
      <b>Diterima</b> menciptakan data murid + kode keluarga, atau <b>Ditolak</b> dengan catatan yang santun.</p>
    </div>`;
}

function kartuPpdb(p) {
  const [pilCls, pilEmo] = PIL_PPDB[p.status] || ["pil-kuning", "⏳"];
  const aksi = [];
  if (p.status === "MENUNGGU") {
    aksi.push(`<button class="tombol-status izin" onclick="putuskanPpdb('${esc(p.id)}','PROSES')">🔍 Proses Berkas</button>`);
  }
  if (p.status === "MENUNGGU" || p.status === "PROSES") {
    aksi.push(`<button class="tombol-status hadir" onclick="formPutuskanPpdb('${esc(p.id)}','DITERIMA')">✔ Terima</button>`);
    aksi.push(`<button class="tombol-status alpha" onclick="formPutuskanPpdb('${esc(p.id)}','DITOLAK')">✕ Tolak</button>`);
  }
  if (p.status === "DITERIMA" && !p.siswa_id) {
    aksi.push(`<button class="tombol-status hadir" onclick="putuskanPpdb('${esc(p.id)}','DITERIMA')">🎓 Jadikan Murid</button>`);
  }
  if (p.status === "PROSES") {
    aksi.push(`<button class="tombol-status sakit" onclick="formPutuskanPpdb('${esc(p.id)}','MENUNGGU')">↩ Kembalikan</button>`);
  }
  return `
  <div class="kaca kartu-ppdb ${p.status === "DITERIMA" ? "ppdb-diterima" : ""}" style="margin-bottom:14px">
    <div class="baris-atas">
      <div>
        <b style="font-size:1rem">${esc(p.nama_anak)} <span style="font-size:.8rem;color:var(--redup)">${p.jenis_kelamin === "P" ? "👧" : "👦"} ${p.usia} tahun</span></b>
        <p class="ket" style="color:var(--cyan);font-size:.76rem;margin-top:2px;font-family:monospace">${esc(p.no_daftar)}</p>
      </div>
      <span class="pil ${pilCls}">${pilEmo} ${esc(p.status_label)}</span>
    </div>
    <p style="font-size:.82rem;color:var(--redup);margin-bottom:8px">
      🍇 Kelompok ${esc(p.kelompok)} (${p.kelompok === "A" ? "Anggur" : "Melon"}) ·
      🎂 ${tanggal(p.tanggal_lahir, false)} · Gelombang ${p.gelombang}
    </p>
    <p style="font-size:.82rem;color:var(--redup)">
      👤 ${esc(p.nama_wali)} (${esc(p.hubungan)}) · 📱 ${esc(p.telepon)}
    </p>
    <p style="font-size:.8rem;color:var(--redup);margin-top:4px">📍 ${esc(p.alamat)}</p>
    ${p.catatan ? `<p style="font-size:.8rem;color:var(--teks);margin-top:8px">💬 ${esc(p.catatan)}</p>` : ""}
    ${p.catatan_verifikasi ? `<p style="font-size:.78rem;margin-top:8px;padding:10px;border-radius:10px;background:rgba(255,255,255,.55)">
      <b style="color:var(--cyan)">Catatan verifikasi</b> (${esc(p.verifikator)}):<br>${esc(p.catatan_verifikasi)}</p>` : ""}
    ${p.siswa_id ? `<p style="font-size:.75rem;color:var(--emerald);margin-top:8px">🎓 Sudah terdaftar sebagai murid</p>` : ""}
    ${aksi.length ? `<div class="aksi" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px">${aksi.join("")}</div>` : ""}
  </div>`;
}

async function putuskanPpdb(id, status, catatan = "") {
  try {
    const d = await api("putuskan_ppdb", { id, status, catatan });
    if (status === "DITERIMA" && d.siswa_id) {
      toast("🎉 Pendaftar diterima & tercatat sebagai murid baru.");
    } else {
      toast(`Status PPDB menjadi ${status}.`);
    }
    tutupModal();
    renderPpdbKepala();
    kepalaData = await api("data_kepala"); // segarkan KPI beranda
  } catch (e) { toast(esc(e.message), true); }
}

function formPutuskanPpdb(id, status) {
  const p = (ppdbData?.daftar || []).find((x) => x.id === id);
  const judul = status === "DITERIMA" ? "✔ Terima Pendaftar" : status === "DITOLAK" ? "✕ Tolak Pendaftar" : "↩ Kembalikan ke Menunggu";
  bukaModal(`
    <h3>${judul}</h3>
    <p class="sub">${p ? `${esc(p.nama_anak)} · ${esc(p.no_daftar)}` : ""}</p>
    ${status === "DITERIMA" ? `
    <div class="kaca" style="border-color:rgba(11,111,96,.45);margin-bottom:14px">
      <p style="font-size:.8rem;color:var(--redup)">Pendaftar yang <b style="color:var(--emerald)">diterima</b> otomatis
      menjadi murid aktif pada kelas ${p && p.kelompok === "A" ? "Anggur" : "Melon"} beserta
      kode keluarga untuk Zona Keluarga.</p>
    </div>` : ""}
    <form id="frmPutus" onsubmit="return jalankanPutusPpdb(event,'${esc(id)}','${status}')">
      <div class="kolom">
        <label>Catatan verifikasi ${status === "DITOLAK" ? "(disarankan — santun & jelas)" : "(opsional)"}</label>
        <textarea id="putusCatatan" maxlength="500" style="min-height:80px"
          placeholder="${status === "DITOLAK" ? "cth: Kuota Kelompok B gelombang 1 telah penuh; Ananda dapat mendaftar gelombang 2 (Febuari)." : "cth: Berkas lengkap; jadwal berkenalan Sabtu pekan ini."}"></textarea>
      </div>
      <button class="tombol tombol-utama" style="width:100%" type="submit">${judul}</button>
    </form>
    <button class="tombol tombol-kaca tombol-mini" style="width:100%;margin-top:10px" onclick="tutupModal()">Batal</button>`);
}

async function jalankanPutusPpdb(ev, id, status) {
  ev.preventDefault();
  await putuskanPpdb(id, status, $("#putusCatatan").value.trim());
  return false;
}

// ============================================================
//        FASE 5 — PAPAN RISIKO (ROADMAP #53)
// ============================================================
async function renderRisikoKepala() {
  const w = $("#kepalaKonten");
  if (!w) return;
  try { risikoData = await api("data_risiko"); } catch (e) { toast(esc(e.message), true); return; }
  gambarRisikoKepala();
}

function gambarRisikoKepala() {
  const w = $("#kepalaKonten");
  if (!w || !risikoData) return;
  const r = risikoData;
  const daftar = r.daftar.filter((x) => x.status !== "TERTUTUP" || true); // tampil semua, urut skor

  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Kendali Risiko Lembaga</span>
      <h2>⚠ Papan Risiko — RAM-020</h2>
      <p>Register risiko hidup: skor = kemungkinan × dampak. Status naik hanya
      dengan bukti mitigasi, bukan niat baik semata.</p>
    </div>
    <div class="kpi-grid">
      <div class="kaca kpi spektrum"><span class="ikon">📋</span><b>${r.per_status.total}</b><span>Total Risiko</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">🔥</span><b>${r.daftar.filter((x) => x.level.kode === "KRITIS" && x.status !== "TERTUTUP").length}</b><span>Kritis Terbuka</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">⏰</span><b>${r.lewat}</b><span>Lewat Tenggat</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">🛠</span><b>${r.per_status.DIMITIGASI}</b><span>Dimitigasi</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">✅</span><b>${r.per_status.TERTUTUP}</b><span>Tertutup</span></div>
    </div>
    <div class="grid-2">
      <div class="kaca grafik spektrum">
        <h3>🗺 Matriks Risiko 5×5</h3>
        ${matriksRisikoHtml(r.matriks)}
      </div>
      <div class="kaca">
        <h3 style="margin-bottom:14px">🧺 Sebaran Kategori</h3>
        ${Object.entries(r.per_kategori).map(([kat, n]) => `
          <div class="fase-bar">
            <div class="atas"><b>${esc(kat)}</b><span>${n}</span></div>
            <div class="relay"><i style="width:${Math.round(n * 100 / Math.max(1, r.per_status.total))}%"></i></div>
          </div>`).join("") || "<p style='color:var(--redup)'>Belum ada risiko tercatat.</p>"}
      </div>
    </div>
    <div class="kaca" style="margin:22px 0">
      <div class="baris-atas" style="margin-bottom:0">
        <h3 style="font-size:.98rem">📜 Register Risiko (${daftar.length})</h3>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button class="tombol-status hadir" onclick="formRisiko('')">＋ Tambah Risiko</button>
          <button class="tombol-status izin" onclick="cetakPapanRisiko()">🖨 Cetak Register</button>
        </div>
      </div>
    </div>
    ${daftar.length ? daftar.map((x) => kartuRisiko(x)).join("") : `
    <div class="kaca"><p style="color:var(--redup)">Papan risiko masih kosong — catat risiko pertama
    lembaga melalui tombol "Tambah Risiko".</p></div>`}`;
}

const SKALA_M = ["Sangat kecil", "Kecil", "Sedang", "Besar", "Sangat besar"];
const SKALA_D = ["Tidak signifikan", "Minor", "Sedang", "Mayor", "Parah"];

function matriksRisikoHtml(m) {
  // baris = dampak (5 teratas), kolom = kemungkinan (1→5)
  let html = `<div class="matriks-risiko" role="img" aria-label="Matriks risiko 5 kali 5"><span class="mr-y-judul">Dampak ↑</span>`;
  for (let d = 5; d >= 1; d--) {
    html += `<div class="mr-baris"><span class="mr-label">${SKALA_D[d - 1]}</span>`;
    for (let k = 1; k <= 5; k++) {
      const n = (m[k] && m[k][d]) || 0;
      const skor = k * d;
      const warna = skor >= 15 ? "#c25445" : skor >= 10 ? "#c07a2e" : skor >= 5 ? "#8f6a10" : "#075b3f";
      html += `<span class="mr-sel" style="background:${warna}22;border-color:${warna}66">
        <b style="color:${warna}">${n || "·"}</b></span>`;
    }
    html += `</div>`;
  }
  html += `<div class="mr-baris mr-sumbu"><span class="mr-label"></span>${SKALA_M.map((s) => `<span class="mr-label" style="text-align:center">${s}</span>`).join("")}</div>`;
  html += `<span class="mr-x-judul">Kemungkinan →</span></div>`;
  html += `<p style="font-size:.7rem;color:var(--redup);margin-top:8px">Angka = jumlah risiko pada sel.
  Hijau rendah (1–4) · kuning sedang (5–9) · oranye tinggi (10–14) · merah kritis (15–25).</p>`;
  return html;
}

const PIL_RISIKO_STATUS = {
  AKTIF: ["pil-merah", "AKTIF"],
  DIMITIGASI: ["pil-kuning", "DIMITIGASI"],
  TERTUTUP: ["pil-hijau", "TERTUTUP"],
};

function kartuRisiko(x) {
  const [pilCls, pilLabel] = PIL_RISIKO_STATUS[x.status] || ["pil-kuning", x.status];
  const aksi = [];
  if (x.status === "AKTIF") aksi.push(`<button class="tombol-status sakit" onclick="ubahStatusRisiko('${esc(x.id)}','DIMITIGASI')">🛠 Mitigasi Berjalan</button>`);
  if (x.status === "DIMITIGASI") aksi.push(`<button class="tombol-status hadir" onclick="ubahStatusRisiko('${esc(x.id)}','TERTUTUP')">✅ Tutup</button>`);
  if (x.status !== "AKTIF") aksi.push(`<button class="tombol-status izin" onclick="ubahStatusRisiko('${esc(x.id)}','AKTIF')">↩ Aktifkan</button>`);
  aksi.push(`<button class="tombol-status izin" onclick="formRisiko('${esc(x.id)}')">✎ Ubah</button>`);
  aksi.push(`<button class="tombol-status alpha" onclick="konfirmasiHapusRisiko('${esc(x.id)}')">🗑</button>`);

  return `
  <div class="kaca" style="margin-bottom:14px;border-left:3px solid ${x.level.warna}">
    <div class="baris-atas">
      <div>
        <b style="font-size:.98rem">${esc(x.kode)} · ${esc(x.judul)}</b>
        <p class="ket" style="color:var(--redup);font-size:.76rem;margin-top:2px">${esc(x.kategori)} · pemilik ${esc(x.pemilik)}</p>
      </div>
      <span class="pil" style="color:${x.level.warna};background:${x.level.warna}1c;border:1px solid ${x.level.warna}55">
        K${x.kemungkinan} × D${x.dampak} = ${x.skor} · ${esc(x.level.label)}</span>
    </div>
    <p style="font-size:.82rem;color:var(--redup)">${esc(x.deskripsi)}</p>
    <p style="font-size:.8rem;margin-top:8px;padding:10px;border-radius:10px;background:rgba(7,89,79,.05)">
      <b style="color:var(--emerald)">🛡 Mitigasi:</b> ${esc(x.mitigasi)}</p>
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:10px;align-items:center">
      <span class="pil ${pilCls}">${pilLabel}</span>
      <span style="font-size:.76rem;color:${x.lewat ? "var(--coral)" : "var(--redup)"}">
        ⏰ Tenggat: ${tanggal(x.tenggat, false)}${x.lewat ? " — LEWAT!" : ""}</span>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px">${aksi.join("")}</div>
  </div>`;
}

function formRisiko(id) {
  const x = id ? (risikoData?.daftar || []).find((r) => r.id === id) : null;
  bukaModal(`
    <h3>${x ? `✎ Ubah Risiko ${esc(x.kode)}` : "＋ Risikoku Baru"}</h3>
    <p class="sub">Skor dihitung otomatis: kemungkinan × dampak.</p>
    <form id="frmRisiko" onsubmit="return simpanRisiko(event,'${esc(id)}')">
      <div class="grid-2" style="gap:10px">
        <div class="kolom">
          <label>Kategori *</label>
          <select id="rskKategori" required>
            ${["Kesehatan", "Keamanan", "Keuangan", "SDM", "Akademik", "Reputasi", "Sarana", "Digital"].map((k) =>
              `<option ${x && x.kategori === k ? "selected" : ""}>${k}</option>`).join("")}
          </select>
        </div>
        <div class="kolom">
          <label>Status</label>
          <select id="rskStatus">
            ${["AKTIF", "DIMITIGASI", "TERTUTUP"].map((s) =>
              `<option ${(x ? x.status : "AKTIF") === s ? "selected" : ""}>${s}</option>`).join("")}
          </select>
        </div>
      </div>
      <div class="kolom">
        <label>Judul risiko *</label>
        <input id="rskJudul" maxlength="150" required value="${x ? esc(x.judul) : ""}" placeholder="cth: Atap aula bocor saat musim hujan">
      </div>
      <div class="kolom">
        <label>Deskripsi risiko *</label>
        <textarea id="rskDeskripsi" maxlength="1000" required>${x ? esc(x.deskripsi) : ""}</textarea>
      </div>
      <div class="grid-2" style="gap:10px">
        <div class="kolom">
          <label>Kemungkinan (1–5) *</label>
          <select id="rskK" required>
            ${SKALA_M.map((s, i) => `<option value="${i + 1}" ${x && x.kemungkinan === i + 1 ? "selected" : ""}>${i + 1} — ${s}</option>`).join("")}
          </select>
        </div>
        <div class="kolom">
          <label>Dampak (1–5) *</label>
          <select id="rskD" required>
            ${SKALA_D.map((s, i) => `<option value="${i + 1}" ${x && x.dampak === i + 1 ? "selected" : ""}>${i + 1} — ${s}</option>`).join("")}
          </select>
        </div>
      </div>
      <div class="kolom">
        <label>Rencana mitigasi *</label>
        <textarea id="rskMitigasi" maxlength="1000" required>${x ? esc(x.mitigasi) : ""}</textarea>
      </div>
      <div class="grid-2" style="gap:10px">
        <div class="kolom">
          <label>Pemilik / penanggung jawab *</label>
          <input id="rskPemilik" maxlength="100" required value="${x ? esc(x.pemilik) : "Hj. Euis Komariah, S.Pd.AUD"}">
        </div>
        <div class="kolom">
          <label>Tenggat tindak lanjut *</label>
          <input id="rskTenggat" type="date" required value="${x ? esc(x.tenggat) : ""}">
        </div>
      </div>
      <button class="tombol tombol-utama" style="width:100%" type="submit">💾 Simpan Risiko</button>
    </form>
    <button class="tombol tombol-kaca tombol-mini" style="width:100%;margin-top:10px" onclick="tutupModal()">Batal</button>`);
}

async function simpanRisiko(ev, id) {
  ev.preventDefault();
  try {
    await api("simpan_risiko", {
      id,
      kategori: $("#rskKategori").value,
      judul: $("#rskJudul").value.trim(),
      deskripsi: $("#rskDeskripsi").value.trim(),
      kemungkinan: parseInt($("#rskK").value, 10),
      dampak: parseInt($("#rskD").value, 10),
      mitigasi: $("#rskMitigasi").value.trim(),
      pemilik: $("#rskPemilik").value.trim(),
      tenggat: $("#rskTenggat").value,
      status: $("#rskStatus").value,
    });
    toast("Risiko tersimpan di register.");
    tutupModal();
    renderRisikoKepala();
    kepalaData = await api("data_kepala");
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

async function ubahStatusRisiko(id, status) {
  try {
    await api("status_risiko", { id, status });
    toast(`Status risiko menjadi ${status}.`);
    renderRisikoKepala();
    kepalaData = await api("data_kepala");
  } catch (e) { toast(esc(e.message), true); }
}

function konfirmasiHapusRisiko(id) {
  const x = (risikoData?.daftar || []).find((r) => r.id === id);
  bukaModal(`
    <h3>🗑 Hapus Risiko ${esc(x ? x.kode : "")}?</h3>
    <p class="sub">Register risiko sebaiknya dipertahankan sebagai jejak keputusan.
    Pertimbangkan status TERTUTUP sebagai ganti penghapusan.</p>
    <div class="grid-2" style="gap:10px">
      <button class="tombol-status alpha" onclick="jalankanHapusRisiko('${esc(id)}')">🗑 Hapus Permanen</button>
      <button class="tombol tombol-kaca" onclick="tutupModal()">Batal</button>
    </div>`);
}

async function jalankanHapusRisiko(id) {
  try {
    await api("hapus_risiko", { id });
    toast("Risiko dihapus dari register.");
    tutupModal();
    renderRisikoKepala();
    kepalaData = await api("data_kepala");
  } catch (e) { toast(esc(e.message), true); }
}

function cetakPapanRisiko() {
  const r = risikoData;
  if (!r) return;
  bukaModal(`
    <div class="modal-kotak modal-dokumen">
      ${dokumenRisikoHtml(r)}
      <div class="grid-2" style="gap:10px;margin-top:14px">
        <button class="tombol tombol-utama" onclick="cetakDokumen()">🖨 Cetak / Simpan PDF</button>
        <button class="tombol tombol-kaca" onclick="tutupModal()">Tutup</button>
      </div>
    </div>`);
}

function dokumenRisikoHtml(r) {
  return `
  <div class="dokumen">
    <p class="dok-sekolah">RAUDHATUL ATHFAL AL-MUNAWWAROH</p>
    <p class="dok-alamat">Kampung Gunung Guntur, Desa Padasuka, Kec. Sukarame, Kab. Tasikmalaya · almunawwaroh.web.id</p>
    <h3 class="dok-judul">REGISTER RISIKO — PAPAN RISIKO RAM-020</h3>
    <table class="dok-tabel dok-identitas">
      <tr><td>Tanggal cetak</td><td>: ${tanggal(r.hari_ini)}</td><td>Total risiko</td><td>: ${r.per_status.total} (${r.lewat} lewat tenggat)</td></tr>
      <tr><td>Status</td><td>: AKTIF ${r.per_status.AKTIF} · DIMITIGASI ${r.per_status.DIMITIGASI} · TERTUTUP ${r.per_status.TERTUTUP}</td><td>Disusun oleh</td><td>: ${esc(r.kepala)}</td></tr>
    </table>
    <table class="dok-tabel">
      <tr><th style="width:38px">Kode</th><th style="width:120px">Kategori</th><th>Risiko &amp; Deskripsi</th><th style="width:86px">K×D=Skor</th><th>Mitigasi</th><th style="width:128px">Pemilik / Tenggat</th></tr>
      ${r.daftar.map((x) => `
      <tr>
        <td><b>${esc(x.kode)}</b></td>
        <td>${esc(x.kategori)}</td>
        <td><b>${esc(x.judul)}</b><br><span style="font-size:.68rem;color:#4e6e60">${esc(x.deskripsi)}</span><br><span style="font-size:.66rem">${esc(x.status)}</span></td>
        <td>K${x.kemungkinan}×D${x.dampak}=<b>${x.skor}</b><br><span style="font-size:.66rem">${esc(x.level.label)}</span></td>
        <td>${esc(x.mitigasi)}</td>
        <td>${esc(x.pemilik)}<br>${tanggal(x.tenggat, false)}${x.lewat ? " (LEWAT)" : ""}</td>
      </tr>`).join("")}
    </table>
    <div class="dok-ttd">
      <div><p class="dok-kecil">Diperiksa oleh</p><p class="dok-nama-ttd">${esc(r.kepala)}</p><p class="dok-kecil">Kepala RA AL-MUNAWWAROH</p></div>
      <div><p class="dok-kecil">Ditetapkan di Tasikmalaya</p><p class="dok-nama-ttd">${tanggal(r.hari_ini)}</p></div>
    </div>
    <p class="dok-credit">Design by Digiman.id — PT Digital Bisnis Manajemen · Licensing by PT Top Konsultan Internasional · Hosting &amp; Domain by Juragan Website</p>
  </div>`;
}

// ============================================================
//        FASE 5 — LAPORAN BULANAN OTOMATIS (ROADMAP #52)
// ============================================================
function renderBulananKepala() {
  const w = $("#kepalaKonten");
  if (!w) return;
  if (!bulanLaporan) {
    const t = new Date();
    bulanLaporan = `${t.getFullYear()}-${String(t.getMonth() + 1).padStart(2, "0")}`;
  }
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Evaluasi Bulanan</span>
      <h2>📊 Laporan Bulanan Otomatis</h2>
      <p>Disusun langsung dari data hidup — kehadiran, observasi, karya, keluarga,
      PPDB, dan risiko dalam satu dokumen siap cetak.</p>
    </div>
    <div class="kaca" style="margin-bottom:22px">
      <div class="baris-atas" style="margin-bottom:0">
        <div class="kolom" style="margin:0">
          <label for="bulanPilih">Pilih bulan</label>
          <input id="bulanPilih" type="month" value="${bulanLaporan}" onchange="gantiBulanLaporan(this.value)">
        </div>
        <button class="tombol-status hadir" onclick="cetakLaporanBulanan()">🖨 Cetak / Simpan PDF</button>
      </div>
    </div>
    <div id="isiBulanan"><p style="color:var(--redup)">Menyusun laporan…</p></div>`;
  muatLaporanBulanan(bulanLaporan);
}

function gantiBulanLaporan(v) {
  bulanLaporan = v;
  muatLaporanBulanan(v);
}

async function muatLaporanBulanan(bulan) {
  const w = $("#isiBulanan");
  if (!w) return;
  try {
    laporanBulananData = await api("laporan_bulanan", { bulan });
  } catch (e) {
    w.innerHTML = `<div class="kaca"><p style="color:var(--redup)">${esc(e.message)}</p></div>`;
    return;
  }
  const d = laporanBulananData;
  const k = d.kehadiran;
  w.innerHTML = `
    <div class="kpi-grid">
      <div class="kaca kpi spektrum"><span class="ikon">✅</span><b>${k.persen}%</b><span>Kehadiran</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">🗓</span><b>${d.rentang.hari_efektif}</b><span>Hari Efektif</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">📓</span><b>${d.dimensi.reduce((a, x) => a + x.n, 0)}</b><span>Observasi</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">🎨</span><b>${d.karya.DISETUJUI}</b><span>Karya Terbit</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">💬</span><b>${d.pesan_bulan}</b><span>Pesan Keluarga</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">📝</span><b>${d.ppdb_bulan}</b><span>Pendaftar PPDB</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">⭐</span><b>${d.bintang_bulan}</b><span>Bintang Guru</span></div>
      <div class="kaca kpi spektrum"><span class="ikon">🛡</span><b>${d.risiko_kritis}</b><span>Risiko Kritis</span></div>
    </div>
    <div class="kaca spektrum" style="margin-bottom:22px">
      <h3>📝 Ringkasan Naratif — ${esc(d.label)}</h3>
      <p style="font-size:.9rem;line-height:1.8">${esc(d.narasi)}</p>
    </div>
    <div class="grid-2">
      <div class="kaca grafik spektrum">
        <h3>📈 Tren Kehadiran Harian</h3>
        ${grafikGaris(d.tren)}
      </div>
      <div class="kaca grafik spektrum">
        <h3>🏫 Kehadiran per Kelas (%)</h3>
        ${grafikBatang((d.kelas || []).map((x) => ({ n: x.persen, dimensi: x.kelas })))}
        ${(d.kelas || []).map((x) => `<p style="font-size:.8rem;color:var(--redup)">${esc(x.kelas)}: ${x.hadir}/${x.total} catatan · <b style="color:var(--teks)">${x.persen}%</b></p>`).join("")}
      </div>
      <div class="kaca grafik spektrum">
        <h3>📊 Observasi per Dimensi STPPA</h3>
        ${grafikBatang(d.dimensi)}
      </div>
      <div class="kaca">
        <h3 style="margin-bottom:14px">🎚 Sebaran Capaian Bulan Ini</h3>
        ${[["BSB", "Sangat Baik"], ["BSH", "Sesuai Harapan"], ["MB", "Mulai Berkembang"], ["BB", "Belum Berkembang"]].map(([kode, label]) => {
          const n = d.capaian[kode] || 0;
          const total = Object.values(d.capaian).reduce((a, b) => a + b, 0) || 1;
          return `<div class="fase-bar">
            <div class="atas"><b>${kode} — ${label}</b><span>${n}</span></div>
            <div class="relay"><i style="width:${Math.round(n * 100 / total)}%"></i></div>
          </div>`;
        }).join("")}
        <p style="font-size:.76rem;color:var(--redup);margin-top:12px">RPPH mingguan disusun: ${d.rppm_bulan} ·
        Prestasi tercatat: ${d.prestasi_bulan} · Pengumuman: ${d.pengumuman_bulan}</p>
      </div>
    </div>
    <div class="kaca">
      <h3 style="margin-bottom:12px">👩‍🏫 Kontribusi Observasi per Guru</h3>
      ${(d.observasi_guru || []).map((g) => `
        <div class="doa-baris">
          <span style="font-size:1.2rem">📓</span>
          <div class="info"><b>${esc(g.penulis || "—")}</b><span>catatan observasi ${esc(d.label)}</span></div>
          <b style="color:var(--cyan)">${g.n}</b>
        </div>`).join("") || "<p style='color:var(--redup)'>Belum ada observasi bulan ini.</p>"}
    </div>`;
}

function cetakLaporanBulanan() {
  const d = laporanBulananData;
  if (!d) { toast("Menyusun laporan dulu…", true); return; }
  bukaModal(`
    <div class="modal-kotak modal-dokumen">
      ${dokumenBulananHtml(d)}
      <div class="grid-2" style="gap:10px;margin-top:14px">
        <button class="tombol tombol-utama" onclick="cetakDokumen()">🖨 Cetak / Simpan PDF</button>
        <button class="tombol tombol-kaca" onclick="tutupModal()">Tutup</button>
      </div>
    </div>`);
}

function dokumenBulananHtml(d) {
  const k = d.kehadiran;
  const kelasBaris = (d.kelas || []).map((x) =>
    `<tr><td>${esc(x.kelas)}</td><td>${x.hadir}/${x.total}</td><td>${x.persen}%</td></tr>`).join("");
  const dimBaris = (d.dimensi || []).map((x) =>
    `<tr><td>${esc(x.dimensi)}</td><td>${x.n}</td></tr>`).join("");
  return `
  <div class="dokumen">
    <p class="dok-sekolah">RAUDHATUL ATHFAL AL-MUNAWWAROH</p>
    <p class="dok-alamat">Kampung Gunung Guntur, Desa Padasuka, Kec. Sukarame, Kab. Tasikmalaya · almunawwaroh.web.id</p>
    <h3 class="dok-judul">LAPORAN BULANAN LEMBAGA — ${esc(d.label.toUpperCase())}</h3>
    <table class="dok-tabel dok-identitas">
      <tr><td>Periode</td><td>: ${tanggal(d.rentang.mulai, false)} s.d. ${tanggal(d.rentang.selesai, false)}</td><td>Hari efektif</td><td>: ${d.rentang.hari_efektif} hari</td></tr>
      <tr><td>Murid aktif</td><td>: ${d.siswa_aktif}</td><td>Guru &amp; staf</td><td>: ${d.guru_aktif}</td></tr>
      <tr><td>Penyusun</td><td>: ${esc(d.penyusun)}</td><td>Tanggal</td><td>: ${tanggal(d.tanggal)}</td></tr>
    </table>
    <div class="dok-hari"><div class="dok-hari-judul">A. RINGKASAN NARATIF</div>
      <p style="line-height:1.7">${esc(d.narasi)}</p>
    </div>
    <div class="dok-hari"><div class="dok-hari-judul">B. KEHADIRAN</div>
      <table class="dok-tabel">
        <tr><th>Hadir</th><th>Sakit</th><th>Izin</th><th>Alpa</th><th>Total catatan</th><th>Persentase hadir</th></tr>
        <tr style="text-align:center"><td>${k.HADIR}</td><td>${k.SAKIT}</td><td>${k.IZIN}</td><td>${k.ALPHA}</td><td>${k.total}</td><td><b>${k.persen}%</b></td></tr>
      </table>
      ${kelasBaris ? `
      <table class="dok-tabel" style="margin-top:8px">
        <tr><th>Kelas</th><th>Hadir/Catatan</th><th>%</th></tr>${kelasBaris}
      </table>` : ""}
    </div>
    <div class="dok-hari"><div class="dok-hari-judul">C. PEMBELAJARAN &amp; PERKEMBANGAN</div>
      <table class="dok-tabel">
        <tr><th>Indikator</th><th>Jumlah</th></tr>
        <tr><td>Observasi perkembangan (jurnal guru)</td><td>${(d.dimensi || []).reduce((a, x) => a + x.n, 0)}</td></tr>
        <tr><td>Capaian BSB / BSH / MB / BB</td><td>${d.capaian.BSB} / ${d.capaian.BSH} / ${d.capaian.MB} / ${d.capaian.BB}</td></tr>
        <tr><td>RPPH mingguan disusun</td><td>${d.rppm_bulan}</td></tr>
        <tr><td>Karya anak terbit / menunggu</td><td>${d.karya.DISETUJUI} / ${d.karya.MENUNGGU}</td></tr>
        <tr><td>Bintang penguatan dari guru</td><td>${d.bintang_bulan}</td></tr>
        <tr><td>Prestasi &amp; sertifikat</td><td>${d.prestasi_bulan}</td></tr>
      </table>
      ${dimBaris ? `<table class="dok-tabel" style="margin-top:8px"><tr><th>Dimensi STPPA</th><th>Observasi</th></tr>${dimBaris}</table>` : ""}
    </div>
    <div class="dok-hari"><div class="dok-hari-judul">D. KEMITRAAN KELUARGA &amp; PPDB</div>
      <table class="dok-tabel">
        <tr><th>Indikator</th><th>Jumlah</th></tr>
        <tr><td>Pesan dua arah guru ↔ keluarga</td><td>${d.pesan_bulan}</td></tr>
        <tr><td>Pendaftar PPDB online (diterima)</td><td>${d.ppdb_bulan} (${d.ppdb_terima})</td></tr>
        <tr><td>Pengumuman sekolah terbit</td><td>${d.pengumuman_bulan}</td></tr>
      </table>
    </div>
    <div class="dok-hari"><div class="dok-hari-judul">E. TATA KELOLA &amp; RISIKO</div>
      <table class="dok-tabel">
        <tr><th>Indikator</th><th>Jumlah</th></tr>
        <tr><td>Risiko terbuka (kritis)</td><td>${d.risiko_aktif} (${d.risiko_kritis})</td></tr>
      </table>
    </div>
    <div class="dok-ttd">
      <div><p class="dok-kecil">Disusun oleh</p><p class="dok-nama-ttd">${esc(d.penyusun)}</p><p class="dok-kecil">Kepala RA AL-MUNAWWAROH</p></div>
      <div><p class="dok-kecil">Tasikmalaya</p><p class="dok-nama-ttd">${tanggal(d.tanggal)}</p></div>
    </div>
    <p class="dok-credit">Design by Digiman.id — PT Digital Bisnis Manajemen · Licensing by PT Top Konsultan Internasional · Hosting &amp; Domain by Juragan Website</p>
  </div>`;
}

// ============================================================
//                      GRAFIK SVG VANILLA
// ============================================================
function grafikGaris(data) {
  if (!data.length) return "<p style='color:var(--redup)'>Belum ada data.</p>";
  const W = 560, H = 220, P = 36;
  const xs = data.map((_, i) => P + (i * (W - P * 2)) / Math.max(1, data.length - 1));
  const ys = data.map((d) => H - P - (d.persen / 100) * (H - P * 2));
  const titik = xs.map((x, i) => `${x.toFixed(1)},${ys[i].toFixed(1)}`).join(" ");
  const area = `${P},${H - P} ${titik} ${xs[xs.length - 1]},${H - P}`;
  const grid = [0, 25, 50, 75, 100].map((g) => {
    const y = H - P - (g / 100) * (H - P * 2);
    return `<line x1="${P}" y1="${y}" x2="${W - P}" y2="${y}" stroke="rgba(18,63,55,.12)"/>
      <text x="${P - 6}" y="${y + 4}" fill="#4e6e60" font-size="9" text-anchor="end">${g}%</text>`;
  }).join("");
  return `<svg viewBox="0 0 ${W} ${H}" role="img" aria-label="Grafik tren kehadiran">
    ${grid}
    <polygon points="${area}" fill="rgba(11,111,96,.12)"/>
    <polyline points="${titik}" fill="none" stroke="#075b3f" stroke-width="2.5" stroke-linejoin="round"/>
    ${xs.map((x, i) => `
      <circle cx="${x.toFixed(1)}" cy="${ys[i].toFixed(1)}" r="4" fill="#1f7a8c"/>
      <text x="${x.toFixed(1)}" y="${H - 12}" fill="#4e6e60" font-size="8.5" text-anchor="middle">${data[i].tanggal.slice(5)}</text>
      <text x="${x.toFixed(1)}" y="${(ys[i] - 10).toFixed(1)}" fill="#0e3328" font-size="9" text-anchor="middle" font-weight="700">${data[i].persen}%</text>`).join("")}
  </svg>`;
}

function grafikBatang(data) {
  if (!data.length) return "<p style='color:var(--redup)'>Belum ada data.</p>";
  const W = 560, H = 240, P = 30;
  const maks = Math.max(...data.map((d) => d.n), 1);
  const warna = ["#075b3f", "#1f7a8c", "#6e5490", "#8f6a10", "#c25445", "#c05c7c"];
  const bw = Math.min(64, (W - P * 2) / data.length - 14);
  return `<svg viewBox="0 0 ${W} ${H}" role="img" aria-label="Grafik observasi per dimensi">
    ${data.map((d, i) => {
      const x = P + (i * (W - P * 2)) / data.length + 7;
      const h = (d.n / maks) * (H - P * 2.4);
      return `
        <rect x="${x}" y="${H - P - h}" width="${bw}" height="${h}" rx="7" fill="${warna[i % warna.length]}" opacity="0.85"/>
        <text x="${x + bw / 2}" y="${H - P - h - 8}" fill="#0e3328" font-size="11" text-anchor="middle" font-weight="700">${d.n}</text>
        <text x="${x + bw / 2}" y="${H - 10}" fill="#4e6e60" font-size="8" text-anchor="middle">${esc(d.dimensi.length > 14 ? d.dimensi.slice(0, 13) + "…" : d.dimensi)}</text>`;
    }).join("")}
  </svg>`;
}

function grafikDonat(data) {
  if (!data.length) return "<p style='color:var(--redup)'>Belum ada data.</p>";
  const total = data.reduce((a, b) => a + b.n, 0) || 1;
  const warna = ["#075b3f", "#1f7a8c", "#6e5490", "#8f6a10", "#c25445"];
  const R = 70, C = 2 * Math.PI * R;
  let mulai = 0;
  const seg = data.map((d, i) => {
    const porsi = (d.n / total);
    const el = `<circle cx="110" cy="100" r="${R}" fill="none" stroke="${warna[i % warna.length]}" stroke-width="26"
      stroke-dasharray="${(porsi * C).toFixed(1)} ${(C).toFixed(1)}" stroke-dashoffset="${(-mulai * C).toFixed(1)}"
      transform="rotate(-90 110 100)" stroke-linecap="butt" opacity="0.9"/>`;
    mulai += porsi;
    return el;
  }).join("");
  return `<div style="display:flex;gap:22px;align-items:center;flex-wrap:wrap;justify-content:center">
    <svg viewBox="0 0 220 200" width="220" role="img" aria-label="Sebaran kelas">
      ${seg}
      <text x="110" y="96" fill="#0e3328" font-size="26" text-anchor="middle" font-weight="800">${total}</text>
      <text x="110" y="118" fill="#4e6e60" font-size="10" text-anchor="middle">MURID</text>
    </svg>
    <div>${data.map((d, i) => `
      <p style="font-size:.85rem;margin-bottom:6px">
        <span style="display:inline-block;width:11px;height:11px;border-radius:3px;background:${warna[i % warna.length]};margin-right:8px"></span>
        ${esc(d.kelas)} — <b>${d.n}</b> murid</p>`).join("")}
    </div>
  </div>`;
}

// ---------- tanggal ----------
const NAMA_HARI = ["Ahad", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
const NAMA_BULAN = ["", "Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Ags", "Sep", "Okt", "Nov", "Des"];
const NAMA_BULAN_PENUH = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
function tanggal(iso, denganHari = true) {
  const t = new Date(iso + "T00:00:00");
  if (isNaN(t)) return iso;
  const h = denganHari ? NAMA_HARI[t.getDay()] + ", " : "";
  return `${h}${t.getDate()} ${denganHari ? NAMA_BULAN_PENUH[t.getMonth() + 1] : NAMA_BULAN[t.getMonth() + 1]} ${t.getFullYear()}`;
}

// ============================================================
//        FASE 7 — AI PENDAMPING (ROADMAP #67–#77)
// ============================================================

// ---------- Roadmap #73 — Multi-bahasa Zona Anak (tahap 1) ----------
const BAHASA_LIST = [
  ["id", "Bahasa Indonesia", "🇮🇩"],
  ["su", "Basa Sunda", "🥬"],
  ["ar", "اللغة العربية", "🕋"],
  ["en", "English", "🌏"],
];
let bahasaAnak = "id";
try { bahasaAnak = localStorage.getItem("ra_bahasa") || "id"; } catch {}
const KAMUS_ANAK = {
  tab_beranda: { id: "🏠 Beranda", su: "🏠 Imah", ar: "🏠 الرئيسية", en: "🏠 Home" },
  tab_main:    { id: "🎮 Bermain", su: "🎮 Maén", ar: "🎮 ألعاب", en: "🎮 Play" },
  tab_doa:     { id: "🤲 Doa Harian", su: "🤲 Doa Poéan", ar: "🤲 أدعية يومية", en: "🤲 Prayers" },
  tab_baca:    { id: "📖 Baca", su: "📖 Baca", ar: "📖 قراءة", en: "📖 Read" },
  tab_iman:    { id: "🕌 Iman", su: "🕌 Iman", ar: "🕌 إيمان", en: "🕌 Faith" },
  tab_sains:   { id: "🔬 Sains", su: "🔬 Sains", ar: "🔬 علوم", en: "🔬 Science" },
  tab_lagu:    { id: "🎵 Lagu", su: "🎵 Kakawih", ar: "🎵 أناشيد", en: "🎵 Songs" },
  tab_kebun:   { id: "🌱 Kebun", su: "🌱 Kebon", ar: "🌱 حديقة", en: "🌱 Garden" },
  tab_karya:   { id: "🎨 Karya Saya", su: "🎨 Karya Abdi", ar: "🎨 أعمالي", en: "🎨 My Art" },
  keluar:      { id: "Keluar", su: "Kaluar", ar: "خروج", en: "Exit" },
  salam_sub:   { id: "Mari bermain dan belajar hari ini!", su: "Hayu maén sareng diajar dinten ieu!", ar: "هيا نلعب ونتعلم اليوم!", en: "Let's play and learn today!" },
  pilih_bahasa:{ id: "Bahasa", su: "Basa", ar: "اللغة", en: "Language" },
};
function tAnak(k) {
  const e = KAMUS_ANAK[k];
  return e ? (e[bahasaAnak] || e.id) : k;
}
function gantiBahasaAnak(b) {
  bahasaAnak = b;
  try { localStorage.setItem("ra_bahasa", b); } catch {}
  renderAnak();
}

const AI_DIMENSI = ["Nilai Agama & Moral", "Fisik Motorik", "Kognitif", "Bahasa", "Sosial Emosional", "Seni"];
const PIL_AI_JENIS = { JURNAL: "📓 Jurnal", RINGKASAN: "📰 Ringkasan", REKOMENDASI: "🧩 Rekomendasi", SINYAL: "🔔 Sinyal" };
const PIL_AI_STATUS = { DRAF: "pil-kuning", MENUNGGU: "pil-biru", DISETUJUI: "pil-hijau", DITOLAK: "pil-merah" };
const PIL_AI_SINYAL = { KEHADIRAN: "pil-biru", PERKEMBANGAN: "pil-ungu", KETERLIBATAN: "pil-kuning" };

// ---------- Roadmap #67, #68, #70, #71 — Tab AI Zona Guru ----------
async function renderAiGuru() {
  const d = guruData;
  const w = $("#guruKonten");
  const kelasGuru = /melon/i.test(d.guru.posisi || "") ? "Melon" : "Anggur";
  const siswaOps = d.siswa.map((s) => `<option value="${s.id}">${esc(s.emoji)} ${esc(s.nama)} · ${esc(s.kelas)}</option>`).join("");
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Fase 7 · Roadmap #67–#77</span>
      <h2>🤖 AI Pendamping Guru</h2>
      <p>Mesin AI berjalan lokal di server sekolah — AI menyusun draf, <b>Anda tetap pengambil keputusan</b> (Piagam AI Etis).</p>
    </div>
    <div class="grid-2">
      <div class="kaca spektrum">
        <h3>📓 Asisten Jurnal Guru <span class="pil pil-biru">#67</span></h3>
        <p class="ket">Tulis poin kasar → AI menyusun draf narasi utuh → sunting &amp; simpan langsung sebagai observasi resmi.</p>
        <div class="kolom"><label>Ananda</label><select id="aiSiswa">${siswaOps}</select></div>
        <div class="kolom"><label>Dimensi STPPA</label>
          <select id="aiDimensi">${AI_DIMENSI.map((x) => `<option>${esc(x)}</option>`).join("")}</select></div>
        <div class="kolom"><label>Poin kasar (pisahkan dengan ;)</label>
          <textarea id="aiPoin" placeholder="contoh: berbagi mainan dengan teman; menunggu giliran dengan sabar"></textarea></div>
        <button class="tombol tombol-utama" onclick="susunDrafJurnal()">✨ Susun Draf AI</button>
        <div id="aiHasilJurnal" style="margin-top:14px"></div>
      </div>
      <div class="kaca spektrum">
        <h3>📰 Ringkasan Mingguan <span class="pil pil-biru">#68</span></h3>
        <p class="ket">Rangkuman kelas dalam tiga kalimat dari data nyata 5 hari sekolah terakhir.</p>
        <div class="kolom"><label>Kelas</label>
          <select id="aiKelasRing">
            <option value="Anggur" ${kelasGuru === "Anggur" ? "selected" : ""}>🍇 Anggur (Kelompok A)</option>
            <option value="Melon" ${kelasGuru === "Melon" ? "selected" : ""}>🍈 Melon (Kelompok B)</option>
          </select></div>
        <button class="tombol tombol-utama" onclick="susunRingkasan()">✨ Susun Ringkasan</button>
        <div id="aiHasilRing" style="margin-top:14px"></div>
      </div>
      <div class="kaca">
        <h3>🔔 Sinyal Dini Lembut <span class="pil pil-biru">#71</span></h3>
        <p class="ket">Pola dukungan dini tanpa melabeli anak — bahasa selalu lembut.</p>
        <div class="kolom"><label>Kelas</label>
          <select id="aiKelasSinyal">
            <option value="Anggur" ${kelasGuru === "Anggur" ? "selected" : ""}>🍇 Anggur</option>
            <option value="Melon" ${kelasGuru === "Melon" ? "selected" : ""}>🍈 Melon</option>
          </select></div>
        <button class="tombol tombol-utama" onclick="periksaSinyal()">🔍 Periksa Kelas</button>
        <div id="aiHasilSinyal" style="margin-top:14px"></div>
      </div>
      <div class="kaca">
        <h3>🧩 Rekomendasi Aktivitas Personal <span class="pil pil-biru">#70</span></h3>
        <p class="ket">Padanan dimensi yang perlu rangsangan + minat bermain Ananda dari bank aktivitas terkurasi.</p>
        <div class="kolom"><label>Ananda</label><select id="aiSiswaRek">${siswaOps}</select></div>
        <button class="tombol tombol-utama" onclick="susunRekomendasi()">🎯 Susun Rekomendasi</button>
        <div id="aiHasilRek" style="margin-top:14px"></div>
      </div>
    </div>
    <div class="kaca" style="margin-top:22px">
      <h3 style="margin-bottom:12px">🗂 Draf AI Saya — Gerbang Review <span class="pil pil-biru">#74</span></h3>
      <p class="ket">Ringkasan yang ingin tayang di Zona Keluarga wajib diajukan dan disetujui Kepala Sekolah.</p>
      <div id="aiDrafList" class="tabel-gulir" style="max-height:360px"><p class="ket">Memuat draf…</p></div>
    </div>`;
  muatDrafAiGuru();
}

async function susunDrafJurnal() {
  const h = $("#aiHasilJurnal");
  try {
    const r = await api("ai_draf_jurnal", {
      siswa_id: $("#aiSiswa").value,
      dimensi: $("#aiDimensi").value,
      poin: $("#aiPoin").value,
    });
    h.innerHTML = `
      <div class="kaca" style="border-style:dashed">
        <b style="color:var(--cyan)">✨ Draf AI — silakan sunting:</b>
        <textarea id="aiDrafTeks" style="margin-top:8px;min-height:120px">${esc(r.draf)}</textarea>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:10px">
          <select id="aiBintang" style="max-width:130px">
            <option value="0">0 bintang</option><option value="1">1 bintang</option>
            <option value="2" selected>2 bintang</option><option value="3">3 bintang</option>
          </select>
          <select id="aiCapaian" style="max-width:180px">
            <option value="">— capaian (opsional) —</option>
            <option value="BB">BB</option><option value="MB">MB</option>
            <option value="BSH">BSH</option><option value="BSB">BSB</option>
          </select>
          <button class="tombol tombol-utama" onclick="simpanDrafJurnal()">💾 Simpan sebagai Observasi</button>
        </div>
        <p class="ket" style="margin-top:8px">Piagam AI Etis Pasal 1: Anda yang menyetujui catatan ini sebelum tersimpan.</p>
      </div>`;
    toast(r.pesan);
  } catch (e) { toast(esc(e.message), true); }
}

async function simpanDrafJurnal() {
  try {
    await api("simpan_observasi", {
      siswa_id: $("#aiSiswa").value,
      dimensi: $("#aiDimensi").value,
      catatan: $("#aiDrafTeks").value,
      bintang: parseInt($("#aiBintang").value, 10),
      capaian: $("#aiCapaian").value,
    });
    toast("Observasi tersimpan — Alhamdulillah! 📓");
    $("#aiHasilJurnal").innerHTML = "";
  } catch (e) { toast(esc(e.message), true); }
}

async function susunRingkasan() {
  const h = $("#aiHasilRing");
  try {
    const r = await api("ai_ringkasan", { kelas: $("#aiKelasRing").value });
    h.innerHTML = `
      <div class="kaca" style="border-style:dashed">
        <b style="color:var(--cyan)">✨ Tiga kalimat minggu ini:</b>
        <p style="margin-top:8px;line-height:1.7">${esc(r.teks)}</p>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <span class="pil pil-hijau">✅ ${r.angka.hadir_persen}% hadir</span>
          <span class="pil pil-biru">📓 ${r.angka.observasi} observasi</span>
          <span class="pil pil-ungu">🎨 ${r.angka.karya} karya</span>
          <span class="pil pil-kuning">⭐ ${r.angka.bintang} bintang</span>
        </div>
        <button class="tombol tombol-utama" style="margin-top:12px" onclick="ajukanDrafAi('${r.id}')">✉ Ajukan Review Kepala Sekolah</button>
      </div>`;
    muatDrafAiGuru();
  } catch (e) { toast(esc(e.message), true); }
}

async function muatDrafAiGuru() {
  const w = $("#aiDrafList");
  if (!w) return;
  try {
    const r = await api("ai_draf_list", {});
    w.innerHTML = r.draf.length ? r.draf.map((x) => `
      <div class="kaca" style="margin-bottom:10px">
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
          <span class="pil ${PIL_AI_STATUS[x.status] || "pil-biru"}">${esc(x.status)}</span>
          <span class="pil pil-ungu">${PIL_AI_JENIS[x.jenis] || esc(x.jenis)}</span>
          <b>${esc(x.konteks || "—")}</b>
          <span class="ket">${tanggal(x.tanggal, false)}</span>
        </div>
        <p style="font-size:.86rem;color:var(--redup);margin-top:8px">${esc(x.isi)}</p>
        ${x.catatan ? `<p class="ket" style="color:var(--amber)">💬 Catatan peninjau: ${esc(x.catatan)}</p>` : ""}
        ${x.status !== "MENUNGGU" ? `
        <div style="display:flex;gap:8px;margin-top:8px">
          <button class="tombol tombol-utama tombol-mini" onclick="ajukanDrafAi('${x.id}')">✉ Ajukan Review</button>
          <button class="tombol tombol-kaca tombol-mini" onclick="hapusDrafAi('${x.id}')">🗑 Hapus</button>
        </div>` : `<p class="ket">⏳ Menunggu keputusan kepala sekolah.</p>`}
      </div>`).join("") : `<p class="ket">Belum ada draf AI. Susun lewat kartu di atas.</p>`;
  } catch (e) { w.innerHTML = `<p class="ket">${esc(e.message)}</p>`; }
}

async function ajukanDrafAi(id) {
  try {
    const r = await api("ai_ajukan", { id });
    toast(r.pesan);
    muatDrafAiGuru();
  } catch (e) { toast(esc(e.message), true); }
}

async function hapusDrafAi(id) {
  if (!confirm("Hapus draf AI ini?")) return;
  try {
    await api("ai_hapus_draf", { id });
    toast("Draf dihapus.");
    muatDrafAiGuru();
  } catch (e) { toast(esc(e.message), true); }
}

async function periksaSinyal() {
  const h = $("#aiHasilSinyal");
  h.innerHTML = `<p class="ket">Memeriksa pola kelas…</p>`;
  try {
    const r = await api("ai_sinyal", { kelas: $("#aiKelasSinyal").value });
    h.innerHTML = r.sinyal.length ? r.sinyal.map((s) => `
      <div class="kaca" style="margin-bottom:10px;border-style:dashed">
        <b>${esc(s.emoji)} ${esc(s.nama)}</b>
        ${s.sinyal.map((x) => `
          <div style="margin-top:8px">
            <span class="pil ${PIL_AI_SINYAL[x.jenis] || "pil-biru"}">${esc(x.jenis)}</span>
            <p style="font-size:.87rem;margin-top:6px">${esc(x.pesan)}</p>
            <p class="ket">💡 ${esc(x.saran)}</p>
          </div>`).join("")}
      </div>`).join("") + `<p class="ket">Nama tak pernah dilabeli — hanya pola dukungan (Piagam Pasal 3).</p>`
      : `<div class="kaca" style="border-style:dashed"><b>✨ Alhamdulillah — ${r.tanpa_sinyal} anak tumbuh dalam pola sehat.</b><p class="ket">Tidak ada sinyal yang perlu perhatian khusus saat ini.</p></div>`;
  } catch (e) { h.innerHTML = `<p class="ket">${esc(e.message)}</p>`; }
}

async function susunRekomendasi() {
  const h = $("#aiHasilRek");
  h.innerHTML = `<p class="ket">Memadankan aktivitas…</p>`;
  try {
    const r = await api("ai_rekomendasi", { siswa_id: $("#aiSiswaRek").value });
    h.innerHTML = `
      <div class="kaca" style="border-style:dashed">
        <p style="font-size:.9rem">🎯 Fokus rangsangan: ${r.fokus.length ? r.fokus.map((f) => `<span class="pil pil-ungu">${esc(f)}</span>`).join(" ") : "semua aspek berjalan baik"}</p>
        <p class="ket">Minat bermain 30 hari: <b>${esc(r.minat)}</b></p>
        ${r.rekomendasi.map((a) => `
          <div style="margin-top:12px;padding-top:12px;border-top:1px solid rgba(18,63,55,.12)">
            <b>${esc(a.emoji)} ${esc(a.judul)}</b> <span class="pil pil-biru">${esc(a.tingkat_info.label)} ${esc(a.tingkat_info.emoji)}</span>
            <p class="ket" style="margin-top:4px">${esc(a.kategori)} · ${esc(a.dimensi)}</p>
            <p style="font-size:.85rem;color:var(--redup);margin-top:4px">${esc(a.langkah)}</p>
            <p class="ket" style="color:var(--emerald)">✨ ${esc(a.alasan)}</p>
          </div>`).join("")}
        ${!r.rekomendasi.length ? `<p class="ket">Belum ada padanan terkurasi untuk fokus ini — tambah lewat tab Kurikulum.</p>` : ""}
      </div>`;
  } catch (e) { h.innerHTML = `<p class="ket">${esc(e.message)}</p>`; }
}

// ---------- Roadmap #74, #75, #76, #77 — Pusat AI Zona Kepala ----------
async function renderAiKepala() {
  const w = $("#kepalaKonten");
  w.innerHTML = `<div class="kop-judul"><span class="senar">Fase 7 · Roadmap #67–#77</span>
    <h2>🤖 Pusat AI Pendamping</h2><p>Gerbang manusia, prediksi, piagam, dan audit — memuat data…</p></div>`;
  let x;
  try {
    x = (await api("data_ai", {}));
  } catch (e) {
    w.innerHTML += `<div class="kaca"><p class="ket">${esc(e.message)}</p></div>`;
    return;
  }
  const gra = (arr, judul, emoji) => `
    <div class="kaca grafik spektrum">
      <h3>${emoji} ${judul}</h3>
      ${arr.map((b) => `
        <div class="fase-bar">
          <div class="atas"><b>${esc(b.hari)}</b><span>${b.persen === null ? "data terbatas" : b.persen + "%"}</span></div>
          <div class="relay"><i style="width:${b.persen === null ? 0 : b.persen}%"></i></div>
        </div>`).join("")}
    </div>`;

  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Fase 7 · Roadmap #67–#77</span>
      <h2>🤖 Pusat AI Pendamping</h2>
      <p>Manusia pengambil keputusan, AI penyusun draf — ${tanggal(x.hari_ini)}</p>
    </div>
    <div class="kpi-grid">
      <div class="kaca kpi"><span class="ikon">⏳</span><b>${x.stat.menunggu}</b><span>Menunggu Review</span></div>
      <div class="kaca kpi"><span class="ikon">✅</span><b>${x.stat.disetujui}</b><span>Disetujui</span></div>
      <div class="kaca kpi"><span class="ikon">↩</span><b>${x.stat.ditolak}</b><span>Dikembalikan</span></div>
      <div class="kaca kpi"><span class="ikon">📝</span><b>${x.stat.draf}</b><span>Draf Guru</span></div>
      <div class="kaca kpi"><span class="ikon">💬</span><b>${x.stat.faq}</b><span>Entri FAQ</span></div>
    </div>

    <div class="kaca spektrum" style="margin-top:22px">
      <h3>🛂 Antrean Review Konten AI <span class="pil pil-biru">#74</span></h3>
      <p class="ket">Konten AI baru tayang di Zona Keluarga setelah Anda menyetujui (gerbang manusia).</p>
      <div id="aiAntrean">${x.antrean.length ? x.antrean.map((k) => `
        <div class="kaca" style="margin-top:12px;border-style:dashed">
          <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            <span class="pil pil-ungu">${PIL_AI_JENIS[k.jenis] || esc(k.jenis)}</span>
            <b>${esc(k.konteks || k.siswa || "—")}</b>
            <span class="ket">oleh ${esc(k.pembuat)} · ${tanggal(k.tanggal, false)}</span>
          </div>
          <p style="margin-top:8px;line-height:1.7">${esc(k.isi)}</p>
          <div class="kolom" style="margin-top:10px"><label>Catatan (wajib bila menolak)</label>
            <input id="catAi${k.id}" placeholder="contoh: sebutkan nama aktivitasnya"></div>
          <div style="display:flex;gap:10px;margin-top:10px">
            <button class="tombol tombol-utama tombol-mini" onclick="putusAi('${k.id}','DISETUJUI')">✅ Setujui &amp; Terbitkan</button>
            <button class="tombol tombol-kaca tombol-mini" onclick="putusAi('${k.id}','DITOLAK')">↩ Kembalikan</button>
          </div>
        </div>`).join("") : `<p class="ket">✨ Antrean bersih — tidak ada konten AI yang menunggu.</p>`}</div>
    </div>

    <div class="kaca" style="margin-top:22px">
      <h3>🕘 Riwayat Keputusan Terbaru</h3>
      ${x.riwayat.length ? `<div class="tabel-gulir"><table><thead><tr><th>Tanggal</th><th>Jenis</th><th>Konteks</th><th>Penulis</th><th>Peninjau</th><th>Status</th></tr></thead><tbody>
        ${x.riwayat.map((k) => `<tr><td>${tanggal(k.tanggal, false)}</td><td>${PIL_AI_JENIS[k.jenis] || esc(k.jenis)}</td>
        <td>${esc(k.konteks || k.siswa || "—")}</td><td>${esc(k.pembuat)}</td><td>${esc(k.peninjau)}</td>
        <td><span class="pil ${PIL_AI_STATUS[k.status] || "pil-biru"}">${esc(k.status)}</span></td></tr>`).join("")}
      </tbody></table></div>` : `<p class="ket">Belum ada keputusan.</p>`}
    </div>

    <div class="grid-2" style="margin-top:22px">
      ${gra(x.prediksi.kelas.Anggur || [], "Prediksi Kehadiran Kelas Anggur (28 hari)", "🔮")}
      ${gra(x.prediksi.kelas.Melon || [], "Prediksi Kehadiran Kelas Melon (28 hari)", "🔮")}
    </div>
    <div class="kaca" style="margin-top:18px">
      <h3>🧭 Saran Penjadwalan <span class="pil pil-biru">#75</span></h3>
      ${x.prediksi.saran.map((s) => `<p style="font-size:.9rem;line-height:1.7">💡 ${esc(s)}</p>`).join("")}
      <p class="ket">Rentang data: ${esc(x.prediksi.rentang)} — alat perencanaan, bukan penilaian anak.</p>
    </div>

    <div class="kaca spektrum" style="margin-top:22px">
      <h3>📜 Piagam AI Etis <span class="pil pil-biru">#76</span></h3>
      <div class="grid-3" style="margin-top:12px">
        ${x.piagam.map((p) => `
          <div class="kaca" style="border-style:dashed">
            <b style="color:var(--cyan)">Pasal ${p.nomor} — ${esc(p.judul)}</b>
            <p style="font-size:.86rem;color:var(--redup);margin-top:6px">${esc(p.isi)}</p>
          </div>`).join("")}
      </div>
    </div>

    <div class="kaca" style="margin-top:22px">
      <h3>🛡 Audit AI Berkala <span class="pil pil-biru">#77</span></h3>
      <p class="ket">Pemeriksaan enam gerbang Piagam AI Etis — keadilan, privasi, dan bias, tiap kuartal.</p>
      <button class="tombol tombol-utama" onclick="jalankanAuditAi()">🔍 Jalankan Audit Kuartal Ini</button>
      <div id="aiHasilAudit" style="margin-top:14px"></div>
      ${x.audit.length ? `<div class="tabel-gulir" style="margin-top:16px"><table><thead><tr><th>Kuartal</th><th>Tanggal</th><th>Pemeriksa</th><th>Skor</th><th>Catatan</th></tr></thead><tbody>
        ${x.audit.map((a) => `<tr><td><b>${esc(a.kuartal)}</b></td><td>${tanggal(a.tanggal, false)}</td><td>${esc(a.pemeriksa)}</td>
        <td><span class="pil ${a.skor >= 80 ? "pil-hijau" : a.skor >= 60 ? "pil-kuning" : "pil-merah"}">${a.skor}/100</span></td><td>${esc(a.catatan || "—")}</td></tr>`).join("")}
      </tbody></table></div>` : `<p class="ket" style="margin-top:12px">Belum ada audit tercatat — jalankan audit pertama.</p>`}
    </div>`;
}

async function putusAi(id, keputusan) {
  const inp = $("#catAi" + id);
  const isiCatatan = inp ? inp.value.trim() : "";
  if (keputusan === "DITOLAK" && !isiCatatan) {
    toast("Tuliskan catatan perbaikan sebelum mengembalikan.", true);
    return;
  }
  try {
    const r = await api("putuskan_ai", { id, keputusan, catatan: isiCatatan });
    toast(r.pesan);
    renderAiKepala();
  } catch (e) { toast(esc(e.message), true); }
}

async function jalankanAuditAi() {
  const h = $("#aiHasilAudit");
  h.innerHTML = `<p class="ket">Menjalankan enam pemeriksaan otomatis…</p>`;
  try {
    const r = await api("simpan_audit_ai", {});
    const hs = r.hasil;
    h.innerHTML = `
      <div class="kaca spektrum">
        <div style="display:flex;gap:14px;align-items:center;flex-wrap:wrap">
          <span style="font-size:2rem">${hs.skor >= 80 ? "🟢" : hs.skor >= 60 ? "🟡" : "🔴"}</span>
          <div><b style="font-size:1.1rem">Skor ${hs.skor}/100</b>
          <div class="ket">Kuartal ${esc(hs.kuartal)} · ${tanggal(hs.dibuat, false)} — ${esc(r.pesan)}</div></div>
        </div>
        <div class="tabel-gulir" style="margin-top:12px"><table><thead><tr><th>Gerbang</th><th>Pemeriksaan</th><th>Status</th><th>Detail</th></tr></thead><tbody>
          ${hs.temuan.map((t) => `<tr><td><b>${esc(t.kode)}</b></td><td>${esc(t.judul)}</td>
          <td>${t.lulus ? `<span class="pil pil-hijau">LULUS</span>` : `<span class="pil pil-merah">PERLU PERBAIKAN</span>`}</td>
          <td style="font-size:.8rem;color:var(--redup)">${esc(t.catatan)}</td></tr>`).join("")}
        </tbody></table></div>
      </div>`;
    toast(r.pesan);
  } catch (e) { h.innerHTML = `<p class="ket">${esc(e.message)}</p>`; }
}

// ---------- Roadmap #69 — FAQ Pintar Zona Keluarga ----------
function renderFaqKeluarga() {
  const w = $("#keluargaKonten");
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Bantuan 24/7</span>
      <h2>💬 FAQ Pintar Keluarga</h2>
      <p>Tanya apa saja seputar sekolah — jawaban dari basis pengetahuan terkurasi sekolah, kapan pun tanpa menunggu.</p>
    </div>
    <div class="kaca spektrum" style="max-width:720px">
      <form onsubmit="return tanyaFaqKeluarga(event)">
        <div class="kolom"><label>Pertanyaan Anda</label>
          <input id="faqTanya" maxlength="300" placeholder="contoh: bagaimana cara melihat rapor anak?" autocomplete="off"></div>
        <button class="tombol tombol-utama" type="submit">🔍 Cari Jawaban</button>
      </form>
      <div id="faqHasil" style="margin-top:16px"></div>
    </div>
    <div class="kaca" style="margin-top:20px;max-width:720px">
      <h3>🧭 Pertanyaan Populer</h3>
      <div id="faqSaran" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px"></div>
      <p class="ket" style="margin-top:12px">Jawaban FAQ disusun dan dikurasi sekolah — untuk keputusan penting, mesin selalu mengarahkan Anda ke manusia (guru atau kepala sekolah).</p>
    </div>`;
  isiSaranFaq();
}

async function isiSaranFaq() {
  try {
    const r = await api("tanya_faq", { pertanyaan: "" });
    $("#faqSaran").innerHTML = (r.saran || []).map((s) => `
      <button class="tombol tombol-kaca tombol-mini" onclick="klikSaranFaq(this)">${esc(s)}</button>`).join("");
    $("#faqHasil").innerHTML = `<p class="ket">💡 Ketik pertanyaan, atau klik salah satu pertanyaan populer di bawah.</p>`;
  } catch (e) {
    $("#faqSaran").innerHTML = "";
    $("#faqHasil").innerHTML = `<p class="ket">${esc(e.message)}</p>`;
  }
}

function klikSaranFaq(btn) {
  $("#faqTanya").value = btn.textContent;
  tanyaFaqKeluarga(new Event("submit"));
}

async function tanyaFaqKeluarga(ev) {
  ev.preventDefault();
  const q = $("#faqTanya").value.trim();
  if (!q) return false;
  const h = $("#faqHasil");
  h.innerHTML = `<p class="ket">Mencari jawaban terbaik…</p>`;
  try {
    const r = await api("tanya_faq", { pertanyaan: q });
    h.innerHTML = r.cocok.length ? r.cocok.map((c, i) => `
      <div class="kaca ${i === 0 ? "spektrum" : ""}" style="margin-top:10px;border-style:dashed">
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
          <span class="pil pil-ungu">${esc(c.kategori)}</span>
          <span class="pil pil-biru">${c.persen}% cocok</span>
        </div>
        <b style="display:block;margin-top:8px">${esc(c.pertanyaan)}</b>
        <p style="font-size:.92rem;line-height:1.7;margin-top:6px">${esc(c.jawaban)}</p>
      </div>`).join("") + `<p class="ket" style="margin-top:10px">Masih kurang jelas? Ajukan lewat tab 💬 Pesan ke guru kelas.</p>`
      : `<div class="kaca" style="margin-top:10px;border-style:dashed">
          <p>Belum ada jawaban yang cocok. 💡 Coba kata kunci lain, atau ajukan lewat tab 💬 Pesan — guru akan menjawab dengan hangat.</p>
        </div>`;
  } catch (e) { h.innerHTML = `<p class="ket">${esc(e.message)}</p>`; }
  return false;
}

// ---------- Roadmap #72 — Chatbot PPDB Publik 24/7 ----------
function bukaChatbotPpdb() {
  bukaModal(`
    <h3 style="margin-bottom:4px">🤖 Pendamping PPDB 24/7</h3>
    <p class="ket">Tanya seputar pendaftaran — dijawab mesin AI lokal sekolah; untuk keputusan penting kami arahkan ke manusia.</p>
    <div id="chatLog" class="chat-log" style="margin-top:12px"></div>
    <form onsubmit="return kirimChatPpdb(event)" style="display:flex;gap:8px;margin-top:12px">
      <input id="chatTanya" maxlength="300" placeholder="Tulis pertanyaan…" autocomplete="off" style="flex:1">
      <button class="tombol tombol-utama" type="submit">Kirim</button>
    </form>
    <div id="chatSaran" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px"></div>`);
  chatBubble("bot", "Assalamu'alaikum! 🌟 Saya pendamping PPDB RA AL-MUNAWWAROH. Silakan tanya apa saja tentang pendaftaran — cara daftar, usia, dokumen, atau jadwal gelombang.");
  isiSaranChat();
}

function chatBubble(sisi, teks, persen) {
  const log = $("#chatLog");
  if (!log) return;
  const wadah = document.createElement("div");
  wadah.className = "chat-bbl " + (sisi === "saya" ? "chat-saya" : "chat-bot");
  wadah.innerHTML = `${persen ? `<span class="pil pil-biru">${persen}% cocok</span> ` : ""}${esc(teks)}`;
  log.appendChild(wadah);
  log.scrollTop = log.scrollHeight;
}

async function isiSaranChat() {
  try {
    const r = await api("chatbot_saran", {});
    $("#chatSaran").innerHTML = (r.saran || []).map((s) => `
      <button class="tombol tombol-kaca tombol-mini" onclick="klikSaranChat(this)">${esc(s)}</button>`).join("");
  } catch (e) { $("#chatSaran").innerHTML = ""; }
}

function klikSaranChat(btn) {
  const inp = $("#chatTanya");
  if (!inp) return;
  inp.value = btn.textContent;
  kirimChatPpdb(new Event("submit"));
}

async function kirimChatPpdb(ev) {
  ev.preventDefault();
  const inp = $("#chatTanya");
  const q = (inp.value || "").trim();
  if (!q) return false;
  chatBubble("saya", q);
  inp.value = "";
  try {
    const r = await api("chatbot_ppdb", { pertanyaan: q });
    chatBubble("bot", r.jawaban, r.sumber === "faq" ? 95 : undefined);
    $("#chatSaran").innerHTML = (r.saran || []).map((s) => `
      <button class="tombol tombol-kaca tombol-mini" onclick="klikSaranChat(this)">${esc(s)}</button>`).join("");
  } catch (e) { chatBubble("bot", e.message); }
  return false;
}

function pasangChatbotFab() {
  if ($("#btnChatbotFab") || (window.RA_INISIAL && window.RA_INISIAL.perluInstal)) return;
  const fab = document.createElement("button");
  fab.className = "chat-fab";
  fab.id = "btnChatbotFab";
  fab.setAttribute("aria-label", "Tanya PPDB 24/7");
  fab.innerHTML = "🤖<span>Tanya PPDB</span>";
  fab.onclick = bukaChatbotPpdb;
  document.body.appendChild(fab);
  // tombol pendamping di seksi PPDB landing
  const lacak = $("#btnPpdbLacak");
  if (lacak) {
    const b = document.createElement("button");
    b.className = "tombol tombol-kaca";
    b.innerHTML = "🤖 Tanya PPDB 24/7";
    b.onclick = bukaChatbotPpdb;
    lacak.parentNode.insertBefore(b, lacak.nextSibling);
  }
}

// ============================================================
//                      BOOT
// ============================================================
// pertahankan HTML landing dari index.php — simpan sebelum JS mengganti apa pun
const LANDING_HTML = $("#tampilan").innerHTML;
renderLanding();
renderDunia();
pasangPendengarPublik();
pasangChatbotFab(); // Fase 7 — Roadmap #72: tombol apung Chatbot PPDB

// matikan cache lama
// ============================================================
//      FASE 8 — KEAMANAN & SKALA (Zona Kepala Sekolah)
//      Skor uji keamanan · status layanan · backup harian ·
//      jejak audit · persetujuan privasi · SOP insiden
// ============================================================
let keamananData = null;
let auditHal = 1;
let auditCari = "";

async function renderKeamanan() {
  const w = $("#kepalaKonten");
  if (!w) return;
  w.innerHTML = `<div class="kop-judul"><span class="senar">Fase 8</span>
    <h2>🔐 Pusat Keamanan &amp; Skala</h2></div>
    <div class="kaca"><p style="color:var(--redup)">Memeriksa seluruh lapisan keamanan…</p></div>`;
  try {
    const [d, aud, bk, prv] = await Promise.all([
      api("skor_keamanan"),
      api("audit_daftar", { halaman: auditHal, cari: auditCari }),
      api("backup_daftar"),
      api("privasi_status"),
    ]);
    keamananData = { d, aud, bk, prv };
    const skor = d.skor.skor;
    const warnaSkor = skor >= 80 ? "var(--emerald)" : (skor >= 50 ? "#8f6a10" : "#c25445");
    const ikonStatus = { ok: ["✔", "pil-hijau"], perhatian: ["!", "pil-kuning"], buruk: ["✕", "pil-merah"] };
    const fmtUkuran = (n) => n > 1048576 ? (n / 1048576).toFixed(1) + " MB" : Math.max(1, Math.round(n / 1024)) + " KB";

    w.innerHTML = `
      <div class="kop-judul">
        <span class="senar">Fase 8 — Roadmap #78–#88</span>
        <h2>🔐 Pusat Keamanan &amp; Skala</h2>
        <p>${tanggal(d.waktu.slice(0, 10))} · 11 langkah keamanan aktif melindungi data anak.</p>
      </div>

      <div class="grid-2" style="margin-bottom:22px">
        <div class="kaca spektrum" style="text-align:center">
          <h3 style="margin-bottom:14px">🧪 Skor Uji Keamanan Otomatis</h3>
          <div style="display:inline-block;padding:22px 30px;border-radius:50%;border:6px solid ${warnaSkor};margin-bottom:12px">
            <b style="font-size:2.6rem;color:${warnaSkor}">${skor}</b><span style="color:var(--redup);font-size:.85rem">/100</span>
          </div>
          <p style="font-size:.8rem;color:var(--redup)">${skor >= 80 ? "Tangguh — pertahankan." : skor >= 50 ? "Cukup — tuntaskan butir kuning di bawah." : "Perlu perhatian segera!"}</p>
          <p style="font-size:.72rem;color:var(--redup);margin-top:8px">PHP ${esc(d.skor.versi_php || "?")} · OpenSSL ${d.skor.openssl ? "aktif" : "tidak ada"}</p>
        </div>
        <div class="kaca">
          <h3 style="margin-bottom:12px">📡 Status Layanan</h3>
          <div class="doa-baris"><span style="font-size:1.3rem">🗄</span><div class="info">
            <b>Basis data</b><span>${d.kesehatan ? (d.kesehatan.db ? "Terhubung" : "GANGGUAN") : "Belum ada potret cron — jalankan tugas otomatis"}</span></div>
            <span class="pil ${d.kesehatan && d.kesehatan.db ? "pil-hijau" : "pil-kuning"}">${d.kesehatan && d.kesehatan.db ? "OK" : "?"}</span></div>
          <div class="doa-baris"><span style="font-size:1.3rem">⏱</span><div class="info">
            <b>Kesehatan rutin (uptime)</b><span>${d.uptime !== null && d.uptime !== undefined ? d.uptime + "% dari 30 pemeriksaan terakhir" : "Belum ada riwayat — pasang cron harian"}</span></div>
            <span class="pil ${d.uptime >= 90 ? "pil-hijau" : "pil-kuning"}">${d.uptime !== null && d.uptime !== undefined ? d.uptime + "%" : "—"}</span></div>
          <div class="doa-baris"><span style="font-size:1.3rem">💾</span><div class="info">
            <b>Backup terakhir</b><span>${d.backup ? esc(String(d.backup.dibuat_pada || "")) + " · " + fmtUkuran(d.backup.ukuran || 0) : "Belum pernah"}</span></div>
            <span class="pil ${d.backup ? "pil-hijau" : "pil-merah"}">${d.backup ? "ADA" : "TIDAK ADA"}</span></div>
          <div class="doa-baris"><span style="font-size:1.3rem">🩺</span><div class="info">
            <b>Ruang disk server</b><span>${d.kesehatan && d.kesehatan.persediaan !== null ? d.kesehatan.persediaan + "% tersedia" : "—"}</span></div>
            <span class="pil ${!d.kesehatan || d.kesehatan.persediaan === null || d.kesehatan.persediaan > 15 ? "pil-hijau" : "pil-merah"}">DISK</span></div>
          <p style="font-size:.72rem;color:var(--redup);margin-top:10px;line-height:1.7">
            Titik pemantauan publik untuk layanan eksternal (UptimeRobot dsb.):
            <code style="font-size:.68rem">status.php</code> — mengembalikan status tanpa data.</p>
        </div>
      </div>

      <div class="kaca" style="margin-bottom:22px">
        <h3 style="margin-bottom:14px">📋 Hasil Pemeriksaan &amp; Perbaikan</h3>
        ${d.skor.butir.map((b) => `
          <div class="doa-baris">
            <span class="pil ${ikonStatus[b.status][1]}">${ikonStatus[b.status][0]}</span>
            <div class="info"><b>${esc(b.judul)}</b><span>${esc(b.catatan)}</span></div>
            <span style="font-size:.7rem;color:var(--redup)">bobot ${b.bobot}</span>
          </div>`).join("")}
        <button class="tombol tombol-kaca tombol-mini" style="margin-top:14px" onclick="jalankanEnkripsi()">🔄 Jalankan Ulang Pemeriksaan + Enkripsi Kontak PPDB Tertinggal</button>
      </div>

      <div class="grid-2" style="margin-bottom:22px">
        <div class="kaca">
          <div class="baris-atas" style="margin-bottom:12px">
            <h3 style="font-size:.98rem">💾 Backup Harian</h3>
            <button class="tombol tombol-status hadir" onclick="buatBackup()">＋ Buat Sekarang</button>
          </div>
          ${(bk.daftar || []).length ? bk.daftar.map((b) => `
            <div class="doa-baris">
              <span style="font-size:1.2rem">🗜</span>
              <div class="info"><b>${esc(b.nama)}</b>
                <span>${esc(String(b.dibuat_pada || ""))} · ${b.tabel} tabel · ${b.baris} baris · ${fmtUkuran(b.ukuran)}</span></div>
              <div class="aksi" style="display:flex;gap:6px">
                <button class="tombol-status izin" onclick="unduhBackup('${esc(b.id)}','${esc(b.nama)}')">Unduh</button>
                <button class="tombol-status alpha" onclick="hapusBackup('${esc(b.id)}')">✕</button>
              </div>
            </div>`).join("") : `<p style="color:var(--redup);font-size:.85rem">Belum ada backup. Buat manual + pasang cron harian (PANDUAN bagian Backup Harian):<br>
            <code style="font-size:.68rem">curl -s "https://almunawwaroh.web.id/cron.php?token=$CRON_TOKEN"</code></p>`}
          <p style="font-size:.72rem;color:var(--redup);margin-top:10px">Otomatis: 14 berkas terakhir dipertahankan, sisanya terhapus sendiri.</p>
        </div>
        <div class="kaca">
          <h3 style="margin-bottom:12px">🚨 SOP Insiden Keamanan (Ringkas)</h3>
          <p style="font-size:.82rem;color:var(--redup);line-height:1.9">
            <b style="color:var(--teks)">1. Amankan.</b> Ganti sandi akun terdampak, nonaktifkan akses sementara, sisihkan bukti (jejak audit).<br>
            <b style="color:var(--teks)">2. Laporkan.</b> Kabari kepala sekolah maksimal 1×24 jam; insiden data anak dilaporkan ke yayasan.<br>
            <b style="color:var(--teks)">3. Pulihkan.</b> Pulihkan dari backup terakhir yang bersih, uji ulang, catat di register risiko.<br>
            <b style="color:var(--teks)">4. Beritahu.</b> Keluarga terdampak diberi tahu jujur maksimal 3 hari kerja.<br>
            <b style="color:var(--teks)">5. Pelajari.</b> Perbaiki akar masalah, perbarui SOP-INSIDEN-KEAMANAN.txt.</p>
          <p style="font-size:.72rem;color:var(--redup)">Runbook lengkap: berkas SOP-INSIDEN-KEAMANAN.txt di paket deploy.</p>
        </div>
      </div>

      <div class="kaca" style="margin-bottom:22px">
        <div class="baris-atas" style="margin-bottom:12px">
          <h3 style="font-size:.98rem">🧾 Jejak Audit — siapa · kapan · apa</h3>
          <span class="pil pil-biru">${aud.total} catatan</span>
        </div>
        <form onsubmit="return muatAuditBaru(event)" style="display:flex;gap:8px;margin-bottom:12px">
          <input id="auditCariKotak" placeholder="Cari aksi / pengguna / objek…" value="${esc(auditCari)}" style="flex:1">
          <button class="tombol tombol-kaca tombol-mini" type="submit">🔎 Cari</button>
        </form>
        ${(aud.rekap || []).length ? `<p style="font-size:.7rem;color:var(--redup);margin-bottom:10px">
          ${(aud.rekap || []).map((r) => `<button class="tombol tombol-kaca tombol-mini" style="margin:2px" onclick="auditPil('${esc(r.aksi)}')">${esc(r.aksi)} (${r.n})</button>`).join("")}</p>` : ""}
        <div style="overflow-x:auto">
          <table style="width:100%;border-collapse:collapse;font-size:.78rem">
            <thead><tr style="color:var(--redup);text-align:left">
              <th style="padding:8px 6px;border-bottom:1px solid var(--garis)">Waktu</th>
              <th style="padding:8px 6px;border-bottom:1px solid var(--garis)">Pengguna</th>
              <th style="padding:8px 6px;border-bottom:1px solid var(--garis)">Aksi</th>
              <th style="padding:8px 6px;border-bottom:1px solid var(--garis)">Objek</th>
              <th style="padding:8px 6px;border-bottom:1px solid var(--garis)">IP</th>
            </tr></thead>
            <tbody>
              ${(aud.baris || []).map((r) => `<tr>
                <td style="padding:7px 6px;border-bottom:1px solid var(--garis);white-space:nowrap">${esc(r.waktu)}</td>
                <td style="padding:7px 6px;border-bottom:1px solid var(--garis)"><b>${esc(r.pengguna || "—")}</b><br><span style="font-size:.66rem;color:var(--redup)">${esc(r.peran || "")}</span></td>
                <td style="padding:7px 6px;border-bottom:1px solid var(--garis)"><span class="pil pil-biru" style="font-size:.66rem">${esc(r.aksi)}</span></td>
                <td style="padding:7px 6px;border-bottom:1px solid var(--garis);color:var(--redup)">${esc(r.entitas || "—")}</td>
                <td style="padding:7px 6px;border-bottom:1px solid var(--garis);color:var(--redup)">${esc(r.ip || "—")}</td>
              </tr>`).join("") || `<tr><td colspan="5" style="padding:14px;color:var(--redup);text-align:center">Tidak ada catatan${auditCari ? " untuk pencarian ini" : ""}.</td></tr>`}
            </tbody>
          </table>
        </div>
        <div style="display:flex;gap:10px;justify-content:center;margin-top:14px">
          <button class="tombol tombol-kaca tombol-mini" ${auditHal <= 1 ? "disabled" : ""} onclick="auditPindah(${auditHal - 1})">← Sebelumnya</button>
          <span style="align-self:center;font-size:.78rem;color:var(--redup)">Hal. ${aud.halaman} / ${Math.max(1, Math.ceil(aud.total / aud.per_halaman))}</span>
          <button class="tombol tombol-kaca tombol-mini" ${auditHal >= Math.ceil(aud.total / aud.per_halaman) ? "disabled" : ""} onclick="auditPindah(${auditHal + 1})">Berikutnya →</button>
        </div>
      </div>

      <div class="kaca">
        <div class="baris-atas" style="margin-bottom:12px">
          <h3 style="font-size:.98rem">🤝 Persetujuan Privasi Anak</h3>
          <span class="pil pil-kuning">amanah keluarga</span>
        </div>
        <p style="font-size:.78rem;color:var(--redup);margin-bottom:14px">
          Dua izin per anak — <b>FOTO</b>: tampil di situs publik; <b>DATA</b>: dokumentasi perkembangan via Portal Keluarga.
          Tanpa izin, karya/foto anak tidak pernah tayang publik.</p>
        <div style="overflow-x:auto">
          <table style="width:100%;border-collapse:collapse;font-size:.8rem">
            <thead><tr style="color:var(--redup);text-align:left">
              <th style="padding:8px 6px;border-bottom:1px solid var(--garis)">Ananda</th>
              <th style="padding:8px 6px;border-bottom:1px solid var(--garis)">Izin Foto Publik</th>
              <th style="padding:8px 6px;border-bottom:1px solid var(--garis)">Izin Portal Data</th>
              <th style="padding:8px 6px;border-bottom:1px solid var(--garis)">Aksi</th>
            </tr></thead>
            <tbody>
              ${(prv.siswa || []).map((s) => `<tr>
                <td style="padding:7px 6px;border-bottom:1px solid var(--garis)"><b>${esc(s.nama)}</b><br><span style="font-size:.66rem;color:var(--redup)">Kelas ${esc(s.kelas)}</span></td>
                <td style="padding:7px 6px;border-bottom:1px solid var(--garis)"><span class="pil ${s.foto === "SETUJU" ? "pil-hijau" : (s.foto === "TOLAK" ? "pil-merah" : "pil-kuning")}">${s.foto === "SETUJU" ? "SETUJU" : (s.foto === "TOLAK" ? "TOLAK" : "menunggu")}</span></td>
                <td style="padding:7px 6px;border-bottom:1px solid var(--garis)"><span class="pil ${s.data === "SETUJU" ? "pil-hijau" : (s.data === "TOLAK" ? "pil-merah" : "pil-kuning")}">${s.data === "SETUJU" ? "SETUJU" : (s.data === "TOLAK" ? "TOLAK" : "menunggu")}</span></td>
                <td style="padding:7px 6px;border-bottom:1px solid var(--garis)">
                  <button class="tombol-status hadir" onclick="privasiUbah('${esc(s.id)}','FOTO','${s.foto === "SETUJU" ? "TOLAK" : "SETUJU"}')">${s.foto === "SETUJU" ? "Tarik Foto" : "Setujui Foto"}</button>
                  <button class="tombol-status izin" style="margin-top:4px" onclick="privasiUbah('${esc(s.id)}','DATA','${s.data === "SETUJU" ? "TOLAK" : "SETUJU"}')">${s.data === "SETUJU" ? "Tarik Data" : "Setujui Data"}</button>
                </td>
              </tr>`).join("")}
            </tbody>
          </table>
        </div>
        <p style="font-size:.72rem;color:var(--redup);margin-top:12px">
          Hak penghapusan (anonimisasi permanen atas permintaan keluarga): pilih Ananda di tab Guru › portofolio,
          atau langsung melalui form di bawah ini.</p>
        <form onsubmit="return anonimSiswa(event)" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px">
          <select id="anonimPilih" style="flex:1;min-width:160px" required>
            <option value="">— pilih Ananda… —</option>
            ${(prv.siswa || []).map((s) => `<option value="${esc(s.id)}|${esc(s.nama)}">${esc(s.nama)} (${esc(s.kelas)})</option>`).join("")}
          </select>
          <input id="anonimKonfirmasi" placeholder="ketik ulang nama lengkap" style="flex:1;min-width:160px" required>
          <button class="tombol tombol-status alpha" type="submit">Anonimkan</button>
        </form>
      </div>`;
  } catch (e) {
    w.innerHTML = `<div class="kaca"><p style="color:var(--redup)">Gagal memuat pusat keamanan: ${esc(e.message)}</p></div>`;
  }
}

async function muatAuditBaru(ev) {
  ev.preventDefault();
  auditCari = $("#auditCariKotak").value.trim();
  auditHal = 1;
  renderKeamanan();
  return false;
}

function auditPil(aksi) {
  auditCari = aksi;
  auditHal = 1;
  renderKeamanan();
}

async function auditPindah(hal) {
  auditHal = Math.max(1, hal);
  renderKeamanan();
}

async function jalankanEnkripsi() {
  try {
    const d = await api("skor_keamanan", { enkripsi_jalan: 1 });
    toast(d.skor.dienkripsi !== undefined ? `Enkripsi kontak selesai — ${d.skor.dienkripsi} baris diproses 🔒` : "Pemeriksaan dijalankan ulang 🔒");
    renderKeamanan();
  } catch (e) { toast(esc(e.message), true); }
}

async function buatBackup() {
  toast("Membuat backup… ini bisa memakan beberapa detik ⏳");
  try {
    const d = await api("backup_buat");
    toast(`Backup siap: ${d.tabel} tabel · ${d.baris} baris 💾`);
    renderKeamanan();
  } catch (e) { toast(esc(e.message), true); }
}

async function unduhBackup(id, nama) {
  try {
    const res = await fetch("api.php?aksi=backup_unduh", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id }),
    });
    if (!res.ok) {
      const j = await res.json().catch(() => null);
      throw new Error(j && j.pesan ? j.pesan : "Unduhan gagal.");
    }
    const blob = await res.blob();
    const url = URL.createObjectURL(blob);
    const a = document.createElement("a");
    a.href = url;
    a.download = nama;
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 5000);
    toast("Backup diunduh 💾");
  } catch (e) { toast(esc(e.message), true); }
}

async function hapusBackup(id) {
  if (!confirm("Hapus berkas backup ini dari server?")) return;
  try {
    await api("backup_hapus", { id });
    toast("Backup dihapus 🗑");
    renderKeamanan();
  } catch (e) { toast(esc(e.message), true); }
}

async function privasiUbah(siswaId, jenis, status) {
  try {
    await api("privasi_set", { siswa_id: siswaId, jenis, status });
    toast(status === "SETUJU" ? "Persetujuan dicatat — tercatat di jejak audit 🤝" : "Persetujuan ditarik — tercatat di jejak audit");
    renderKeamanan();
  } catch (e) { toast(esc(e.message), true); }
}

async function anonimSiswa(ev) {
  ev.preventDefault();
  const pilihan = ($("#anonimPilih") && $("#anonimPilih").value) || "";
  if (!pilihan) return false;
  const [siswaId] = pilihan.split("|");
  try {
    const d = await api("privasi_anonim", { siswa_id: siswaId, konfirmasi: $("#anonimKonfirmasi").value.trim() });
    toast(esc(d.pesan || "Data dianonimkan."));
    kepalaData = await api("data_kepala");
    renderKeamanan();
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

window.RA_APP = { versi: "2.0.0" };

// ============================================================
//   FASE 9 — WARISAN & REPLIKASI (Roadmap #89–#99) · Zona Kepala
// ============================================================
let warisanData = null;
const JENIS_ARSIP_UI = ["Rilis", "Keamanan", "Brand", "Prestasi", "Acara", "Keputusan", "Lainnya"];

async function renderWarisan(paksa = false) {
  const w = $("#kepalaKonten");
  if (!warisanData || paksa) {
    w.innerHTML = `<div class="kop-judul"><span class="senar">Generasi Kedua</span><h2>🏛 Warisan &amp; Replikasi</h2><p>Memuat memori lembaga…</p></div>`;
    try {
      warisanData = await api("data_warisan");
    } catch (e) {
      w.innerHTML = `<div class="kaca" style="border-color:rgba(184,84,70,.5)"><b>⚠</b> ${esc(e.message)}</div>`;
      return;
    }
  }
  const d = warisanData;
  w.innerHTML = `
    <div class="kop-judul">
      <span class="senar">Generasi Kedua</span>
      <h2>🏛 Warisan &amp; Replikasi — Roadmap #89–#99</h2>
      <p>Sebelas modul penjaga warisan: data milik sekolah, nilai yang dijaga lintas generasi, dan berbagi berkualitas ke RA lain.</p>
    </div>
    <div class="pilihan-warisan">
      ${[["w89","📦 Ekspor"],["w90","🏛 Arsip"],["w91","📜 Piagam"],["w92","🧳 Replikasi"],["w93","📈 Dampak"],["w94","🎓 Alumni"],["w95","🔌 API Mitra"],["w96","🏅 Mutu"],["w97","🌍 Benchmark"],["w98","🧠 Dewan"],["w99","🎯 v2.0"]]
        .map(([id, label]) => `<button class="tombol-status izin" onclick="document.getElementById('${id}').scrollIntoView({behavior:'smooth'})">${label}</button>`).join("")}
    </div>
    ${renderWarisanEkspor(d)}
    ${renderWarisanArsip(d)}
    ${renderWarisanPiagam(d)}
    ${renderWarisanReplikasi(d)}
    ${renderWarisanDampak(d)}
    ${renderWarisanAlumni(d)}
    ${renderWarisanMitra(d)}
    ${renderWarisanMutu(d)}
    ${renderWarisanBenchmark(d)}
    ${renderWarisanDewan(d)}
    ${renderWarisanTinjauan(d)}
  `;
}

function ikonPublik(pub) { return pub === 1 ? `<span class="pil pil-hijau">publik</span>` : `<span class="pil pil-abu">internal</span>`; }

// ---------- #89 Ekspor & Portabilitas Data ----------
function renderWarisanEkspor(d) {
  const stat = d.statistik_ekspor || {};
  const baris = Object.entries(stat).filter(([, n]) => n !== null);
  const totalBaris = baris.reduce((s, [, n]) => s + n, 0);
  return `
  <section class="kaca spektrum" id="w89" style="margin-bottom:22px">
    <div class="baris-atas"><h3>📦 #89 Ekspor &amp; Portabilitas Data</h3><span class="pil pil-biru">${baris.length} tabel · ${totalBaris.toLocaleString("id-ID")} baris</span></div>
    <p style="font-size:.85rem;color:var(--redup)">Data sepenuhnya milik sekolah. Ekspor JSON membawa seluruh tabel inti; CSV per tabel untuk Excel/Sheets. Tanpa kredensial staf; kontak terenkripsi didekripsi hanya untuk kepala sekolah.</p>
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin:12px 0">
      <button class="tombol tombol-utama tombol-mini" onclick="eksporJSON()">⬇ Unduh Ekspor JSON</button>
      <select id="pilihTabelCsv" style="padding:9px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4);background:#fffdf6;color:var(--teks);font-size:.86rem">
        ${baris.map(([t, n]) => `<option value="${t}">${t} (${n})</option>`).join("")}
      </select>
      <button class="tombol tombol-kaca tombol-mini" onclick="eksporCSV(document.getElementById('pilihTabelCsv').value)">⬇ Unduh CSV</button>
    </div>
    <div class="kotak-kecil">Tiap unduhan tercatat di jejak audit — siapa, kapan, berapa baris. 🛡</div>
  </section>`;
}

async function unduhBerkas(aksi, isi, nama) {
  try {
    const res = await fetch("api.php?aksi=" + encodeURIComponent(aksi), { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(isi || {}) });
    if (!res.ok) {
      const j = await res.json().catch(() => ({}));
      throw new Error(j.pesan || "Unduhan gagal.");
    }
    const blob = await res.blob();
    const url = URL.createObjectURL(blob);
    const a = document.createElement("a");
    a.href = url; a.download = nama || "unduhan.json";
    document.body.appendChild(a); a.click(); a.remove();
    URL.revokeObjectURL(url);
    toast("Unduhan dimulai — tercatat di jejak audit 🛡");
  } catch (e) { toast(esc(e.message), true); }
}

function eksporJSON() { unduhBerkas("ekspor_data", {}, "ekspor-ra-almunawwaroh.json"); }
function eksporCSV(tabel) { if (tabel) unduhBerkas("ekspor_csv", { tabel }, "ekspor-" + tabel + ".csv"); }

// ---------- #90 Arsip Institusi ----------
function renderWarisanArsip(d) {
  const arsip = d.arsip || [];
  return `
  <section class="kaca" id="w90" style="margin-bottom:22px">
    <div class="baris-atas"><h3>🏛 #90 Arsip Institusi Digital</h3><span class="pil pil-kuning">memori 100 tahun</span></div>
    <p style="font-size:.85rem;color:var(--redup)">Momen keputusan, prestasi, dan sejarah lembaga. Momen berlabel <b>publik</b> tampil di halaman depan; momen internal hanya untuk pengelola.</p>
    <form class="form-warisan" onsubmit="return arsipSimpan(event)">
      <input type="date" id="arsipTanggal" value="${d.hari_ini || ""}" required>
      <select id="arsipJenis">${JENIS_ARSIP_UI.map((j) => `<option>${j}</option>`).join("")}</select>
      <input type="text" id="arsipJudul" placeholder="Judul momen (mis. Pondasi aula bermain dimulai)" maxlength="150" required>
      <textarea id="arsipNarasi" placeholder="Narasi singkat apa yang terjadi dan kenapa penting…" maxlength="2000" required></textarea>
      <label class="cek-kecil"><input type="checkbox" id="arsipPublik" checked> Tampilkan di halaman publik</label>
      <button class="tombol tombol-utama tombol-mini" type="submit">＋ Catat Momen</button>
    </form>
    <div class="garis-waktu">
      ${arsip.map((a) => `
      <div class="gw-baris">
        <div class="gw-titik"></div>
        <div class="gw-isi">
          <div class="baris-atas">
            <b>${esc(a.judul)}</b>
            <span style="display:flex;gap:6px;align-items:center">
              ${ikonPublik(a.publik)}
              <button class="tombol-status hadir" onclick="arsipToggle('${esc(a.id)}')">${a.publik === 1 ? "Sembunyikan" : "Publikkan"}</button>
              <button class="tombol-status alpha" onclick="arsipHapus('${esc(a.id)}')">Hapus</button>
            </span>
          </div>
          <p style="font-size:.85rem;color:var(--redup)">${esc(a.narasi)}</p>
          <p class="ket">📅 ${tanggal(a.tanggal, false)} · ${esc(a.jenis)} · ${esc(a.pemilik || "—")}</p>
        </div>
      </div>`).join("") || `<p style="color:var(--redup);font-size:.85rem">Belum ada momen arsip.</p>`}
    </div>
  </section>`;
}

async function arsipSimpan(ev) {
  ev.preventDefault();
  try {
    const d = await api("arsip_tambah", {
      tanggal: $("#arsipTanggal").value,
      jenis: $("#arsipJenis").value,
      judul: $("#arsipJudul").value.trim(),
      narasi: $("#arsipNarasi").value.trim(),
      publik: $("#arsipPublik").checked ? 1 : 0,
    });
    toast(esc(d.pesan || "Momen tersimpan."));
    await renderWarisan(true);
  } catch (e) { toast(esc(e.message), true); }
  return false;
}
async function arsipToggle(id) { try { await api("arsip_publik", { id }); await renderWarisan(true); } catch (e) { toast(esc(e.message), true); } }
async function arsipHapus(id) { if (!confirm("Hapus momen arsip ini dari memori institusi?")) return; try { await api("arsip_hapus", { id }); toast("Momen dihapus."); await renderWarisan(true); } catch (e) { toast(esc(e.message), true); } }

// ---------- #91 Piagam Warisan ----------
function renderWarisanPiagam(d) {
  const piagam = d.piagam || [];
  return `
  <section class="kaca spektrum" id="w91" style="margin-bottom:22px">
    <div class="baris-atas"><h3>📜 #91 Piagam Warisan Digital</h3><span class="pil pil-hijau">7 pasal · lintas generasi</span></div>
    <p style="font-size:.85rem;color:var(--redup)">Nilai yang wajib dijaga setiap generasi pengelola. Kepala sekolah menyunting; pasal ini pula yang terbawa dalam paket replikasi (#92).</p>
    <div class="grid-2">
      ${piagam.map((p, i) => `
      <div class="kaca" style="padding:14px 16px">
        <div class="baris-atas"><b style="color:var(--amber)">Pasal ${p.nomor}</b><span class="ket">diedit: ${esc(p.diubah_oleh || "—")}</span></div>
        <input type="text" id="piagamJudul${i}" value="${esc(p.judul)}" maxlength="120" style="width:100%;margin:8px 0;padding:9px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4);font-weight:700">
        <textarea id="piagamIsi${i}" maxlength="1000" style="width:100%;min-height:74px;padding:9px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4);font-size:.85rem">${esc(p.isi)}</textarea>
        <input type="hidden" id="piagamId${i}" value="${esc(p.id)}"><input type="hidden" id="piagamNomor${i}" value="${p.nomor}">
      </div>`).join("")}
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:14px">
      <button class="tombol tombol-utama tombol-mini" onclick="piagamSimpan()">💾 Simpan Piagam</button>
      <button class="tombol tombol-kaca tombol-mini" onclick="cetakPiagam()">🖨 Cetak Piagam</button>
    </div>
  </section>`;
}

async function piagamSimpan() {
  const pasal = [];
  (warisanData.piagam || []).forEach((p, i) => {
    pasal.push({ id: $("#piagamId" + i).value, nomor: Number($("#piagamNomor" + i).value), judul: $("#piagamJudul" + i).value.trim(), isi: $("#piagamIsi" + i).value.trim() });
  });
  try {
    const d = await api("piagam_simpan", { pasal });
    toast(esc(d.pesan || "Piagam disimpan."));
    await renderWarisan(true);
  } catch (e) { toast(esc(e.message), true); }
}
function cetakPiagam() { cetakDokumen(); }

// ---------- #92 Mode Replikasi ----------
function renderWarisanReplikasi(d) {
  return `
  <section class="kaca" id="w92" style="margin-bottom:22px">
    <div class="baris-atas"><h3>🧳 #92 Mode Replikasi Sekolah</h3><span class="pil pil-biru">berbagi berkualitas</span></div>
    <p style="font-size:.85rem;color:var(--redup)">Paket installer untuk RA lain: peta kurikulum 40 minggu, bank konten <b>terkurasi</b>, FAQ, doa, benchmark, dan Piagam Warisan — <b>nol data anak/staf</b>. Sekolah replika wajib menyunting identitas dan mengurasi ulang konten sesuai konteksnya.</p>
    <button class="tombol tombol-utama tombol-mini" onclick="unduhBerkas('replikasi_paket', {}, 'paket-replikasi-ra-almunawwaroh.json')">⬇ Unduh Paket Replikasi</button>
    <div class="kotak-kecil">🛡 Pasal 7 Piagam: “Berbagi &amp; mewariskan” — warisan diukur dari manfaat bagi anak di tempat lain.</div>
  </section>`;
}

// ---------- #93 Laporan Dampak ----------
function renderWarisanDampak(d) {
  const tahun = tahunAjaranSekarang();
  const dampak = d.dampak || [];
  return `
  <section class="kaca spektrum" id="w93" style="margin-bottom:22px">
    <div class="baris-atas"><h3>📈 #93 Laporan Dampak Tahunan</h3><span class="pil pil-kuning">jujur &amp; teraudit</span></div>
    <p style="font-size:.85rem;color:var(--redup)">Satu klik menyusun statistik dampak dari basis data nyata — kehadiran, observasi, karya, prestasi, pesan keluarga, PPDB. Narasi otomatis tanpa klaim yang tidak bisa diperiksa.</p>
    <form class="form-warisan baris-2" onsubmit="return false">
      <label class="cek-kecil">Tahun ajaran <input type="text" id="dampakTA" value="${tahun}" pattern="\d{4}/\d{4}" placeholder="2026/2027"></label>
      <label class="cek-kecil">Periode
        <select id="dampakSem">
          <option value="0">Setahun penuh</option>
          <option value="1">Semester 1 (Jul–Des)</option>
          <option value="2">Semester 2 (Jan–Jun)</option>
        </select>
      </label>
      <button class="tombol tombol-kaca tombol-mini" onclick="dampakSusun()">🔎 Susun Statistik</button>
    </form>
    <div id="dampakPratinjau"></div>
    ${dampak.length ? `<h4 style="margin:16px 0 8px;font-size:.9rem">🗂 Snapshot tersimpan</h4>
      ${dampak.map((k) => `
      <div class="langkah-baris">
        <span class="no">📈</span>
        <div class="isi"><b>${esc(k.tahun_ajaran)}${k.semester >= 1 ? " · Semester " + k.semester : " · Setahun"}</b>
          <p style="font-size:.82rem;color:var(--redup)">${esc((k.narasi || "").slice(0, 180))}…</p>
          <p class="ket">Disusun ${esc(k.penyusun)} · ${tanggal((k.dibuat_pada || "").slice(0, 10), false)}</p></div>
        <div class="meta"><button class="tombol-status alpha" onclick="dampakHapus('${esc(k.id)}')">Hapus</button></div>
      </div>`).join("")}` : ""}
  </section>`;
}

function tahunAjaranSekarang() {
  const t = new Date();
  const y = t.getFullYear();
  return t.getMonth() + 1 >= 7 ? `${y}/${y + 1}` : `${y - 1}/${y}`;
}

async function dampakSusun() {
  try {
    const d = await api("dampak_susun", { tahun_ajaran: $("#dampakTA").value.trim(), semester: Number($("#dampakSem").value) });
    const s = d.stat;
    $("#dampakPratinjau").innerHTML = `
      <div class="kaca" style="margin-top:12px">
        <h4 style="font-size:.92rem;margin-bottom:10px">🧮 Pratinjau ${esc(s.periode.tahun_ajaran)}${s.periode.semester ? " · Semester " + s.periode.semester : " · Setahun"}</h4>
        <div class="kpi-grid" style="grid-template-columns:repeat(auto-fit,minmax(120px,1fr))">
          <div class="kaca kpi"><span class="ikon">🧒</span><b>${s.murid_aktif}</b><span>Murid aktif</span></div>
          <div class="kaca kpi"><span class="ikon">✅</span><b>${s.kehadiran.persen}%</b><span>Kehadiran</span></div>
          <div class="kaca kpi"><span class="ikon">🎨</span><b>${s.karya_terbit}</b><span>Karya terbit</span></div>
          <div class="kaca kpi"><span class="ikon">🏅</span><b>${s.prestasi}</b><span>Prestasi</span></div>
          <div class="kaca kpi"><span class="ikon">🗓</span><b>${s.rpph_disusun}</b><span>RPPH</span></div>
          <div class="kaca kpi"><span class="ikon">💬</span><b>${s.pesan_keluarga}</b><span>Pesan keluarga</span></div>
          <div class="kaca kpi"><span class="ikon">📝</span><b>${s.ppdb_diterima}</b><span>PPDB diterima</span></div>
          <div class="kaca kpi"><span class="ikon">🎓</span><b>${s.alumni_terkonfirmasi}</b><span>Alumni</span></div>
        </div>
        <textarea id="dampakNarasi" style="width:100%;min-height:110px;margin-top:12px;padding:10px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4);font-size:.85rem">${esc(d.narasi)}</textarea>
        <button class="tombol tombol-utama tombol-mini" style="margin-top:10px" onclick="dampakSimpan()">💾 Simpan Snapshot</button>
        <button class="tombol tombol-kaca tombol-mini" style="margin-top:10px" onclick="cetakDokumen()">🖨 Cetak Laporan</button>
      </div>`;
  } catch (e) { toast(esc(e.message), true); }
}
async function dampakSimpan() {
  try {
    const d = await api("dampak_simpan", { tahun_ajaran: $("#dampakTA").value.trim(), semester: Number($("#dampakSem").value), narasi: $("#dampakNarasi").value });
    toast(esc(d.pesan || "Snapshot tersimpan."));
    await renderWarisan(true);
  } catch (e) { toast(esc(e.message), true); }
}
async function dampakHapus(id) { if (!confirm("Hapus snapshot laporan dampak?")) return; try { await api("dampak_hapus", { id }); await renderWarisan(true); } catch (e) { toast(esc(e.message), true); } }

// ---------- #94 Jejaring Alumni ----------
function renderWarisanAlumni(d) {
  const alumni = d.alumni || [];
  const menunggu = alumni.filter((a) => a.status === "MENUNGGU");
  const lain = alumni.filter((a) => a.status !== "MENUNGGU");
  return `
  <section class="kaca" id="w94" style="margin-bottom:22px">
    <div class="baris-atas"><h3>🎓 #94 Jejaring Alumni</h3><span class="pil pil-merah">${menunggu.length} menunggu verifikasi</span></div>
    <p style="font-size:.85rem;color:var(--redup)">Keluarga besar RA AL-MUNAWWAROH. Kontak wali tersimpan terenkripsi &amp; hanya terbaca lewat ekspor resmi; yang tampil publik hanya nama + tahun alumni terkonfirmasi.</p>
    ${menunggu.length ? `<h4 style="font-size:.9rem;margin:10px 0 8px">⏳ Antrean verifikasi</h4>
      ${menunggu.map((a) => `
      <div class="langkah-baris">
        <span class="no">🎓</span>
        <div class="isi"><b>${esc(a.nama_anak)} · Lulus ${esc(a.tahun_lulus)}</b>
          <p style="font-size:.82rem;color:var(--redup)">Wali: ${esc(a.nama_wali)}${a.pesan ? " · “" + esc(a.pesan.slice(0, 120)) + "”" : ""}</p>
          <p class="ket">Terdaftar ${tanggal((a.dibuat_pada || "").slice(0, 10), false)}</p></div>
        <div class="meta">
          <button class="tombol-status hadir" onclick="alumniSetuju('${esc(a.id)}','TERKONFIRMASI')">✔ Konfirmasi</button>
          <button class="tombol-status izin" onclick="alumniSetuju('${esc(a.id)}','DITOLAK')">✕ Tolak</button>
        </div>
      </div>`).join("")}` : `<div class="kotak-kecil">✅ Tidak ada pendaftaran alumni menunggu verifikasi.</div>`}
    ${lain.length ? `<h4 style="font-size:.9rem;margin:14px 0 8px">🗂 Terkonfirmasi / ditolak</h4>
      ${lain.map((a) => `
      <div class="langkah-baris">
        <span class="no">${a.status === "TERKONFIRMASI" ? "🎓" : "✕"}</span>
        <div class="isi"><b>${esc(a.nama_anak)} · ${esc(a.tahun_lulus)}</b><p class="ket">${esc(a.verifikator || "—")}</p></div>
        <div class="meta"><span class="pil ${a.status === "TERKONFIRMASI" ? "pil-hijau" : "pil-abu"}">${a.status === "TERKONFIRMASI" ? "terkonfirmasi" : "ditolak"}</span>
          <button class="tombol-status alpha" onclick="alumniHapus('${esc(a.id)}')">Hapus</button></div>
      </div>`).join("")}` : ""}
  </section>`;
}
async function alumniSetuju(id, status) { try { await api("alumni_putuskan", { id, status }); toast(status === "TERKONFIRMASI" ? "Alumni terkonfirmasi — kini tampil di halaman publik." : "Pendaftaran alumni ditolak."); await renderWarisan(true); } catch (e) { toast(esc(e.message), true); } }
async function alumniHapus(id) { if (!confirm("Hapus data alumni ini?")) return; try { await api("alumni_hapus", { id }); await renderWarisan(true); } catch (e) { toast(esc(e.message), true); } }

// ---------- #95 Open API Mitra ----------
function renderWarisanMitra(d) {
  const mitra = d.mitra || [];
  return `
  <section class="kaca spektrum" id="w95" style="margin-bottom:22px">
    <div class="baris-atas"><h3>🔌 #95 Open API Mitra</h3><span class="pil pil-biru">${mitra.filter((m) => m.aktif === 1).length} aktif</span></div>
    <p style="font-size:.85rem;color:var(--redup)">Integrasi aman untuk mitra terpilih: statistik agregat publik (murid, staf, karya, bintang, roadmap) lewat <code>api.php?aksi=mitra_publik</code> + header <code>X-Mitra-Token</code>. Rate limit 120 permintaan/jam. Tanpa data pribadi anak.</p>
    <form class="form-warisan" onsubmit="return mitraBuat(event)">
      <input type="text" id="mitraNama" placeholder="Nama mitra (mis. Forum RA Kabupaten)" maxlength="100" required>
      <button class="tombol tombol-utama tombol-mini" type="submit">＋ Buat Token</button>
    </form>
    ${mitra.map((m) => `
    <div class="langkah-baris">
      <span class="no">${m.aktif === 1 ? "🔌" : "⏸"}</span>
      <div class="isi"><b>${esc(m.nama)}</b>
        <p class="ket">Terakhir dipakai: ${esc(m.terakhir_pakai || "belum pernah")} · dibuat ${(m.dibuat_pada || "").slice(0, 10)}</p></div>
      <div class="meta">
        <span class="pil ${m.aktif === 1 ? "pil-hijau" : "pil-abu"}">${m.aktif === 1 ? "aktif" : "nonaktif"}</span>
        <button class="tombol-status izin" onclick="mitraToggle('${esc(m.id)}')">${m.aktif === 1 ? "Nonaktifkan" : "Aktifkan"}</button>
        <button class="tombol-status alpha" onclick="mitraHapus('${esc(m.id)}')">Hapus</button>
      </div>
    </div>`).join("")}
  </section>`;
}
async function mitraBuat(ev) {
  ev.preventDefault();
  try {
    const d = await api("mitra_buat", { nama: $("#mitraNama").value.trim() });
    bukaModal(`
      <h3 style="margin-bottom:10px">🔐 Token Mitra Dibuat</h3>
      <p style="font-size:.85rem;color:var(--redup)">Salin dan simpan sekarang — token hanya tampil sekali ini:</p>
      <div class="kotak-kecil" style="font-family:monospace;user-select:all;font-size:.95rem">${esc(d.token)}</div>
      <p style="font-size:.8rem;color:var(--redup);margin-top:10px">Contoh pemakaian: <code>GET api.php?aksi=mitra_publik</code> dengan header <code>X-Mitra-Token: &lt;token&gt;</code></p>
      <div style="text-align:center;margin-top:14px"><button class="tombol tombol-utama" onclick="tutupModal()">Sudah Disimpan</button></div>`);
    $("#mitraNama").value = "";
    await renderWarisan(true);
  } catch (e) { toast(esc(e.message), true); }
  return false;
}
async function mitraToggle(id) { try { await api("mitra_toggle", { id }); await renderWarisan(true); } catch (e) { toast(esc(e.message), true); } }
async function mitraHapus(id) { if (!confirm("Hapus token mitra? Integrasi terkait langsung berhenti.")) return; try { await api("mitra_hapus", { id }); await renderWarisan(true); } catch (e) { toast(esc(e.message), true); } }

// ---------- #96 Sertifikasi Mutu ----------
function renderWarisanMutu(d) {
  const mutu = d.mutu || [];
  const butir = d.butir_mutu || {};
  const kuartalSekarang = "K" + (Math.floor(new Date().getMonth() / 3) + 1);
  return `
  <section class="kaca" id="w96" style="margin-bottom:22px">
    <div class="baris-atas"><h3>🏅 #96 Sertifikasi Mutu Digital</h3><span class="pil pil-kuning">penilaian mandiri kuartalan</span></div>
    <p style="font-size:.85rem;color:var(--redup)">Delapan kriteria mutu + skor keamanan otomatis (bobot 80 : 20). Skor terakhir sistem: <b>${d.skor_keamanan ?? "—"}/100</b>. Riwayat kuartal menjadi bukti perbaikan berkelanjutan.</p>
    <form onsubmit="return mutuSimpan(event)">
      <div style="display:flex;gap:10px;align-items:center;margin-bottom:10px">
        <select id="mutuKuartal" style="padding:9px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4)">${["K1","K2","K3","K4"].map((k) => `<option ${k === kuartalSekarang ? "selected" : ""}>${k}</option>`).join("")}</select>
        <input type="number" id="mutuTahun" value="${new Date().getFullYear()}" min="2024" max="2100" style="width:110px;padding:9px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4)">
      </div>
      ${Object.entries(butir).map(([k, label]) => `
      <label class="cek-kecil" style="display:flex;gap:8px;align-items:flex-start;padding:7px 0"><input type="checkbox" class="mutuButir" data-k="${k}" style="margin-top:3px"> <span style="font-size:.85rem">${esc(label)}</span></label>`).join("")}
      <textarea id="mutuCatatan" placeholder="Catatan temuan / rencana perbaikan kuartal ini…" maxlength="1000" style="width:100%;min-height:70px;margin-top:8px;padding:10px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4);font-size:.85rem"></textarea>
      <button class="tombol tombol-utama tombol-mini" style="margin-top:10px" type="submit">💾 Simpan Penilaian Kuartal</button>
    </form>
    ${mutu.length ? `<h4 style="font-size:.9rem;margin:14px 0 8px">🗂 Riwayat kuartal</h4>
      ${mutu.map((m) => `
      <div class="langkah-baris">
        <span class="no">🏅</span>
        <div class="isi"><b>${esc(m.kuartal)} ${m.tahun} — skor ${m.skor}/100</b>
          <p class="ket">Penilai ${esc(m.penilai)} · ${tanggal((m.dibuat_pada || "").slice(0, 10), false)}${m.catatan ? " · " + esc(m.catatan.slice(0, 90)) : ""}</p></div>
      </div>`).join("")}` : ""}
  </section>`;
}
async function mutuSimpan(ev) {
  ev.preventDefault();
  const butir = {};
  $$(".mutuButir").forEach((c) => { if (c.checked) butir[c.dataset.k] = 1; });
  try {
    const d = await api("mutu_simpan", { kuartal: $("#mutuKuartal").value, tahun: Number($("#mutuTahun").value), butir, catatan: $("#mutuCatatan").value.trim() });
    toast(esc(d.pesan || "Penilaian tersimpan."));
    await renderWarisan(true);
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

// ---------- #97 Benchmark Internasional ----------
function renderWarisanBenchmark(d) {
  const negara = d.benchmark || [];
  const catatan = d.benchmark_catatan || [];
  return `
  <section class="kaca spektrum" id="w97" style="margin-bottom:22px">
    <div class="baris-atas"><h3>🌍 #97 Benchmark Internasional</h3><span class="pil pil-biru">rujukan selektif — bukan klaim ilmiah</span></div>
    <p style="font-size:.85rem;color:var(--redup)">Belajar lintas negara dengan pertanyaan refleksi yang jelas (Evidence-Aware RAM-001). Kepala sekolah mencatat temuan &amp; tindak lanjut nyata — bukti budaya perbaikan.</p>
    <div class="grid-2">
      ${negara.map((n) => `
      <div class="kaca" style="padding:14px 16px">
        <div class="baris-atas"><b>${esc(n.bendera)} ${esc(n.negara)}</b><span class="pil pil-abu">${esc(n.kode)}</span></div>
        <p style="font-size:.82rem;color:var(--redup);margin:8px 0">${esc(n.praktik)}</p>
        <p style="font-size:.84rem;color:var(--cyan);font-style:italic">❓ ${esc(n.pertanyaan)}</p>
        <div style="display:flex;gap:8px;margin-top:10px">
          <button class="tombol-status izin" onclick="bukaCatatanBench('${esc(n.kode)}','${esc(n.negara).replace(/'/g, "")}')">＋ Catat Temuan</button>
        </div>
      </div>`).join("")}
    </div>
    ${catatan.length ? `<h4 style="font-size:.9rem;margin:14px 0 8px">🗂 Catatan refleksi &amp; tindak lanjut</h4>
      ${catatan.map((c) => `
      <div class="langkah-baris">
        <span class="no">🌍</span>
        <div class="isi"><b>${esc(c.bendera || "")} ${esc(c.negara || c.kode_negara)}</b>
          <p style="font-size:.82rem;color:var(--redup)"><b>Temuan:</b> ${esc(c.temuan)}</p>
          <p style="font-size:.82rem;color:var(--emerald)"><b>Tindak lanjut:</b> ${esc(c.tindak_lanjut)}</p>
          <p class="ket">${esc(c.pembuat || "—")} · ${tanggal(c.tanggal, false)}</p></div>
        <div class="meta"><button class="tombol-status alpha" onclick="benchCatatanHapus('${esc(c.id)}')">Hapus</button></div>
      </div>`).join("")}` : ""}
  </section>`;
}
function bukaCatatanBench(kode, negara) {
  bukaModal(`
    <h3 style="margin-bottom:6px">🌍 Catat Temuan — ${esc(negara)}</h3>
    <form onsubmit="return benchmarkCatat(event,'${esc(kode)}')">
      <textarea id="benchTemuan" placeholder="Temuan: apa yang kami pelajari / bandingkan dengan praktik kami…" maxlength="1000" required style="width:100%;min-height:80px;padding:10px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4);font-size:.88rem;margin-bottom:8px"></textarea>
      <textarea id="benchTindak" placeholder="Tindak lanjut konkret di sekolah kami (bisa diuji, ada tenggat)…" maxlength="1000" required style="width:100%;min-height:80px;padding:10px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4);font-size:.88rem;margin-bottom:10px"></textarea>
      <button class="tombol tombol-utama" type="submit" style="width:100%">💾 Simpan Catatan</button>
    </form>`);
}
async function benchmarkCatat(ev, kode) {
  ev.preventDefault();
  try {
    const d = await api("benchmark_catat_tambah", { kode_negara: kode, temuan: $("#benchTemuan").value.trim(), tindak_lanjut: $("#benchTindak").value.trim() });
    tutupModal(); toast(esc(d.pesan || "Catatan tersimpan."));
    await renderWarisan(true);
  } catch (e) { toast(esc(e.message), true); }
  return false;
}
async function benchCatatanHapus(id) { if (!confirm("Hapus catatan benchmark?")) return; try { await api("benchmark_catatan_hapus", { id }); await renderWarisan(true); } catch (e) { toast(esc(e.message), true); } }

// ---------- #98 Dewan Penasihat Digital ----------
function renderWarisanDewan(d) {
  const dewan = d.dewan || [];
  const notulen = d.notulen || [];
  return `
  <section class="kaca" id="w98" style="margin-bottom:22px">
    <div class="baris-atas"><h3>🧠 #98 Dewan Penasihat Digital</h3><span class="pil pil-hijau">${dewan.filter((x) => x.aktif === 1).length} aktif</span></div>
    <p style="font-size:.85rem;color:var(--redup)">Pakar lintas bidang mendampingi lembaga secara digital. Notulen rapat terdokumentasi — rekomendasi yang diambil jadi keputusan teraudit.</p>
    <form class="form-warisan" onsubmit="return dewanTambah(event)">
      <input type="text" id="dewanNama" placeholder="Nama pakar" maxlength="100" required>
      <input type="text" id="dewanKeahlian" placeholder="Bidang keahlian (mis. Kesehatan anak)" maxlength="120" required>
      <input type="text" id="dewanAfiliasi" placeholder="Afiliasi / institusi (opsional)" maxlength="120">
      <input type="text" id="dewanPeran" placeholder="Fokus pendampingan (opsional)" maxlength="120">
      <button class="tombol tombol-utama tombol-mini" type="submit">＋ Tambah Anggota</button>
    </form>
    ${dewan.map((x) => `
    <div class="langkah-baris">
      <span class="no">🧠</span>
      <div class="isi"><b>${esc(x.nama)}</b><p class="ket">${esc(x.keahlian)}${x.afiliasi ? " · " + esc(x.afiliasi) : ""}${x.peran ? " · " + esc(x.peran) : ""}</p></div>
      <div class="meta">
        <span class="pil ${x.aktif === 1 ? "pil-hijau" : "pil-abu"}">${x.aktif === 1 ? "aktif" : "selesai bakti"}</span>
        <button class="tombol-status izin" onclick="dewanToggle('${esc(x.id)}')">${x.aktif === 1 ? "Tutup bakti" : "Aktifkan"}</button>
        <button class="tombol-status alpha" onclick="dewanHapus('${esc(x.id)}')">Hapus</button>
      </div>
    </div>`).join("")}
    <h4 style="font-size:.9rem;margin:14px 0 8px">🗒 Notulen rapat</h4>
    <form class="form-warisan" onsubmit="return notulenTambah(event)">
      <input type="date" id="notulenTanggal" value="${d.hari_ini || ""}" required>
      <input type="text" id="notulenAgenda" placeholder="Agenda rapat" maxlength="150" required>
      <textarea id="notulenRingkasan" placeholder="Ringkasan pembahasan…" maxlength="2000" required></textarea>
      <textarea id="notulenRekomendasi" placeholder="Rekomendasi dewan (opsional)…" maxlength="2000"></textarea>
      <button class="tombol tombol-utama tombol-mini" type="submit">＋ Catat Notulen</button>
    </form>
    ${notulen.map((n) => `
    <div class="langkah-baris">
      <span class="no">🗒</span>
      <div class="isi"><b>${esc(n.agenda)}</b>
        <p style="font-size:.82rem;color:var(--redup)">${esc(n.ringkasan)}</p>
        ${n.rekomendasi ? `<p style="font-size:.82rem;color:var(--emerald)"><b>Rekomendasi:</b> ${esc(n.rekomendasi)}</p>` : ""}
        <p class="ket">${tanggal(n.tanggal, false)} · dicatat ${esc(n.pembuat || "—")}</p></div>
      <div class="meta"><button class="tombol-status alpha" onclick="notulenHapus('${esc(n.id)}')">Hapus</button></div>
    </div>`).join("") || `<p style="color:var(--redup);font-size:.82rem">Belum ada notulen.</p>`}
  </section>`;
}
async function dewanTambah(ev) {
  ev.preventDefault();
  try {
    const d = await api("dewan_tambah", { nama: $("#dewanNama").value.trim(), keahlian: $("#dewanKeahlian").value.trim(), afiliasi: $("#dewanAfiliasi").value.trim(), peran: $("#dewanPeran").value.trim() });
    toast(esc(d.pesan || "Anggota ditambahkan."));
    await renderWarisan(true);
  } catch (e) { toast(esc(e.message), true); }
  return false;
}
async function dewanToggle(id) { try { await api("dewan_toggle", { id }); await renderWarisan(true); } catch (e) { toast(esc(e.message), true); } }
async function dewanHapus(id) { if (!confirm("Hapus anggota dewan?")) return; try { await api("dewan_hapus", { id }); await renderWarisan(true); } catch (e) { toast(esc(e.message), true); } }
async function notulenTambah(ev) {
  ev.preventDefault();
  try {
    const d = await api("notulen_tambah", { tanggal: $("#notulenTanggal").value, agenda: $("#notulenAgenda").value.trim(), ringkasan: $("#notulenRingkasan").value.trim(), rekomendasi: $("#notulenRekomendasi").value.trim() });
    toast(esc(d.pesan || "Notulen tersimpan."));
    await renderWarisan(true);
  } catch (e) { toast(esc(e.message), true); }
  return false;
}
async function notulenHapus(id) { if (!confirm("Hapus notulen?")) return; try { await api("notulen_hapus", { id }); await renderWarisan(true); } catch (e) { toast(esc(e.message), true); } }

// ---------- #99 Tinjauan Strategis & v2.0 ----------
function renderWarisanTinjauan(d) {
  const tinjauan = d.tinjauan || [];
  const terakhir = tinjauan[0] || null;
  return `
  <section class="kaca spektrum" id="w99" style="margin-bottom:22px">
    <div class="baris-atas"><h3>🎯 #99 Tinjauan Strategis &amp; v2.0</h3><span class="pil pil-merah">langkah ke-99</span></div>
    <p style="font-size:.85rem;color:var(--redup)">Refleksi setahun: apa yang bekerja, apa yang tidak, dan arah generasi kedua supra-sistem. Tinjauan tersimpan sebagai keputusan terdokumentasi.</p>
    <form onsubmit="return tinjauanSimpan(event)">
      <div style="display:flex;gap:10px;margin-bottom:8px">
        <input type="number" id="tinjauanTahun" value="${new Date().getFullYear()}" min="2024" max="2100" style="width:110px;padding:9px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4)">
        <span class="ket" style="align-self:center">— Tinjauan Strategis Tahunan</span>
      </div>
      <textarea id="tinjauanRefleksi" placeholder="Refleksi tahun ini: capaian nyata (dengan angka), tantangan terbesar, keputusan penting…" maxlength="3000" required style="width:100%;min-height:90px;padding:10px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4);font-size:.85rem;margin-bottom:8px"></textarea>
      <textarea id="tinjauanPelajaran" placeholder="Pelajaran utama yang diwariskan ke pengelola berikutnya…" maxlength="2000" style="width:100%;min-height:70px;padding:10px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4);font-size:.85rem;margin-bottom:8px"></textarea>
      <textarea id="tinjauanArah" placeholder="Arah generasi kedua (v2.x): prioritas 1–3 untuk tahun depan…" maxlength="2000" style="width:100%;min-height:70px;padding:10px 12px;border-radius:10px;border:1px solid rgba(120,150,140,.4);font-size:.85rem;margin-bottom:10px"></textarea>
      <button class="tombol tombol-utama tombol-mini" type="submit">💾 Simpan Tinjauan</button>
    </form>
    ${tinjauan.map((t) => `
    <div class="langkah-baris" style="margin-top:10px">
      <span class="no">🎯</span>
      <div class="isi"><b>Tinjauan ${t.tahun}</b>
        <p style="font-size:.82rem;color:var(--redup)">${esc(t.refleksi.slice(0, 220))}…</p>
        ${t.arah_v2 ? `<p style="font-size:.82rem;color:var(--cyan)"><b>Arah v2:</b> ${esc(t.arah_v2.slice(0, 160))}</p>` : ""}
        <p class="ket">${esc(t.penyusun)} · ${tanggal((t.dibuat_pada || "").slice(0, 10), false)}</p></div>
    </div>`).join("")}
    <div class="kotak-kecil">✨ Supra-sistem generasi kedua (v2.0) hidup sejak modul ini terbuka — perawatannya kini menjadi tanggung jawab bersama.</div>
  </section>`;
}
async function tinjauanSimpan(ev) {
  ev.preventDefault();
  try {
    const d = await api("tinjauan_simpan", { tahun: Number($("#tinjauanTahun").value), refleksi: $("#tinjauanRefleksi").value.trim(), pelajaran: $("#tinjauanPelajaran").value.trim(), arah_v2: $("#tinjauanArah").value.trim() });
    toast(esc(d.pesan || "Tinjauan tersimpan."));
    await renderWarisan(true);
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

// ---------- PUBLIK: modal pendaftaran alumni (#94) ----------
function bukaAlumni() {
  bukaModal(`
    <h3 style="margin-bottom:6px">🎓 Bergabung di Jejaring Alumni</h3>
    <p style="font-size:.82rem;color:var(--redup);margin-bottom:12px">Untuk putra-putri RA AL-MUNAWWAROH yang telah lulus. Kontak wali tersimpan terenkripsi; hanya nama &amp; tahun yang tampil publik setelah diverifikasi sekolah.</p>
    <form onsubmit="return kirimAlumni(event)">
      <input type="text" id="alumniNama" placeholder="Nama alumni" maxlength="100" required style="width:100%;padding:11px 14px;border-radius:12px;border:1px solid rgba(120,150,140,.4);margin-bottom:8px">
      <input type="number" id="alumniTahun" placeholder="Tahun lulus (mis. 2024)" min="1990" max="${new Date().getFullYear()}" required style="width:100%;padding:11px 14px;border-radius:12px;border:1px solid rgba(120,150,140,.4);margin-bottom:8px">
      <input type="text" id="alumniWali" placeholder="Nama wali / orang tua" maxlength="100" required style="width:100%;padding:11px 14px;border-radius:12px;border:1px solid rgba(120,150,140,.4);margin-bottom:8px">
      <input type="tel" id="alumniTelepon" placeholder="Nomor WhatsApp (opsional)" maxlength="25" style="width:100%;padding:11px 14px;border-radius:12px;border:1px solid rgba(120,150,140,.4);margin-bottom:8px">
      <textarea id="alumniPesan" placeholder="Kesan &amp; pesan untuk sekolah (opsional)…" maxlength="500" style="width:100%;min-height:70px;padding:11px 14px;border-radius:12px;border:1px solid rgba(120,150,140,.4);margin-bottom:10px"></textarea>
      <button class="tombol tombol-utama" type="submit" style="width:100%">🚀 Kirim Pendaftaran</button>
    </form>`);
}
async function kirimAlumni(ev) {
  ev.preventDefault();
  const btn = ev.target.querySelector('button[type="submit"]');
  if (btn) btn.disabled = true;
  try {
    const d = await api("alumni_daftar", {
      nama_anak: $("#alumniNama").value.trim(),
      tahun_lulus: String($("#alumniTahun").value || "").trim(),
      nama_wali: $("#alumniWali").value.trim(),
      telepon: $("#alumniTelepon").value.trim(),
      pesan: $("#alumniPesan").value.trim(),
    });
    tutupModal();
    toast(esc(d.pesan || "Terima kasih!"));
  } catch (e) {
    toast(esc(e.message), true);
    if (btn) btn.disabled = false;
  }
  return false;
}
