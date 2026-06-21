@extends('layouts.app')

@section('title', 'Edit User')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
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
<h1 class="mb-4">Edit User</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="siswa" {{ $user->role === 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="pemateri" {{ $user->role === 'pemateri' ? 'selected' : '' }}>Pemateri</option>
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Referral Code</label>
                <input type="text" name="referral_code" class="form-control" value="{{ old('referral_code', $user->referral_code) }}">
            </div>
            <button class="btn btn-primary">Perbarui</button>
        </form>
    </div>
</div>
@endsection
