@extends('layouts.peserta')

@section('title', 'Langkah 6 - Survei Kepuasan')

@section('content')
    @php
        $tahunSurvei = \App\Models\TahapJadwal::tahun();
    @endphp

    <div class="max-w-3xl mx-auto">
        {{-- Stepper 6 Langkah --}}
        <div class="mb-8 flex items-center justify-between gap-2 text-xs font-semibold text-slate-400 overflow-x-auto pb-2">
            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">1. Identitas</span>
            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">2. Anggota</span>
            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">3. Narahubung</span>
            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">4. Proposal</span>
            <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">5. Submit</span>
            <span class="px-3 py-1 rounded-full bg-brand-navy text-brand-amber border border-brand-navy whitespace-nowrap">6. Survei Kepuasan</span>
        </div>

        @if (session('sukses'))
            <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm p-4 font-medium">
                {{ session('sukses') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl bg-red-50/80 border border-red-200 text-red-700 text-xs sm:text-sm p-4 font-medium">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('peserta.pengajuan.step6.store', $pengajuan->uuid) }}" class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm space-y-8">
            @csrf

            <div>
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-brand-amber-dark bg-amber-50 border border-amber-200 rounded-full px-3 py-1 mb-2">Langkah Terakhir (Wajib)</span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-ink">Survei Kepuasan Penyelenggaraan {{ $tahunSurvei }}</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Identitas Anda tidak disimpan bersama jawaban survei (bersifat anonim).
                </p>
            </div>

            {{-- 1. Skala Kepuasan --}}
            <div>
                <label class="block text-sm font-bold text-ink mb-3">
                    1. Seberapa baik penyelenggaraan kompetisi TERANG NONA {{ $tahunSurvei }}? <span class="text-red-500">*</span>
                </label>
                <div class="flex flex-wrap gap-3">
                    @for ($i = 1; $i <= 5; $i++)
                        <label class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-amber-50/60 cursor-pointer transition-colors">
                            <input type="radio" name="nilai" value="{{ $i }}" class="w-4 h-4 text-brand-amber focus:ring-brand-amber" {{ (string) old('nilai') === (string) $i ? 'checked' : '' }} required>
                            <span class="font-bold text-sm text-ink">★ {{ $i }}</span>
                        </label>
                    @endfor
                </div>
                <div class="flex justify-between text-xs text-slate-400 mt-1.5 px-1">
                    <span>1 = Sangat Kurang</span>
                    <span>5 = Sangat Memuaskan</span>
                </div>
            </div>

            {{-- 2. Aspek yang Perlu Ditingkatkan --}}
            <div>
                <label class="block text-sm font-bold text-ink mb-3">
                    2. Aspek apa yang perlu ditingkatkan? <span class="text-red-500">*</span>
                </label>
                <div class="space-y-2.5">
                    @foreach ($aspekList as $kunci => $label)
                        <label class="flex items-center gap-3 p-3.5 rounded-2xl border border-slate-200 hover:bg-slate-50/70 cursor-pointer transition-colors">
                            <input type="checkbox" name="aspek[]" value="{{ $kunci }}"
                                class="w-4 h-4 rounded text-brand-amber focus:ring-brand-amber border-slate-300"
                                {{ in_array($kunci, old('aspek', []), true) ? 'checked' : '' }}>
                            <span class="text-xs sm:text-sm font-medium text-ink">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- 3. Saran & Masukan --}}
            <div>
                <label for="saran" class="block text-sm font-bold text-ink mb-2">
                    3. Kritik, Saran, &amp; Masukan <span class="text-red-500">*</span>
                </label>
                <textarea id="saran" name="saran" rows="4" required maxlength="2000"
                    placeholder="Tuliskan saran atau masukan Anda untuk penyelenggaraan TERANG NONA ke depan..."
                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-amber/30 focus:border-brand-amber">{{ old('saran') }}</textarea>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-brand-navy hover:bg-brand-navy-soft text-white font-bold text-sm px-6 py-3 rounded-2xl transition-colors shadow-sm cursor-pointer">
                    <span>Kirim Survei &amp; Selesai</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </button>
            </div>
        </form>
    </div>
@endsection
