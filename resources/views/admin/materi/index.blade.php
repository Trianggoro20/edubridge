@extends('layouts.app')

@section('title', 'Daftar Materi')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a class="nav-link" href="{{ route('admin.users.create') }}">Tambah User</a>
    <a class="nav-link active" href="{{ route('admin.materi.index') }}">Daftar Materi</a>
    <a class="nav-link" href="{{ route('admin.tugas.index') }}">Daftar Tugas</a>
    <a class="nav-link" href="{{ route('admin.kuis.index') }}">Daftar Kuis</a>
    <form method="POST" action="{{ route('auth.logout') }}" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Logout</button>
    </form>
</div>
@endsection

@section('content')
<h1 class="mb-4">Daftar Materi</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Pemateri</th>
                        <th>URL YouTube</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materi as $item)
                        <tr>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->creator->name }}</td>
                            <td>{{ $item->youtube_url }}</td>
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                            <td>
                                <form action="{{ route('admin.materi.destroy', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus materi ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada materi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection