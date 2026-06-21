<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Beranda | EduBridge</title>
    <link rel="stylesheet" href="{{ asset('beranda.css') }}">
</head>
<body>

<nav class="navbar">
    <div class="logo">EduBridge Siswa</div>
    <ul class="menu">
    <li><a href="{{ route('siswa.dashboard') }}" class="active">Beranda</a></li>
    <li><a href="{{ route('materi.index') }}">Materi</a></li>
    <li><a href="{{ route('tugas.index') }}">Tugas</a></li>
    <li><a href="{{ route('siswa.kuis') }}">Kuis</a></li>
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
    <div class="hero-tag">Dashboard Siswa</div>
    <h1>Belajar Lebih Mudah<br>Setiap Hari</h1>
    <p>Selamat datang, Siswa. Lihat materi terbaru dan kelola tugasmu di satu tempat.</p>
    <div style="display: flex; gap: 10px; margin-top: 15px;">
        <a href="{{ route('tugas.index') }}" class="hero-btn">Lihat Tugas →</a>
        @if(!Auth::user()->is_premium)
            <form method="POST" action="{{ route('siswa.premium') }}" style="display: inline;">
                @csrf
                <button type="submit" class="hero-btn" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; cursor: pointer;">
                    🌟 Beli Premium
                </button>
            </form>
        @else
            <button class="hero-btn" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; cursor: default; opacity: 0.7;">
                ✓ Premium Aktif
            </button>
        @endif
    </div>
    <div class="hero-stats">
        <div class="hero-stat">
            <strong>{{ $tugasCount }}</strong>
            <span>Total Tugas</span>
        </div>
<div class="hero-stat">
    <strong>{{ $submittedCount }}</strong>
    <span>Pengumpulan</span>
</div>

<div class="hero-stat">
    <strong>{{ $lateCount }}</strong>
    <span>Tugas Terlambat</span>
</div>
    </div>
</section>

<div class="main">
<div class="card">
    <div class="card-title">Tugas Kamu</div>
    <div class="progress-bar">
        <div class="progress-fill" style="width: 72%;"></div>
    </div>
    <div class="progress-meta">
        <span>Belum Dikumpulkan</span>
        <strong>{{ $notSubmittedCount }}</strong>
    </div>
</div>
    <div class="card">
        <div class="card-title">Pengumpulan</div>
        <div class="streak-num">{{ $submittedCount }}</div>
        <div class="streak-sub">Telah dikumpulkan</div>
    </div>

<div class="card">
    <div class="card-title">Progress Pembelajaran</div>

    <div style="height:250px;">
        <canvas id="progressChart"></canvas>
    </div>
</div>

</div> <!-- TUTUP MAIN -->

<div class="sections">
    <div class="section-card">
        <div class="section-head">
            <h2>Materi Terbaru</h2>
            <a href="{{ route('materi.index') }}">Jelajahi</a>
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



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const submitted = {{ $submittedCount }};
const late = {{ $lateCount }};
const pending = {{ $notSubmittedCount }};

const ctx =
    document.getElementById('progressChart');

new Chart(ctx, {
    type: 'doughnut',

    data: {
        labels: [
            'Sudah Dikumpulkan',
            'Belum Dikumpulkan',
            'Terlambat'
        ],

        datasets: [{
            data: [
                submitted,
                pending,
                late
            ],

            backgroundColor: [
                '#22c55e',
                '#3b82f6',
                '#ef4444'
            ]
        }]
    },

options: {
    responsive: true,
    maintainAspectRatio: false,

    cutout: '70%',

        plugins: {
            legend: {
                position: 'bottom'
            },

            tooltip: {
                callbacks: {
                    label: function(context) {

                        const value =
                            context.raw;

                        const total =
                            context.dataset.data
                            .reduce((a,b)=>a+b,0);

                        const percent =
                            ((value/total)*100)
                            .toFixed(1);

                        return context.label +
                            ': ' +
                            value +
                            ' tugas (' +
                            percent +
                            '%)';
                    }
                }
            }
        }
    }
});
</script>
<script src="{{ asset('beranda.js') }}"></script>
</body>
</html>
