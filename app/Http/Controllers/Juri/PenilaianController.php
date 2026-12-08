<?php

namespace App\Http\Controllers\Juri;

use App\Http\Controllers\Controller;
use App\Models\IsianProposal;
use App\Models\KomponenPenilaian;
use App\Models\LogAktivitasJuri;
use App\Models\NilaiAspekPresentasi;
use App\Models\NilaiKomponenProposal;
use App\Models\Pengajuan;
use App\Models\PermintaanBukaKunci;
use App\Models\SubmissionPresentasi;
use App\Models\SubmissionProposal;
use App\Services\RankingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenilaianController extends Controller
{
    const ASPEK_PRESENTASI = [
        'teknik_penyajian' => 'Teknik Penyajian & Penguasaan Materi',
        'substansi_materi' => 'Substansi Materi & Kelengkapan Data',
        'komitmen_pimpinan' => 'Komitmen & Dukungan Pimpinan',
    ];

    public function index()
    {
        $juri = Auth::guard('juri')->user();

        $idProposal = Pengajuan::where('status', 'disetujui')->pluck('id')->all();
        $idPresentasi = (new RankingService())->idPengajuanLolos5Besar();

        $jumlahPerbaikanProposal = count($this->bagianPerluPerbaikanProposal($juri->id, $idProposal));
        $jumlahPerbaikanPresentasi = count($this->bagianPerluPerbaikanPresentasi($juri->id, $idPresentasi));

        $jumlahDitolakProposal = count($this->koreksiDitolakBelumDilihat($juri->id, 'proposal', $idProposal));
        $jumlahDitolakPresentasi = count($this->koreksiDitolakBelumDilihat($juri->id, 'presentasi', $idPresentasi));

        return view('juri.penilaian.index', compact(
            'jumlahPerbaikanProposal', 'jumlahPerbaikanPresentasi', 'jumlahDitolakProposal', 'jumlahDitolakPresentasi'
        ));
    }

    /**
     * Pengajuan yang koreksinya sudah disetujui Admin dan menunggu diisi ulang oleh Juri.
     * Hasil: [id pengajuan => [nama komponen yang harus diperbaiki, ...]]
     */
    private function bagianPerluPerbaikanProposal($juriId, array $idPengajuan): array
    {
        if (empty($idPengajuan)) {
            return [];
        }

        $submission = SubmissionProposal::where('juri_id', $juriId)
            ->whereIn('pengajuan_id', $idPengajuan)
            ->where('status', 'submitted')
            ->pluck('id', 'pengajuan_id');

        if ($submission->isEmpty()) {
            return [];
        }

        $idKePengajuan = $submission->flip();
        $namaKomponen = KomponenPenilaian::pluck('nama', 'id');

        $hasil = [];
        $barisTerbuka = NilaiKomponenProposal::whereIn('submission_id', $submission->values())
            ->where('terkunci', false)
            ->orderBy('komponen_id')
            ->get();

        foreach ($barisTerbuka as $baris) {
            $idPengajuanBaris = $idKePengajuan[$baris->submission_id];
            $hasil[$idPengajuanBaris][] = $namaKomponen[$baris->komponen_id] ?? ('Komponen #' . $baris->komponen_id);
        }

        return $hasil;
    }

    /**
     * Sama seperti di atas, untuk penilaian presentasi.
     * Hasil: [id pengajuan => [nama aspek yang harus diperbaiki, ...]]
     */
    private function bagianPerluPerbaikanPresentasi($juriId, array $idPengajuan): array
    {
        if (empty($idPengajuan)) {
            return [];
        }

        $submission = SubmissionPresentasi::where('juri_id', $juriId)
            ->whereIn('pengajuan_id', $idPengajuan)
            ->where('status', 'submitted')
            ->pluck('id', 'pengajuan_id');

        if ($submission->isEmpty()) {
            return [];
        }

        $idKePengajuan = $submission->flip();

        $hasil = [];
        $barisTerbuka = NilaiAspekPresentasi::whereIn('submission_id', $submission->values())
            ->where('terkunci', false)
            ->get();

        foreach ($barisTerbuka as $baris) {
            $idPengajuanBaris = $idKePengajuan[$baris->submission_id];
            $hasil[$idPengajuanBaris][] = self::ASPEK_PRESENTASI[$baris->aspek] ?? $baris->aspek;
        }

        return $hasil;
    }

    private function namaBagianPermintaan(PermintaanBukaKunci $baris): string
    {
        if ($baris->tahap === 'proposal') {
            return $baris->komponen->nama ?? 'Komponen';
        }

        return self::ASPEK_PRESENTASI[$baris->aspek] ?? (string) $baris->aspek;
    }

    /**
     * Permintaan koreksi milik Juri yang masih menunggu keputusan Admin.
     * Hasil: [id pengajuan => [nama komponen/aspek, ...]]
     */
    private function bagianMenungguAdmin($juriId, string $tahap, array $idPengajuan): array
    {
        if (empty($idPengajuan)) {
            return [];
        }

        $permintaan = PermintaanBukaKunci::with('komponen')
            ->where('juri_id', $juriId)
            ->where('tahap', $tahap)
            ->where('status_persetujuan', 'menunggu')
            ->whereIn('pengajuan_id', $idPengajuan)
            ->get();

        $hasil = [];
        foreach ($permintaan as $baris) {
            $hasil[$baris->pengajuan_id][] = $this->namaBagianPermintaan($baris);
        }

        return $hasil;
    }

    /**
     * Permintaan koreksi yang ditolak Admin dan belum pernah dilihat Juri.
     * Hasil: [id pengajuan => [nama komponen/aspek, ...]]
     */
    private function koreksiDitolakBelumDilihat($juriId, string $tahap, array $idPengajuan): array
    {
        if (empty($idPengajuan)) {
            return [];
        }

        $permintaan = PermintaanBukaKunci::with('komponen')
            ->where('juri_id', $juriId)
            ->where('tahap', $tahap)
            ->where('status_persetujuan', 'ditolak')
            ->whereNull('dilihat_juri_at')
            ->whereIn('pengajuan_id', $idPengajuan)
            ->get();

        $hasil = [];
        foreach ($permintaan as $baris) {
            $hasil[$baris->pengajuan_id][] = $this->namaBagianPermintaan($baris);
        }

        return $hasil;
    }

    /**
     * Dipanggil saat Juri membuka halaman satu pengajuan: mengembalikan daftar
     * penolakan yang belum dilihat, lalu menandainya sudah dilihat.
     */
    private function tandaiKoreksiDitolakDilihat($juriId, string $tahap, $pengajuanId): array
    {
        $daftar = $this->koreksiDitolakBelumDilihat($juriId, $tahap, [$pengajuanId]);

        if (!empty($daftar)) {
            PermintaanBukaKunci::where('juri_id', $juriId)
                ->where('tahap', $tahap)
                ->where('pengajuan_id', $pengajuanId)
                ->where('status_persetujuan', 'ditolak')
                ->whereNull('dilihat_juri_at')
                ->update(['dilihat_juri_at' => now()]);
        }

        return $daftar[$pengajuanId] ?? [];
    }

    public function indexProposal()
    {
        $juri = Auth::guard('juri')->user();

        $daftarPengajuan = Pengajuan::where('status', 'disetujui')
            ->with('kategori')
            ->orderBy('created_at', 'desc')
            ->get();

        $statusPenilaian = [];
        foreach ($daftarPengajuan as $item) {
            $submission = SubmissionProposal::where('pengajuan_id', $item->id)
                ->where('juri_id', $juri->id)
                ->first();

            $statusPenilaian[$item->id] = $submission ? $submission->status : 'belum_dinilai';
        }

        $idPengajuan = $daftarPengajuan->pluck('id')->all();
        $perluPerbaikan = $this->bagianPerluPerbaikanProposal($juri->id, $idPengajuan);
        $menungguAdmin = $this->bagianMenungguAdmin($juri->id, 'proposal', $idPengajuan);
        $ditolakAdmin = $this->koreksiDitolakBelumDilihat($juri->id, 'proposal', $idPengajuan);

        foreach ($perluPerbaikan as $idPerbaikan => $bagian) {
            $statusPenilaian[$idPerbaikan] = 'perlu_perbaikan';
        }

        return view('juri.penilaian.index_proposal', compact('daftarPengajuan', 'statusPenilaian', 'perluPerbaikan', 'menungguAdmin', 'ditolakAdmin'));
    }

    public function indexPresentasi()
    {
        $juri = Auth::guard('juri')->user();

        $rankingService = new RankingService();
        $idLolos5Besar = $rankingService->idPengajuanLolos5Besar();

        $daftarPengajuan = Pengajuan::whereIn('id', $idLolos5Besar)
            ->with('kategori')
            ->orderBy('created_at', 'desc')
            ->get();

        $statusPenilaian = [];
        foreach ($daftarPengajuan as $item) {
            $submission = SubmissionPresentasi::where('pengajuan_id', $item->id)
                ->where('juri_id', $juri->id)
                ->first();

            $statusPenilaian[$item->id] = $submission ? $submission->status : 'belum_dinilai';
        }

        $idPengajuan = $daftarPengajuan->pluck('id')->all();
        $perluPerbaikan = $this->bagianPerluPerbaikanPresentasi($juri->id, $idPengajuan);
        $menungguAdmin = $this->bagianMenungguAdmin($juri->id, 'presentasi', $idPengajuan);
        $ditolakAdmin = $this->koreksiDitolakBelumDilihat($juri->id, 'presentasi', $idPengajuan);

        foreach ($perluPerbaikan as $idPerbaikan => $bagian) {
            $statusPenilaian[$idPerbaikan] = 'perlu_perbaikan';
        }

        return view('juri.penilaian.index_presentasi', compact('daftarPengajuan', 'statusPenilaian', 'perluPerbaikan', 'menungguAdmin', 'ditolakAdmin'));
    }

    private function komponenBerlaku($pengajuan)
    {
        return KomponenPenilaian::all()->filter(function ($komponen) use ($pengajuan) {
            if ($komponen->kolom_target === 'keduanya') {
                return true;
            }
            return $pengajuan->bentuk_inovasi !== 'eksisting';
        });
    }

    public function proposalForm($pengajuanId)
    {
        $juri = Auth::guard('juri')->user();
        $pengajuan = Pengajuan::findOrFail($pengajuanId);

        $submission = SubmissionProposal::firstOrCreate(
            ['pengajuan_id' => $pengajuan->id, 'juri_id' => $juri->id],
            ['status' => 'draft']
        );

        $komponenList = $this->komponenBerlaku($pengajuan);

        foreach ($komponenList as $komponen) {
            NilaiKomponenProposal::firstOrCreate(
                ['submission_id' => $submission->id, 'komponen_id' => $komponen->id],
                ['nilai' => null, 'komentar' => null, 'terkunci' => false]
            );
        }

        $nilaiTersimpan = NilaiKomponenProposal::where('submission_id', $submission->id)
            ->get()
            ->keyBy('komponen_id');

        $adaBarisTerbuka = $nilaiTersimpan->contains(function ($n) {
            return !$n->terkunci;
        });

        $dokumenPengajuan = $pengajuan->dokumen()->get();
        $dokumenKeyed = $dokumenPengajuan->keyBy('jenis_dokumen');

        // Isian uraian + link bukti dukung yang diisi Peserta di Step 4, per komponen.
        // Ini terpisah dari NilaiKomponenProposal (nilai dari Juri) — jangan digabung/ditimpa.
        $isianList = IsianProposal::where('pengajuan_id', $pengajuan->id)
            ->with('links')
            ->get()
            ->keyBy('komponen_id');

        $koreksiDitolak = $this->tandaiKoreksiDitolakDilihat($juri->id, 'proposal', $pengajuan->id);

        return view('juri.penilaian.proposal', compact(
            'pengajuan', 'submission', 'komponenList', 'nilaiTersimpan', 'adaBarisTerbuka', 'dokumenPengajuan', 'dokumenKeyed', 'juri', 'isianList', 'koreksiDitolak'
        ));
    }

    public function proposalDraft(Request $request, $pengajuanId)
    {
        $juri = Auth::guard('juri')->user();
        $pengajuan = Pengajuan::findOrFail($pengajuanId);

        $submission = SubmissionProposal::where('pengajuan_id', $pengajuan->id)
            ->where('juri_id', $juri->id)
            ->firstOrFail();

        if ($submission->status === 'submitted') {
            return back()->withErrors(['umum' => 'Penilaian sudah disubmit dan terkunci, tidak bisa diubah.']);
        }

        $nilaiInput = $request->input('nilai', []);
        $komentarInput = $request->input('komentar', []);

        foreach ($nilaiInput as $komponenId => $nilai) {
            NilaiKomponenProposal::where('submission_id', $submission->id)
                ->where('komponen_id', $komponenId)
                ->where('terkunci', false)
                ->update([
                    'nilai' => $nilai !== '' ? $nilai : null,
                    'komentar' => $komentarInput[$komponenId] ?? null,
                ]);
        }

        $submission->update(['status' => 'draft']);

        LogAktivitasJuri::catat($juri->id, $pengajuan->id, 'Menyimpan draft nilai proposal', 'proposal');

        return back()->with('sukses', 'Draft berhasil disimpan.');
    }

    public function proposalSubmit(Request $request, $pengajuanId)
    {
        $juri = Auth::guard('juri')->user();
        $pengajuan = Pengajuan::findOrFail($pengajuanId);

        $submission = SubmissionProposal::where('pengajuan_id', $pengajuan->id)
            ->where('juri_id', $juri->id)
            ->firstOrFail();

        if ($submission->status === 'submitted') {
            return back()->withErrors(['umum' => 'Penilaian sudah pernah disubmit.']);
        }

        $nilaiInput = $request->input('nilai', []);
        $komentarInput = $request->input('komentar', []);

        $komponenList = $this->komponenBerlaku($pengajuan);

        foreach ($komponenList as $komponen) {
            $nilai = $nilaiInput[$komponen->id] ?? null;
            if ($nilai === null || $nilai === '') {
                return back()->withErrors([
                    'umum' => 'Semua komponen wajib diisi nilainya sebelum submit final. Simpan sebagai draft dulu kalau belum selesai.',
                ]);
            }
            if ($nilai < 0 || $nilai > 100) {
                return back()->withErrors(['umum' => 'Nilai harus antara 0-100.']);
            }
        }

        foreach ($nilaiInput as $komponenId => $nilai) {
            NilaiKomponenProposal::where('submission_id', $submission->id)
                ->where('komponen_id', $komponenId)
                ->update([
                    'nilai' => $nilai,
                    'komentar' => $komentarInput[$komponenId] ?? null,
                    'terkunci' => true,
                ]);
        }

        $submission->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        LogAktivitasJuri::catat($juri->id, $pengajuan->id, 'Submit nilai final proposal', 'proposal');

        return redirect()->route('juri.penilaian.daftar.proposal')->with('sukses', 'Penilaian proposal berhasil disubmit dan terkunci.');
    }

    public function proposalPerbaikanSubmit(Request $request, $pengajuanId)
    {
        $juri = Auth::guard('juri')->user();
        $pengajuan = Pengajuan::findOrFail($pengajuanId);

        $submission = SubmissionProposal::where('pengajuan_id', $pengajuan->id)
            ->where('juri_id', $juri->id)
            ->firstOrFail();

        $barisTerbuka = NilaiKomponenProposal::where('submission_id', $submission->id)
            ->where('terkunci', false)
            ->get();

        if ($barisTerbuka->isEmpty()) {
            return back()->withErrors(['umum' => 'Tidak ada komponen yang sedang dibuka untuk diperbaiki.']);
        }

        $nilaiInput = $request->input('nilai', []);
        $komentarInput = $request->input('komentar', []);

        foreach ($barisTerbuka as $baris) {
            $nilai = $nilaiInput[$baris->komponen_id] ?? null;
            if ($nilai === null || $nilai === '') {
                return back()->withErrors(['umum' => 'Komponen yang sedang dibuka wajib diisi sebelum dikonfirmasi.']);
            }
            if ($nilai < 0 || $nilai > 100) {
                return back()->withErrors(['umum' => 'Nilai harus antara 0-100.']);
            }
        }

        foreach ($barisTerbuka as $baris) {
            $baris->update([
                'nilai' => $nilaiInput[$baris->komponen_id],
                'komentar' => $komentarInput[$baris->komponen_id] ?? null,
                'terkunci' => true,
            ]);
        }

        return redirect()->route('juri.penilaian.daftar.proposal')->with('sukses', 'Perbaikan nilai berhasil dikonfirmasi dan terkunci kembali.');
    }

    public function presentasiForm($pengajuanId)
    {
        $juri = Auth::guard('juri')->user();
        $pengajuan = Pengajuan::findOrFail($pengajuanId);

        $rankingService = new RankingService();
        $idLolos5Besar = $rankingService->idPengajuanLolos5Besar();

        if (!in_array($pengajuan->id, $idLolos5Besar)) {
            abort(403, 'Pengajuan ini belum/tidak lolos 5 besar, tidak bisa dinilai presentasinya.');
        }

        $submission = SubmissionPresentasi::firstOrCreate(
            ['pengajuan_id' => $pengajuan->id, 'juri_id' => $juri->id],
            ['status' => 'draft']
        );

        foreach (self::ASPEK_PRESENTASI as $kode => $label) {
            NilaiAspekPresentasi::firstOrCreate(
                ['submission_id' => $submission->id, 'aspek' => $kode],
                ['nilai' => null, 'catatan' => null, 'terkunci' => false]
            );
        }

        $nilaiTersimpan = NilaiAspekPresentasi::where('submission_id', $submission->id)
            ->get()
            ->keyBy('aspek');

        $adaBarisTerbuka = $nilaiTersimpan->contains(function ($n) {
            return !$n->terkunci;
        });

        $aspekList = self::ASPEK_PRESENTASI;

        $koreksiDitolak = $this->tandaiKoreksiDitolakDilihat($juri->id, 'presentasi', $pengajuan->id);

        return view('juri.penilaian.presentasi', compact(
            'pengajuan', 'submission', 'aspekList', 'nilaiTersimpan', 'adaBarisTerbuka', 'juri', 'koreksiDitolak'
        ));
    }

    public function presentasiDraft(Request $request, $pengajuanId)
    {
        $juri = Auth::guard('juri')->user();
        $pengajuan = Pengajuan::findOrFail($pengajuanId);

        $submission = SubmissionPresentasi::where('pengajuan_id', $pengajuan->id)
            ->where('juri_id', $juri->id)
            ->firstOrFail();

        if ($submission->status === 'submitted') {
            return back()->withErrors(['umum' => 'Penilaian sudah disubmit dan terkunci.']);
        }

        $nilaiInput = $request->input('nilai', []);
        $catatanInput = $request->input('catatan', []);

        foreach ($nilaiInput as $aspek => $nilai) {
            NilaiAspekPresentasi::where('submission_id', $submission->id)
                ->where('aspek', $aspek)
                ->where('terkunci', false)
                ->update([
                    'nilai' => $nilai !== '' ? $nilai : null,
                    'catatan' => $catatanInput[$aspek] ?? null,
                ]);
        }

        $submission->update(['status' => 'draft']);

        LogAktivitasJuri::catat($juri->id, $pengajuan->id, 'Menyimpan draft nilai presentasi', 'presentasi');

        return back()->with('sukses', 'Draft berhasil disimpan.');
    }

    public function presentasiSubmit(Request $request, $pengajuanId)
    {
        $juri = Auth::guard('juri')->user();
        $pengajuan = Pengajuan::findOrFail($pengajuanId);

        $submission = SubmissionPresentasi::where('pengajuan_id', $pengajuan->id)
            ->where('juri_id', $juri->id)
            ->firstOrFail();

        if ($submission->status === 'submitted') {
            return back()->withErrors(['umum' => 'Penilaian sudah pernah disubmit.']);
        }

        $nilaiInput = $request->input('nilai', []);
        $catatanInput = $request->input('catatan', []);

        foreach (self::ASPEK_PRESENTASI as $kode => $label) {
            $nilai = $nilaiInput[$kode] ?? null;
            if ($nilai === null || $nilai === '') {
                return back()->withErrors([
                    'umum' => 'Semua aspek wajib diisi nilainya sebelum submit final.',
                ]);
            }
            if ($nilai < 0 || $nilai > 100) {
                return back()->withErrors(['umum' => 'Nilai harus antara 0-100.']);
            }
        }

        foreach ($nilaiInput as $aspek => $nilai) {
            NilaiAspekPresentasi::where('submission_id', $submission->id)
                ->where('aspek', $aspek)
                ->update([
                    'nilai' => $nilai,
                    'catatan' => $catatanInput[$aspek] ?? null,
                    'terkunci' => true,
                ]);
        }

        $submission->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        LogAktivitasJuri::catat($juri->id, $pengajuan->id, 'Submit nilai final presentasi', 'presentasi');

        return redirect()->route('juri.penilaian.daftar.presentasi')->with('sukses', 'Penilaian presentasi berhasil disubmit dan terkunci.');
    }

    public function presentasiPerbaikanSubmit(Request $request, $pengajuanId)
    {
        $juri = Auth::guard('juri')->user();
        $pengajuan = Pengajuan::findOrFail($pengajuanId);

        $submission = SubmissionPresentasi::where('pengajuan_id', $pengajuan->id)
            ->where('juri_id', $juri->id)
            ->firstOrFail();

        $barisTerbuka = NilaiAspekPresentasi::where('submission_id', $submission->id)
            ->where('terkunci', false)
            ->get();

        if ($barisTerbuka->isEmpty()) {
            return back()->withErrors(['umum' => 'Tidak ada aspek yang sedang dibuka untuk diperbaiki.']);
        }

        $nilaiInput = $request->input('nilai', []);
        $catatanInput = $request->input('catatan', []);

        foreach ($barisTerbuka as $baris) {
            $nilai = $nilaiInput[$baris->aspek] ?? null;
            if ($nilai === null || $nilai === '') {
                return back()->withErrors(['umum' => 'Aspek yang sedang dibuka wajib diisi sebelum dikonfirmasi.']);
            }
            if ($nilai < 0 || $nilai > 100) {
                return back()->withErrors(['umum' => 'Nilai harus antara 0-100.']);
            }
        }

        foreach ($barisTerbuka as $baris) {
            $baris->update([
                'nilai' => $nilaiInput[$baris->aspek],
                'catatan' => $catatanInput[$baris->aspek] ?? null,
                'terkunci' => true,
            ]);
        }

        return redirect()->route('juri.penilaian.daftar.presentasi')->with('sukses', 'Perbaikan nilai berhasil dikonfirmasi dan terkunci kembali.');
    }
}