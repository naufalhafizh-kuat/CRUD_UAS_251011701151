@extends('layouts.admin')
@section('title', 'Tambah Modul')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white"><h5 class="mb-0">Tambah Data Modul</h5></div>
    <div class="card-body">
        <form action="{{ route('moduls.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.moduls._form')
            <div class="mt-4">
                <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="{{ route('moduls.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection