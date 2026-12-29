<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\SurveiJawaban;
use App\Models\SurveiPartisipasi;
use App\Models\SurveiPertanyaan;
use App\Models\SurveiRespon;
use App\Services\SurveiService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SurveiController extends Controller
{
    public function form()
    {
        $peserta = Auth::guard('peserta')->user();
        $pengaturan = Pengaturan::ambil();

        return view('peserta.survei.index', [
            'layak' => $peserta->layakSurvei(),
            'sudahMengisi' => SurveiPartisipasi::where('peserta_id', $peserta->id)->exists(),
            'status' => Pengaturan::statusSurvei(),
            'dibuka' => $pengaturan->survei_dibuka_pada,
            'ditutup' => $pengaturan->survei_ditutup_pada,
            'aspekList' => SurveiService::ASPEK,
            'daftarPertanyaan' => \Illuminate\Support\Facades\Schema::hasTable('survei_pertanyaan')
                ? SurveiPertanyaan::aktif()->orderBy('urutan')->orderBy('id')->get()
                : collect(),
        ]);
    }

    public function kirim(Request $request)
    {
        $peserta = Auth::guard('peserta')->user();

        // Semua syarat diperiksa ulang di sini, tidak hanya di tampilan.
        if (! $peserta->layakSurvei() || Pengaturan::statusSurvei() !== 'dibuka') {
            return redirect()->route('peserta.survei.form');
        }

        $daftarPertanyaan = \Illuminate\Support\Facades\Schema::hasTable('survei_pertanyaan')
            ? SurveiPertanyaan::aktif()->orderBy('urutan')->orderBy('id')->get()
            : collect();

        if ($daftarPertanyaan->isNotEmpty()) {
            $rules = [];
            foreach ($daftarPertanyaan as $p) {
                $key = 'jawaban.' . $p->id;
                $wajibRule = $p->wajib ? 'required' : 'nullable';
                if ($p->tipe === 'skala') {
                    $rules[$key] = [$wajibRule, 'integer', 'between:1,5'];
                } elseif ($p->tipe === 'pilihan_ganda') {
                    $rules[$key] = [$wajibRule, 'string', Rule::in($p->opsi ?? [])];
                } else {
                    $rules[$key] = [$wajibRule, 'string', 'max:2000'];
                }
            }

            $validated = $request->validate($rules, [
                'jawaban.*.required' => 'Pertanyaan bertanda wajib harus diisi.',
            ]);

            try {
                DB::transaction(function () use ($peserta, $daftarPertanyaan, $validated) {
                    SurveiPartisipasi::create(['peserta_id' => $peserta->id]);

                    foreach ($daftarPertanyaan as $p) {
                        $val = $validated['jawaban'][$p->id] ?? null;
                        if ($val === null || $val === '') {
                            continue;
                        }
                        SurveiRespon::create([
                            'pertanyaan_id' => $p->id,
                            'nilai_skala' => $p->tipe === 'skala' ? (int) $val : null,
                            'pilihan' => $p->tipe === 'pilihan_ganda' ? (string) $val : null,
                            'jawaban_teks' => $p->tipe === 'teks' ? trim((string) $val) : null,
                        ]);
                    }
                });
            } catch (UniqueConstraintViolationException $e) {
                return redirect()->route('peserta.survei.form');
            }

            return redirect()->route('peserta.survei.form')->with('sukses', 'Terima kasih, survei Anda sudah terkirim.');
        }

        $validated = $request->validate([
            'nilai' => ['required', 'integer', 'between:1,5'],
            'aspek' => ['required', 'array', 'min:1'],
            'aspek.*' => ['string', Rule::in(array_keys(SurveiService::ASPEK))],
            'saran' => ['required', 'string', 'max:2000'],
        ], [
            'nilai.required' => 'Pilih penilaian 1 sampai 5.',
            'nilai.between' => 'Penilaian harus antara 1 dan 5.',
            'aspek.required' => 'Pilih sedikitnya satu aspek yang perlu ditingkatkan.',
            'aspek.min' => 'Pilih sedikitnya satu aspek yang perlu ditingkatkan.',
            'aspek.*.in' => 'Ada aspek yang tidak dikenal.',
            'saran.required' => 'Saran dan masukan wajib diisi.',
            'saran.max' => 'Saran dan masukan terlalu panjang (maksimal :max karakter).',
        ]);

        // Urutan aspek disamakan dengan urutan di formulir, supaya urutan klik tidak ikut tersimpan.
        $aspek = array_values(array_intersect(array_keys(SurveiService::ASPEK), $validated['aspek']));

        try {
            DB::transaction(function () use ($peserta, $validated, $aspek) {
                // Baris ini unik per peserta: kiriman ganda (termasuk yang bersamaan) akan ditolak database.
                SurveiPartisipasi::create(['peserta_id' => $peserta->id]);

                // Jawaban disimpan tanpa peserta_id, tanpa waktu, dan tanpa hubungan ke baris di atas.
                SurveiJawaban::create([
                    'nilai' => (int) $validated['nilai'],
                    'aspek' => $aspek,
                    'saran' => trim($validated['saran']),
                ]);
            });
        } catch (UniqueConstraintViolationException $e) {
            return redirect()->route('peserta.survei.form');
        }

        return redirect()->route('peserta.survei.form')->with('sukses', 'Terima kasih, survei Anda sudah terkirim.');
    }
}