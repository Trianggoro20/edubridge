<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil | EduBridge</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('profil.css') }}">
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="logo">EduBridge</div>
    <ul class="menu">
      <li><a href="{{ route('siswa.dashboard') }}">Beranda</a></li>
      <li><a href="{{ route('pages.materi') }}">Materi</a></li>
      <li><a href="{{ route('pages.tugas') }}">Tugas</a></li>
      <li><a href="{{ route('pages.kuis') }}">Kuis</a></li>
      <li><a href="{{ route('pages.profil') }}" class="active">Profil</a></li>
    </ul>
    <div class="auth-buttons">
      <a href="{{ route('login') }}" class="signin">Sign In</a>
      <a href="{{ route('register') }}" class="register">Register</a>
    </div>
  </nav>

  <!-- HEADER -->
  <section class="profil-header">
    <div class="profil-header-inner">
      <h1>Profil Saya</h1>
      <p>Kelola dan perbarui informasi akunmu</p>
    </div>
  </section>

  <!-- MAIN -->
  <div class="profil-container">

    <!-- LEFT: Profile Card -->
    <div class="profil-card">
      <div class="profil-banner">
        <div class="profil-banner-dots"></div>
      </div>

      <div class="avatar-wrapper">
        <img src="https://i.pravatar.cc/150?img=12" alt="Foto Profil" id="avatarImg">
        <span class="online-dot"></span>
        <div class="avatar-edit-btn" id="avatarEditBtn" title="Ganti foto">
          <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
          </svg>
        </div>
        <input type="file" id="avatarInput" accept="image/*" style="display:none">
      </div>

      <div class="profil-card-body">
        <h2 id="displayName">Tri Anggoro</h2>
        <p class="role" id="displayRole">Pelajar &bull; Rekayasa Perangkat Lunak</p>

        <div class="profil-stats">
          <div class="profil-stat">
            <h3>12</h3>
            <p>Kursus</p>
          </div>
          <div class="profil-stat">
            <h3>8</h3>
            <p>Sertifikat</p>
          </div>
          <div class="profil-stat">
            <h3>7</h3>
            <p>Streak</p>
          </div>
        </div>

        <div class="profil-badges">
          <span class="profil-badge badge-accent">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            Top Learner
          </span>
          <span class="profil-badge badge-green">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            8 Selesai
          </span>
          <span class="profil-badge badge-yellow">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
            7 Hari Streak
          </span>
          <span class="profil-badge badge-purple">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            Aktif Belajar
          </span>
        </div>

        <button class="edit-btn" id="editBtn">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
          </svg>
          Edit Profil
        </button>
      </div>
    </div>

    <!-- RIGHT: Detail -->
    <div class="profil-detail">

      <!-- Informasi Akun -->
      <div class="profil-section-card">
        <div class="profil-section-title">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
          </svg>
          Informasi Akun
        </div>

        <div class="form-grid">
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" id="nameInput" value="Tri Anggoro" disabled>
          </div>
          <div class="form-group">
            <label>Username</label>
            <input type="text" id="usernameInput" value="trianggoro" disabled>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" id="emailInput" value="trianggoro@gmail.com" disabled>
          </div>
          <div class="form-group">
            <label>No. Telepon</label>
            <input type="tel" id="phoneInput" value="081234567890" disabled>
          </div>
          <div class="form-group">
            <label>Bidang / Jurusan</label>
            <input type="text" id="fieldInput" value="Rekayasa Perangkat Lunak" disabled>
          </div>
          <div class="form-group">
            <label>Kelas / Angkatan</label>
            <input type="text" id="classInput" value="XII RPL 1" disabled>
          </div>
          <div class="form-group full">
            <label>Bio</label>
            <textarea id="bioInput" rows="3" disabled>Pelajar aktif yang antusias dalam dunia teknologi dan pengembangan perangkat lunak.</textarea>
          </div>
        </div>

        <div style="display:flex;justify-content:flex-end;margin-top:1.25rem;">
          <button class="save-btn" id="saveBtn" disabled>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
            </svg>
            Simpan Perubahan
          </button>
        </div>
      </div>

      <!-- Progress Belajar -->
      <div class="profil-section-card">
        <div class="profil-section-title">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>
          </svg>
          Progress Belajar
        </div>
        <div class="progress-list" id="progressList"></div>
      </div>

      <!-- Aktivitas Terbaru -->
      <div class="profil-section-card">
        <div class="profil-section-title">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
          </svg>
          Aktivitas Terbaru
        </div>
        <div class="activity-list" id="activityList"></div>
      </div>

    </div>
  </div>

  <!-- Toast -->
  <div id="toast"></div>

  <script src="{{ asset('profil.js') }}"></script>
</body>
</html>
