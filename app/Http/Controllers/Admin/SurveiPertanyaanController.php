<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SurveiPertanyaan;
use Illuminate\Http\Request;

class SurveiPertanyaanController extends Controller
{
    public function index()
    {
        $daftarPertanyaan = SurveiPertanyaan::query()
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('admin.survei.pertanyaan.index', compact('daftarPertanyaan'));
    }

    public function create()
    {
        $urutanBerikutnya = ((int) SurveiPertanyaan::max('urutan')) + 1;

        return view('admin.survei.pertanyaan.form', [
            'pertanyaan' => new SurveiPertanyaan([
                'tipe' => 'skala',
                'wajib' => true,
                'aktif' => true,
                'urutan' => $urutanBerikutnya,
            ]),
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        SurveiPertanyaan::create($data);

        return redirect()
            ->route('admin.survei.pertanyaan.index')
            ->with('sukses', 'Pertanyaan survei berhasil ditambahkan.');
    }

    public function edit(SurveiPertanyaan $pertanyaan)
    {
        return view('admin.survei.pertanyaan.form', [
            'pertanyaan' => $pertanyaan,
            'modeEdit' => true,
        ]);
    }

    public function update(Request $request, SurveiPertanyaan $pertanyaan)
    {
        $data = $this->validasi($request);
        $pertanyaan->update($data);

        return redirect()
            ->route('admin.survei.pertanyaan.index')
            ->with('sukses', 'Pertanyaan survei berhasil diperbarui.');
    }

    public function toggle(SurveiPertanyaan $pertanyaan)
    {
        $pertanyaan->update(['aktif' => ! $pertanyaan->aktif]);

        return redirect()
            ->route('admin.survei.pertanyaan.index')
            ->with('sukses', 'Status pertanyaan berhasil diubah.');
    }

    public function destroy(SurveiPertanyaan $pertanyaan)
    {
        $pertanyaan->delete();

        return redirect()
            ->route('admin.survei.pertanyaan.index')
            ->with('sukses', 'Pertanyaan survei berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        $validated = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:500'],
            'tipe' => ['required', 'in:skala,pilihan_ganda,teks'],
            'opsi_teks' => ['nullable', 'string', 'max:2000'],
            'urutan' => ['required', 'integer', 'min:0', 'max:9999'],
        ], [
            'pertanyaan.required' => 'Teks pertanyaan wajib diisi.',
            'tipe.required' => 'Tipe pertanyaan wajib dipilih.',
            'urutan.required' => 'Urutan tampil wajib diisi.',
        ]);

        $opsi = null;
        if ($validated['tipe'] === 'pilihan_ganda') {
            $baris = preg_split('/\r\n|\r|\n/', (string) ($validated['opsi_teks'] ?? ''));
            $opsi = array_values(array_filter(array_map('trim', $baris), fn ($v) => $v !== ''));

            if (count($opsi) < 2) {
                back()->withErrors(['opsi_teks' => 'Pilihan ganda minimal harus memiliki 2 opsi jawaban.'])->withInput()->throwResponse();
            }
        }

        return [
            'pertanyaan' => trim($validated['pertanyaan']),
            'tipe' => $validated['tipe'],
            'opsi' => $opsi,
            'wajib' => $request->boolean('wajib'),
            'aktif' => $request->boolean('aktif'),
            'urutan' => (int) $validated['urutan'],
        ];
    }
}
