<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kuis | EduBridge</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('kuis.css') }}">
</head>
<body>

  <<nav class="navbar">
    <div class="logo">EduBridge Siswa</div>

    <ul class="menu">
        <li><a href="{{ route('siswa.dashboard') }}">Beranda</a></li>
        <li><a href="{{ route('materi.index') }}">Materi</a></li>
        <li><a href="{{ route('tugas.index') }}">Tugas</a></li>
        <li><a href="{{ route('siswa.kuis') }}" class="active">Kuis</a></li>
        <li><a href="{{ route('profil.index') }}">Profil</a></li>
    </ul>

    <div class="auth-buttons">
        <form method="POST" action="{{ route('auth.logout') }}">
            @csrf
            <button type="submit" class="register">
                Logout
            </button>
        </form>
    </div>
</nav>

  <!-- HEADER -->
  <section class="kuis-header">
    <div class="kuis-header-inner">
      <div>
        <h1>Kuis Pembelajaran</h1>
        <p>Uji pemahamanmu dengan kuis interaktif per mata pelajaran</p>
      </div>
      <div class="kuis-chips">
        <div id="chipDone"   class="kuis-chip chip-done">  <span class="kuis-chip-dot"></span><span>— Selesai</span></div>
        <div id="chipOpen"   class="kuis-chip chip-open">  <span class="kuis-chip-dot"></span><span>— Tersedia</span></div>
        <div id="chipLocked" class="kuis-chip chip-locked"><span class="kuis-chip-dot"></span><span>— Terkunci</span></div>
      </div>
    </div>
  </section>

  <!-- TOOLBAR -->
  <div class="kuis-toolbar">
    <div class="kuis-search-wrap">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
      <input type="text" id="kuisSearch" placeholder="Cari kuis...">
    </div>
    <div class="kuis-filter-group">
      <button class="kuis-filter-btn active" data-filter="all">Semua</button>
      <button class="kuis-filter-btn" data-filter="open">Tersedia</button>
      <button class="kuis-filter-btn" data-filter="done">Selesai</button>
      <button class="kuis-filter-btn" data-filter="locked">Terkunci</button>
    </div>
  </div>

  <!-- GRID -->
  <div class="kuis-grid" id="kuisGrid"></div>

  <!-- ANNOUNCEMENTS -->
  <div class="kuis-ann-section">
    <h2>Pengumuman</h2>
    <div id="annList"></div>
  </div>

  <footer class="footer"><p>© 2026 EduBridge. All Rights Reserved.</p></footer>

  <!-- MODAL -->
  <div class="kuis-modal-overlay" id="kuisOverlay">
    <div class="kuis-modal" id="kuisModal">

      <div class="kuis-modal-header">
        <div class="kuis-modal-header-icon" id="modalIcon"></div>
        <div>
          <h2 id="modalTitle">Kuis</h2>
          <p  id="modalMeta">—</p>
        </div>
        <button class="kuis-modal-close-btn" id="modalClose">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </button>
      </div>

      <div class="kuis-modal-prog">
        <div class="kuis-modal-prog-row">
          <span id="progLabel">Soal 1 dari 5</span>
          <span id="progPct">0%</span>
        </div>
        <div class="kuis-modal-prog-track">
          <div class="kuis-modal-prog-fill" id="progFill" style="width:0%"></div>
        </div>
      </div>

      <div class="kuis-modal-body" id="questionBody">
        <p class="kuis-q-num"  id="qNum"></p>
        <p class="kuis-q-text" id="qText"></p>
        <div class="kuis-opts" id="qOpts"></div>
        <div class="kuis-feedback" id="qFeedback"></div>
        <div class="kuis-modal-nav">
          <button class="kuis-nav-btn" id="btnPrev">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
            Sebelumnya
          </button>
          <button class="kuis-nav-btn primary" id="btnNext">
            Selanjutnya
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
          </button>
        </div>
      </div>

      <div class="kuis-result" id="resultScreen">
        <div class="kuis-result-circle" id="resultCircle">
          <span class="kuis-result-num"   id="resultScore">0</span>
          <span class="kuis-result-label">Skor</span>
        </div>
        <div>
          <h3 id="resultHeading">Luar Biasa!</h3>
          <p  id="resultSub"></p>
        </div>
        <div class="kuis-result-stats">
          <div class="kuis-result-stat">
            <span class="krs-num" id="resCorrect" style="color:var(--green)">0</span>
            <span class="krs-label">Benar</span>
          </div>
          <div class="kuis-result-stat">
            <span class="krs-num" id="resWrong" style="color:var(--red)">0</span>
            <span class="krs-label">Salah</span>
          </div>
          <div class="kuis-result-stat">
            <span class="krs-num" id="resTime" style="color:var(--accent)">0s</span>
            <span class="krs-label">Waktu</span>
          </div>
        </div>
        <div class="kuis-result-actions">
          <button class="kuis-result-btn secondary" id="btnRetry">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.61"/></svg>
            Ulangi
          </button>
          <button class="kuis-result-btn primary" id="btnDone">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
            Selesai
          </button>
        </div>
      </div>

    </div>
  </div>

  <div id="toast"></div>
  <script src="{{ asset('kuis.js') }}"></script>
</body>
</html>
