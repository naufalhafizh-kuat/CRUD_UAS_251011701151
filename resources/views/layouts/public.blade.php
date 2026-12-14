<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Modul Pembelajaran')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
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
        .site-nav{background:var(--bg);border-bottom:1px solid var(--line);}
        .brand{font-weight:800;font-size:1.25rem;color:var(--ink);text-decoration:none;letter-spacing:-.5px;}
        .brand span{color:var(--accent);}
        .nav-link-x{color:var(--muted);text-decoration:none;font-weight:500;margin-left:1.2rem;font-size:.92rem;}
        .nav-link-x:hover{color:var(--ink);}
        .hero-title{font-weight:800;letter-spacing:-1.2px;line-height:1.1;font-size:clamp(2rem,5vw,3.2rem);}
        .search-wrap{background:#fff;border:1px solid var(--line);border-radius:12px;padding:6px;display:flex;gap:6px;}
        .search-wrap input{border:0;box-shadow:none!important;}
        .chip{display:inline-block;padding:.35rem .9rem;border:1px solid var(--line);border-radius:999px;background:#fff;color:var(--muted);font-size:.82rem;font-weight:500;text-decoration:none;margin:0 .35rem .5rem 0;}
        .chip:hover{border-color:var(--accent);color:var(--accent-dark);}
        .chip.active{background:var(--ink);border-color:var(--ink);color:#fff;}
        .mcard{display:block;background:#fff;border:1px solid var(--line);border-radius:12px;overflow:hidden;text-decoration:none;color:var(--ink);height:100%;transition:border-color .15s,transform .15s;}
        .mcard:hover{border-color:#b9b6aa;transform:translateY(-3px);color:var(--ink);}
        .mcard img{width:100%;aspect-ratio:4/3;object-fit:cover;background:#ecebe5;}
        .mcard .mk{font-size:.72rem;text-transform:uppercase;letter-spacing:.8px;color:var(--muted);font-weight:600;}
        .mcard h5{font-size:1.02rem;font-weight:700;margin:.35rem 0 .8rem;line-height:1.35;}
        .meta{font-size:.8rem;color:var(--muted);}
        footer.site-foot{border-top:1px solid var(--line);color:var(--muted);font-size:.85rem;}
    </style>
</head>
<body>
<header class="site-nav">
    <div class="container d-flex align-items-center justify-content-between py-3">
        <a href="{{ route('home') }}" class="brand">JendelaDunia<span>.</span></a>
        <div>
            <a href="{{ route('home') }}" class="nav-link-x">Beranda</a>
            @auth
                <a href="{{ route('moduls.index') }}" class="btn btn-primary btn-sm ms-3">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm ms-3">Masuk</a>
            @endauth
        </div>
    </div>
</header>

@yield('content')

<footer class="site-foot mt-5 py-4">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; {{ date('Y') }} Modul. Perpustakaan modul pembelajaran.</span>
        <span>Naufal Hafizh &middot; 251011701151 &middot; Universitas Pamulang</span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>