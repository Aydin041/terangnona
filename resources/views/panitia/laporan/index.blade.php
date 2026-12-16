@extends('layouts.panitia')

@section('title', 'Laporan Nilai Dewan Juri')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">Laporan Rekapitulasi Nilai</h1>
        <p class="text-sm text-slate-500 mt-1">Transparansi rekap nilai dari setiap dewan juri per komponen inovasi (bersifat hanya-lihat).</p>
    </div>

    @if (empty($laporan))
        <div class="bg-white border border-slate-200/80 rounded-3xl p-12 text-center shadow-sm">
            <div class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-200/60 flex items-center justify-center mx-auto mb-4 text-slate-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <h3 class="font-bold text-ink text-lg">Belum Ada Penilaian</h3>
            <p class="text-sm text-slate-500 mt-1">Belum ada pengajuan inovasi yang telah dinilai oleh dewan juri.</p>
        </div>
    @else
        {{-- 3-Tab Navigation --}}
        <div class="flex flex-wrap gap-2 mb-6 bg-white p-1.5 rounded-2xl border border-slate-200/80 shadow-xs w-fit">
            <button type="button" onclick="switchLaporanTab('proposal')" id="btn-tab-proposal" class="laporan-tab-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition bg-brand-navy text-white">
                1. Nilai Proposal
            </button>
            <button type="button" onclick="switchLaporanTab('presentasi')" id="btn-tab-presentasi" class="laporan-tab-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition text-slate-600 hover:bg-slate-100">
                2. Nilai Presentasi
            </button>
            <button type="button" onclick="switchLaporanTab('gabungan')" id="btn-tab-gabungan" class="laporan-tab-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition text-slate-600 hover:bg-slate-100">
                3. Rekap Gabungan (Proposal &amp; Presentasi)
            </button>
        </div>

        <div class="space-y-6">
            @foreach ($laporan as $item)
                <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm">
                    <div class="flex items-start justify-between gap-4 flex-wrap pb-4 mb-6 border-b border-slate-100">
                        <div>
                            <h2 class="text-lg sm:text-xl font-bold text-ink">{{ $item['pengajuan']->nama_inovasi }} <span class="text-slate-500 font-medium">({{ $item['pengajuan']->akronim }})</span></h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                                Kategori: <strong class="text-slate-700 font-semibold">{{ $item['pengajuan']->kategori->nama ?? '-' }}</strong> &middot; Inovator: {{ $item['pengajuan']->peserta->nama }}
                            </p>
                        </div>
                        <x-badge-status :status="$item['pengajuan']->status" />
                    </div>

                    {{-- Nilai Tahap Proposal --}}
                    <div class="laporan-pane tab-proposal">
                    @if ($item['proposal']->isNotEmpty())
                        <div class="mb-2">
                            <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-brand-amber"></span>
                                Rekap Nilai Proposal
                            </h3>
                            <div class="grid md:grid-cols-2 gap-4">
                                @foreach ($item['proposal'] as $submisi)
                                    <div class="bg-slate-50/70 border border-slate-200/70 rounded-2xl p-5 shadow-2xs">
                                        <div class="flex items-center justify-between gap-2 pb-2.5 mb-3 border-b border-slate-200/60">
                                            <div class="font-bold text-ink text-sm sm:text-base">{{ $submisi->juri->nama }}</div>
                                            <span class="text-2xs sm:text-xs font-bold px-2.5 py-0.5 rounded-full {{ $submisi->status === 'submitted' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                                {{ $submisi->status === 'submitted' ? 'Submitted' : 'Draft Juri' }}
                                            </span>
                                        </div>
                                        <div class="space-y-1.5 text-xs sm:text-sm">
                                            @foreach ($submisi->nilaiKomponen as $nk)
                                                <div class="flex items-center justify-between text-slate-600 py-1 border-b border-slate-100/80 last:border-0">
                                                    <span class="truncate pr-2">{{ $nk->komponen->nama }}</span>
                                                    <span class="font-black text-brand-navy shrink-0">{{ $nk->nilai ?? '-' }}</span>
                                                </div>
                                            @endforeach
                                            @php
                                                $nilaiTertimbang = $submisi->nilaiKomponen->sum(fn($nk) => ($nk->nilai ?? 0) * (($nk->komponen->bobot ?? 0) / 100));
                                                if ($item['pengajuan']->bentuk_inovasi === 'eksisting') {
                                                    $bobotTidakBerlaku = (float) \App\Models\KomponenPenilaian::where('kolom_target', '!=', 'keduanya')->sum('bobot');
                                                    $nilaiTertimbang += (100 * $bobotTidakBerlaku / 100);
                                                }
                                                $rataProposal = $submisi->nilaiKomponen->whereNotNull('nilai')->isNotEmpty() ? number_format($nilaiTertimbang, 2) : '-';
                                            @endphp
                                            <div class="flex items-center justify-between pt-2.5 mt-2 border-t border-slate-200 font-bold text-ink">
                                                <span>Nilai Akhir Juri (Tertimbang)</span>
                                                <span class="font-black text-brand-navy shrink-0">{{ $rataProposal }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-slate-400 italic">Belum ada penilaian tahap proposal.</p>
                    @endif
                    </div>

                    {{-- Nilai Tahap Presentasi --}}
                    <div class="laporan-pane tab-presentasi hidden">
                    @if ($item['presentasi']->isNotEmpty())
                        <div>
                            <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-brand-blue"></span>
                                Rekap Nilai Presentasi (Babak Final)
                            </h3>
                            <div class="grid md:grid-cols-2 gap-4">
                                @foreach ($item['presentasi'] as $submisi)
                                    <div class="bg-slate-50/70 border border-slate-200/70 rounded-2xl p-5 shadow-2xs">
                                        <div class="flex items-center justify-between gap-2 pb-2.5 mb-3 border-b border-slate-200/60">
                                            <div class="font-bold text-ink text-sm sm:text-base">{{ $submisi->juri->nama }}</div>
                                            <span class="text-2xs sm:text-xs font-bold px-2.5 py-0.5 rounded-full {{ $submisi->status === 'submitted' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                                {{ $submisi->status === 'submitted' ? 'Submitted' : 'Draft Juri' }}
                                            </span>
                                        </div>
                                        <div class="space-y-1.5 text-xs sm:text-sm">
                                            @foreach ($submisi->nilaiAspek as $na)
                                                <div class="flex items-center justify-between text-slate-600 py-1 border-b border-slate-100/80 last:border-0">
                                                    <span class="truncate pr-2">{{ \App\Http\Controllers\Juri\PenilaianController::ASPEK_PRESENTASI[$na->aspek] ?? $na->aspek }}</span>
                                                    <span class="font-black text-brand-navy shrink-0">{{ $na->nilai ?? '-' }}</span>
                                                </div>
                                            @endforeach
                                            @php
                                                $aspekBobot = ['teknik_penyajian' => 20, 'substansi_materi' => 70, 'komitmen_pimpinan' => 10];
                                                $nilaiPresTertimbang = $submisi->nilaiAspek->sum(fn($na) => ($na->nilai ?? 0) * (($aspekBobot[$na->aspek] ?? 0) / 100));
                                                $rataPresentasi = $submisi->nilaiAspek->whereNotNull('nilai')->isNotEmpty() ? number_format($nilaiPresTertimbang, 2) : '-';
                                            @endphp
                                            <div class="flex items-center justify-between pt-2.5 mt-2 border-t border-slate-200 font-bold text-ink">
                                                <span>Nilai Akhir Juri (Tertimbang)</span>
                                                <span class="font-black text-brand-navy shrink-0">{{ $rataPresentasi }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-slate-400 italic">Belum ada penilaian tahap presentasi.</p>
                    @endif
                    </div>

                    {{-- Tab 3: Rekap Gabungan (Proposal & Presentasi) --}}
                    <div class="laporan-pane tab-gabungan hidden">
                        @php
                            $rankingSvc = app(\App\Services\RankingService::class);
                            $avgProp = $rankingSvc->hitungNilaiProposal($item['pengajuan']);
                            $avgPres = $rankingSvc->hitungNilaiPresentasi($item['pengajuan']);
                            $avgGabungan = $rankingSvc->hitungNilaiAkhir($item['pengajuan']);
                        @endphp
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div class="bg-slate-50/80 border border-slate-200/70 rounded-2xl p-4">
                                <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Nilai Akhir Proposal</div>
                                <div class="text-2xl font-black text-brand-navy">{{ $avgProp !== null ? number_format($avgProp, 2) : '-' }}</div>
                            </div>
                            <div class="bg-slate-50/80 border border-slate-200/70 rounded-2xl p-4">
                                <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Nilai Akhir Presentasi</div>
                                <div class="text-2xl font-black text-brand-blue">{{ $avgPres !== null ? number_format($avgPres, 2) : '-' }}</div>
                            </div>
                            <div class="bg-emerald-50/70 border border-emerald-200 rounded-2xl p-4">
                                <div class="text-xs font-bold uppercase tracking-wider text-emerald-700 mb-1">Nilai Akhir Gabungan</div>
                                <div class="text-2xl font-black text-emerald-800">{{ $avgGabungan !== null ? number_format($avgGabungan, 2) : '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <script>
            function switchLaporanTab(tab) {
                document.querySelectorAll('.laporan-pane').forEach(el => el.classList.add('hidden'));
                document.querySelectorAll('.tab-' + tab).forEach(el => el.classList.remove('hidden'));
                document.querySelectorAll('.laporan-tab-btn').forEach(btn => {
                    btn.classList.remove('bg-brand-navy', 'text-white');
                    btn.classList.add('text-slate-600', 'hover:bg-slate-100');
                });
                const activeBtn = document.getElementById('btn-tab-' + tab);
                if (activeBtn) {
                    activeBtn.classList.add('bg-brand-navy', 'text-white');
                    activeBtn.classList.remove('text-slate-600', 'hover:bg-slate-100');
                }
            }
        </script>
    @endif
@endsection
