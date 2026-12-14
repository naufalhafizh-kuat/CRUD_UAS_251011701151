<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Data Modul') - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
:root{
  --bg:#f6f5f1; --ink:#1d1d1b; --muted:#6c6c66; --line:#e3e1da; --card:#ffffff;
  --accent:#2f6b5a; --accent-dark:#245447; --accent-soft:#e6efeb;
}
html,body{font-family:'Plus Jakarta Sans',system-ui,-apple-system,'Segoe UI',sans-serif;}
body{background:var(--bg);color:var(--ink);}
a{color:var(--accent);} a:hover{color:var(--accent-dark);}
.card{background:var(--card);border:1px solid var(--line)!important;border-radius:12px;box-shadow:none!important;}
.card-header{background:transparent!important;border-bottom:1px solid var(--line);}
.btn{border-radius:8px;font-weight:500;}
.btn-primary,.btn-success{--bs-btn-bg:var(--accent);--bs-btn-border-color:var(--accent);--bs-btn-hover-bg:var(--accent-dark);--bs-btn-hover-border-color:var(--accent-dark);--bs-btn-active-bg:var(--accent-dark);--bs-btn-active-border-color:var(--accent-dark);--bs-btn-color:#fff;--bs-btn-hover-color:#fff;}
.btn-outline-primary{--bs-btn-color:var(--accent);--bs-btn-border-color:var(--accent);--bs-btn-hover-bg:var(--accent);--bs-btn-hover-border-color:var(--accent);--bs-btn-active-bg:var(--accent);--bs-btn-active-border-color:var(--accent);}
.btn-outline-success{--bs-btn-color:var(--accent);--bs-btn-border-color:var(--line);--bs-btn-hover-bg:var(--accent-soft);--bs-btn-hover-color:var(--accent-dark);--bs-btn-hover-border-color:var(--accent);}
.bg-primary{background-color:var(--accent)!important;} .text-primary{color:var(--accent)!important;}
.bg-secondary{background-color:#8a8a82!important;}
.badge-soft{background:var(--accent-soft);color:var(--accent-dark);font-weight:600;padding:.35em .65em;border-radius:6px;font-size:.72rem;}
.form-control,.form-select{border-radius:8px;border-color:var(--line);padding:.55rem .8rem;}
.form-control:focus,.form-select:focus{border-color:var(--accent);box-shadow:0 0 0 .2rem rgba(47,107,90,.15);}
.form-label{font-weight:600;font-size:.85rem;}
        .sb{position:fixed;top:0;bottom:0;left:0;width:238px;background:#1d1d1b;color:#cfcfc8;flex-direction:column;padding:22px 14px;}
        .sb .brand{font-weight:800;font-size:1.2rem;color:#fff;padding:0 10px 22px;letter-spacing:-.5px;}
        .sb .brand span{color:#6fb5a1;}
        .sb .lbl{font-size:.68rem;text-transform:uppercase;letter-spacing:1px;color:#7d7d76;padding:8px 10px;}
        .sb a.item{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;color:#cfcfc8;text-decoration:none;font-size:.9rem;margin-bottom:2px;}
        .sb a.item:hover{background:#2a2a27;color:#fff;}
        .sb a.item.active{background:var(--accent);color:#fff;}
        .main{margin-left:238px;min-height:100vh;}
        .topbar{background:#fff;border-bottom:1px solid var(--line);padding:12px 24px;display:flex;align-items:center;justify-content:space-between;}
        .thumb{width:56px;height:42px;object-fit:cover;border-radius:6px;border:1px solid var(--line);}
        .stat{padding:16px 18px;} .stat small{color:var(--muted);} .stat .n{font-size:1.7rem;font-weight:800;letter-spacing:-1px;}
        table.dataTable thead th{font-size:.75rem;text-transform:uppercase;letter-spacing:.6px;color:var(--muted);border-bottom:1px solid var(--line)!important;}
        .page-link{color:var(--accent);} .active>.page-link{background:var(--accent);border-color:var(--accent);color:#fff;}
        @media(max-width:767px){.main{margin-left:0;}}
    </style>
</head>
<body>
<aside class="sb d-none d-md-flex">
    <div class="brand">JendelaDunia<span>.</span> <small style="font-weight:500;color:#7d7d76">admin</small></div>
    <div class="lbl">Menu</div>
    <a class="item {{ request()->routeIs('moduls.index','moduls.show','moduls.edit') ? 'active' : '' }}" href="{{ route('moduls.index') }}"><i class="bi bi-collection"></i> Data Modul</a>
    <a class="item {{ request()->routeIs('moduls.create') ? 'active' : '' }}" href="{{ route('moduls.create') }}"><i class="bi bi-plus-circle"></i> Tambah Modul</a>
    <a class="item" href="{{ route('moduls.pdf') }}"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
    <div class="lbl mt-3">Lainnya</div>
    <a class="item" href="{{ route('home') }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
    <form action="{{ route('logout') }}" method="POST" class="mt-auto">
        @csrf
        <button class="btn btn-sm w-100 text-start" style="color:#cfcfc8;background:#2a2a27"><i class="bi bi-box-arrow-left me-2"></i> Keluar</button>
    </form>
</aside>

<div class="main">
    <div class="topbar">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-success d-md-none" data-bs-toggle="collapse" data-bs-target="#mnav"><i class="bi bi-list"></i></button>
            <strong>@yield('title', 'Data Modul')</strong>
        </div>
        <span class="text-muted small"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
    </div>
    <div class="collapse d-md-none bg-white border-bottom p-3" id="mnav">
        <a class="d-block py-1 text-decoration-none" href="{{ route('moduls.index') }}">Data Modul</a>
        <a class="d-block py-1 text-decoration-none" href="{{ route('moduls.create') }}">Tambah Modul</a>
        <a class="d-block py-1 text-decoration-none" href="{{ route('moduls.pdf') }}">Export PDF</a>
        <a class="d-block py-1 text-decoration-none" href="{{ route('home') }}">Lihat Website</a>
        <form action="{{ route('logout') }}" method="POST" class="mt-2">@csrf<button class="btn btn-sm btn-outline-danger">Keluar</button></form>
    </div>

    <main class="p-3 p-md-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" style="border-radius:10px"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" style="border-radius:10px">
                <strong>Periksa kembali input:</strong>
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>