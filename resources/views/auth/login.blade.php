<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Modul</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .split{min-height:100vh;display:grid;grid-template-columns:1fr 1fr;}
        .left{background:#1d1d1b;color:#fff;padding:56px;display:flex;flex-direction:column;justify-content:space-between;}
        .left h2{font-weight:800;letter-spacing:-1px;font-size:2.2rem;line-height:1.15;}
        .left p{color:#a9a9a1;max-width:380px;}
        .right{display:flex;align-items:center;justify-content:center;padding:32px;}
        .box{width:100%;max-width:360px;}
        .brand{font-weight:800;font-size:1.25rem;letter-spacing:-.5px;}
        .brand span{color:#6fb5a1;}
        @media(max-width:800px){.split{grid-template-columns:1fr;}.left{display:none;}}
    </style>
</head>
<body>
<div class="split">
    <div class="left">
        <div class="brand">JendelaDunia<span>.</span></div>
        <div>
            <h2>Kelola modul pembelajaran dalam satu tempat.</h2>
            <p>Masuk untuk menambah, mengubah, dan mengekspor data modul.</p>
        </div>
        <small style="color:#7d7d76">Rekayasa Web &middot; SI Universitas Pamulang</small>
    </div>
    <div class="right">
        <div class="box">
            <h3 class="fw-bold mb-1">Masuk</h3>
            <p class="text-muted mb-4">Gunakan akun admin kamu.</p>
            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" autofocus>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-primary w-100 py-2">Masuk</button>
            </form>
            <div class="mt-4"><a href="{{ route('home') }}" class="small text-decoration-none">&larr; Kembali ke beranda</a></div>
        </div>
    </div>
</div>
</body>
</html>