/* ============================================================
   kuis.js — EduBridge Kuis Page
   ============================================================ */

const kuisData = [
  {
    id: 1, title: 'Bahasa Indonesia', desc: 'Teks eksposisi, struktur kalimat, dan ejaan baku.',
    color: 'blue', iconBg: '#eff6ff', iconColor: '#2563eb',
    status: 'done', score: 85, soal: 5, durasi: '15 mnt',
    questions: [
      { q: 'Apa tujuan utama teks eksposisi?', opts: ['Menghibur pembaca', 'Memaparkan informasi faktual', 'Membujuk pembaca', 'Mendeskripsikan objek'], ans: 1, fb: 'Teks eksposisi memaparkan informasi secara faktual dan objektif.' },
      { q: 'Urutan struktur teks eksposisi yang benar:', opts: ['Orientasi→Komplikasi→Resolusi', 'Tesis→Argumentasi→Penegasan Ulang', 'Abstrak→Isi→Penutup', 'Deskripsi→Klasifikasi→Deskripsi'], ans: 1, fb: 'Struktur baku: Tesis, Argumentasi, lalu Penegasan Ulang.' },
      { q: '"Oleh karena itu" termasuk konjungsi jenis:', opts: ['Aditif', 'Temporal', 'Kausalitas', 'Kontrastif'], ans: 2, fb: 'Konjungsi kausalitas menyatakan hubungan sebab-akibat.' },
      { q: 'Kata baku untuk "merubah" adalah:', opts: ['Dirubah', 'Mengubah', 'Berubah', 'Rubah'], ans: 1, fb: 'Bentuk baku verba aktifnya adalah "mengubah".' },
      { q: 'Singkatan "yang terhormat" yang benar:', opts: ['Yth.', 'YTH', 'yth', 'Y.T.H.'], ans: 0, fb: '"Yth." ditulis dengan kapital pertama dan titik di akhir.' },
    ]
  },
  {
    id: 2, title: 'Bahasa Inggris', desc: 'Grammar, vocabulary, tenses, dan pemahaman teks.',
    color: 'green', iconBg: '#f0fdf4', iconColor: '#16a34a',
    status: 'open', score: null, soal: 5, durasi: '20 mnt',
    questions: [
      { q: 'Choose the correct sentence:', opts: ["She don't like coffee.", "She doesn't likes coffee.", "She doesn't like coffee.", "She not like coffee."], ans: 2, fb: '"Doesn\'t" for she/he/it; main verb stays in base form.' },
      { q: 'Synonym of "enormous":', opts: ['Tiny', 'Huge', 'Fast', 'Quiet'], ans: 1, fb: '"Enormous" = very large → synonym is "huge".' },
      { q: 'Tense for a completed action at a specific past time:', opts: ['Present Perfect', 'Past Continuous', 'Simple Past', 'Future Perfect'], ans: 2, fb: 'Simple Past is used for definite past actions.' },
      { q: '"Despite ___ tired, she finished." Fill in:', opts: ['being', 'to be', 'be', 'was'], ans: 0, fb: 'After "despite", use gerund (verb + -ing).' },
      { q: 'Antonym of "transparent":', opts: ['Clear', 'Visible', 'Opaque', 'Bright'], ans: 2, fb: '"Opaque" — light cannot pass through it.' },
    ]
  },
  {
    id: 3, title: 'Matematika', desc: 'Aljabar, persamaan linear, dan logika matematika.',
    color: 'red', iconBg: '#fff1f1', iconColor: '#dc2626',
    status: 'open', score: null, soal: 5, durasi: '20 mnt',
    questions: [
      { q: 'Nilai x dari 2x + 6 = 14:', opts: ['3', '4', '5', '6'], ans: 1, fb: '2x = 8 → x = 4.' },
      { q: 'Hasil dari 3² + 4²:', opts: ['25', '14', '7', '49'], ans: 0, fb: '9 + 16 = 25.' },
      { q: 'FPB dari 24 dan 36:', opts: ['6', '9', '12', '18'], ans: 2, fb: '24 = 2³×3, 36 = 2²×3² → FPB = 12.' },
      { q: 'Luas persegi panjang 8×5 cm:', opts: ['26 cm²', '40 cm²', '13 cm²', '80 cm²'], ans: 1, fb: 'L = 8 × 5 = 40 cm².' },
      { q: 'Jika a = 3, b = −2, nilai a² − 2b:', opts: ['13', '5', '7', '17'], ans: 0, fb: '9 − (−4) = 13.' },
    ]
  },
  {
    id: 4, title: 'PKn', desc: 'Pancasila, UUD 1945, dan wawasan kebangsaan.',
    color: 'yellow', iconBg: '#fffbeb', iconColor: '#d97706',
    status: 'done', score: 60, soal: 5, durasi: '15 mnt',
    questions: [
      { q: 'Pancasila disahkan sebagai dasar negara tanggal:', opts: ['17 Agustus 1945', '1 Juni 1945', '18 Agustus 1945', '22 Juni 1945'], ans: 2, fb: 'Disahkan PPKI pada 18 Agustus 1945.' },
      { q: 'Sila ke-3 Pancasila berbunyi:', opts: ['Kemanusiaan yang adil', 'Persatuan Indonesia', 'Kerakyatan...', 'Keadilan sosial...'], ans: 1, fb: 'Sila ke-3: "Persatuan Indonesia".' },
      { q: 'Lembaga yang berwenang mengubah UUD 1945:', opts: ['DPR', 'MPR', 'MA', 'Presiden'], ans: 1, fb: 'Pasal 3 UUD 1945: MPR berwenang mengubah UUD.' },
      { q: 'Hak yang tidak dapat dikurangi dalam kondisi apapun:', opts: ['Hak prerogatif', 'Hak imunitas', 'Hak non-derogable', 'Hak konstitusional'], ans: 2, fb: 'Non-derogable rights tidak boleh dikurangi bahkan dalam keadaan darurat.' },
      { q: 'Semboyan negara Indonesia:', opts: ['Bhinneka Tunggal Ika', 'Garuda Pancasila', 'Tut Wuri Handayani', 'Rastra Sewakottama'], ans: 0, fb: '"Bhinneka Tunggal Ika" — berbeda-beda tetapi tetap satu.' },
    ]
  },
  {
    id: 5, title: 'Agama', desc: 'Akhlak, ibadah, dan wawasan keagamaan Islam.',
    color: 'purple', iconBg: '#f5f3ff', iconColor: '#7c3aed',
    status: 'locked', score: null, soal: 10, durasi: '15 mnt', questions: []
  },
  {
    id: 6, title: 'IPA', desc: 'Fisika, kimia, dan biologi dasar secara terpadu.',
    color: 'pink', iconBg: '#fdf2f8', iconColor: '#db2777',
    status: 'coming', score: null, soal: 10, durasi: '25 mnt', questions: []
  },
];

