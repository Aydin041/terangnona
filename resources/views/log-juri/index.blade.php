@extends($layout)

@section('title', 'Log Aktivitas Juri')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">Log Aktivitas Dewan Juri</h1>
        <p class="text-sm text-slate-500 mt-1">Riwayat waktu pengisian draft, submit penilaian, dan pengajuan koreksi nilai oleh Dewan Juri.</p>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-3xl shadow-sm overflow-hidden">
        @if ($logs->isEmpty())
            <div class="p-12 text-center text-slate-400 text-sm">
                Belum ada aktivitas penilaian juri yang tercatat.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                            <th class="py-3.5 px-5 font-bold">Waktu (WIB)</th>
                            <th class="py-3.5 px-5 font-bold">Nama Juri</th>
                            <th class="py-3.5 px-5 font-bold">Aktivitas</th>
                            <th class="py-3.5 px-5 font-bold">Inovasi / Proposal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($logs as $log)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-3.5 px-5 whitespace-nowrap text-slate-600 font-medium">
                                    {{ $log->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                </td>
                                <td class="py-3.5 px-5 font-bold text-ink">
                                    {{ $log->juri?->nama ?? '-' }}
                                </td>
                                <td class="py-3.5 px-5">
                                    @php
                                        $badgeColor = match ($log->tahap) {
                                            'proposal' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'presentasi' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                            'koreksi' => 'bg-amber-50 text-amber-800 border-amber-200',
                                            default => 'bg-slate-50 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badgeColor }}">
                                        {{ $log->aktivitas }}
                                    </span>
                                    @if ($log->keterangan)
                                        <p class="text-xs text-slate-400 mt-1 line-clamp-1">{{ $log->keterangan }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-slate-700">
                                    @if ($log->pengajuan)
                                        <div class="font-semibold text-ink">{{ $log->pengajuan->nama_inovasi }}</div>
                                        <div class="text-xs text-slate-400">{{ $log->pengajuan->akronim }}</div>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($logs->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $logs->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
