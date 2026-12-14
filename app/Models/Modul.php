<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    public const JENJANG = ['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'Umum'];

    protected $table = 'moduls';
    protected $primaryKey = 'id_modul';

    protected $fillable = ['gambar', 'judul_modul', 'mata_kuliah', 'jenjang', 'file', 'tahun_terbit'];

    public function getKodeAttribute(): string
    {
        return 'MDL-' . str_pad((string) $this->id_modul, 4, '0', STR_PAD_LEFT);
    }

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && file_exists(public_path($this->gambar))) {
            return asset($this->gambar);
        }
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400"><rect width="100%" height="100%" fill="#e9ecef"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-family="Arial" font-size="28" fill="#6c757d">Tidak ada gambar</text></svg>';
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    public function getFileUrlAttribute(): ?string
    {
        if ($this->file && file_exists(public_path($this->file))) {
            return asset($this->file);
        }
        return null;
    }
}