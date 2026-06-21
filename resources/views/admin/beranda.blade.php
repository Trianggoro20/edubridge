<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Beranda | EduBridge</title>
    <link rel="stylesheet" href="{{ asset('beranda.css') }}">
</head>
<body>

<nav class="navbar">
    <div class="logo">EduBridge Admin</div>
    <ul class="menu">
        <li><a href="{{ route('admin.dashboard') }}" class="active">Beranda</a></li>
<li><a href="{{ route('admin.users.create') }}">Tambah User</a></li>


<li><a href="{{ route('admin.materi.create') }}">Tambah Materi</a></li>


<li><a href="{{ route('admin.tugas.create') }}">Tambah Tugas</a></li>
        <li><a href="{{ route('admin.kuis.index') }}">Kuis</a></li>
        <li><a href="{{ route('profil.index') }}">Profil</a></li>
    </ul>
    <div class="auth-buttons">
        <form method="POST" action="{{ route('auth.logout') }}">
            @csrf
            <button type="submit" class="register">Logout</button>
        </form>
    </div>
</nav>

<section class="hero">
    <div class="hero-tag">Dashboard Admin</div>
    <h1>Kelola EduBridge<br>Dengan Mudah</h1>
    <p>Selamat datang, {{ Auth::user()->name }}. Pantau aktivitas pengguna dan kelola materi serta tugas di platform.</p>
    <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
    <a href="{{ route('admin.users.create') }}" class="hero-btn">
        Tambah User
    </a>

    <a href="{{ route('admin.materi.create') }}" class="hero-btn">
        Tambah Materi
    </a>

    <a href="{{ route('admin.tugas.create') }}" class="hero-btn">
        Tambah Tugas
    </a>
</div>
    <div class="hero-stats">
        <div class="hero-stat">
            <strong>{{ $userCount }}</strong>
            <span>Siswa Terdaftar</span>
        </div>
        <div class="hero-stat">
            <strong>{{ $pemateriCount }}</strong>
            <span>Pemateri Aktif</span>
        </div>
        <div class="hero-stat">
            <strong>{{ $materiCount + $tugasCount }}</strong>
            <span>Data Materi & Tugas</span>
        </div>
    </div>
</section>

<div class="main">
    <div class="card">
        <div class="card-title">Jumlah Materi</div>
        <div class="progress-bar"><div class="progress-fill" style="width: 70%;"></div></div>
        <div class="progress-meta"><span>Materi</span><strong>{{ $materiCount }}</strong></div>
    </div>
    <div class="card">
        <div class="card-title">Jumlah Tugas</div>
        <div class="streak-num">{{ $tugasCount }}</div>
        <div class="streak-sub">Tugas tersedia</div>
    </div>
    <div class="card">
        <div class="card-title">Administrasi</div>
        <div class="task-list" id="taskList"></div>
    </div>
</div>

<div class="sections">
    <div class="section-card">
        <div class="section-head">
            <h2>Pengguna Baru</h2>
            <a href="{{ route('admin.users.create') }}">Tambah</a>
        </div>
        <div class="course-list" id="courseList"></div>
    </div>

    <div class="section-card">
        <div class="section-head">
            <h2>Pengumuman</h2>
            <a href="#">Lihat semua</a>
        </div>
        <div class="ann-list" id="annList"></div>
    </div>
</div>

<footer class="footer">© 2026 EduBridge. All Rights Reserved.</footer>

<script src="{{ asset('beranda.js') }}"></script>
</body>
</html>
