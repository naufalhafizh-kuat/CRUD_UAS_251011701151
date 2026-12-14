@extends('layouts.admin')
@section('title', 'Data Modul')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0" style="letter-spacing:-.5px">Data Modul Pembelajaran</h4>
        <span class="text-muted small">Kelola seluruh modul yang tampil di website.</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('moduls.pdf') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <a href="{{ route('moduls.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Data</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-4"><div class="card stat"><small>Total modul</small><div class="n">{{ $moduls->count() }}</div></div></div>
    <div class="col-4"><div class="card stat"><small>Mata kuliah</small><div class="n">{{ $moduls->pluck('mata_kuliah')->unique()->count() }}</div></div></div>
    <div class="col-4"><div class="card stat"><small>Jenjang</small><div class="n">{{ $moduls->pluck('jenjang')->unique()->count() }}</div></div></div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabel" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th><th>ID Modul</th><th>Gambar</th><th>Judul Modul</th><th>Mata Kuliah</th>
                        <th>Jenjang</th><th>File</th><th>Tahun Terbit</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($moduls as $m)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-muted">{{ $m->kode }}</td>
                        <td><img src="{{ $m->gambar_url }}" class="thumb" alt=""></td>
                        <td class="fw-semibold">{{ $m->judul_modul }}</td>
                        <td>{{ $m->mata_kuliah }}</td>
                        <td><span class="badge-soft">{{ $m->jenjang }}</span></td>
                        <td>
                            @if($m->file_url)
                                <a href="{{ $m->file_url }}" class="btn btn-outline-success btn-sm" download><i class="bi bi-download"></i></a>
                            @else <span class="text-muted">-</span> @endif
                        </td>
                        <td>{{ $m->tahun_terbit }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('moduls.show', $m) }}" class="btn btn-outline-secondary btn-sm" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('moduls.edit', $m) }}" class="btn btn-success btn-sm">Edit</a>
                            <form action="{{ route('moduls.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus modul ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Delete</button>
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

@push('scripts')
<script>
$(function () {
    $('#tabel').DataTable({
        columnDefs: [{ orderable: false, targets: [2, 6, 8] }],
        language: {
            search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data', zeroRecords: 'Data tidak ditemukan',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
    });
});
</script>
@endpush