const announcements = [
  { text: 'Kuis Bahasa Inggris kini telah dibuka!', time: 'Baru', urgent: true },
  { text: 'Kuis Agama dibuka setelah Bab 4 selesai', time: '5 hari lagi', urgent: false },
  { text: 'Rata-rata skor Matematika minggu ini: 72', time: 'Kemarin', urgent: false },
];

const ICONS = {
  blue:   `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>`,
  green:  `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>`,
  red:    `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>`,
  yellow: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>`,
  purple: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>`,
  pink:   `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/></svg>`,
};

const STATUS_LABEL = { open: 'Tersedia', done: 'Selesai', locked: 'Terkunci', coming: 'Segera Hadir' };
const STATUS_CLS   = { open: 'ksp-open', done: 'ksp-done', locked: 'ksp-locked', coming: 'ksp-coming' };
const BTN_CLS      = { blue: 'kcb-blue', green: 'kcb-green', red: 'kcb-red', yellow: 'kcb-yellow', purple: 'kcb-purple', pink: 'kcb-pink' };
const LETTERS      = ['A', 'B', 'C', 'D'];

let activeKuis = null, currentQ = 0, answers = [], answered = [], startTime = null, currentFilter = 'all';

/* ── RENDER CARDS ── */
function renderKuis(filter) {
  currentFilter = filter || 'all';
  const grid = document.getElementById('kuisGrid');
  grid.innerHTML = '';

  const list = currentFilter === 'all' ? kuisData
    : currentFilter === 'locked' ? kuisData.filter(k => k.status === 'locked' || k.status === 'coming')
    : kuisData.filter(k => k.status === currentFilter);

  if (!list.length) {
    grid.innerHTML = '<p style="color:var(--muted);font-size:.875rem;padding:1rem 0;grid-column:1/-1">Tidak ada kuis ditemukan.</p>';
    return;
  }

  list.forEach(k => {
    // score badge
    let scoreBadge = '';
    if (k.status === 'done' && k.score !== null) {
      const [cls, lbl] = k.score >= 80 ? ['ksb-great', 'Sangat Baik'] : k.score >= 60 ? ['ksb-mid', 'Cukup'] : ['ksb-low', 'Perlu Latihan'];
      scoreBadge = `<div class="kuis-score-badge ${cls}"><span>Nilai Terakhir — ${lbl}</span><span class="kuis-score-num">${k.score}</span></div>`;
    }

    // action button
    let btn;
    if (k.status === 'open') {
      btn = `<button class="kuis-card-btn ${BTN_CLS[k.color]}" onclick="openKuis(${k.id})">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polygon points="5 3 19 12 5 21"/></svg>
        Mulai Kuis
      </button>`;
    } else if (k.status === 'done') {
      btn = `<button class="kuis-card-btn ${BTN_CLS[k.color]}" onclick="openKuis(${k.id})">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.61"/></svg>
        Ulangi Kuis
      </button>`;
    } else {
      btn = `<button class="kuis-card-btn kcb-locked" disabled>
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        ${k.status === 'coming' ? 'Segera Hadir' : 'Terkunci'}
      </button>`;
    }

    const card = document.createElement('div');
    card.className = `kuis-card kc-${k.color}`;
    card.dataset.title = k.title.toLowerCase();
    card.dataset.desc  = k.desc.toLowerCase();
    card.innerHTML = `
      <div class="kuis-card-body">
        <div class="kuis-card-top-row">
          <div class="kuis-card-icon" style="background:${k.iconBg};color:${k.iconColor}">${ICONS[k.color]}</div>
          <span class="kuis-status-pill ${STATUS_CLS[k.status]}">${STATUS_LABEL[k.status]}</span>
        </div>
        <h3>${k.title}</h3>
        <p>${k.desc}</p>
        <div class="kuis-meta-row">
          <span class="kuis-meta-pill">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            ${k.durasi}
          </span>
          <span class="kuis-meta-pill">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/></svg>
            ${k.soal} soal
          </span>
        </div>
        ${scoreBadge}
        ${btn}
      </div>`;
    grid.appendChild(card);
  });
}

