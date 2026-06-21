<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tugas | EduBridge</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('tugas.css') }}">
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="logo">EduBridge</div>
    <ul class="menu">
      <li><a href="{{ route('siswa.dashboard') }}">Beranda</a></li>
<li><a href="{{ route('siswa.materi') }}">Materi</a></li>
<li><a href="{{ route('siswa.tugas') }}" class="active">Tugas</a></li>
<li><a href="{{ route('siswa.kuis') }}">Kuis</a></li>
<li><a href="{{ route('profil.index') }}">Profil</a></li>
    </ul>
    <div class="auth-buttons">
      <a href="{{ route('login') }}" class="signin">Sign In</a>
      <a href="{{ route('register') }}" class="register">Register</a>
    </div>
  </nav>

  <!-- HEADER -->
  <section class="tugas-header">
    <div class="tugas-header-inner">
      <div>
        <h1>Daftar Tugas</h1>
        <p>Pantau dan kumpulkan tugasmu tepat waktu</p>
      </div>
      <div class="tugas-summary">
        <div class="summary-chip chip-pending" id="chipPending">— Belum dikumpulkan</div>
        <div class="summary-chip chip-done"    id="chipDone">— Selesai</div>
        <div class="summary-chip chip-overdue" id="chipOverdue">— Terlambat</div>
      </div>
    </div>
  </section>

  <!-- TOOLBAR -->
  <div class="tugas-toolbar">
    <div class="tugas-search">
      <span class="search-icon">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
        </svg>
      </span>
      <input type="text" id="tugasSearch" placeholder="Cari tugas...">
    </div>
    <button class="filter-btn active" data-filter="all">Semua</button>
    <button class="filter-btn" data-filter="pending">Belum</button>
    <button class="filter-btn" data-filter="done">Selesai</button>
    <button class="filter-btn" data-filter="overdue">Terlambat</button>
  </div>

  <!-- TASK GRID -->
  <div class="task-grid" id="taskGrid"></div>

  <!-- ANNOUNCEMENT -->
  <section class="section" style="margin-top:2rem;">
    <h2>Pengumuman Terbaru</h2>
    <div class="announcement" id="annList"></div>
  </section>

  <footer class="footer">
    <p>© 2026 EduBridge. All Rights Reserved.</p>
  </footer>

  <!-- MODAL -->
  <div class="modal-overlay" id="modalOverlay">
    <div class="modal-box">

      <button class="modal-close" id="modalClose">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>

      <!-- Form view -->
      <div id="modalForm">
        <div class="modal-header">
          <div class="modal-icon" id="modalIcon"></div>
          <div>
            <h3 id="modalTitle">Kumpulkan Tugas</h3>
            <p id="modalSubject">—</p>
          </div>
        </div>

        <form id="uploadForm">
          <div class="modal-form-group">
            <label class="modal-label">Nama Lengkap</label>
            <input class="modal-input" type="text" id="inputName" placeholder="Masukkan nama lengkap" required>
          </div>

          <div class="modal-form-group">
            <label class="modal-label">Unggah File Tugas</label>
            <div class="file-drop" id="fileDrop">
              <input type="file" id="inputFile" accept=".pdf,.doc,.docx,.jpg,.png" required>
              <div class="file-drop-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                  <polyline points="17 8 12 3 7 8"/>
                  <line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
              </div>
              <p><strong>Klik untuk unggah</strong> atau seret file ke sini</p>
              <p style="font-size:0.72rem;margin-top:0.25rem;">PDF, DOC, JPG, PNG maks. 10MB</p>
              <div class="file-name" id="fileName"></div>
            </div>
          </div>

          <button type="submit" class="modal-submit">Kirim Tugas</button>
        </form>
      </div>

      <!-- Success view -->
      <div class="modal-success" id="modalSuccess">
        <div class="success-icon">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
        </div>
        <h4>Tugas Berhasil Dikumpulkan!</h4>
        <p id="successMsg">Tugas kamu telah diterima.</p>
        <button class="modal-submit" id="successClose" style="margin-top:0.5rem;max-width:180px;">Tutup</button>
      </div>

    </div>
  </div>

  <script src="{{ asset('tugas.js') }}"></script>
</body>
</html>
