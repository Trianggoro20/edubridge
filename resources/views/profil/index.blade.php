@extends('layouts.app')

@section('title', 'Profil Saya')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link" href="{{ route('profil.index') }}">Profil</a>
</div>
@endsection

@section('content')
<h1 class="mb-4">Profil Saya</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('profil.update') }}">
            @csrf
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
            <button class="btn btn-primary">Perbarui Profil</button>
        </form>
        @if(auth()->user()->role === 'siswa')
        <hr>
        <h5>Status Premium</h5>
        @if(auth()->user()->is_premium && auth()->user()->premium_expires_at)
            <p>Anda premium sampai <strong>{{ auth()->user()->premium_expires_at->format('d M Y') }}</strong>.</p>
        @else
            <p>Belum berlangganan premium.</p>
            <form method="POST" action="{{ route('siswa.premium') }}">
                @csrf
                <button class="btn btn-success">Beli Premium (1 bulan)</button>
            </form>
        @endif
        @endif
    </div>
</div>
@endsection
