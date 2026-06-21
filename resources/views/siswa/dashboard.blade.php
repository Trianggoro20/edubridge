@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link active" href="{{ route('siswa.dashboard') }}">Dashboard</a>
    <a class="nav-link" href="{{ route('materi.index') }}">Daftar Materi</a>
    <a class="nav-link" href="{{ route('tugas.index') }}">Daftar Tugas</a>
    <a class="nav-link" href="{{ route('siswa.kuis') }}">Kuis</a>
</div>
@endsection

@section('content')
<h1 class="mb-4">Dashboard Siswa</h1>
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Total Tugas</h5>
                <p class="display-6">{{ $tugas->count() }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Pengumpulan</h5>
                <p class="display-6">{{ $submissions->count() }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Status Pengumpulan Tugas</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Tugas</th>
                        <th>Materi</th>
                        <th>Status</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                        <tr>
                            <td>{{ $submission->tugas->judul }}</td>
                            <td>{{ $submission->tugas->materi->judul }}</td>
                            <td>{{ $submission->status }}</td>
                            <td>{{ $submission->catatan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada pengumpulan tugas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
