@extends('layouts.admin')

@section('title', 'Kelola Akun Juri')

@section('content')
    @include('admin.akun._daftar', [
        'kunci' => 'juri',
        'peran' => 'Juri',
        'daftar' => $daftarJuri,
        'bolehTambah' => true,
    ])

    {{-- Form Cepat Ubah Nama Juri (Hanya Nama, Email Tidak Berubah) --}}
    <div class="mt-6 bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
        <h3 class="text-sm font-bold text-ink mb-3">Ubah Nama Juri</h3>
        <div class="space-y-2.5">
            @foreach ($daftarJuri as $juri)
                <form action="{{ route('admin.akun.juri.nama', $juri->id) }}" method="POST" class="flex flex-wrap items-center gap-2.5">
                    @csrf
                    <span class="text-xs text-slate-500 w-56 truncate">{{ $juri->email }}</span>
                    <input type="text" name="nama" value="{{ $juri->nama }}" required class="flex-1 min-w-[200px] px-3 py-1.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue/30">
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-brand-navy text-white hover:opacity-90 transition">
                        Simpan Nama
                    </button>
                </form>
            @endforeach
        </div>
    </div>
@endsection