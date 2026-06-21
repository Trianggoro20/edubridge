@extends('layouts.app')

@section('title', 'Upload Tugas')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link" href="{{ route('siswa.dashboard') }}">Dashboard</a>
    <a class="nav-link" href="{{ route('tugas.index') }}">Daftar Tugas</a>
</div>
@endsection

@section('content')
<h1 class="mb-4">Upload Tugas: {{ $tugas->judul }}</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('siswa.tugas.upload.store', $tugas) }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">File Tugas</label>
                <input type="file" name="file_tugas" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" class="form-control">{{ old('catatan', $submission?->catatan) }}</textarea>
            </div>
            <button class="btn btn-primary">Upload</button>
        </form>
    </div>
</div>
@endsection
