@extends('layouts.app')

@section('title', 'Edit Materi')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link" href="{{ route('pemateri.dashboard') }}">Dashboard</a>
    <a class="nav-link" href="{{ route('pemateri.materi.create') }}">Tambah Materi</a>
    <a class="nav-link" href="{{ route('pemateri.tugas.create') }}">Tambah Tugas</a>
</div>
@endsection

@section('content')
<h1 class="mb-4">Edit Materi</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('pemateri.materi.update', $materi) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Judul Materi</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul', $materi->judul) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Youtube URL</label>
                <input type="url" name="youtube_url" class="form-control" value="{{ old('youtube_url', $materi->youtube_url) }}">
            </div>
            <button class="btn btn-primary">Perbarui Materi</button>
        </form>
    </div>
</div>
@endsection
