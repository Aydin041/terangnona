@extends('layouts.admin')

@section('title', 'Kelola Akun Juri')

@section('content')
    @include('admin.akun._daftar', [
        'kunci' => 'juri',
        'peran' => 'Juri',
        'daftar' => $daftarJuri,
        'bolehTambah' => true,
    ])

    {{-- Modal Ubah Nama Juri --}}
    <div id="modal-ubah-nama" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-ink">Ubah Nama Juri</h3>
                <button type="button" onclick="tutupModalUbahNama()" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
            </div>
            <form id="form-ubah-nama" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Nama Juri</label>
                    <input type="text" id="input-ubah-nama" name="nama" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand-blue/30">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="tutupModalUbahNama()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-brand-navy text-white hover:opacity-90 transition">Simpan Nama</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModalUbahNama(actionUrl, namaSekarang) {
            document.getElementById('form-ubah-nama').action = actionUrl;
            document.getElementById('input-ubah-nama').value = namaSekarang;
            const modal = document.getElementById('modal-ubah-nama');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function tutupModalUbahNama() {
            const modal = document.getElementById('modal-ubah-nama');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection