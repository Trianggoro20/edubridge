@extends('layouts.app')

@section('title', 'Tambah Tugas')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link" href="{{ route('pemateri.dashboard') }}">Dashboard</a>
    <a class="nav-link" href="{{ route('pemateri.materi.create') }}">Tambah Materi</a>
    <a class="nav-link active" href="{{ route('pemateri.tugas.create') }}">Tambah Tugas</a>
</div>
@endsection

@section('content')
<h1 class="mb-4">Tambah Tugas</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('pemateri.tugas.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Materi</label>
                <select name="materi_id" class="form-select" required>
                    @foreach($materi as $item)
                        <option value="{{ $item->id }}">{{ $item->judul }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Judul Tugas</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Deadline</label>
                <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}" required>
            </div>
            <button class="btn btn-primary">Simpan Tugas</button>
        </form>
    </div>
</div>
@endsection
