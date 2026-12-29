@extends('layouts.admin')

@section('title', 'Hasil Survei')

@section('content')
    <div class="max-w-4xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="mb-2"><a href="{{ route('admin.dashboard') }}" class="text-sm text-slate-500 hover:text-ink">← Dashboard</a></p>
                <h1 class="text-2xl font-bold">Hasil Survei</h1>
                <p class="text-slate-500 mt-1">Survei Kepuasan Penyelenggaraan</p>
            </div>
            <a href="{{ route('admin.survei.pertanyaan.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-brand-navy text-white text-sm font-semibold hover:bg-brand-navy/90 transition-colors shadow-sm">
                <span>Kelola Pertanyaan Survei</span>
            </a>
        </div>

        @if (! empty($belumMigrasi))
            <div class="rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-sm p-6">
                Tabel survei belum tersedia di database. Jalankan migrasi (<code>php artisan migrate</code>) di server terlebih dahulu.
            </div>
        @else
            @if (! empty($dinamis['adaPertanyaan']))
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rata-Rata Nilai Keseluruhan (Skala 1–5)</p>
                        <p class="text-3xl font-extrabold text-brand-navy mt-1">
                            {{ $dinamis['rataKeseluruhan'] !== null ? $dinamis['rataKeseluruhan'] . ' / 5.00' : 'Belum ada data' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.survei.partisipasi') }}" class="text-sm font-semibold text-brand-blue hover:underline">Lihat Partisipasi &rarr;</a>
                </div>

                <div class="space-y-4">
                    @foreach ($dinamis['pertanyaan'] as $idx => $q)
                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-3">
                            <div class="flex items-start justify-between gap-4">
                                <h3 class="font-bold text-ink text-base">{{ $idx + 1 }}. {{ $q['pertanyaan'] }}</h3>
                                <span class="text-xs text-slate-400 whitespace-nowrap">{{ $q['jumlahRespon'] }} respon</span>
                            </div>

                            @if ($q['tipe'] === 'skala')
                                <div class="flex items-center gap-3">
                                    <span class="text-2xl font-extrabold text-brand-navy">{{ $q['rata'] !== null ? $q['rata'] : '-' }}</span>
                                    <span class="text-xs text-slate-500">rata-rata dari skala 1–5</span>
                                </div>
                                <div class="grid grid-cols-5 gap-2 pt-2">
                                    @foreach ([5, 4, 3, 2, 1] as $skor)
                                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-2 text-center">
                                            <div class="text-xs font-bold text-slate-500">Skor {{ $skor }}</div>
                                            <div class="text-sm font-extrabold text-ink mt-0.5">{{ $q['distribusi'][$skor] ?? 0 }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif ($q['tipe'] === 'pilihan_ganda')
                                <div class="space-y-2 pt-1">
                                    @foreach ($q['opsi'] as $o)
                                        <div>
                                            <div class="flex justify-between text-xs font-medium text-slate-700 mb-1">
                                                <span>{{ $o['label'] }}</span>
                                                <span>{{ $o['jumlah'] }} ({{ $o['persen'] }}%)</span>
                                            </div>
                                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full bg-brand-navy rounded-full" style="width: {{ $o['persen'] }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                @if (count($q['jawaban']) > 0)
                                    <ul class="space-y-2 max-h-60 overflow-y-auto pt-1">
                                        @foreach ($q['jawaban'] as $teks)
                                            <li class="text-sm text-slate-700 bg-slate-50 rounded-xl px-3.5 py-2 border border-slate-100">{{ $teks }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-xs text-slate-400">Belum ada jawaban teks.</p>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                @include('survei._hasil', ['tautanPartisipasi' => route('admin.survei.partisipasi')])
            @endif
        @endif
    </div>
@endsection