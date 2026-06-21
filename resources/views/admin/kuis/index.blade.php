@extends('layouts.app')

@section('title', 'Daftar Kuis')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a class="nav-link" href="{{ route('admin.users.create') }}">Tambah User</a>
    <a class="nav-link" href="{{ route('admin.materi.index') }}">Daftar Materi</a>
    <a class="nav-link" href="{{ route('admin.tugas.index') }}">Daftar Tugas</a>
    <a class="nav-link active" href="{{ route('admin.kuis.index') }}">Daftar Kuis</a>
    <form method="POST" action="{{ route('auth.logout') }}" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Logout</button>
    </form>
</div>
@endsection

@section('content')
<h1 class="mb-4">Daftar Kuis</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <p class="mb-3">Fitur manajemen kuis akan tersedia segera. Admin dapat mengelola kuis di halaman ini.</p>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Nama Kuis</th>
                        <th>Mata Pelajaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="4" class="text-center">Belum ada kuis yang tersedia.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection