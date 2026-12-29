@extends('layouts.admin')

@section('judul', ($modeEdit ? 'Edit Berita' : 'Tambah Berita') . ' - Admin TERANG NONA')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-ink tracking-tight">{{ $modeEdit ? 'Edit Berita' : 'Tambah Berita' }}</h1>
            <p class="text-sm text-slate-500 mt-1">Isi detail berita atau pengumuman yang akan ditampilkan di halaman publik.</p>
        </div>
        <a href="{{ route('admin.berita.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition-colors">Kembali</a>
    </div>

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
          action="{{ $modeEdit ? route('admin.berita.update', $berita->uuid) : route('admin.berita.store') }}"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-5">
        @csrf

        <div>
            <label for="judul" class="block text-sm font-semibold text-ink mb-1.5">Judul Berita <span class="text-rose-500">*</span></label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $berita->judul) }}" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 outline-none"
                placeholder="Contoh: Pengumuman Pemenang Kompetisi TERANG NONA 2026">
        </div>

        <div>
            <label for="ringkasan" class="block text-sm font-semibold text-ink mb-1.5">Ringkasan Singkat</label>
            <textarea id="ringkasan" name="ringkasan" rows="2"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 outline-none"
                placeholder="Ringkasan singkat yang tampil di daftar berita (opsional)">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
        </div>

        <div>
            <label for="isi" class="block text-sm font-semibold text-ink mb-1.5">Isi Berita / Pengumuman <span class="text-rose-500">*</span></label>
            <textarea id="isi" name="isi" rows="10" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 outline-none"
                placeholder="Tulis isi lengkap berita atau pengumuman di sini...">{{ old('isi', $berita->isi) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="gambar" class="block text-sm font-semibold text-ink mb-1.5">Gambar Sampul / Thumbnail</label>
                <input type="file" id="gambar" name="gambar" accept="image/*" onchange="previewGambarBerita(this)"
                    class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-ink hover:file:bg-slate-200">
                <p class="text-xs text-slate-400 mt-1">Format JPG/PNG/WEBP, maksimal 3 MB.</p>
                <div id="preview-gambar-berita" class="hidden mt-2.5">
                    <p class="text-xs font-semibold text-slate-500 mb-1">Preview gambar baru:</p>
                    <img id="preview-gambar-berita-img" src="" alt="Preview" style="width: 120px; height: 84px; object-fit: cover;" class="rounded-lg border border-slate-200 shadow-2xs">
                </div>
                @if ($modeEdit && $berita->gambar)
                    <div class="mt-2.5 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="" class="w-16 h-12 object-cover rounded-lg border border-slate-200">
                        <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                            <input type="checkbox" name="hapus_gambar" value="1" class="rounded border-slate-300">
                            <span>Hapus gambar saat ini</span>
                        </label>
                    </div>
                @endif
            </div>

            <div>
                <label for="lampiran" class="block text-sm font-semibold text-ink mb-1.5">Lampiran File (Opsional)</label>
                <input type="file" id="lampiran" name="lampiran" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                    class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-ink hover:file:bg-slate-200">
                <p class="text-xs text-slate-400 mt-1">PDF, Word, Excel, atau gambar. Maksimal 5 MB.</p>
                @if ($modeEdit && $berita->lampiran)
                    <div class="mt-2.5 space-y-1">
                        <a href="{{ asset('storage/' . $berita->lampiran) }}" target="_blank" class="text-xs text-brand-blue underline block truncate">
                            {{ $berita->lampiran_nama ?? 'Lihat lampiran' }}
                        </a>
                        <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                            <input type="checkbox" name="hapus_lampiran" value="1" class="rounded border-slate-300">
                            <span>Hapus lampiran saat ini</span>
                        </label>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2 border-t border-slate-100">
            <div>
                <label for="status" class="block text-sm font-semibold text-ink mb-1.5">Status Publikasi</label>
                <select id="status" name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 outline-none">
                    <option value="publish" {{ old('status', $berita->status) === 'publish' ? 'selected' : '' }}>Publish (Tampilkan ke Publik)</option>
                    <option value="draft" {{ old('status', $berita->status) === 'draft' ? 'selected' : '' }}>Draft (Simpan Sementara)</option>
                </select>
            </div>

            <div class="flex items-end pb-2">
                <label class="inline-flex items-center gap-2.5 text-sm font-medium text-ink cursor-pointer">
                    <input type="checkbox" name="dipin" value="1" {{ old('dipin', $berita->dipin) ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-slate-300 text-brand-navy focus:ring-brand-blue">
                    <span>Sematkan di paling atas (Pengumuman Penting)</span>
                </label>
            </div>
        </div>

        <div class="pt-4 flex items-center justify-end gap-3">
            <a href="{{ route('admin.berita.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-brand-navy hover:bg-brand-navy/90 transition-colors shadow-sm">
                {{ $modeEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}
            </button>
        </div>
    </form>
</div>

<script>
    function previewGambarBerita(input) {
        const wadah = document.getElementById('preview-gambar-berita');
        const img = document.getElementById('preview-gambar-berita-img');
        if (input.files && input.files[0]) {
            img.src = URL.createObjectURL(input.files[0]);
            wadah.classList.remove('hidden');
        } else {
            img.src = '';
            wadah.classList.add('hidden');
        }
    }
</script>
@endsection
