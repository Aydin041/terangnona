@extends('layouts.admin')

@section('judul', 'Kelola Galeri - Admin TERANG NONA')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-ink tracking-tight">Galeri Kegiatan</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola album foto dokumentasi kegiatan TERANG NONA.</p>
        </div>
        <a href="{{ route('admin.galeri.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-brand-navy text-white text-sm font-semibold hover:bg-brand-navy/90 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Album</span>
        </a>
    </div>

    @if (session('sukses'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">
            {{ session('sukses') }}
        </div>
    @endif

    @if ($daftarAlbum->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($daftarAlbum as $album)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col">
                    <div class="aspect-video bg-slate-100 relative overflow-hidden">
                        @if ($album->sampul)
                            <img src="{{ asset('storage/' . $album->sampul->file_path) }}" alt="{{ $album->judul }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs">Belum ada foto</div>
                        @endif
                        <div class="absolute top-3 right-3 flex items-center gap-1.5">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $album->status === 'publish' ? 'bg-emerald-600 text-white' : 'bg-slate-700 text-white' }}">
                                {{ $album->status === 'publish' ? 'Publish' : 'Draft' }}
                            </span>
                        </div>
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <div class="text-xs text-slate-500 mb-1">
                            {{ $album->tanggal_kegiatan ? $album->tanggal_kegiatan->translatedFormat('d M Y') : $album->created_at->translatedFormat('d M Y') }}
                            &middot; {{ $album->foto_count }} Foto
                        </div>
                        <h3 class="font-bold text-ink text-base line-clamp-1">{{ $album->judul }}</h3>
                        @if ($album->deskripsi)
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2 flex-1">{{ $album->deskripsi }}</p>
                        @endif
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <a href="{{ route('admin.galeri.edit', $album->uuid) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-brand-blue bg-blue-50 hover:bg-blue-100 transition-colors">
                                Kelola Foto & Edit
                            </a>
                            <form method="POST" action="{{ route('admin.galeri.destroy', $album->uuid) }}" onsubmit="return confirm('Yakin ingin menghapus album ini beserta seluruh fotonya?')">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 transition-colors">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($daftarAlbum->hasPages())
            <div>{{ $daftarAlbum->links() }}</div>
        @endif
    @else
        <div class="bg-white rounded-2xl border border-slate-200/80 p-10 text-center text-slate-500 text-sm">
            Belum ada album galeri. Klik <strong>Tambah Album</strong> untuk mulai mengunggah foto kegiatan.
        </div>
    @endif
</div>
@endsection
