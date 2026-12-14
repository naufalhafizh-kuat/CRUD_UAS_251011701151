@extends('layouts.admin')
@section('title', 'Edit Modul')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white"><h5 class="mb-0">Edit Data Modul - {{ $modul->kode }}</h5></div>
    <div class="card-body">
        <form action="{{ route('moduls.update', $modul) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.moduls._form')
            <div class="mt-4">
                <button class="btn btn-success"><i class="bi bi-save"></i> Perbarui</button>
                <a href="{{ route('moduls.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection