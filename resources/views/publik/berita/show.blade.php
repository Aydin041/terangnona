@extends('layouts.publik')

@section('judul', $berita->judul . ' - TERANG NONA ' . ($tahunKompetisi ?? date('Y')))

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 py-10 sm:py-14">
    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-brand-navy mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        <span>Kembali ke Daftar Berita</span>
    </a>

    <article class="bg-white rounded-2xl border border-line shadow-xs overflow-hidden">
        @if ($berita->gambar)
            <div class="aspect-video bg-slate-100 overflow-hidden">
                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="p-6 sm:p-8 space-y-5">
            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                <span>Dipublikasikan {{ ($berita->published_at ?? $berita->created_at)->translatedFormat('d F Y, H:i') }} WIB</span>
                @if ($berita->dipin)
                    <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 font-semibold">Pengumuman Penting</span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-3xl font-bold text-ink leading-tight">{{ $berita->judul }}</h1>

            @if ($berita->ringkasan)
                <p class="text-base text-slate-600 bg-slate-50 border-l-4 border-brand-amber px-4 py-3 rounded-r-xl">
                    {{ $berita->ringkasan }}
                </p>
            @endif

            <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed whitespace-pre-line">
                {{ $berita->isi }}
            </div>

            @if ($berita->lampiran)
                <div class="pt-4 border-t border-slate-100">
                    <a href="{{ asset('storage/' . $berita->lampiran) }}" target="_blank"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-navy text-white text-sm font-semibold hover:bg-brand-navy/90 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Unduh Lampiran: {{ $berita->lampiran_nama ?? 'Dokumen' }}</span>
                    </a>
                </div>
            @endif
        </div>
    </article>

    @if ($beritaLainnya->count() > 0)
        <div class="mt-12">
            <h2 class="text-lg font-bold text-ink mb-4">Berita Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach ($beritaLainnya as $lain)
                    <a href="{{ route('berita.show', $lain->slug) }}" class="bg-white rounded-xl border border-line p-4 hover:shadow-sm transition-shadow block">
                        <p class="text-xs text-slate-400 mb-1">{{ ($lain->published_at ?? $lain->created_at)->translatedFormat('d M Y') }}</p>
                        <h3 class="text-sm font-semibold text-ink line-clamp-2">{{ $lain->judul }}</h3>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
