@extends('layouts.admin')

@section('judul', 'Kelola Berita & Pengumuman - Admin TERANG NONA')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-ink tracking-tight">Berita & Pengumuman</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola berita, pengumuman, dan informasi terbaru untuk peserta dan publik.</p>
        </div>
        <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-brand-navy text-white text-sm font-semibold hover:bg-brand-navy/90 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Berita</span>
        </a>
    </div>

    @if (session('sukses'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">
            {{ session('sukses') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Judul</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold">Tanggal Tayang</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($daftarBerita as $item)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-start gap-3">
                                    @if ($item->gambar)
                                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="" class="w-14 h-10 object-cover rounded-lg border border-slate-200 shrink-0">
                                    @endif
                                    <div>
                                        <div class="font-semibold text-ink flex items-center gap-2">
                                            <span>{{ $item->judul }}</span>
                                            @if ($item->dipin)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-amber-100 text-amber-800">Disematkan</span>
                                            @endif
                                        </div>
                                        @if ($item->ringkasan)
                                            <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $item->ringkasan }}</p>
                                        @endif
                                        @if ($item->lampiran)
                                            <span class="inline-flex items-center gap-1 text-[11px] text-brand-blue mt-1">
                                                Lampiran: {{ $item->lampiran_nama ?? 'File' }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                @if ($item->status === 'publish')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Publish</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">Draft</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                {{ ($item->published_at ?? $item->created_at)->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    @if ($item->status === 'publish')
                                        <a href="{{ route('berita.show', $item->slug) }}" target="_blank" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Lihat</a>
                                    @endif
                                    <a href="{{ route('admin.berita.edit', $item->uuid) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-brand-blue bg-blue-50 hover:bg-blue-100 transition-colors">Edit</a>
                                    <form method="POST" action="{{ route('admin.berita.destroy', $item->uuid) }}" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 transition-colors">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-slate-500">
                                Belum ada berita atau pengumuman. Klik <strong>Tambah Berita</strong> untuk membuat yang pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($daftarBerita->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $daftarBerita->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
