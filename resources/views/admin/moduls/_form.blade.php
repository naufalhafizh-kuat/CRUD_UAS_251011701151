@php $m = $modul ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Judul Modul <span class="text-danger">*</span></label>
        <input type="text" name="judul_modul" value="{{ old('judul_modul', $m?->judul_modul) }}" class="form-control @error('judul_modul') is-invalid @enderror">
        @error('judul_modul')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
        <input type="text" name="mata_kuliah" value="{{ old('mata_kuliah', $m?->mata_kuliah) }}" class="form-control @error('mata_kuliah') is-invalid @enderror">
        @error('mata_kuliah')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Jenjang <span class="text-danger">*</span></label>
        <select name="jenjang" class="form-select @error('jenjang') is-invalid @enderror">
            <option value="">-- Pilih Jenjang --</option>
            @foreach(\App\Models\Modul::JENJANG as $j)
                <option value="{{ $j }}" @selected(old('jenjang', $m?->jenjang) == $j)>{{ $j }}</option>
            @endforeach
        </select>
        @error('jenjang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
        <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $m?->tahun_terbit) }}" min="1900" max="2100" class="form-control @error('tahun_terbit') is-invalid @enderror">
        @error('tahun_terbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Gambar {!! $m ? '<small class="text-muted">(kosongkan jika tidak diganti)</small>' : '<span class="text-danger">*</span>' !!}</label>
        <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <small class="text-muted">JPG/PNG/WEBP, maks 2 MB.</small>
        @if($m)<div class="mt-2"><img src="{{ $m->gambar_url }}" style="height:90px;border-radius:8px" alt=""></div>@endif
    </div>
    <div class="col-md-6">
        <label class="form-label">File Modul {!! $m ? '<small class="text-muted">(kosongkan jika tidak diganti)</small>' : '<span class="text-danger">*</span>' !!}</label>
        <input type="file" name="file" class="form-control @error('file') is-invalid @enderror">
        @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <small class="text-muted">PDF/DOC/DOCX/PPT/PPTX/ZIP, maks 10 MB.</small>
        @if($m && $m->file_url)<div class="mt-2"><a href="{{ $m->file_url }}" target="_blank"><i class="bi bi-file-earmark"></i> {{ basename($m->file) }}</a></div>@endif
    </div>
</div>