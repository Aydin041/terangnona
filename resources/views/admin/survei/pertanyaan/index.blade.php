@extends('layouts.admin')

@section('judul', 'Kelola Pertanyaan Survei - Admin TERANG NONA')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="mb-2"><a href="{{ route('admin.survei.index') }}" class="text-sm text-slate-500 hover:text-ink">&larr; Kembali ke Hasil Survei</a></p>
            <h1 class="text-2xl font-bold text-ink tracking-tight">Kelola Pertanyaan Survei</h1>
            <p class="text-sm text-slate-500 mt-1">Atur pertanyaan, tipe jawaban, urutan, status wajib, serta aktif/nonaktif.</p>
        </div>
        <a href="{{ route('admin.survei.pertanyaan.create') }}" style="align-self: center; padding: 8px 14px;" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-navy text-white text-sm font-semibold hover:bg-brand-navy/90 transition-colors shadow-sm shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Pertanyaan</span>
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
                        <th class="px-4 py-3.5 font-semibold w-16">Urutan</th>
                        <th class="px-4 py-3.5 font-semibold">Pertanyaan</th>
                        <th class="px-4 py-3.5 font-semibold">Tipe</th>
                        <th class="px-4 py-3.5 font-semibold">Wajib</th>
                        <th class="px-4 py-3.5 font-semibold">Status</th>
                        <th class="px-4 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($daftarPertanyaan as $item)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-4 font-bold text-slate-600">#{{ $item->urutan }}</td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-ink">{{ $item->pertanyaan }}</p>
                                @if ($item->tipe === 'pilihan_ganda' && ! empty($item->opsi))
                                    <p class="text-xs text-slate-500 mt-1">Opsi: {{ implode(', ', $item->opsi) }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if ($item->tipe === 'skala')
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">Skala 1–5</span>
                                @elseif ($item->tipe === 'pilihan_ganda')
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-50 text-brand-blue border border-blue-200">Pilihan Ganda</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">Isian Teks</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-xs font-semibold">
                                {{ $item->wajib ? 'Ya' : 'Opsional' }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.survei.pertanyaan.toggle', $item->uuid) }}">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-semibold border transition-colors {{ $item->aktif ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border-slate-200 hover:bg-slate-200' }}">
                                        {{ $item->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.survei.pertanyaan.edit', $item->uuid) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-brand-blue bg-blue-50 hover:bg-blue-100 transition-colors">Edit</a>
                                    <form method="POST" action="{{ route('admin.survei.pertanyaan.destroy', $item->uuid) }}" onsubmit="return confirm('Yakin ingin menghapus pertanyaan ini? Semua jawaban terkait juga akan terhapus.')">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 transition-colors">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                Belum ada pertanyaan kustom. Klik <strong>Tambah Pertanyaan</strong> untuk membuat pertanyaan survei.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