/* ── SUMMARY CHIPS ── */
function updateSummary() {
  const done   = kuisData.filter(k => k.status === 'done').length;
  const open   = kuisData.filter(k => k.status === 'open').length;
  const locked = kuisData.filter(k => k.status === 'locked' || k.status === 'coming').length;
  document.getElementById('chipDone').innerHTML   = `<span class="kuis-chip-dot"></span><span><b>${done}</b> Selesai</span>`;
  document.getElementById('chipOpen').innerHTML   = `<span class="kuis-chip-dot"></span><span><b>${open}</b> Tersedia</span>`;
  document.getElementById('chipLocked').innerHTML = `<span class="kuis-chip-dot"></span><span><b>${locked}</b> Terkunci</span>`;
}

/* ── OPEN / CLOSE MODAL ── */
function openKuis(id) {
  activeKuis = kuisData.find(k => k.id === id);
  if (!activeKuis) return;
  currentQ  = 0;
  answers   = Array(activeKuis.questions.length).fill(null);
  answered  = Array(activeKuis.questions.length).fill(false);
  startTime = Date.now();

  document.getElementById('modalTitle').textContent = `Kuis ${activeKuis.title}`;
  document.getElementById('modalMeta').textContent  = `${activeKuis.questions.length} soal  •  ${activeKuis.durasi}`;

  const icon = document.getElementById('modalIcon');
  icon.style.background = activeKuis.iconBg;
  icon.style.color      = activeKuis.iconColor;
  icon.innerHTML        = ICONS[activeKuis.color];

  document.getElementById('questionBody').style.display = 'block';
  const rs = document.getElementById('resultScreen');
  rs.classList.remove('show');

  renderQuestion();

  document.getElementById('kuisOverlay').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  document.getElementById('kuisOverlay').classList.remove('open');
  document.body.style.overflow = '';
}

/* ── RENDER QUESTION ── */
function renderQuestion() {
  const q   = activeKuis.questions[currentQ];
  const n   = activeKuis.questions.length;
  const pct = Math.round((currentQ / n) * 100);

  document.getElementById('qNum').textContent       = `Soal ${currentQ + 1}`;
  document.getElementById('qText').textContent      = q.q;
  document.getElementById('progLabel').textContent  = `Soal ${currentQ + 1} dari ${n}`;
  document.getElementById('progPct').textContent    = `${pct}%`;
  document.getElementById('progFill').style.width   = pct + '%';
  document.getElementById('btnPrev').disabled       = currentQ === 0;

  const isLast = currentQ === n - 1;
  const btnNext = document.getElementById('btnNext');
  btnNext.innerHTML = isLast
    ? `Selesai <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>`
    : `Selanjutnya <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>`;

  // render options
  const optsEl = document.getElementById('qOpts');
  optsEl.innerHTML = '';
  q.opts.forEach((opt, oi) => {
    const btn  = document.createElement('button');
    const isDone     = answered[currentQ];
    const isCorrect  = oi === q.ans;
    const isChosen   = oi === answers[currentQ];

    let cls = 'kuis-opt';
    if (isDone) {
      cls += isCorrect ? ' opt-correct' : isChosen ? ' opt-wrong' : ' opt-disabled';
    }
    btn.className = cls;

    const letterCls = 'kuis-opt-letter';
    btn.innerHTML = `<span class="${letterCls}">${LETTERS[oi]}</span>${opt}`;

    if (!isDone) btn.addEventListener('click', () => selectAnswer(oi));
    optsEl.appendChild(btn);
  });

  // feedback
  const fb = document.getElementById('qFeedback');
  if (answered[currentQ]) {
    const correct = answers[currentQ] === q.ans;
    fb.textContent = (correct ? '✓ ' : '✗ ') + q.fb;
    fb.className   = 'kuis-feedback show ' + (correct ? 'fb-correct' : 'fb-wrong');
  } else {
    fb.className = 'kuis-feedback';
  }
}

