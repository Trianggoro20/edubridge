@extends('layouts.app')

@section('title', 'Tambah Materi')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link" href="{{ route('pemateri.dashboard') }}">Dashboard</a>
    <a class="nav-link active" href="{{ route('pemateri.materi.create') }}">Tambah Materi</a>
    <a class="nav-link" href="{{ route('pemateri.tugas.create') }}">Tambah Tugas</a>
</div>
@endsection

@section('content')
<h1 class="mb-4">Tambah Materi</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST"
      action="{{ route('pemateri.materi.store') }}"
      enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Judul Materi</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
            </div>
<div class="mb-3">
    <label class="form-label">Youtube URL</label>
    <input type="url"
           name="youtube_link"
           class="form-control"
           value="{{ old('youtube_link') }}">
</div>
            <div class="mb-3">
    <label class="form-label">
        Upload Modul PDF
    </label>

    <input
        type="file"
        name="file_modul"
        class="form-control"
        accept=".pdf">
</div>
            <button class="btn btn-primary">Simpan Materi</button>
        </form>
    </div>
</div>
@endsection
