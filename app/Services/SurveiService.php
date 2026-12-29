<?php

namespace App\Services;

use App\Models\Peserta;
use App\Models\SurveiJawaban;
use App\Models\SurveiPertanyaan;
use App\Models\SurveiRespon;

class SurveiService
{
    /**
     * Pilihan aspek yang perlu ditingkatkan (urutan dan redaksi sesuai Google Form).
     */
    public const ASPEK = [
        'sop' => 'Standard Operating Procedure (SOP)',
        'sarana' => 'Sarana/ Prasarana Kompetisi',
        'sistematika' => 'Sistematika Kompetisi',
        'akuntabilitas' => 'Akuntabilitas & Transparansi Penyelenggaraan',
        'penghargaan' => 'Penghargaan',
    ];

    /**
     * Status pengajuan yang sudah mendapat keputusan akhir dari Panitia.
     */
    public const STATUS_LAYAK = ['disetujui', 'ditolak'];

    /**
     * Peserta yang boleh mengisi survei: sedikitnya satu pengajuannya sudah disetujui atau ditolak.
     */
    public static function pesertaLayak()
    {
        return Peserta::query()->whereHas('pengajuan', fn ($q) => $q->whereIn('status', self::STATUS_LAYAK));
    }

    /**
     * Ringkasan hasil survei. Hanya memuat data gabungan dan tidak pernah memuat identitas.
     * Saran diurutkan abjad (bukan menurut waktu masuk) agar urutan pengisian tidak terbaca.
     */
    public static function ringkasan(): array
    {
        // Jika tabel survei belum ada (migrasi belum dijalankan), kembalikan data kosong
        if (! \Illuminate\Support\Facades\Schema::hasTable('survei_jawaban')) {
            return [
                'jumlah' => 0,
                'rata' => null,
                'distribusi' => [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0],
                'aspek' => collect(self::ASPEK)->mapWithKeys(fn ($label) => [$label => 0])->all(),
                'saran' => [],
                'belumMigrasi' => true,
            ];
        }

        $jawaban = SurveiJawaban::query()->get(['nilai', 'aspek', 'saran']);
        $jumlah = $jawaban->count();

        $distribusi = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($jawaban as $baris) {
            if (isset($distribusi[$baris->nilai])) {
                $distribusi[$baris->nilai]++;
            }
        }

        $aspek = [];
        foreach (self::ASPEK as $kunci => $label) {
            $aspek[$label] = $jawaban->filter(fn ($baris) => in_array($kunci, $baris->aspek ?? [], true))->count();
        }

        $saran = $jawaban->pluck('saran')
            ->filter(fn ($teks) => filled($teks))
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->all();

        return [
            'jumlah' => $jumlah,
            'rata' => $jumlah > 0 ? round($jawaban->avg('nilai'), 1) : null,
            'distribusi' => $distribusi,
            'aspek' => $aspek,
            'saran' => $saran,
        ];
    }

    /**
     * Ringkasan hasil survei dinamis (per pertanyaan + rata-rata keseluruhan).
     */
    public static function ringkasanDinamis(): array
    {
        if (! \Illuminate\Support\Facades\Schema::hasTable('survei_pertanyaan')) {
            return ['adaPertanyaan' => false, 'rataKeseluruhan' => null, 'pertanyaan' => []];
        }

        $daftarPertanyaan = SurveiPertanyaan::query()
            ->with('respon')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        if ($daftarPertanyaan->isEmpty()) {
            return ['adaPertanyaan' => false, 'rataKeseluruhan' => null, 'pertanyaan' => []];
        }

        $semuaSkala = SurveiRespon::query()
            ->whereNotNull('nilai_skala')
            ->pluck('nilai_skala');

        $hasil = [];
        foreach ($daftarPertanyaan as $p) {
            $item = [
                'id' => $p->id,
                'pertanyaan' => $p->pertanyaan,
                'tipe' => $p->tipe,
                'aktif' => $p->aktif,
                'jumlahRespon' => $p->respon->count(),
            ];

            if ($p->tipe === 'skala') {
                $nilai = $p->respon->pluck('nilai_skala')->filter();
                $distribusi = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
                foreach ($nilai as $n) {
                    if (isset($distribusi[$n])) {
                        $distribusi[$n]++;
                    }
                }
                $item['rata'] = $nilai->count() > 0 ? round($nilai->avg(), 2) : null;
                $item['distribusi'] = $distribusi;
            } elseif ($p->tipe === 'pilihan_ganda') {
                $total = $p->respon->count();
                $opsiHasil = [];
                foreach ($p->opsi ?? [] as $opsi) {
                    $jml = $p->respon->where('pilihan', $opsi)->count();
                    $opsiHasil[] = [
                        'label' => $opsi,
                        'jumlah' => $jml,
                        'persen' => $total > 0 ? round(($jml / $total) * 100, 1) : 0,
                    ];
                }
                $item['opsi'] = $opsiHasil;
            } else {
                $item['jawaban'] = $p->respon->pluck('jawaban_teks')
                    ->filter(fn ($t) => filled($t))
                    ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                    ->values()
                    ->all();
            }

            $hasil[] = $item;
        }

        return [
            'adaPertanyaan' => true,
            'rataKeseluruhan' => $semuaSkala->count() > 0 ? round($semuaSkala->avg(), 2) : null,
            'pertanyaan' => $hasil,
        ];
    }
}