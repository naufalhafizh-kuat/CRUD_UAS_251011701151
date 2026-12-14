@extends('layouts.admin')
@section('title', 'Detail Modul')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white"><h5 class="mb-0">Detail Modul - {{ $modul->kode }}</h5></div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3"><img src="{{ $modul->gambar_url }}" class="img-fluid rounded" alt=""></div>
            <div class="col-md-8">
                <table class="table">
                    <tr><th width="30%">ID Modul</th><td>{{ $modul->kode }}</td></tr>
                    <tr><th>Judul Modul</th><td>{{ $modul->judul_modul }}</td></tr>
                    <tr><th>Mata Kuliah</th><td>{{ $modul->mata_kuliah }}</td></tr>
                    <tr><th>Jenjang</th><td>{{ $modul->jenjang }}</td></tr>
                    <tr><th>Tahun Terbit</th><td>{{ $modul->tahun_terbit }}</td></tr>
                    <tr><th>File</th><td>@if($modul->file_url)<a href="{{ $modul->file_url }}" download>{{ basename($modul->file) }}</a>@else - @endif</td></tr>
                </table>
                <a href="{{ route('moduls.edit', $modul) }}" class="btn btn-success">Edit</a>
                <a href="{{ route('moduls.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection