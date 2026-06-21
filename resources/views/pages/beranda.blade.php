<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduBridge – Beranda</title>
  <link rel="stylesheet" href="{{ asset('beranda.css') }}">
</head>
<body>

  <nav class="navbar">
    <div class="logo">EduBridge</div>
    <ul class="menu">
      <li><a href="{{ route('siswa.dashboard') }}" class="active">Beranda</a></li>
      <li><a href="{{ route('pages.materi') }}">Materi</a></li>
      <li><a href="{{ route('pages.tugas') }}">Tugas</a></li>
      <li><a href="{{ route('pages.kuis') }}">Kuis</a></li>
      <li><a href="{{ route('pages.profil') }}">Profil</a></li>
    </ul>
    <div class="auth-buttons">
      <a href="{{ route('login') }}" class="signin">Sign In</a>
      <a href="{{ route('register') }}" class="register">Register</a>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-tag">Platform Belajar Digital</div>
    <h1>Belajar Lebih Cerdas<br>Bersama <em>EduBridge</em></h1>
    <p>Platform pembelajaran digital modern untuk mempersiapkan masa depanmu.</p>
    <a href="{{ route('pages.materi') }}" class="hero-btn">Mulai Belajar →</a>
    <div class="hero-stats">
      <div class="hero-stat">
        <strong>1.200+</strong>
        <span>Pelajar Aktif</span>
      </div>
      <div class="hero-stat">
        <strong>48</strong>
        <span>Mata Pelajaran</span>
      </div>
      <div class="hero-stat">
        <strong>98%</strong>
        <span>Kepuasan</span>
      </div>
    </div>
  </section>

  <!-- DASHBOARD CARDS -->
  <div class="main">

    <div class="card">
      <div class="card-title">Progress Belajar</div>
      <div class="progress-bar">
        <div class="progress-fill" id="progressFill"></div>
      </div>
      <div class="progress-meta">
        <span>Minggu ini</span>
        <strong id="progressLabel">70%</strong>
      </div>
    </div>

    <div class="card">
      <div class="card-title">Streak Harian</div>
      <div class="streak-num" id="streakNum">7</div>
      <div class="streak-sub">hari berturut-turut 🔥</div>
      <div class="streak-dots" id="streakDots"></div>
    </div>

    <div class="card">
      <div class="card-title">Tugas Mendatang</div>
      <div class="task-list" id="taskList"></div>
    </div>

  </div>

  <!-- KURSUS & PENGUMUMAN -->
  <div class="sections">

    <div class="section-card">
      <div class="section-head">
        <h2>Kursus Populer</h2>
        <a href="#">Lihat semua</a>
      </div>
      <div class="course-list" id="courseList"></div>
    </div>

    <div class="section-card">
      <div class="section-head">
        <h2>Pengumuman Terbaru</h2>
        <a href="#">Semua</a>
      </div>
      <div class="ann-list" id="annList"></div>
    </div>

  </div>

  <footer class="footer">© 2026 EduBridge. All Rights Reserved.</footer>

  <script src="{{ asset('beranda.js') }}"></script>
</body>
</html>
