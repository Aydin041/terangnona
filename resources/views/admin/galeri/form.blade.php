@extends('layouts.admin')

@section('judul', ($modeEdit ? 'Edit Album Galeri' : 'Tambah Album Galeri') . ' - Admin TERANG NONA')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-ink tracking-tight">{{ $modeEdit ? 'Edit Album & Kelola Foto' : 'Tambah Album Galeri' }}</h1>
            <p class="text-sm text-slate-500 mt-1">Buat album kegiatan dan unggah banyak foto sekaligus.</p>
        </div>
        <a href="{{ route('admin.galeri.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition-colors">Kembali</a>
    </div>

    @if (session('sukses'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">
            {{ session('sukses') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $modeEdit ? route('admin.galeri.update', $album->uuid) : route('admin.galeri.store') }}"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-5">
        @csrf

        <div>
            <label for="judul" class="block text-sm font-semibold text-ink mb-1.5">Judul Album / Kegiatan <span class="text-rose-500">*</span></label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $album->judul) }}" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 outline-none"
                placeholder="Contoh: Penyerahan Penghargaan TERANG NONA 2026">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="tanggal_kegiatan" class="block text-sm font-semibold text-ink mb-1.5">Tanggal Kegiatan</label>
                <input type="date" id="tanggal_kegiatan" name="tanggal_kegiatan"
                    value="{{ old('tanggal_kegiatan', $album->tanggal_kegiatan?->format('Y-m-d')) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 outline-none">
            </div>

            <div>
                <label for="status" class="block text-sm font-semibold text-ink mb-1.5">Status Publikasi</label>
                <select id="status" name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 outline-none">
                    <option value="publish" {{ old('status', $album->status) === 'publish' ? 'selected' : '' }}>Publish (Tampilkan ke Publik)</option>
                    <option value="draft" {{ old('status', $album->status) === 'draft' ? 'selected' : '' }}>Draft (Simpan Sementara)</option>
                </select>
            </div>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-semibold text-ink mb-1.5">Deskripsi Singkat</label>
            <textarea id="deskripsi" name="deskripsi" rows="3"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 outline-none"
                placeholder="Keterangan singkat mengenai kegiatan ini (opsional)">{{ old('deskripsi', $album->deskripsi) }}</textarea>
        </div>

        <div class="pt-2 border-t border-slate-100">
            <label for="foto" class="block text-sm font-semibold text-ink mb-1.5">
                {{ $modeEdit ? 'Tambah Foto Baru (Bisa Pilih Banyak Sekaligus)' : 'Unggah Foto (Bisa Pilih Banyak Sekaligus)' }}
            </label>
            <input type="file" id="foto" name="foto[]" multiple accept="image/*" onchange="previewFotoGaleri(this)"
                class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-navy file:text-white hover:file:bg-brand-navy/90 cursor-pointer">
            <p class="text-xs text-slate-400 mt-1.5">Tahan tombol <strong>Ctrl</strong> (atau Cmd di Mac) saat memilih file untuk mengunggah banyak foto sekaligus. Format JPG/PNG/WEBP, maks 5 MB/foto.</p>
            <div id="preview-foto-galeri" class="hidden mt-4">
                <p class="text-xs font-semibold text-slate-500 mb-2">Preview foto yang akan diunggah (<span id="preview-foto-jumlah">0</span>):</p>
                <div id="preview-foto-grid" style="display: flex; gap: 10px; overflow-x: auto; padding-bottom: 6px;"></div>
            </div>
        </div>

        <div class="pt-3 flex items-center justify-end gap-3">
            <a href="{{ route('admin.galeri.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-brand-navy hover:bg-brand-navy/90 transition-colors shadow-sm">
                {{ $modeEdit ? 'Simpan Perubahan & Unggah' : 'Simpan Album' }}
            </button>
        </div>
    </form>

    @if ($modeEdit)
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-ink">Daftar Foto di Album Ini ({{ $album->foto->count() }})</h2>
            </div>

            @if ($album->foto->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    @foreach ($album->foto as $item)
                        <div class="group relative rounded-xl overflow-hidden border border-slate-200 bg-slate-50 aspect-square">
                            <img src="{{ asset('storage/' . $item->file_path) }}" alt="" class="w-full h-full object-cover">
                            <form method="POST" action="{{ route('admin.galeri.foto.destroy', $item->uuid) }}"
                                  onsubmit="return confirm('Hapus foto ini?')"
                                  class="absolute top-2 right-2">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-600/90 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500">Belum ada foto di album ini. Silakan unggah melalui form di atas.</p>
            @endif
        </div>
    @endif
</div>

<script>
    function previewFotoGaleri(input) {
        const wadah = document.getElementById('preview-foto-galeri');
        const grid = document.getElementById('preview-foto-grid');
        const jumlah = document.getElementById('preview-foto-jumlah');
        grid.innerHTML = '';

        if (input.files && input.files.length > 0) {
            jumlah.textContent = input.files.length;
            Array.from(input.files).forEach(function (file) {
                const card = document.createElement('div');
                card.style.cssText = 'width: 96px; height: 96px; flex-shrink: 0; border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0; background: #f8fafc;';
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.style.cssText = 'width: 100%; height: 100%; object-fit: cover; display: block;';
                card.appendChild(img);
                grid.appendChild(card);
            });
            wadah.classList.remove('hidden');
        } else {
            wadah.classList.add('hidden');
        }
    }
</script>
@endsection
