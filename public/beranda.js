/* ============================================================
   beranda.js – EduBridge
   ============================================================ */

// ── Data ──────────────────────────────────────────────────────

const progressValue = 72; // persen

const streakDays = ['S', 'S', 'R', 'K', 'J', 'S', 'M'];
const streakActive = 7; // berapa hari yang sudah aktif (dari kiri)

const tasks = [
  { label: 'Agama – Essay',       date: '20 Mar', badge: 'badge-red'   },
  { label: 'Matematika – Latihan', date: '25 Mar', badge: 'badge-blue'  },
  { label: 'B. Inggris – Kuis',   date: '28 Mar', badge: 'badge-green' },
];

const courses = [
  { icon: '📝', bg: '#eef2ff', label: 'Bahasa Indonesia' },
  { icon: '🌍', bg: '#f0fdf4', label: 'Bahasa Inggris'   },
  { icon: '🏛️', bg: '#fffbeb', label: 'PKn'              },
  { icon: '➗', bg: '#fff1f1', label: 'Matematika'       },
  { icon: '🕌', bg: '#faf5ff', label: 'Agama'            },
];

const announcements = [
  { icon: '⏰', text: 'Deadline tugas Agama: 20 Maret 2026',      time: '3 hari lagi' },
  { icon: '📊', text: 'Kuis Bahasa Inggris dibuka minggu depan',  time: '7 hari lagi' },
  { icon: '✨', text: 'Update materi terbaru telah tersedia',       time: 'Hari ini'    },
];

// ── Helpers ───────────────────────────────────────────────────

/**
 * Render elemen dengan animasi fade-in bertahap.
 * @param {HTMLElement} parent - Container target
 * @param {string} html - HTML string yang akan di-append
 * @param {number} delay - Delay animasi dalam ms
 */
function appendAnimated(parent, html, delay = 0) {
  const wrapper = document.createElement('div');
  wrapper.innerHTML = html.trim();
  const el = wrapper.firstChild;
  el.classList.add('fade-in');
  el.style.animationDelay = `${delay}ms`;
  parent.appendChild(el);
}

// ── Navbar scroll effect ──────────────────────────────────────

function initNavbar() {
  const navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 10);
  });
}

// ── Progress Bar ──────────────────────────────────────────────

function initProgressBar() {
  const fill  = document.getElementById('progressFill');
  const label = document.getElementById('progressLabel');
  if (!fill) return;

  setTimeout(() => {
    fill.style.width = progressValue + '%';
    if (label) label.textContent = progressValue + '%';
  }, 400);
}

// ── Streak Dots ───────────────────────────────────────────────

function initStreakDots() {
  const container = document.getElementById('streakDots');
  if (!container) return;

  streakDays.forEach((day, i) => {
    const dot = document.createElement('div');
    dot.className = 'dot' + (i < streakActive ? ' on' : '');
    dot.textContent = day;
    dot.title = `Hari ke-${i + 1}`;
    container.appendChild(dot);
  });
}

// ── Task List ─────────────────────────────────────────────────

function initTaskList() {
  const container = document.getElementById('taskList');
  if (!container) return;

  tasks.forEach((task, i) => {
    const html = `
      <div class="task-item">
        <span>${task.label}</span>
        <span class="badge ${task.badge}">${task.date}</span>
      </div>`;
    appendAnimated(container, html, i * 80);
  });
}

// ── Course List ───────────────────────────────────────────────

function initCourseList() {
  const container = document.getElementById('courseList');
  if (!container) return;

  courses.forEach((course, i) => {
    const html = `
      <div class="course-item">
        <div class="course-icon" style="background:${course.bg}">${course.icon}</div>
        <span>${course.label}</span>
      </div>`;
    appendAnimated(container, html, i * 70);
  });
}

// ── Announcements ─────────────────────────────────────────────

function initAnnouncements() {
  const container = document.getElementById('annList');
  if (!container) return;

  announcements.forEach((ann, i) => {
    const html = `
      <div class="ann-item">
        <span class="icon">${ann.icon}</span>
        <span class="text">${ann.text}</span>
        <span class="time">${ann.time}</span>
      </div>`;
    appendAnimated(container, html, i * 90);
  });
}

// ── Init ──────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initProgressBar();
  initStreakDots();
  initTaskList();
  initCourseList();
  initAnnouncements();
});