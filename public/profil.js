/* ============================================================
   profil.js – EduBridge Profil Page
   ============================================================ */

// ── Data ──────────────────────────────────────────────────────

const progressData = [
  { subject: 'Bahasa Indonesia', pct: 75,  color: '#2d6ef5' },
  { subject: 'Bahasa Inggris',   pct: 50,  color: '#22c55e' },
  { subject: 'Matematika',       pct: 30,  color: '#ef4444' },
  { subject: 'PKn',              pct: 60,  color: '#f59e0b' },
  { subject: 'Agama',            pct: 90,  color: '#8b5cf6' },
  { subject: 'IPA',              pct: 15,  color: '#ec4899' },
];

const activityData = [
  { icon: '📖', bg: '#eef2ff', text: 'Menyelesaikan bab 3 Bahasa Indonesia',   time: '2 jam lalu'   },
  { icon: '✅', bg: '#f0fdf4', text: 'Mengumpulkan tugas PKn tepat waktu',      time: 'Kemarin'       },
  { icon: '🏆', bg: '#fffbeb', text: 'Mendapatkan badge Top Learner minggu ini', time: '2 hari lalu'  },
  { icon: '📝', bg: '#f5f3ff', text: 'Memulai materi Bahasa Inggris bab 5',    time: '3 hari lalu'  },
  { icon: '🔥', bg: '#fff1f1', text: 'Streak 7 hari berturut-turut tercapai',   time: '4 hari lalu'  },
];

// ── Render progress ────────────────────────────────────────────

function renderProgress() {
  const list = document.getElementById('progressList');
  if (!list) return;

  progressData.forEach(item => {
    const row = document.createElement('div');
    row.className = 'progress-row';
    row.innerHTML = `
      <div class="progress-row-top">
        <span>${item.subject}</span>
        <span>${item.pct}%</span>
      </div>
      <div class="profil-progress-bar">
        <div class="profil-progress-fill" data-target="${item.pct}" style="background:${item.color}"></div>
      </div>
    `;
    list.appendChild(row);
  });

  // Animate bars after short delay
  setTimeout(() => {
    document.querySelectorAll('.profil-progress-fill').forEach(el => {
      el.style.width = el.dataset.target + '%';
    });
  }, 200);
}

// ── Render activity ────────────────────────────────────────────

function renderActivity() {
  const list = document.getElementById('activityList');
  if (!list) return;

  activityData.forEach((a, i) => {
    const item = document.createElement('div');
    item.className = 'activity-item fade-in';
    item.style.animationDelay = `${i * 80}ms`;
    item.innerHTML = `
      <div class="activity-dot" style="background:${a.bg}">${a.icon}</div>
      <div class="activity-content">
        <strong>${a.text}</strong>
        <span>${a.time}</span>
      </div>
    `;
    list.appendChild(item);
  });
}

// ── Edit / Save toggle ─────────────────────────────────────────

let isEditing = false;

const editFields = [
  'nameInput', 'usernameInput', 'emailInput',
  'phoneInput', 'fieldInput', 'classInput', 'bioInput',
];

function setEditMode(on) {
  isEditing = on;
  const editBtn = document.getElementById('editBtn');
  const saveBtn = document.getElementById('saveBtn');

  editFields.forEach(id => {
    const el = document.getElementById(id);
    if (el) el.disabled = !on;
  });

  if (on) {
    editBtn.innerHTML = `
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
      </svg>
      Batal`;
    editBtn.classList.add('active');
    saveBtn.disabled = false;
    document.getElementById('nameInput').focus();
  } else {
    editBtn.innerHTML = `
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
      </svg>
      Edit Profil`;
    editBtn.classList.remove('active');
    saveBtn.disabled = true;
  }
}

function initEditSave() {
  document.getElementById('editBtn').addEventListener('click', () => {
    setEditMode(!isEditing);
  });

  document.getElementById('saveBtn').addEventListener('click', () => {
    const name  = document.getElementById('nameInput').value.trim();
    const field = document.getElementById('fieldInput').value.trim();

    if (!name) { showToast('Nama tidak boleh kosong.', 'error'); return; }

    // Update display
    document.getElementById('displayName').textContent = name;
    document.getElementById('displayRole').innerHTML   = `Pelajar &bull; ${field || '—'}`;

    setEditMode(false);
    showToast('Profil berhasil diperbarui!', 'success');
  });
}

// ── Avatar change ──────────────────────────────────────────────

function initAvatarUpload() {
  document.getElementById('avatarEditBtn').addEventListener('click', () => {
    document.getElementById('avatarInput').click();
  });

  document.getElementById('avatarInput').addEventListener('change', e => {
    const file = e.target.files[0];
    if (!file) return;
    const url = URL.createObjectURL(file);
    document.getElementById('avatarImg').src = url;
    showToast('Foto profil diperbarui!', 'success');
  });
}

// ── Toast ──────────────────────────────────────────────────────

let toastTimer = null;

function showToast(msg, type = 'success') {
  const toast = document.getElementById('toast');

  const icon = type === 'success'
    ? `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>`
    : `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`;

  toast.innerHTML = `${icon} ${msg}`;
  toast.classList.add('show');

  if (toastTimer) clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove('show'), 3000);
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
  renderProgress();
  renderActivity();
  initEditSave();
  initAvatarUpload();
});