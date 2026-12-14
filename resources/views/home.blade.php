@extends('layouts.public')

@section('content')
<section class="container pt-5 pb-4">
    <div class="row">
        <div class="col-lg-8">
            <p class="meta mb-2 text-uppercase fw-semibold" style="letter-spacing:1px">{{ $total }} modul tersedia</p>
            <h1 class="hero-title mb-3">Modul belajar yang rapi dan mudah dicari.</h1>
            <p class="text-muted mb-4" style="max-width:520px">Telusuri modul berdasarkan mata kuliah dan jenjang, lalu unduh langsung file-nya.</p>

            <form method="GET" action="{{ route('home') }}" class="search-wrap">
                @if(request('jenjang'))<input type="hidden" name="jenjang" value="{{ request('jenjang') }}">@endif
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul atau mata kuliah...">
                <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>
</section>

<section class="container">
    <div class="mb-3">
        <a href="{{ route('home', array_filter(['q' => request('q')])) }}" class="chip {{ request('jenjang') ? '' : 'active' }}">Semua</a>
        @foreach($jenjangList as $j)
            <a href="{{ route('home', array_filter(['q' => request('q'), 'jenjang' => $j])) }}" class="chip {{ request('jenjang') == $j ? 'active' : '' }}">{{ $j }}</a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse($moduls as $m)
            <div class="col-12 col-sm-6 col-lg-4">
                <a href="{{ route('modul.detail', $m) }}" class="mcard">
                    <img src="{{ $m->gambar_url }}" alt="{{ $m->judul_modul }}">
                    <div class="p-3">
                        <div class="mk">{{ $m->mata_kuliah }}</div>
                        <h5>{{ $m->judul_modul }}</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge-soft">{{ $m->jenjang }}</span>
                            <span class="meta">{{ $m->tahun_terbit }}</span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5">Modul tidak ditemukan.</div></div></div>
        @endforelse
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $moduls->links('pagination::bootstrap-5') }}</div>
</section>
@endsection