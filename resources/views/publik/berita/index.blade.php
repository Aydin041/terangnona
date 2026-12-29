@extends('layouts.publik')

@section('judul', 'Berita & Pengumuman - TERANG NONA ' . ($tahunKompetisi ?? date('Y')))

@section('content')
<section class="bg-brand-navy text-white py-12 border-b border-white/10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-brand-amber/20 text-brand-amber border border-brand-amber/30 mb-3">
            Informasi Resmi
        </span>
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">Berita & Pengumuman</h1>
        <p class="text-slate-300 mt-2 max-w-2xl text-sm sm:text-base">
            Pembaruan informasi, pengumuman resmi, dan kabar terbaru seputar Kompetisi Inovasi TERANG NONA.
        </p>

        <form method="GET" action="{{ route('berita.index') }}" class="mt-6 max-w-md flex gap-2">
            <input type="text" name="q" value="{{ $cari }}" placeholder="Cari berita atau pengumuman..."
                class="flex-1 rounded-xl bg-white/10 border border-white/20 px-4 py-2.5 text-sm text-white placeholder-slate-300 focus:outline-none focus:border-brand-amber">
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-brand-amber text-brand-navy text-sm font-semibold hover:bg-amber-400 transition-colors">
                Cari
            </button>
        </form>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
    @if ($daftarBerita->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($daftarBerita as $item)
                <article class="bg-white rounded-2xl border border-line shadow-xs overflow-hidden flex flex-col hover:shadow-md transition-shadow">
                    <a href="{{ route('berita.show', $item->slug) }}" class="block aspect-video bg-slate-100 overflow-hidden">
                        @if ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-brand-navy to-slate-700 text-white/60 text-xs font-semibold tracking-wider uppercase">
                                TERANG NONA
                            </div>
                        @endif
                    </a>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center gap-2 text-xs text-slate-500 mb-2">
                            <span>{{ ($item->published_at ?? $item->created_at)->translatedFormat('d M Y') }}</span>
                            @if ($item->dipin)
                                <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 font-semibold">Penting</span>
                            @endif
                        </div>
                        <h2 class="text-lg font-bold text-ink leading-snug mb-2">
                            <a href="{{ route('berita.show', $item->slug) }}" class="hover:text-brand-blue transition-colors">
                                {{ $item->judul }}
                            </a>
                        </h2>
                        <p class="text-sm text-slate-600 line-clamp-3 flex-1">
                            {{ $item->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($item->isi), 120) }}
                        </p>
                        <div class="mt-4 pt-3 border-t border-slate-100">
                            <a href="{{ route('berita.show', $item->slug) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-blue hover:underline">
                                <span>Baca selengkapnya</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($daftarBerita->hasPages())
            <div class="mt-10">
                {{ $daftarBerita->links() }}
            </div>
        @endif
    @else
        <div class="bg-white rounded-2xl border border-line p-12 text-center">
            <p class="text-slate-500 text-sm">
                {{ $cari !== '' ? 'Tidak ditemukan berita yang cocok dengan kata kunci "' . $cari . '".' : 'Belum ada berita atau pengumuman yang dipublikasikan.' }}
            </p>
        </div>
    @endif
</section>
@endsection
