@extends('layouts.app')

@section('title', 'Daftar Materi')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link" href="{{ route('siswa.dashboard') }}">
        Dashboard
    </a>

    <a class="nav-link active" href="{{ route('siswa.materi') }}">
        Materi
    </a>

    <a class="nav-link" href="{{ route('siswa.tugas') }}">
        Tugas
    </a>

    <a class="nav-link" href="{{ route('siswa.kuis') }}">
        Kuis
    </a>

    <a class="nav-link" href="{{ route('profil.index') }}">
        Profil
    </a>
</div>
@endsection

@section('content')

<h1 class="mb-4">📖 Daftar Materi</h1>

@if(auth()->user()->role === 'pemateri')
<div class="mb-4">
    <a href="{{ route('pemateri.materi.create') }}"
       class="btn btn-primary">
        Tambah Materi
    </a>
</div>
@endif

<div class="row">

@forelse($materi as $item)

<div class="col-md-4 mb-4">

    <div class="card shadow-lg h-100">

        <div class="card-body">

            <span class="badge bg-success mb-3">
                Materi
            </span>

            <h4>
                {{ $item->judul }}
            </h4>

            <p class="text-muted">
                {{ $item->deskripsi ?? 'Tidak ada deskripsi' }}
            </p>

            <hr>

            @if($item->youtube_link)
                <a href="{{ $item->youtube_link }}"
                   target="_blank"
                   class="btn btn-success w-100 mb-2">
                    ▶ Tonton Video
                </a>
            @endif

            @if(auth()->user()->role === 'pemateri')
                <a href="{{ route('pemateri.materi.edit',$item->id_materi) }}"
                   class="btn btn-warning w-100">
                    Edit Materi
                </a>
            @endif

        </div>

    </div>

</div>

@empty

<div class="col-12">
    <div class="alert alert-info">
        Belum ada materi tersedia.
    </div>
</div>

@endforelse

</div>

@endsection