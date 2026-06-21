/* ============================================================
   tugas.js – EduBridge Tugas Page
   ============================================================ */

// ── Data ──────────────────────────────────────────────────────

const tugasData = [
  {
    id: 1,
    subject: 'Matematika',
    desc: 'Kerjakan soal aljabar halaman 45-47 dan tunjukkan langkah penyelesaiannya.',
    deadline: '20 Mar 2026',
    daysLeft: 15,
    status: 'pending',
    color: 'red', iconBg: '#fff1f1', iconColor: '#ef4444',
  },
  {
    id: 2,
    subject: 'Bahasa Indonesia',
    desc: 'Buatlah teks eksposisi minimal 300 kata tentang lingkungan hidup.',
    deadline: '22 Mar 2026',
    daysLeft: 17,
    status: 'pending',
    color: 'blue', iconBg: '#eef2ff', iconColor: '#2d6ef5',
  },
  {
    id: 3,
    subject: 'Bahasa Inggris',
    desc: 'Buat dialog tentang daily activity dan rekam dalam format audio/video.',
    deadline: '18 Mar 2026',
    daysLeft: 3,
    status: 'pending',
    color: 'green', iconBg: '#f0fdf4', iconColor: '#22c55e',
  },
  {
    id: 4,
    subject: 'PKn',
    desc: 'Jelaskan makna sila ke-3 Pancasila beserta contoh penerapannya.',
    deadline: '25 Mar 2026',
    daysLeft: 20,
    status: 'done',
    color: 'yellow', iconBg: '#fffbeb', iconColor: '#f59e0b',
  },
  {
    id: 5,
    subject: 'Agama',
    desc: 'Tulis rangkuman bab 4 tentang akhlak terpuji, minimal 2 halaman.',
    deadline: '10 Mar 2026',
    daysLeft: -5,
    status: 'overdue',
    color: 'purple', iconBg: '#f5f3ff', iconColor: '#8b5cf6',
  },
  {
    id: 6,
    subject: 'IPA',
    desc: 'Buat laporan praktikum tentang reaksi kimia asam basa.',
    deadline: '28 Mar 2026',
    daysLeft: 23,
    status: 'pending',
    color: 'pink', iconBg: '#fdf2f8', iconColor: '#ec4899',
  },
];

const announcements = [
  { text: 'Deadline tugas Agama: 20 Maret 2026',         time: '3 hari lagi', urgent: true  },
  { text: 'Kuis Bahasa Inggris akan dibuka minggu depan', time: '7 hari lagi', urgent: false },
  { text: 'Update materi terbaru telah tersedia',          time: 'Hari ini',    urgent: false },
];

// ── SVG Icons ─────────────────────────────────────────────────

const subjectIcons = {
  red:    `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>`,
  blue:   `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>`,
  green:  `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>`,
  yellow: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>`,
  purple: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>`,
  pink:   `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/></svg>`,
};

