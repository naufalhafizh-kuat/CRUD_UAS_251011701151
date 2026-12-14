<?php

namespace App\Http\Controllers;

use App\Models\Modul;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ModulController extends Controller
{
    public function index()
    {
        $moduls = Modul::orderByDesc('id_modul')->get();
        return view('admin.moduls.index', compact('moduls'));
    }

    public function create()
    {
        return view('admin.moduls.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(false), $this->messages(), $this->attributes());

        $data['gambar'] = $this->upload($request->file('gambar'), 'uploads/gambar');
        $data['file'] = $this->upload($request->file('file'), 'uploads/file');

        Modul::create($data);

        return redirect()->route('moduls.index')->with('success', 'Data modul berhasil ditambahkan.');
    }

    public function show(Modul $modul)
    {
        return view('admin.moduls.show', compact('modul'));
    }

    public function edit(Modul $modul)
    {
        return view('admin.moduls.edit', compact('modul'));
    }

    public function update(Request $request, Modul $modul)
    {
        $data = $request->validate($this->rules(true), $this->messages(), $this->attributes());

        if ($request->hasFile('gambar')) {
            $this->hapusFile($modul->gambar);
            $data['gambar'] = $this->upload($request->file('gambar'), 'uploads/gambar');
        } else {
            unset($data['gambar']);
        }

        if ($request->hasFile('file')) {
            $this->hapusFile($modul->file);
            $data['file'] = $this->upload($request->file('file'), 'uploads/file');
        } else {
            unset($data['file']);
        }

        $modul->update($data);

        return redirect()->route('moduls.index')->with('success', 'Data modul berhasil diperbarui.');
    }

    public function destroy(Modul $modul)
    {
        $this->hapusFile($modul->gambar);
        $this->hapusFile($modul->file);
        $modul->delete();

        return redirect()->route('moduls.index')->with('success', 'Data modul berhasil dihapus.');
    }

    public function exportPdf()
    {
        $moduls = Modul::orderBy('id_modul')->get();
        $tanggal = Carbon::now()->locale('id')->translatedFormat('d F Y');

        $pdf = Pdf::loadView('admin.moduls.pdf', compact('moduls', 'tanggal'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-modul-pembelajaran.pdf');
    }

    private function rules(bool $update): array
    {
        return [
            'judul_modul'  => ['required', 'string', 'max:150'],
            'mata_kuliah'  => ['required', 'string', 'max:100'],
            'jenjang'      => ['required', 'in:' . implode(',', Modul::JENJANG)],
            'tahun_terbit' => ['required', 'integer', 'min:1900', 'max:2100'],
            'gambar'       => [$update ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'file'         => [$update ? 'nullable' : 'required', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip', 'max:10240'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat: :values.',
            'integer'  => ':attribute harus berupa angka.',
            'in'       => ':attribute tidak valid.',
            'uploaded' => 'Upload :attribute gagal (ukuran melebihi batas server).',
            'max.string'  => ':attribute maksimal :max karakter.',
            'max.file'    => 'Ukuran :attribute maksimal :max KB.',
            'max.numeric' => ':attribute maksimal :max.',
            'min.numeric' => ':attribute minimal :min.',
        ];
    }

    private function attributes(): array
    {
        return [
            'judul_modul'  => 'Judul modul',
            'mata_kuliah'  => 'Mata kuliah',
            'jenjang'      => 'Jenjang',
            'tahun_terbit' => 'Tahun terbit',
            'gambar'       => 'Gambar',
            'file'         => 'File',
        ];
    }

    private function upload($file, string $folder): ?string
    {
        if (!$file) {
            return null;
        }
        $dir = public_path($folder);
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'berkas';
        $name = $base . '-' . Str::random(6) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $name);

        return $folder . '/' . $name;
    }

    private function hapusFile(?string $path): void
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}