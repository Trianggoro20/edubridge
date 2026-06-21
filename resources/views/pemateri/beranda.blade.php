<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemateri Beranda | EduBridge</title>
    <link rel="stylesheet" href="{{ asset('beranda.css') }}">
</head>
<body>

<nav class="navbar">
    <div class="logo">EduBridge Pemateri</div>
    <ul class="menu">
        <li><a href="{{ route('pemateri.dashboard') }}" class="active">Beranda</a></li>
        <li><a href="{{ route('pemateri.materi.index') }}">Materi</a></li>
        <li><a href="{{ route('pemateri.materi.create') }}">Tambah Materi</a></li>
        <li><a href="{{ route('pemateri.tugas.index') }}">Tugas</a></li>
        <li><a href="{{ route('pemateri.tugas.create') }}">Tambah Tugas</a></li>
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
    <div class="hero-tag">Dashboard Pemateri</div>
    <h1>Kelola Materi<br>dan Tugas</h1>
    <p>Selamat datang, {{ Auth::user()->name }}. Buat, edit, dan pantau materi serta tugas siswa.</p>
    <a href="{{ route('pemateri.materi.create') }}" class="hero-btn">Buat Materi Baru →</a>
    <div class="hero-stats">
        <div class="hero-stat">
            <strong>{{ $materiCount }}</strong>
            <span>Materi Saya</span>
        </div>
        <div class="hero-stat">
            <strong>{{ $tugasCount }}</strong>
            <span>Tugas Terbit</span>
        </div>
        <div class="hero-stat">
            <strong>{{ $submissionCount }}</strong>
            <span>Pengumpulan</span>
        </div>
    </div>
</section>

<div class="main">
    <div class="card">
        <div class="card-title">Materi Terbaru</div>
        <div class="progress-bar"><div class="progress-fill" style="width: 65%;"></div></div>
        <div class="progress-meta"><span>Total</span><strong>{{ $materiCount }}</strong></div>
    </div>
    <div class="card">
        <div class="card-title">Tugas Aktif</div>
        <div class="streak-num">{{ $tugasCount }}</div>
        <div class="streak-sub">Siap dikerjakan siswa</div>
    </div>
    <div class="card">
        <div class="card-title">Ulasan</div>
        <div class="task-list" id="taskList"></div>
    </div>
</div>

<div class="sections">
    <div class="section-card">
        <div class="section-head">
            <h2>Materi Saya</h2>
            <a href="{{ route('pemateri.materi.index') }}">Kelola</a>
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
