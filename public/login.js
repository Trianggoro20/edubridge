/* ============================================================
   script.js – EduBridge Login Page
   ============================================================ */

// ── Interactive Canvas Background ────────────────────────────

function initParticles() {
  const container = document.getElementById('particles');
  if (!container) return;

  // Replace div with canvas
  const canvas = document.createElement('canvas');
  canvas.id = 'bgCanvas';
  canvas.style.cssText = 'position:fixed;inset:0;width:100%;height:100%;z-index:0;';
  container.replaceWith(canvas);

  const ctx = canvas.getContext('2d');

  // Config
  const CONFIG = {
    particleCount: 70,
    connectDistance: 130,
    mouseRadius: 160,
    baseColor: '45, 110, 245',   // accent blue RGB
    accentColor: '124, 92, 252', // purple RGB
    speed: 0.55,
    dotSize: 2.5,
  };

  let W = canvas.width  = window.innerWidth;
  let H = canvas.height = window.innerHeight;

  const mouse = { x: W / 2, y: H / 2 };

  // Particle class
  class Particle {
    constructor() { this.reset(true); }

    reset(initial = false) {
      this.x  = Math.random() * W;
      this.y  = initial ? Math.random() * H : (Math.random() > 0.5 ? -10 : H + 10);
      this.vx = (Math.random() - 0.5) * CONFIG.speed;
      this.vy = (Math.random() - 0.5) * CONFIG.speed;
      this.r  = Math.random() * CONFIG.dotSize + 1;
      this.alpha = Math.random() * 0.4 + 0.2;
      this.hue = Math.random() > 0.6 ? CONFIG.accentColor : CONFIG.baseColor;
    }

    update() {
      // Mouse repulsion
      const dx = this.x - mouse.x;
      const dy = this.y - mouse.y;
      const dist = Math.sqrt(dx * dx + dy * dy);
      if (dist < CONFIG.mouseRadius) {
        const force = (CONFIG.mouseRadius - dist) / CONFIG.mouseRadius;
        this.vx += (dx / dist) * force * 0.4;
        this.vy += (dy / dist) * force * 0.4;
      }

      // Friction
      this.vx *= 0.98;
      this.vy *= 0.98;

      // Cap speed
      const speed = Math.sqrt(this.vx * this.vx + this.vy * this.vy);
      if (speed > 2.5) {
        this.vx = (this.vx / speed) * 2.5;
        this.vy = (this.vy / speed) * 2.5;
      }

      this.x += this.vx;
      this.y += this.vy;

      // Wrap edges
      if (this.x < -20) this.x = W + 20;
      if (this.x > W + 20) this.x = -20;
      if (this.y < -20) this.y = H + 20;
      if (this.y > H + 20) this.y = -20;
    }

    draw() {
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(${this.hue}, ${this.alpha})`;
      ctx.fill();
    }
  }

  // Init particles
  let particles = Array.from({ length: CONFIG.particleCount }, () => new Particle());

  // Mouse move
  canvas.addEventListener('mousemove', (e) => {
    mouse.x = e.clientX;
    mouse.y = e.clientY;
  });

  // Touch support
  canvas.addEventListener('touchmove', (e) => {
    mouse.x = e.touches[0].clientX;
    mouse.y = e.touches[0].clientY;
  }, { passive: true });

  // Click: burst new particles at cursor
  canvas.addEventListener('click', (e) => {
    for (let i = 0; i < 8; i++) {
      const p = new Particle();
      p.x = e.clientX;
      p.y = e.clientY;
      p.vx = (Math.random() - 0.5) * 4;
      p.vy = (Math.random() - 0.5) * 4;
      particles.push(p);
    }
    // Keep max count
    if (particles.length > CONFIG.particleCount + 40) {
      particles.splice(0, 8);
    }
  });

  // Resize
  window.addEventListener('resize', () => {
    W = canvas.width  = window.innerWidth;
    H = canvas.height = window.innerHeight;
    particles = Array.from({ length: CONFIG.particleCount }, () => new Particle());
  });

  // Draw connections
  function drawLines() {
    for (let i = 0; i < particles.length; i++) {
      for (let j = i + 1; j < particles.length; j++) {
        const dx = particles[i].x - particles[j].x;
        const dy = particles[i].y - particles[j].y;
        const d  = Math.sqrt(dx * dx + dy * dy);
        if (d < CONFIG.connectDistance) {
          const opacity = (1 - d / CONFIG.connectDistance) * 0.25;
          ctx.beginPath();
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          ctx.strokeStyle = `rgba(${CONFIG.baseColor}, ${opacity})`;
          ctx.lineWidth = 0.8;
          ctx.stroke();
        }
      }
    }
  }

  // Draw mouse glow
  function drawMouseGlow() {
    const grad = ctx.createRadialGradient(mouse.x, mouse.y, 0, mouse.x, mouse.y, 80);
    grad.addColorStop(0,   'rgba(45,110,245,0.08)');
    grad.addColorStop(1,   'rgba(45,110,245,0)');
    ctx.beginPath();
    ctx.arc(mouse.x, mouse.y, 80, 0, Math.PI * 2);
    ctx.fillStyle = grad;
    ctx.fill();

    // Small cursor dot
    ctx.beginPath();
    ctx.arc(mouse.x, mouse.y, 4, 0, Math.PI * 2);
    ctx.fillStyle = 'rgba(45,110,245,0.5)';
    ctx.fill();
  }

  // Animation loop
  function animate() {
    ctx.clearRect(0, 0, W, H);

    // Background gradient
    const bg = ctx.createLinearGradient(0, 0, W, H);
    bg.addColorStop(0, '#f0f4ff');
    bg.addColorStop(1, '#f5f0ff');
    ctx.fillStyle = bg;
    ctx.fillRect(0, 0, W, H);

    drawLines();
    particles.forEach(p => { p.update(); p.draw(); });
    drawMouseGlow();

    requestAnimationFrame(animate);
  }

  animate();
}

// ── Password toggle ────────────────────────────────────────────

const EYE_OPEN = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
const EYE_SHUT = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`;

function initPasswordToggle() {
  const toggleBtn = document.getElementById('togglePw');
  const pwInput   = document.getElementById('passwordInput');
  if (!toggleBtn || !pwInput) return;

  toggleBtn.addEventListener('click', () => {
    const isPassword = pwInput.type === 'password';
    pwInput.type         = isPassword ? 'text' : 'password';
    toggleBtn.innerHTML  = isPassword ? EYE_SHUT : EYE_OPEN;
  });
}

// ── Loading Screen ────────────────────────────────────────────

function showLoadingScreen(onDone) {
  // Build overlay
  const screen = document.createElement('div');
  screen.className = 'loading-screen';
  screen.innerHTML = `
    <div class="loader-blob loader-blob-1"></div>
    <div class="loader-blob loader-blob-2"></div>

    <div class="loader-brand">
      <div class="loader-logo">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
          <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
        </svg>
      </div>
      <h2>EduBridge</h2>
      <p>Platform Pembelajaran Digital</p>
    </div>

    <div class="loader-ring">
      <svg viewBox="0 0 56 56">
        <circle class="track" cx="28" cy="28" r="24"/>
        <circle class="fill"  cx="28" cy="28" r="24"/>
      </svg>
    </div>

    <div class="loader-dots">
      <div class="loader-dot"></div>
      <div class="loader-dot"></div>
      <div class="loader-dot"></div>
    </div>

    <div class="loader-status" id="loaderStatus">Memverifikasi akun...</div>
  `;
  document.body.appendChild(screen);

  // Trigger visible
  requestAnimationFrame(() => {
    requestAnimationFrame(() => screen.classList.add('visible'));
  });

  // Animate progress ring
  setTimeout(() => {
    screen.querySelector('.fill').style.strokeDashoffset = '0';
  }, 80);

  // Status messages sequence
  const messages = [
    { t: 600,  text: 'Memuat data pengguna...' },
    { t: 1200, text: 'Menyiapkan dashboard...' },
    { t: 1800, text: 'Hampir selesai...' },
  ];
  messages.forEach(({ t, text }) => {
    setTimeout(() => {
      const el = document.getElementById('loaderStatus');
      if (el) { el.style.opacity = '0'; setTimeout(() => { el.textContent = text; el.style.opacity = '1'; }, 200); }
    }, t);
  });

  // Fade out → redirect
  setTimeout(() => {
    screen.classList.add('fade-out');
    setTimeout(onDone, 380);
  }, 2600);
}

// ── Form validation & submit ───────────────────────────────────

function initLoginForm() {
  const form      = document.getElementById('loginForm');
  const errorBox  = document.getElementById('loginError');
  const submitBtn = form ? form.querySelector('.btn-login') : null;
  if (!form) return;

  form.addEventListener('submit', (e) => {
    const email    = form.querySelector('input[type="email"]').value.trim();
    const password = document.getElementById('passwordInput').value;

    if (!errorBox) return;
    errorBox.classList.remove('show');

    if (!email || !email.includes('@')) {
      e.preventDefault();
      showError('Email harus valid.');
      return;
    }

    if (password.length < 6) {
      e.preventDefault();
      showError('Password minimal 6 karakter');
      return;
    }

    // Let the browser submit the form normally so Laravel can authenticate.
    if (submitBtn) {
      submitBtn.classList.add('loading');
      submitBtn.textContent = 'Masuk...';
    }
  });

  function showError(msg) {
    errorBox.textContent = '⚠ ' + msg;
    errorBox.classList.add('show');

    const box = document.querySelector('.login-card');
    if (!box) return;
    box.style.animation = 'none';
    box.offsetHeight;
    box.style.animation = 'shake 0.4s ease';
  }
}

// ── Shake animation (inject via JS) ───────────────────────────

function injectShakeKeyframe() {
  const style = document.createElement('style');
  style.textContent = `
    @keyframes shake {
      0%,100% { transform: translateX(0); }
      20%      { transform: translateX(-8px); }
      40%      { transform: translateX(8px); }
      60%      { transform: translateX(-5px); }
      80%      { transform: translateX(5px); }
    }
  `;
  document.head.appendChild(style);
}

// ── Init ──────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
  injectShakeKeyframe();
  initParticles();
  initPasswordToggle();
  initLoginForm();
});