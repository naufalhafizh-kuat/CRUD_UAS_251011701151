<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Modul Pembelajaran</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h2 { margin: 0; font-size: 16px; }
        .kop p { margin: 2px 0; font-size: 10px; }
        h3 { text-align: center; margin: 8px 0 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 5px 6px; }
        th { background: #e9ecef; }
        .c { text-align: center; }
        .ttd { margin-top: 30px; width: 100%; }
        .ttd td { border: 0; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>UNIVERSITAS PAMULANG</h2>
        <p>Fakultas Ilmu Komputer - Program Studi Sistem Informasi S-1</p>
        <p>Jl. Puspitek Raya No 10, Serpong - Tangerang Selatan</p>
    </div>
    <h3>LAPORAN DATA MODUL PEMBELAJARAN</h3>
    <table>
        <thead>
            <tr>
                <th width="4%">No</th><th width="9%">ID Modul</th><th>Judul Modul</th><th width="18%">Mata Kuliah</th>
                <th width="9%">Jenjang</th><th width="20%">File</th><th width="9%">Tahun Terbit</th>
            </tr>
        </thead>
        <tbody>
            @forelse($moduls as $m)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td class="c">{{ $m->kode }}</td>
                    <td>{{ $m->judul_modul }}</td>
                    <td>{{ $m->mata_kuliah }}</td>
                    <td class="c">{{ $m->jenjang }}</td>
                    <td>{{ $m->file ? basename($m->file) : '-' }}</td>
                    <td class="c">{{ $m->tahun_terbit }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="c">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
    <table class="ttd">
        <tr>
            <td></td>
            <td width="35%" class="c">
                Tangerang Selatan, {{ $tanggal }}<br>Pembuat Laporan,<br><br><br><br>
                <strong>Naufal Hafizh</strong><br>NIM. 251011701151
            </td>
        </tr>
    </table>
</body>
</html>