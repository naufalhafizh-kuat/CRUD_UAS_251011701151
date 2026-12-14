<?php

namespace Database\Seeders;

use App\Models\Modul;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            ['name' => 'Naufal Hafizh', 'password' => 'admin123']
        );

        File::ensureDirectoryExists(public_path('uploads/gambar'));
        File::ensureDirectoryExists(public_path('uploads/file'));

        $warna = [
            'SD' => '#b4683a', 'SMP' => '#4d7a88', 'SMA/SMK' => '#76684f',
            'D3' => '#5a7552', 'S1' => '#2f6b5a', 'S2' => '#3e506b', 'Umum' => '#8a5b5b',
        ];

        $data = [
            'SD' => [
                ['Matematika Dasar Kelas 4', 'Matematika', 2024],
                ['Bahasa Indonesia Kelas 5', 'Bahasa Indonesia', 2023],
                ['IPA Kelas 6 Makhluk Hidup', 'IPA', 2025],
            ],
            'SMP' => [
                ['Matematika Kelas 7 Bilangan Bulat', 'Matematika', 2024],
                ['IPA Terpadu Kelas 8', 'IPA', 2023],
                ['Bahasa Inggris Kelas 9', 'Bahasa Inggris', 2025],
            ],
            'SMA/SMK' => [
                ['Fisika Dasar Kelas 10', 'Fisika', 2024],
                ['Matematika Peminatan Kelas 11', 'Matematika', 2023],
                ['Pemrograman Dasar untuk SMK RPL', 'Informatika', 2025],
            ],
            'D3' => [
                ['Basis Data dan SQL MySQL', 'Basis Data', 2023],
                ['Jaringan Komputer Dasar', 'Jaringan Komputer', 2024],
                ['Dasar Desain Grafis', 'Multimedia', 2022],
            ],
            'S1' => [
                ['Pemrograman Web dengan Laravel', 'Rekayasa Web', 2025],
                ['Algoritma dan Struktur Data', 'Algoritma Pemrograman', 2024],
                ['Analisis dan Perancangan Sistem', 'Rekayasa Perangkat Lunak', 2023],
            ],
            'S2' => [
                ['Metodologi Penelitian Lanjut', 'Metodologi Penelitian', 2024],
                ['Manajemen Proyek Teknologi Informasi', 'Manajemen TI', 2023],
                ['Data Mining Lanjutan', 'Data Mining', 2025],
            ],
            'Umum' => [
                ['Panduan Literasi Digital', 'Literasi Digital', 2025],
                ['Dasar Public Speaking', 'Komunikasi', 2024],
                ['Manajemen Waktu dan Produktivitas', 'Pengembangan Diri', 2023],
            ],
        ];

        foreach ($data as $jenjang => $items) {
            foreach ($items as [$judul, $mk, $tahun]) {
                $slug = Str::slug($judul);
                $gambar = 'uploads/gambar/' . $slug . '.svg';
                $file = 'uploads/file/' . $slug . '.pdf';

                file_put_contents(public_path($gambar), $this->svg($judul, $mk, $jenjang, $warna[$jenjang]));
                file_put_contents(public_path($file), $this->pdf($judul . ' - ' . $jenjang . ' (' . $tahun . ')'));

                Modul::updateOrCreate(
                    ['judul_modul' => $judul],
                    [
                        'mata_kuliah' => $mk,
                        'jenjang' => $jenjang,
                        'tahun_terbit' => $tahun,
                        'gambar' => $gambar,
                        'file' => $file,
                    ]
                );
            }
        }
    }

    private function svg(string $judul, string $mk, string $jenjang, string $warna): string
    {
        $baris = explode("\n", wordwrap($judul, 22, "\n", true));
        $teks = '';
        foreach (array_slice($baris, 0, 3) as $i => $b) {
            $teks .= '<text x="48" y="' . (250 + $i * 58) . '" font-family="Arial, sans-serif" font-size="46" font-weight="bold" fill="#ffffff">' . htmlspecialchars($b) . '</text>';
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 800 600">'
            . '<rect width="800" height="600" fill="' . $warna . '"/>'
            . '<circle cx="700" cy="80" r="220" fill="#ffffff" fill-opacity="0.08"/>'
            . '<circle cx="760" cy="560" r="140" fill="#000000" fill-opacity="0.10"/>'
            . '<text x="48" y="90" font-family="Arial, sans-serif" font-size="22" letter-spacing="4" fill="#ffffff" fill-opacity="0.8">' . htmlspecialchars(strtoupper($jenjang)) . '</text>'
            . $teks
            . '<text x="48" y="540" font-family="Arial, sans-serif" font-size="24" fill="#ffffff" fill-opacity="0.85">' . htmlspecialchars($mk) . '</text>'
            . '</svg>';
    }

    private function pdf(string $judul): string
    {
        $t = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $judul);
        $stream = "BT /F1 20 Tf 60 780 Td ($t) Tj ET\nBT /F1 12 Tf 60 750 Td (Contoh file modul pembelajaran.) Tj ET";
        $objs = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $out = "%PDF-1.4\n";
        $offs = [];
        foreach ($objs as $i => $o) {
            $offs[$i] = strlen($out);
            $out .= ($i + 1) . " 0 obj\n" . $o . "\nendobj\n";
        }
        $x = strlen($out);
        $out .= "xref\n0 " . (count($objs) + 1) . "\n0000000000 65535 f \n";
        foreach ($offs as $o) {
            $out .= sprintf("%010d 00000 n \n", $o);
        }
        $out .= "trailer\n<< /Size " . (count($objs) + 1) . " /Root 1 0 R >>\nstartxref\n" . $x . "\n%%EOF";

        return $out;
    }
}