function selectAnswer(oi) {
  if (answered[currentQ]) return;
  answers[currentQ]  = oi;
  answered[currentQ] = true;
  renderQuestion();
}

/* ── RESULT ── */
function showResult() {
  const correct = answers.filter((a, i) => a === activeKuis.questions[i].ans).length;
  const total   = activeKuis.questions.length;
  const score   = Math.round((correct / total) * 100);
  const elapsed = Math.round((Date.now() - startTime) / 1000);
  const timeStr = elapsed >= 60 ? `${Math.floor(elapsed / 60)}m ${elapsed % 60}s` : `${elapsed}s`;

  activeKuis.score  = score;
  activeKuis.status = 'done';

  document.getElementById('progFill').style.width  = '100%';
  document.getElementById('progLabel').textContent = 'Selesai';
  document.getElementById('progPct').textContent   = '100%';
  document.getElementById('questionBody').style.display = 'none';

  const rs  = document.getElementById('resultScreen');
  rs.classList.add('show');

  const lvl = score >= 80 ? 'great' : score >= 60 ? 'medium' : 'low';
  const circleClsMap = { great: 'krc-great', medium: 'krc-medium', low: 'krc-low' };
  document.getElementById('resultCircle').className  = `kuis-result-circle ${circleClsMap[lvl]}`;
  document.getElementById('resultScore').textContent = score;
  document.getElementById('resultHeading').textContent = { great: 'Luar Biasa! 🎉', medium: 'Cukup Baik! 👍', low: 'Tetap Semangat! 💪' }[lvl];
  document.getElementById('resultSub').textContent     = `Kamu menjawab ${correct} dari ${total} soal dengan benar.`;
  document.getElementById('resCorrect').textContent    = correct;
  document.getElementById('resWrong').textContent      = total - correct;
  document.getElementById('resTime').textContent       = timeStr;
}

/* ── TOAST ── */
let toastTimer;
function showToast(msg) {
  const t = document.getElementById('toast');
  t.innerHTML = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg> ${msg}`;
  t.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => t.classList.remove('show'), 3000);
}

/* ── ANNOUNCEMENTS ── */
function renderAnnouncements() {
  const el = document.getElementById('annList');
  el.innerHTML = '';
  announcements.forEach(a => {
    const div = document.createElement('div');
    div.className = 'announcement-item';
    div.innerHTML = `
      <span class="ann-dot" style="background:${a.urgent ? 'var(--red)' : 'var(--accent)'}"></span>
      <span class="ann-text">${a.text}</span>
      <span class="ann-time">${a.time}</span>`;
    el.appendChild(div);
  });
}

/* ── FILTER ── */
document.querySelectorAll('.kuis-filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.kuis-filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    renderKuis(btn.dataset.filter);
    applySearch(document.getElementById('kuisSearch').value.trim());
  });
});

/* ── SEARCH ── */
document.getElementById('kuisSearch').addEventListener('input', e => applySearch(e.target.value.trim()));
function applySearch(q) {
  const lq = q.toLowerCase();
  document.querySelectorAll('.kuis-card').forEach(c => {
    const match = (c.dataset.title + c.dataset.desc).includes(lq);
    c.style.display = match ? '' : 'none';
  });
}

/* ── MODAL EVENTS ── */
document.getElementById('modalClose').addEventListener('click', closeModal);
document.getElementById('kuisOverlay').addEventListener('click', e => { if (e.target === e.currentTarget) closeModal(); });

document.getElementById('btnPrev').addEventListener('click', () => {
  if (currentQ > 0) { currentQ--; renderQuestion(); }
});
document.getElementById('btnNext').addEventListener('click', () => {
  const n = activeKuis.questions.length;
  if (currentQ < n - 1) { currentQ++; renderQuestion(); }
  else showResult();
});
document.getElementById('btnRetry').addEventListener('click', () => openKuis(activeKuis.id));
document.getElementById('btnDone').addEventListener('click', () => {
  closeModal();
  updateSummary();
  renderKuis(currentFilter);
  showToast(`Skor ${activeKuis.title}: ${activeKuis.score}`);
});

/* ── INIT ── */
updateSummary();
renderKuis('all');
renderAnnouncements();


