@extends('layouts.app')

@section('title', 'Pengumpulan Tugas')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link" href="{{ route('pemateri.dashboard') }}">Dashboard</a>
    <a class="nav-link" href="{{ route('pemateri.materi.create') }}">Tambah Materi</a>
    <a class="nav-link" href="{{ route('pemateri.tugas.create') }}">Tambah Tugas</a>
</div>
@endsection

@section('content')
<h1 class="mb-4">Pengumpulan Tugas: {{ $tugas->judul }}</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                        <tr>
                            <td>{{ $submission->siswa->name }}</td>
                            <td><a href="{{ asset('storage/' . $submission->file_tugas) }}" target="_blank">Lihat File</a></td>
                            <td>{{ $submission->status }}</td>
                            <td>{{ $submission->catatan }}</td>
                            <td>
                                <form method="POST" action="{{ route('pemateri.submissions.status', $submission) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm mb-2">
                                        <option value="Belum Selesai" {{ $submission->status === 'Belum Selesai' ? 'selected' : '' }}>Belum Selesai</option>
                                        <option value="Sudah Selesai" {{ $submission->status === 'Sudah Selesai' ? 'selected' : '' }}>Sudah Selesai</option>
                                        <option value="Terlambat" {{ $submission->status === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                                    </select>
                                    <button class="btn btn-sm btn-primary">Perbarui</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada pengumpulan tugas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
