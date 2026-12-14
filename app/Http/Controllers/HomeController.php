<?php

namespace App\Http\Controllers;

use App\Models\Modul;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Modul::query();

        if ($q = $request->query('q')) {
            $query->where(function ($w) use ($q) {
                $w->where('judul_modul', 'like', "%$q%")
                  ->orWhere('mata_kuliah', 'like', "%$q%");
            });
        }
        if ($j = $request->query('jenjang')) {
            $query->where('jenjang', $j);
        }

        $moduls = $query->orderByDesc('id_modul')->paginate(9)->withQueryString();

        return view('home', [
            'moduls' => $moduls,
            'jenjangList' => Modul::JENJANG,
            'total' => Modul::count(),
        ]);
    }

    public function show(Modul $modul)
    {
        $terkait = Modul::where('mata_kuliah', $modul->mata_kuliah)
            ->where('id_modul', '!=', $modul->id_modul)
            ->latest('id_modul')->take(3)->get();

        return view('detail', compact('modul', 'terkait'));
    }
}