const calIcon = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>`;
const uploadIcon = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>`;
const checkIcon = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>`;

// ── State ──────────────────────────────────────────────────────
let currentFilter = 'all';
let currentTugas  = null;

// ── Render cards ───────────────────────────────────────────────

function renderTugas(filter = 'all') {
  const grid = document.getElementById('taskGrid');
  grid.innerHTML = '';

  const list = filter === 'all'
    ? tugasData
    : tugasData.filter(t => t.status === filter);

  if (list.length === 0) {
    grid.innerHTML = `<p style="color:var(--muted);font-size:0.875rem;padding:1rem 0 2rem;grid-column:1/-1;">Tidak ada tugas ditemukan.</p>`;
    return;
  }

  list.forEach((t, i) => {
    const deadlineClass = t.daysLeft < 0 ? 'over' : t.daysLeft <= 5 ? 'near' : '';
    const deadlineText  = t.daysLeft < 0
      ? `Terlambat ${Math.abs(t.daysLeft)} hari`
      : t.daysLeft === 0 ? 'Hari ini'
      : `${t.daysLeft} hari lagi`;

    const statusLabel = { pending: 'Belum dikumpulkan', done: 'Sudah dikumpulkan', overdue: 'Terlambat' }[t.status];
    const statusClass = { pending: 'status-pending', done: 'status-done', overdue: 'status-overdue' }[t.status];

    let btnHtml;
    if (t.status === 'done') {
      btnHtml = `<button class="btn-submit btn-submit-done" disabled>${checkIcon} Sudah Dikumpulkan</button>`;
    } else if (t.status === 'overdue') {
      btnHtml = `<button class="btn-submit btn-submit-overdue" onclick="openModal(${t.id})">${uploadIcon} Kumpulkan (Terlambat)</button>`;
    } else {
      btnHtml = `<button class="btn-submit btn-submit-pending" onclick="openModal(${t.id})">${uploadIcon} Kumpulkan Tugas</button>`;
    }

    const card = document.createElement('div');
    card.className = 'task-card fade-in';
    card.dataset.status = t.status;
    card.dataset.id     = t.id;
    card.style.animationDelay = `${i * 70}ms`;

    card.innerHTML = `
      <div class="task-card-top">
        <div class="task-card-icon" style="background:${t.iconBg};color:${t.iconColor}">
          ${subjectIcons[t.color]}
        </div>
        <span class="task-status-badge ${statusClass}">${statusLabel}</span>
      </div>
      <h3>${t.subject}</h3>
      <p>${t.desc}</p>
      <div class="task-deadline ${deadlineClass}">
        ${calIcon}
        <span>Deadline: ${t.deadline} &mdash; ${deadlineText}</span>
      </div>
      ${btnHtml}
    `;

    grid.appendChild(card);
  });
}

// ── Summary chips ──────────────────────────────────────────────

function updateSummary() {
  const pending = tugasData.filter(t => t.status === 'pending').length;
  const done    = tugasData.filter(t => t.status === 'done').length;
  const overdue = tugasData.filter(t => t.status === 'overdue').length;

  document.getElementById('chipPending').innerHTML = `<b>${pending}</b>&nbsp;Belum dikumpulkan`;
  document.getElementById('chipDone').innerHTML    = `<b>${done}</b>&nbsp;Selesai`;
  document.getElementById('chipOverdue').innerHTML = `<b>${overdue}</b>&nbsp;Terlambat`;
}

// ── Modal ──────────────────────────────────────────────────────

function openModal(id) {
  currentTugas = tugasData.find(t => t.id === id);
  if (!currentTugas) return;

  document.getElementById('modalTitle').textContent   = 'Kumpulkan Tugas';
  document.getElementById('modalSubject').textContent = currentTugas.subject;
  document.getElementById('modalIcon').style.background = currentTugas.iconBg;
  document.getElementById('modalIcon').style.color      = currentTugas.iconColor;
  document.getElementById('modalIcon').innerHTML         = subjectIcons[currentTugas.color];

  // Reset form
  document.getElementById('uploadForm').reset();
  document.getElementById('fileName').style.display = 'none';
  document.getElementById('fileName').textContent   = '';
  document.getElementById('modalForm').style.display    = 'block';
  document.getElementById('modalSuccess').classList.remove('show');

  document.getElementById('modalOverlay').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  document.getElementById('modalOverlay').classList.remove('open');
  document.body.style.overflow = '';
}

// ── File drop zone ─────────────────────────────────────────────

function initFileDrop() {
  const drop  = document.getElementById('fileDrop');
  const input = document.getElementById('inputFile');
  const label = document.getElementById('fileName');

  input.addEventListener('change', () => {
    if (input.files[0]) {
      label.textContent = input.files[0].name;
      label.style.display = 'block';
    }
  });

  drop.addEventListener('dragover', e => { e.preventDefault(); drop.classList.add('dragover'); });
  drop.addEventListener('dragleave', () => drop.classList.remove('dragover'));
  drop.addEventListener('drop', e => {
    e.preventDefault();
    drop.classList.remove('dragover');
    if (e.dataTransfer.files[0]) {
      input.files = e.dataTransfer.files;
      label.textContent = e.dataTransfer.files[0].name;
      label.style.display = 'block';
    }
  });
}

// ── Form submit ────────────────────────────────────────────────

function initForm() {
  document.getElementById('uploadForm').addEventListener('submit', e => {
    e.preventDefault();

    const name = document.getElementById('inputName').value.trim();
    const file = document.getElementById('inputFile').files[0];

    if (!name || !file) return;

    // Mark as done in data
    if (currentTugas) {
      const item = tugasData.find(t => t.id === currentTugas.id);
      if (item) item.status = 'done';
    }

    // Show success
    document.getElementById('modalForm').style.display = 'none';
    document.getElementById('modalSuccess').classList.add('show');
    document.getElementById('successMsg').textContent =
      `Tugas ${currentTugas?.subject || ''} atas nama "${name}" telah diterima.`;

    // Refresh cards & summary
    renderTugas(currentFilter);
    updateSummary();
  });

  document.getElementById('successClose').addEventListener('click', closeModal);
}

// ── Filters ────────────────────────────────────────────────────

function initFilters() {
  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      currentFilter = btn.dataset.filter;
      renderTugas(currentFilter);
      const q = document.getElementById('tugasSearch').value.trim();
      if (q) filterBySearch(q);
    });
  });
}

// ── Search ─────────────────────────────────────────────────────

function filterBySearch(q) {
  const lq = q.toLowerCase();
  document.querySelectorAll('.task-card').forEach(card => {
    const text = card.querySelector('h3').textContent.toLowerCase()
               + card.querySelector('p').textContent.toLowerCase();
    card.style.display = text.includes(lq) ? '' : 'none';
  });
}

function initSearch() {
  document.getElementById('tugasSearch').addEventListener('input', e => {
    filterBySearch(e.target.value.trim());
  });
}

// ── Announcements ──────────────────────────────────────────────

function renderAnnouncements() {
  const list = document.getElementById('annList');
  if (!list) return;
  announcements.forEach(a => {
    const el = document.createElement('div');
    el.className = 'announcement-item';
    el.innerHTML = `
      <div class="ann-dot" style="${a.urgent ? 'background:#ef4444' : 'background:var(--accent)'}"></div>
      <span class="ann-text">${a.text}</span>
      <span class="ann-time">${a.time}</span>
    `;
    list.appendChild(el);
  });
}

// ── Navbar scroll ──────────────────────────────────────────────

function initNavbar() {
  const navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 10);
  });
}

// ── Close modal on overlay click ──────────────────────────────

function initModalClose() {
  document.getElementById('modalClose').addEventListener('click', closeModal);
  document.getElementById('modalOverlay').addEventListener('click', e => {
    if (e.target === e.currentTarget) closeModal();
  });
}

// ── Init ──────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  updateSummary();
  renderTugas();
  renderAnnouncements();
  initFilters();
  initSearch();
  initFileDrop();
  initForm();
  initModalClose();
});