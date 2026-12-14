@extends('layouts.public')
@section('title', $modul->judul_modul)

@section('content')
<div class="container py-5">
    <a href="{{ route('home') }}" class="meta text-decoration-none"><i class="bi bi-arrow-left"></i> Semua modul</a>
    <div class="row g-5 mt-1">
        <div class="col-md-5">
            <img src="{{ $modul->gambar_url }}" class="w-100 rounded-3 border" style="aspect-ratio:4/3;object-fit:cover" alt="">
        </div>
        <div class="col-md-7">
            <span class="badge-soft">{{ $modul->jenjang }}</span>
            <h1 class="fw-bold mt-3" style="letter-spacing:-.8px">{{ $modul->judul_modul }}</h1>
            <p class="text-muted">{{ $modul->mata_kuliah }}</p>

            <dl class="row mt-4 mb-4">
                <dt class="col-4 text-muted fw-medium">ID Modul</dt><dd class="col-8">{{ $modul->kode }}</dd>
                <dt class="col-4 text-muted fw-medium">Mata Kuliah</dt><dd class="col-8">{{ $modul->mata_kuliah }}</dd>
                <dt class="col-4 text-muted fw-medium">Jenjang</dt><dd class="col-8">{{ $modul->jenjang }}</dd>
                <dt class="col-4 text-muted fw-medium">Tahun Terbit</dt><dd class="col-8">{{ $modul->tahun_terbit }}</dd>
            </dl>

            @if($modul->file_url)
                <a href="{{ $modul->file_url }}" class="btn btn-primary px-4" download><i class="bi bi-download me-1"></i> Unduh modul</a>
            @else
                <span class="text-muted">File belum tersedia.</span>
            @endif
        </div>
    </div>

    @if($terkait->count())
        <h6 class="fw-bold mt-5 mb-3">Modul lain di {{ $modul->mata_kuliah }}</h6>
        <div class="row g-3">
            @foreach($terkait as $t)
                <div class="col-md-4">
                    <a href="{{ route('modul.detail', $t) }}" class="mcard">
                        <div class="p-3"><h5 class="mb-1">{{ $t->judul_modul }}</h5><span class="meta">{{ $t->jenjang }} &middot; {{ $t->tahun_terbit }}</span></div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection