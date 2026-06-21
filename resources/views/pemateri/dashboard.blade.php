@extends('layouts.app')

@section('title', 'Dashboard Pemateri')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link active" href="{{ route('pemateri.dashboard') }}">Dashboard</a>
    <a class="nav-link" href="{{ route('pemateri.materi.create') }}">Tambah Materi</a>
    <a class="nav-link" href="{{ route('pemateri.tugas.create') }}">Tambah Tugas</a>
</div>
@endsection

@section('content')
<h1 class="mb-4">Dashboard Pemateri</h1>
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Materi Saya</h5>
                <p class="display-6">{{ $materi->count() }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Tugas Terkait</h5>
                <p class="display-6">{{ $materi->sum(fn($item) => $item->tugas->count()) }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Daftar Materi</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Video</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materi as $item)
                        <tr>
                            <td>{{ $item->judul }}</td>
                            <td>{{ Str::limit($item->deskripsi, 80) }}</td>
                            <td>{{ $item->youtube_url ? 'Tersedia' : 'Belum' }}</td>
                            <td>
                                <a href="{{ route('pemateri.materi.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('pemateri.materi.destroy', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus materi?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada materi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
