@extends('layouts.publik')

@section('judul', $album->judul . ' - Galeri TERANG NONA ' . ($tahunKompetisi ?? date('Y')))

@section('content')
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14">
    <a href="{{ route('galeri.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-brand-navy mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        <span>Kembali ke Daftar Album</span>
    </a>

    <div class="mb-8">
        <p class="text-xs font-semibold text-brand-blue uppercase tracking-wider mb-1">
            {{ ($album->tanggal_kegiatan ?? $album->created_at)->translatedFormat('d F Y') }} &middot; {{ $album->foto->count() }} Foto
        </p>
        <h1 class="text-2xl sm:text-3xl font-bold text-ink tracking-tight">{{ $album->judul }}</h1>
        @if ($album->deskripsi)
            <p class="text-slate-600 mt-2 max-w-3xl text-sm sm:text-base">{{ $album->deskripsi }}</p>
        @endif
    </div>

    @if ($album->foto->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach ($album->foto as $foto)
                <button type="button" onclick="bukaLightbox('{{ asset('storage/' . $foto->file_path) }}')"
                    class="group aspect-square rounded-2xl overflow-hidden border border-line bg-slate-100 focus:outline-none">
                    <img src="{{ asset('storage/' . $foto->file_path) }}" alt="{{ $album->judul }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </button>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-2xl border border-line p-10 text-center text-slate-500 text-sm">
            Belum ada foto di dalam album ini.
        </div>
    @endif
</section>

{{-- Lightbox Sederhana --}}
<div id="galeri-lightbox" class="hidden fixed inset-0 z-50 bg-black/85 flex items-center justify-center p-4" onclick="tutupLightbox()">
    <button type="button" onclick="tutupLightbox()" class="absolute top-4 right-4 text-white/80 hover:text-white p-2">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <img id="galeri-lightbox-img" src="" alt="" class="max-w-full max-h-[90vh] rounded-xl shadow-2xl" onclick="event.stopPropagation()">
</div>

<script>
    function bukaLightbox(src) {
        document.getElementById('galeri-lightbox-img').src = src;
        document.getElementById('galeri-lightbox').classList.remove('hidden');
    }
    function tutupLightbox() {
        document.getElementById('galeri-lightbox').classList.add('hidden');
        document.getElementById('galeri-lightbox-img').src = '';
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutupLightbox();
    });
</script>
@endsection
