@extends('layouts.publik')

@section('judul', 'Galeri Kegiatan - TERANG NONA ' . ($tahunKompetisi ?? date('Y')))

@section('content')
<section class="bg-brand-navy text-white py-12 border-b border-white/10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-brand-amber/20 text-brand-amber border border-brand-amber/30 mb-3">
            Dokumentasi
        </span>
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">Galeri Kegiatan</h1>
        <p class="text-slate-300 mt-2 max-w-2xl text-sm sm:text-base">
            Kumpulan dokumentasi foto rangkaian kegiatan Kompetisi Inovasi TERANG NONA.
        </p>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
    @if ($daftarAlbum->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($daftarAlbum as $album)
                <a href="{{ route('galeri.show', $album->slug) }}" class="group bg-white rounded-2xl border border-line shadow-xs overflow-hidden flex flex-col hover:shadow-md transition-shadow">
                    <div class="aspect-video bg-slate-100 relative overflow-hidden">
                        @if ($album->sampul)
                            <img src="{{ asset('storage/' . $album->sampul->file_path) }}" alt="{{ $album->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-slate-200 text-slate-400 text-xs">Tidak ada foto</div>
                        @endif
                        <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg bg-black/65 text-white text-xs font-semibold backdrop-blur-xs">
                            {{ $album->foto_count }} Foto
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <p class="text-xs text-slate-500 mb-1.5">
                            {{ ($album->tanggal_kegiatan ?? $album->created_at)->translatedFormat('d F Y') }}
                        </p>
                        <h2 class="text-lg font-bold text-ink group-hover:text-brand-blue transition-colors leading-snug">
                            {{ $album->judul }}
                        </h2>
                        @if ($album->deskripsi)
                            <p class="text-sm text-slate-600 mt-2 line-clamp-2">{{ $album->deskripsi }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        @if ($daftarAlbum->hasPages())
            <div class="mt-10">
                {{ $daftarAlbum->links() }}
            </div>
        @endif
    @else
        <div class="bg-white rounded-2xl border border-line p-12 text-center">
            <p class="text-slate-500 text-sm">Belum ada album galeri yang dipublikasikan.</p>
        </div>
    @endif
</section>
@endsection
