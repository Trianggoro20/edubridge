/* ============================================================
   materi.js – EduBridge Materi Page
   ============================================================ */

// ── Data ──────────────────────────────────────────────────────

const materiData = [
  {
    id: 1,
    title: 'Bahasa Indonesia',
    desc: 'Mempelajari tata bahasa, ejaan, dan sastra Indonesia yang baik dan benar.',
    tag: 'Bahasa', tagClass: 'tag-blue', color: 'blue',
    btnClass: 'btn-blue', fillClass: 'fill-blue',
    iconBg: '#eef2ff', iconColor: '#2d6ef5',
    chapters: 12, progress: 75,
    filter: 'bahasa',
  },
  {
    id: 2,
    title: 'Bahasa Inggris',
    desc: 'Mempelajari bahasa internasional — grammar, vocabulary, dan percakapan.',
    tag: 'Bahasa', tagClass: 'tag-green', color: 'green',
    btnClass: 'btn-green', fillClass: 'fill-green',
    iconBg: '#f0fdf4', iconColor: '#22c55e',
    chapters: 15, progress: 50,
    filter: 'bahasa',
  },
  {
    id: 3,
    title: 'Matematika',
    desc: 'Mempelajari aljabar, geometri, statistika, dan logika matematika.',
    tag: 'Sains', tagClass: 'tag-red', color: 'red',
    btnClass: 'btn-red', fillClass: 'fill-red',
    iconBg: '#fff1f1', iconColor: '#ef4444',
    chapters: 18, progress: 30,
    filter: 'sains',
  },
  {
    id: 4,
    title: 'PKn',
    desc: 'Bela negara, pancasila, dan wawasan kebangsaan Indonesia.',
    tag: 'Sosial', tagClass: 'tag-yellow', color: 'yellow',
    btnClass: 'btn-yellow', fillClass: 'fill-yellow',
    iconBg: '#fffbeb', iconColor: '#f59e0b',
    chapters: 10, progress: 60,
    filter: 'sosial',
  },
  {
    id: 5,
    title: 'Agama',
    desc: 'Mempelajari nilai-nilai spiritual, akhlak, dan wawasan keagamaan.',
    tag: 'Sosial', tagClass: 'tag-purple', color: 'purple',
    btnClass: 'btn-purple', fillClass: 'fill-purple',
    iconBg: '#f5f3ff', iconColor: '#8b5cf6',
    chapters: 8, progress: 90,
    filter: 'sosial',
  },
  {
    id: 6,
    title: 'IPA',
    desc: 'Mempelajari fisika, kimia, dan biologi dasar secara terpadu.',
    tag: 'Sains', tagClass: 'tag-pink', color: 'pink',
    btnClass: 'btn-pink', fillClass: 'fill-pink',
    iconBg: '#fdf2f8', iconColor: '#ec4899',
    chapters: 14, progress: 0,
    filter: 'sains',
  },
];

const announcements = [
  { text: 'Deadline tugas Agama: 20 Maret 2026',       time: '3 hari lagi',  urgent: true  },
  { text: 'Kuis Bahasa Inggris akan dibuka minggu depan', time: '7 hari lagi', urgent: false },
  { text: 'Update materi Matematika terbaru tersedia',   time: 'Hari ini',     urgent: false },
];

// ── SVG icons per subject ──────────────────────────────────────

const icons = {
  blue:   `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>`,
  green:  `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>`,
  red:    `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>`,
  yellow: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>`,
  purple: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>`,
  pink:   `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/></svg>`,
};

// ── Render cards ───────────────────────────────────────────────

function renderCards(filter = 'all') {
  const container = document.getElementById('materiContainer');
  container.innerHTML = '';

  const filtered = filter === 'all'
    ? materiData
    : materiData.filter(m => m.filter === filter);

  if (filtered.length === 0) {
    container.innerHTML = `<p style="color:var(--muted);font-size:0.875rem;padding:1rem 0;">Tidak ada materi ditemukan.</p>`;
    return;
  }

  filtered.forEach((m, i) => {
    const progressLabel = m.progress === 0 ? 'Belum dimulai' : `${m.progress}% selesai`;
    const btnLabel      = m.progress === 0 ? 'Mulai Belajar' : m.progress === 100 ? 'Ulangi' : 'Lanjutkan';

    const card = document.createElement('div');
    card.className = 'materi-card fade-in';
    card.dataset.color = m.color;
    card.dataset.filter = m.filter;
    card.style.animationDelay = `${i * 70}ms`;

    card.innerHTML = `
      <div class="materi-card-icon" style="background:${m.iconBg};color:${m.iconColor}">
        ${icons[m.color]}
      </div>
      <h3>${m.title}</h3>
      <p>${m.desc}</p>
      <div class="materi-card-meta">
        <span class="tag ${m.tagClass}">${m.tag}</span>
        <span class="materi-chapters">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          ${m.chapters} bab
        </span>
      </div>
      <div class="materi-progress">
        <div class="materi-progress-bar">
          <div class="materi-progress-fill ${m.fillClass}" data-target="${m.progress}"></div>
        </div>
        <div class="materi-progress-label">
          <span>${progressLabel}</span>
          <span>${m.progress}%</span>
        </div>
      </div>
      <button class="${m.btnClass}">${btnLabel}</button>
    `;

    container.appendChild(card);
  });

  // Animate progress bars after render
  setTimeout(() => {
    document.querySelectorAll('.materi-progress-fill').forEach(el => {
      el.style.width = el.dataset.target + '%';
    });
  }, 120);
}

// ── Render announcements ───────────────────────────────────────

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

// ── Filter buttons ─────────────────────────────────────────────

function initFilters() {
  const buttons = document.querySelectorAll('.filter-btn');
  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      buttons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const filter = btn.dataset.filter;
      renderCards(filter);
      // Re-apply any active search
      const q = document.getElementById('searchInput').value.trim();
      if (q) filterBySearch(q);
    });
  });
}

// ── Search ─────────────────────────────────────────────────────

function filterBySearch(query) {
  const q = query.toLowerCase();
  document.querySelectorAll('.materi-card').forEach(card => {
    const title = card.querySelector('h3').textContent.toLowerCase();
    const desc  = card.querySelector('p').textContent.toLowerCase();
    card.style.display = (title.includes(q) || desc.includes(q)) ? '' : 'none';
  });
}

function initSearch() {
  const input = document.getElementById('searchInput');
  if (!input) return;
  input.addEventListener('input', () => filterBySearch(input.value.trim()));
}

// ── Navbar scroll ──────────────────────────────────────────────

function initNavbar() {
  const navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 10);
  });
}

// ── Init ──────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  renderCards();
  renderAnnouncements();
  initFilters();
  initSearch();
});