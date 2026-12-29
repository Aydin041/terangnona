@extends('layouts.admin')

@section('judul', ($modeEdit ? 'Edit Pertanyaan Survei' : 'Tambah Pertanyaan Survei') . ' - Admin TERANG NONA')

@section('content')
<div class="max-w-2xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-ink tracking-tight">{{ $modeEdit ? 'Edit Pertanyaan Survei' : 'Tambah Pertanyaan Survei' }}</h1>
            <p class="text-sm text-slate-500 mt-1">Tentukan teks pertanyaan, tipe jawaban, dan pengaturannya.</p>
        </div>
        <a href="{{ route('admin.survei.pertanyaan.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition-colors">Kembali</a>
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
          action="{{ $modeEdit ? route('admin.survei.pertanyaan.update', $pertanyaan->uuid) : route('admin.survei.pertanyaan.store') }}"
          class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-5">
        @csrf

        <div>
            <label for="pertanyaan" class="block text-sm font-semibold text-ink mb-1.5">Teks Pertanyaan <span class="text-rose-500">*</span></label>
            <input type="text" id="pertanyaan" name="pertanyaan" value="{{ old('pertanyaan', $pertanyaan->pertanyaan) }}" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 outline-none"
                placeholder="Contoh: Bagaimana penilaian Anda terhadap kemudahan penggunaan sistem TERANG NONA?">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="tipe" class="block text-sm font-semibold text-ink mb-1.5">Tipe Jawaban</label>
                <select id="tipe" name="tipe" onchange="toggleOpsi(this.value)"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 outline-none">
                    <option value="skala" {{ old('tipe', $pertanyaan->tipe) === 'skala' ? 'selected' : '' }}>Skala / Rating (1–5)</option>
                    <option value="pilihan_ganda" {{ old('tipe', $pertanyaan->tipe) === 'pilihan_ganda' ? 'selected' : '' }}>Pilihan Ganda</option>
                    <option value="teks" {{ old('tipe', $pertanyaan->tipe) === 'teks' ? 'selected' : '' }}>Isian Teks / Esai</option>
                </select>
            </div>

            <div>
                <label for="urutan" class="block text-sm font-semibold text-ink mb-1.5">Urutan Tampil</label>
                <input type="number" id="urutan" name="urutan" min="0" value="{{ old('urutan', $pertanyaan->urutan) }}" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 outline-none">
            </div>
        </div>

        <div id="wadah-opsi" class="{{ old('tipe', $pertanyaan->tipe) === 'pilihan_ganda' ? '' : 'hidden' }}">
            <label for="opsi_teks" class="block text-sm font-semibold text-ink mb-1.5">Daftar Opsi Pilihan Ganda <span class="text-rose-500">*</span></label>
            <textarea id="opsi_teks" name="opsi_teks" rows="4"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 outline-none"
                placeholder="Tulis 1 opsi per baris, contoh:&#10;Sangat Jelas&#10;Cukup Jelas&#10;Kurang Jelas">{{ old('opsi_teks', is_array($pertanyaan->opsi) ? implode("\n", $pertanyaan->opsi) : '') }}</textarea>
            <p class="text-xs text-slate-400 mt-1">Pisahkan setiap pilihan dengan baris baru (Enter). Minimal 2 opsi.</p>
        </div>

        <div class="flex flex-wrap gap-6 pt-2 border-t border-slate-100">
            <label class="inline-flex items-center gap-2 text-sm font-medium text-ink cursor-pointer">
                <input type="checkbox" name="wajib" value="1" {{ old('wajib', $pertanyaan->wajib) ? 'checked' : '' }}
                    class="w-4 h-4 rounded border-slate-300 text-brand-navy focus:ring-brand-blue">
                <span>Wajib dijawab peserta</span>
            </label>

            <label class="inline-flex items-center gap-2 text-sm font-medium text-ink cursor-pointer">
                <input type="checkbox" name="aktif" value="1" {{ old('aktif', $pertanyaan->aktif) ? 'checked' : '' }}
                    class="w-4 h-4 rounded border-slate-300 text-brand-navy focus:ring-brand-blue">
                <span>Aktifkan pertanyaan ini</span>
            </label>
        </div>

        <div class="pt-4 flex items-center justify-end gap-3">
            <a href="{{ route('admin.survei.pertanyaan.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-brand-navy hover:bg-brand-navy/90 transition-colors shadow-sm">
                {{ $modeEdit ? 'Simpan Perubahan' : 'Simpan Pertanyaan' }}
            </button>
        </div>
    </form>
</div>

<script>
    function toggleOpsi(tipe) {
        const el = document.getElementById('wadah-opsi');
        if (tipe === 'pilihan_ganda') {
            el.classList.remove('hidden');
        } else {
            el.classList.add('hidden');
        }
    }
</script>
@endsection
