<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Materi Belajar | EduBridge</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <style>
    /* ==========================================
       RESET & GLOBAL STYLES
       ========================================== */
    :root {
      --primary-blue: #2563eb;
      --text-dark: #1e293b;
      --text-muted: #64748b;
      --bg-page: #f4f6f8;
      
      /* Status Colors */
      --accent: #2563eb;
      --green: #22c55e;
      --yellow: #eab308;
      --red: #ef4444;
      
      /* Soft Opacity Colors for Cards */
      --bg-blue-light: #eff6ff;
      --bg-green-light: #f0fdf4;
      --bg-red-light: #fef2f2;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Montserrat', sans-serif;
      background-color: var(--bg-page);
      color: var(--text-dark);
      line-height: 1.5;
    }

    /* ==========================================
       NAVBAR
       ========================================== */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #ffffff;
      padding: 1.2rem 4rem;
      border-bottom: 1px solid #e2e8f0;
    }

    .logo {
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--primary-blue);
    }

    .menu {
      display: flex;
      list-style: none;
      gap: 0.5rem;
    }

    .menu a {
      text-decoration: none;
      color: var(--text-muted);
      font-weight: 500;
      font-size: 0.95rem;
      padding: 0.6rem 1rem;
      transition: all 0.2s ease;
    }

    .menu a:hover, 
    .menu a.active {
      color: var(--primary-blue);
      background-color: #eff6ff;
      border-radius: 0.5rem;
      font-weight: 600;
    }

    .auth-buttons {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .auth-buttons a {
      text-decoration: none;
      font-weight: 600;
      font-size: 0.95rem;
      padding: 0.6rem 1.4rem;
      border-radius: 0.5rem;
      transition: all 0.2s ease;
    }

    .auth-buttons .signin {
      color: var(--text-muted);
      border: 1px solid #e2e8f0;
    }

    .auth-buttons .signin:hover {
      background-color: #f8f9fa;
      color: var(--text-dark);
    }

    .auth-buttons .register {
      background-color: var(--primary-blue);
      color: #ffffff;
    }

    .auth-buttons .register:hover {
      background-color: #1d4ed8;
    }

    /* ==========================================
       HEADER SECTION
       ========================================== */
    .materi-header {
      background-color: #ffffff;
      padding: 3rem 4rem 1.5rem 4rem;
    }

    .materi-header-inner h1 {
      font-size: 2rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 0.5rem;
    }

    .materi-header-inner p {
      color: var(--text-muted);
      font-weight: 400;
      font-size: 1rem;
    }

    /* ==========================================
       TOOLBAR & FILTERS
       ========================================== */
    .materi-toolbar {
      background-color: #ffffff;
      padding: 0 4rem 2.5rem 4rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .materi-search {
      position: relative;
      width: 450px;
      margin-right: 0.5rem;
    }

    .materi-search input {
      width: 100%;
      padding: 0.75rem 1rem 0.75rem 2.7rem;
      border: 1px solid #e2e8f0;
      border-radius: 0.5rem;
      font-family: 'Montserrat', sans-serif;
      font-size: 0.95rem;
      color: var(--text-dark);
      background-color: #ffffff;
      outline: none;
    }

    .materi-search input::placeholder {
      color: #94a3b8;
    }

    .materi-search .search-icon {
      position: absolute;
      left: 1rem;
      top: 54%;
      transform: translateY(-50%);
      color: #94a3b8;
      display: flex;
      align-items: center;
    }

    .filter-btn {
      font-family: 'Montserrat', sans-serif;
      font-weight: 500;
      font-size: 0.95rem;
      background-color: #ffffff;
      color: var(--text-muted);
      border: 1px solid #e2e8f0;
      padding: 0.65rem 1.4rem;
      border-radius: 0.5rem;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .filter-btn:hover {
      background-color: #f8f9fa;
    }

    .filter-btn.active {
      background-color: #eff6ff;
      color: var(--primary-blue);
      border-color: var(--primary-blue);
      font-weight: 600;
    }

    /* ==========================================
       STATS SECTION
       ========================================== */
    .materi-stats {
      display: flex;
      gap: 1.5rem;
      padding: 2rem 4rem 1.5rem 4rem;
    }

    .materi-stat-item {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.9rem;
      color: var(--text-muted);
    }

    .materi-stat-item strong {
      color: #0f172a;
    }

    .stat-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
    }

    /* ==========================================
       CARDS CONTAINER (GRID)
       ========================================== */
    .materi-container {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 2rem;
      padding: 0 4rem 4rem 4rem;
    }

    .card {
      background-color: #ffffff;
      border-radius: 1rem;
      padding: 2.2rem;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
      display: flex;
      flex-direction: column;
      position: relative;
      overflow: hidden;
    }

    /* Garis tipis penanda warna di bagian atas kartu */
    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
    }

    /* Varian Aksen Warna per Kategori Kartu */
    .card.id::before { background-color: var(--accent); }
    .card.id .card-icon-box { background-color: var(--bg-blue-light); color: var(--accent); }
    .card.id .tag { background-color: var(--bg-blue-light); color: var(--accent); }
    .card.id .progress-bar { background-color: var(--accent); }
    .card.id .action-btn { background-color: var(--bg-blue-light); color: var(--accent); }

    .card.en::before { background-color: var(--green); }
    .card.en .card-icon-box { background-color: var(--bg-green-light); color: var(--green); }
    .card.en .tag { background-color: var(--bg-green-light); color: var(--green); }
    .card.en .progress-bar { background-color: var(--green); }
    .card.en .action-btn { background-color: var(--bg-green-light); color: var(--green); }

    .card.math::before { background-color: var(--red); }
    .card.math .card-icon-box { background-color: var(--bg-red-light); color: var(--red); }
    .card.math .tag { background-color: var(--bg-red-light); color: var(--red); }
    .card.math .progress-bar { background-color: var(--red); }
    .card.math .action-btn { background-color: var(--bg-red-light); color: var(--red); }

    /* Konten di dalam Kartu */
    .card-icon-box {
      width: 44px;
      height: 44px;
      border-radius: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.5rem;
    }

    .card h3 {
      font-size: 1.25rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 0.5rem;
    }

    .card .desc {
      font-size: 0.9rem;
      color: var(--text-muted);
      min-height: 3.5rem;
      margin-bottom: 1.5rem;
    }

    .tag-row {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.85rem;
      color: var(--text-muted);
      margin-bottom: 1.2rem;
    }

    .tag {
      font-weight: 700;
      padding: 0.25rem 0.6rem;
      border-radius: 0.375rem;
      font-size: 0.75rem;
      letter-spacing: 0.02em;
    }

    .tag-row .chapters {
      display: flex;
      align-items: center;
      gap: 0.3rem;
    }

    /* Progress Bar */
    .progress-container {
      background-color: #f1f5f9;
      border-radius: 10px;
      height: 6px;
      width: 100%;
      margin-bottom: 0.5rem;
    }

    .progress-bar {
      height: 100%;
      border-radius: 10px;
    }

    .progress-text {
      display: flex;
      justify-content: space-between;
      font-size: 0.8rem;
      color: var(--text-muted);
      font-weight: 500;
      margin-bottom: 1.5rem;
    }

    /* Tombol Lanjutkan */
    .action-btn {
      font-family: 'Montserrat', sans-serif;
      width: 100%;
      padding: 0.9rem;
      border: none;
      border-radius: 0.5rem;
      font-weight: 700;
      font-size: 0.95rem;
      cursor: pointer;
      transition: opacity 0.2s ease;
      margin-top: auto;
    }

    .action-btn:hover {
      opacity: 0.85;
    }

    /* ==========================================
       SECTION TAMBAHAN & FOOTER
       ========================================== */
    .section {
      padding: 3rem 4rem;
      background-color: #ffffff;
    }

    .section h2 {
      font-size: 1.5rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
    }

    .announcement {
      color: var(--text-muted);
    }

    .footer {
      text-align: center;
      padding: 2rem;
      color: var(--text-muted);
      font-size: 0.9rem;
      background-color: #ffffff;
      border-top: 1px solid #e2e8f0;
    }
  </style>
</head>
<body>

  <nav class="navbar">
    <div class="logo">EduBridge</div>

    <ul class="menu">
        <li>
            <a href="{{ route('siswa.dashboard') }}">
                Beranda
            </a>
        </li>

        <li>
            <a href="{{ route('materi.index') }}" class="active">
                Materi
            </a>
        </li>

        <li>
            <a href="{{ route('tugas.index') }}">
                Tugas
            </a>
        </li>

        <li>
            <a href="{{ route('siswa.kuis') }}">
                Kuis
            </a>
        </li>

        <li>
            <a href="{{ route('profil.index') }}">
                Profil
            </a>
        </li>
    </ul>

    <div class="auth-buttons">

        <form action="{{ route('auth.logout') }}" method="POST">
            @csrf
            <button type="submit" class="register">
                Logout
            </button>
        </form>

    </div>
</nav>

  <section class="materi-header">
    <div class="materi-header-inner">
      <h1>Materi Pembelajaran</h1>
      <p>Pilih materi dan mulai belajar sekarang</p>
    </div>
  </section>

  <div class="materi-toolbar">
    <div class="materi-search">
      <span class="search-icon">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
        </svg>
      </span>
      <input type="text" id="searchInput" placeholder="Cari materi...">
    </div>
    <button class="filter-btn active" data-filter="all">Semua</button>
    <button class="filter-btn" data-filter="bahasa">Bahasa</button>
    <button class="filter-btn" data-filter="sains">Sains</button>
    <button class="filter-btn" data-filter="sosial">Sosial</button>
  </div>

  <div class="materi-stats">
    <div class="materi-stat-item">
      <div class="stat-dot" style="background:var(--accent)"></div>
      <span><strong>6</strong> Mata Pelajaran</span>
    </div>
    <div class="materi-stat-item">
      <div class="stat-dot" style="background:var(--green)"></div>
      <span><strong>3</strong> Sedang Dipelajari</span>
    </div>
    <div class="materi-stat-item">
      <div class="stat-dot" style="background:var(--yellow)"></div>
      <span><strong>1</strong> Belum Dimulai</span>
    </div>
  </div>

<div class="materi-container" id="materiContainer">

    @forelse($materi as $item)

        <div class="card id">

            <div class="card-icon-box">
                📚
            </div>

            <h3>{{ $item->judul }}</h3>

            <p class="desc">
                {{ $item->deskripsi }}
            </p>

            <div class="tag-row">
                <span class="tag">
                    Materi
                </span>
            </div>

            <a href="{{ route('siswa.materi.show', $item->id_materi) }}"
               class="action-btn"
               style="text-decoration:none; text-align:center; display:block;">
                Lanjutkan
            </a>

        </div>

    @empty

        <div class="card">
            <h3>Belum ada materi</h3>
            <p class="desc">
                Materi belum tersedia.
            </p>
        </div>

    @endforelse

</div>

  <section class="section">
    <h2>Pengumuman Terbaru</h2>
    <div class="announcement" id="annList">Belum ada pengumuman terbaru saat ini.</div>
  </section>

  <footer class="footer">
    <p>© 2026 EduBridge. All Rights Reserved.</p>
  </footer>

</body>
</html>