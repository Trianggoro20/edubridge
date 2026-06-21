@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('sidebar')
<div class="nav flex-column">
    <a class="nav-link" href="{{ route('siswa.dashboard') }}">
        Dashboard
    </a>

    <a class="nav-link" href="{{ route('siswa.materi') }}">
        Materi
    </a>

    <a class="nav-link active" href="{{ route('siswa.tugas') }}">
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

<h1 class="mb-4">📚 Daftar Tugas</h1>

<div class="row">

@forelse($tugas as $item)

<div class="col-md-4 mb-4">

    <div class="card shadow-lg h-100">

        <div class="card-body">

            <span class="badge bg-danger mb-3">
                Tugas
            </span>

            <h4>
                {{ $item->judul_tugas }}
            </h4>

            <p class="text-muted">
                {{ $item->materi->judul ?? '-' }}
            </p>

            <hr>

            <p>
                <strong>Deadline:</strong><br>
                {{ date('d M Y H:i', strtotime($item->deadline)) }}
            </p>

            @if(auth()->user()->role === 'siswa')
                <a href="{{ route('siswa.tugas.upload',$item->id_tugas) }}"
                   class="btn btn-primary w-100">
                    Upload Tugas
                </a>
            @endif

        </div>

    </div>

</div>

@empty

<div class="col-12">
    <div class="alert alert-info">
        Belum ada tugas.
    </div>
</div>

@endforelse

</div>

@endsection