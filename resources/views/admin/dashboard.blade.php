@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link active" href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a class="nav-link" href="{{ route('admin.users.create') }}">Tambah User</a>
    <a class="nav-link" href="{{ route('admin.materi.index') }}">Daftar Materi</a>
    <a class="nav-link" href="{{ route('admin.tugas.index') }}">Daftar Tugas</a>
    <a class="nav-link" href="{{ route('admin.kuis.index') }}">Daftar Kuis</a>
    <form method="POST" action="{{ route('auth.logout') }}" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Logout</button>
    </form>
</div>
@endsection

@section('content')
<h1 class="mb-4">Dashboard Admin</h1>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Jumlah Siswa</h5>
                <p class="display-6">{{ $userCount }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Jumlah Pemateri</h5>
                <p class="display-6">{{ $pemateriCount }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Jumlah Materi</h5>
                <p class="display-6">{{ $materiCount }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Jumlah Tugas</h5>
                <p class="display-6">{{ $tugasCount }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Semua User</h5>
                <p class="text-muted">Kelola siswa, pemateri, dan admin.</p>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">Tambah User</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Materi & Tugas</h5>
                <p class="text-muted">Lihat dan hapus semua materi dan tugas.</p>
                <a href="{{ route('admin.materi.index') }}" class="btn btn-outline-primary btn-sm me-2">Materi</a>
                <a href="{{ route('admin.tugas.index') }}" class="btn btn-outline-secondary btn-sm">Tugas</a>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4 shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Semua User</h5>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">Tambah User</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->username }}</td>
                        <td>{{ ucfirst($user->role) }}</td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus user ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Materi Tersedia</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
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
                    @foreach($materi as $item)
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
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
