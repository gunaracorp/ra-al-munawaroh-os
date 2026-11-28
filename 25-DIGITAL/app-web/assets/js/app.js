/* ============================================================
   RA AL-MUNAWAROH OS — LOGIKA APLIKASI
   Zona Anak · Zona Guru · Zona Kepala Sekolah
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

// Fase 2 — Roadmap #23 "Penilaian Mini Tanpa Tekanan": kuis ceria campuran.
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
      <button onclick="toast('Zona Keluarga hadir di Fase 4 Roadmap 99 — sekitar Februari 2027 🌱')" style="opacity:.5">
        <span class="emo">👨‍👩‍👧</span><span class="nm">Zona Keluarga</span>
        <span style="display:block;color:var(--redup);font-size:.7rem;font-weight:400">Segera — Fase 4</span>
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
    if (peran === "kepala" && d.peran !== "kepala") {
      toast("Akun ini bukan kepala sekolah — mengalihkan ke Zona Guru 👩‍🏫");
      mulaiZona("guru");
    } else if (peran === "guru" && d.peran === "kepala") {
      toast("Selamat datang Kepala Sekolah — membuka Zona Kepala 👑");
      mulaiZona("kepala");
    } else {
      mulaiZona(d.peran === "kepala" ? "kepala" : "guru");
    }
  } catch (e) { toast(esc(e.message), true); }
  return false;
}

async function keluar() {
  try { await api("logout"); } catch {}
  mode = "publik";
  document.body.classList.remove("mode-zona");
  anakData = guruData = kepalaData = null;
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
          <span class="logo">🕌</span>
          <span><b>RA AL-MUNAWWAROH</b><small>Zona Anak</small></span>
        </a>
        <div class="zona-tab">
          <button data-t="beranda" class="${anakTab === "beranda" ? "aktif" : ""}" onclick="anakPindah('beranda')">🏠 Beranda</button>
          <button data-t="main" class="${anakTab === "main" ? "aktif" : ""}" onclick="anakPindah('main')">🎮 Bermain</button>
          <button data-t="doa" class="${anakTab === "doa" ? "aktif" : ""}" onclick="anakPindah('doa')">🤲 Doa Harian</button>
          <button data-t="cerita" class="${anakTab === "cerita" ? "aktif" : ""}" onclick="anakPindah('cerita')">📚 Cerita</button>
          <button data-t="karya" class="${anakTab === "karya" ? "aktif" : ""}" onclick="anakPindah('karya')">🎨 Karya Saya</button>
        </div>
        <button class="tombol tombol-kaca tombol-mini" onclick="keluar()">Keluar</button>
      </div>
    </div>
    <div class="konten" id="anakKonten"></div>`;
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
  } else if (anakTab === "cerita") {
    w.innerHTML = `
      <div class="kop-judul" style="margin-top:10px">
        <span class="senar">Pojok Baca</span>
        <h2>📚 Cerita &amp; Lagu</h2>
        <p>Minta Bapak/Ibu membacakan bersamamu ya!</p>
      </div>
      <div class="grid-3">
        ${(a.materi || []).map((m, i) => `
          <div class="kaca materi-kartu" onclick="bacaMateri(${i})" style="cursor:pointer">
            <span class="em">${esc(m.emoji)}</span>
            <b>${esc(m.judul)}</b>
            <span class="jn">${m.jenis === "lagu" ? "Lagu" : "Cerita"} · ${esc(m.mapel)}</span>
          </div>`).join("")}
      </div>`;
  }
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
        <div class="sert-cap">🕌<span>RA AL-MUNAWWAROH</span></div>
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
//                      ZONA GURU
// ============================================================
let guruTab = "beranda";

function renderGuru() {
  const d = guruData;
  $("#tampilan").className = "";
  $("#tampilan").innerHTML = `
    <div class="zona-top">
      <div class="konten zona-dalam">
        <a class="merek" onclick="keluar()" style="cursor:pointer">
          <span class="logo">🕌</span>
          <span><b>RA AL-MUNAWWAROH</b><small>Zona Guru</small></span>
        </a>
        <div class="zona-tab">
          <button data-t="beranda" class="aktif" onclick="guruPindah('beranda')">🏠 Beranda</button>
          <button data-t="presensi" onclick="guruPindah('presensi')">✅ Presensi</button>
          <button data-t="observasi" onclick="guruPindah('observasi')">📓 Observasi</button>
          <button data-t="karya" onclick="guruPindah('karya')">🎨 Karya</button>
          <button data-t="materi" onclick="guruPindah('materi')">📚 Materi</button>
          <button data-t="pengumuman" onclick="guruPindah('pengumuman')">📢 Pengumuman</button>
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
        <div class="kaca kpi"><span class="ikon">📚</span><b>${d.materi.length}</b><span>Materi Tersedia</span></div>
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
            <button class="tombol tombol-kaca tombol-mini" onclick="guruPindah('observasi')">📓 Tulis Observasi</button>
            <button class="tombol tombol-kaca tombol-mini" onclick="guruPindah('pengumuman')">📢 Buat Pengumuman</button>
            <button class="tombol tombol-kaca tombol-mini" onclick="window.print()">🖨 Cetak Halaman Ini</button>
          </div>
          <div class="kaca" style="margin-top:16px;background:rgba(16,217,160,.06)">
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
  } else if (guruTab === "materi") {
    renderMateriGuru();
  } else if (guruTab === "karya") {
    renderKaryaGuru();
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

/** Tab akun staf (guru & kepala) — ganti sandi memakai API ubah_sandi. */
function renderAkun() {
  const d = mode === "kepala" ? kepalaData : guruData;
  const nama = mode === "kepala" ? (d ? d.kepala.nama : "") : (d ? d.guru.nama : "");
  const emoji = mode === "kepala" ? (d ? d.kepala.emoji : "👑") : (d ? d.guru.emoji : "👩‍🏫");
  const posisi = mode === "kepala" ? "Kepala Sekolah" : (d ? d.guru.posisi : "");
  $("#guruKonten") && ($("#guruKonten").innerHTML = htmlAkun(nama, posisi, emoji));
  const k = $("#kepalaKonten");
  if (k) k.innerHTML = htmlAkun(nama, posisi, emoji);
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
    </div>`;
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
    });
    toast("Observasi tersimpan — jazaakumullah khairan 🤍");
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
//                      ZONA KEPALA SEKOLAH
// ============================================================
let kepalaTab = "beranda";
let roadmapSaring = "semua";
let roadmapCari = "";
let roadmapData = null;

function renderKepala() {
  const d = kepalaData;
  $("#tampilan").className = "";
  $("#tampilan").innerHTML = `
    <div class="zona-top">
      <div class="konten zona-dalam">
        <a class="merek" onclick="keluar()" style="cursor:pointer">
          <span class="logo">🕌</span>
          <span><b>RA AL-MUNAWWAROH</b><small>Zona Kepala Sekolah</small></span>
        </a>
        <div class="zona-tab">
          <button data-t="beranda" class="aktif" onclick="kepalaPindah('beranda')">🏠 Beranda</button>
          <button data-t="roadmap" onclick="kepalaPindah('roadmap')">🗺 Roadmap 99</button>
          <button data-t="pengumuman" onclick="kepalaPindah('pengumuman')">📢 Pengumuman</button>
          <button data-t="audit" onclick="kepalaPindah('audit')">🛡 Audit</button>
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
        <div class="kaca kpi spektrum"><span class="ikon">📚</span><b>${d.kpi.materi}</b><span>Materi</span></div>
      </div>
      ${(d.karya_menunggu_daftar || []).length ? `
      <div class="kaca" style="margin-bottom:22px;border-color:rgba(251,191,36,.4)">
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
        oninput="roadmapCari=this.value;renderDaftarRoadmap()" style="padding:10px 14px;border-radius:12px;background:rgba(255,255,255,.05);border:1px solid var(--garis);color:var(--teks);outline:none;min-width:220px">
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
    return `<line x1="${P}" y1="${y}" x2="${W - P}" y2="${y}" stroke="rgba(255,255,255,.07)"/>
      <text x="${P - 6}" y="${y + 4}" fill="#9db8ad" font-size="9" text-anchor="end">${g}%</text>`;
  }).join("");
  return `<svg viewBox="0 0 ${W} ${H}" role="img" aria-label="Grafik tren kehadiran">
    ${grid}
    <polygon points="${area}" fill="rgba(16,217,160,.12)"/>
    <polyline points="${titik}" fill="none" stroke="#10d9a0" stroke-width="2.5" stroke-linejoin="round"/>
    ${xs.map((x, i) => `
      <circle cx="${x.toFixed(1)}" cy="${ys[i].toFixed(1)}" r="4" fill="#22d3ee"/>
      <text x="${x.toFixed(1)}" y="${H - 12}" fill="#9db8ad" font-size="8.5" text-anchor="middle">${data[i].tanggal.slice(5)}</text>
      <text x="${x.toFixed(1)}" y="${(ys[i] - 10).toFixed(1)}" fill="#eafff6" font-size="9" text-anchor="middle" font-weight="700">${data[i].persen}%</text>`).join("")}
  </svg>`;
}

function grafikBatang(data) {
  if (!data.length) return "<p style='color:var(--redup)'>Belum ada data.</p>";
  const W = 560, H = 240, P = 30;
  const maks = Math.max(...data.map((d) => d.n), 1);
  const warna = ["#10d9a0", "#22d3ee", "#a78bfa", "#fbbf24", "#fb7185", "#f472b6"];
  const bw = Math.min(64, (W - P * 2) / data.length - 14);
  return `<svg viewBox="0 0 ${W} ${H}" role="img" aria-label="Grafik observasi per dimensi">
    ${data.map((d, i) => {
      const x = P + (i * (W - P * 2)) / data.length + 7;
      const h = (d.n / maks) * (H - P * 2.4);
      return `
        <rect x="${x}" y="${H - P - h}" width="${bw}" height="${h}" rx="7" fill="${warna[i % warna.length]}" opacity="0.85"/>
        <text x="${x + bw / 2}" y="${H - P - h - 8}" fill="#eafff6" font-size="11" text-anchor="middle" font-weight="700">${d.n}</text>
        <text x="${x + bw / 2}" y="${H - 10}" fill="#9db8ad" font-size="8" text-anchor="middle">${esc(d.dimensi.length > 14 ? d.dimensi.slice(0, 13) + "…" : d.dimensi)}</text>`;
    }).join("")}
  </svg>`;
}

function grafikDonat(data) {
  if (!data.length) return "<p style='color:var(--redup)'>Belum ada data.</p>";
  const total = data.reduce((a, b) => a + b.n, 0) || 1;
  const warna = ["#10d9a0", "#22d3ee", "#a78bfa", "#fbbf24", "#fb7185"];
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
      <text x="110" y="96" fill="#eafff6" font-size="26" text-anchor="middle" font-weight="800">${total}</text>
      <text x="110" y="118" fill="#9db8ad" font-size="10" text-anchor="middle">MURID</text>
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
//                      BOOT
// ============================================================
// pertahankan HTML landing dari index.php — simpan sebelum JS mengganti apa pun
const LANDING_HTML = $("#tampilan").innerHTML;
renderLanding();
renderDunia();
pasangPendengarPublik();

// matikan cache lama
window.RA_APP = { versi: "1.1.0" };
