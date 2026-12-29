<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Peserta\AuthController as PesertaAuthController;
use App\Http\Controllers\LogJuriController;
use App\Http\Controllers\PublikController;
use App\Http\Controllers\BeritaPublikController;
use App\Http\Controllers\GaleriPublikController;
use App\Http\Controllers\Peserta\PengajuanController as PesertaPengajuanController;
use App\Http\Controllers\Peserta\SurveiController as PesertaSurveiController;
use App\Http\Controllers\Panitia\AuthController as PanitiaAuthController;
use App\Http\Controllers\Panitia\PengajuanController as PanitiaPengajuanController;
use App\Http\Controllers\Panitia\RankingController as PanitiaRankingController;
use App\Http\Controllers\Panitia\LaporanController as PanitiaLaporanController;
use App\Http\Controllers\Juri\AuthController as JuriAuthController;
use App\Http\Controllers\Juri\PenilaianController as JuriPenilaianController;
use App\Http\Controllers\Juri\KoreksiController as JuriKoreksiController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\KoreksiController as AdminKoreksiController;
use App\Http\Controllers\Admin\AkunController as AdminAkunController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturanController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\KataSandiController as AdminKataSandiController;
use App\Http\Controllers\Admin\RankingController as AdminRankingController;
use App\Http\Controllers\Admin\SurveiController as AdminSurveiController;
use App\Http\Controllers\Admin\SurveiPertanyaanController as AdminSurveiPertanyaanController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Pimpinan\AuthController as PimpinanAuthController;
use App\Http\Controllers\Pimpinan\DashboardController as PimpinanDashboardController;
use App\Http\Controllers\Pimpinan\PengajuanController as PimpinanPengajuanController;
use App\Http\Controllers\Pimpinan\RankingController as PimpinanRankingController;
use App\Http\Controllers\Pimpinan\SurveiController as PimpinanSurveiController;
use App\Models\Pengajuan;
use App\Models\Panitia;
use App\Models\Juri;
use App\Models\Peserta;
use App\Models\Pimpinan;
use App\Models\Admin;
use App\Models\Berita;
use App\Models\GaleriAlbum;
use App\Models\GaleriFoto;
use App\Models\SurveiPertanyaan;
use App\Models\PermintaanBukaKunci;
use App\Http\Middleware\BatasiPercobaanLogin;
use App\Http\Middleware\PimpinanReadOnly;

// Kode acak (UUID) di URL pengajuan diubah kembali menjadi id internal sebelum masuk ke controller.
// Alamat dengan angka biasa (misalnya /step4/66) tidak lagi dikenali dan menghasilkan halaman 404.
Route::bind('pengajuan', function (string $uuid) {
    return Pengajuan::where('uuid', $uuid)->value('id') ?? abort(404);
});

Route::bind('permintaan', fn (string $uuid) => PermintaanBukaKunci::where('uuid', $uuid)->value('id') ?? abort(404));
Route::bind('panitia', fn (string $uuid) => Panitia::where('uuid', $uuid)->value('id') ?? abort(404));
Route::bind('juri', fn (string $uuid) => Juri::where('uuid', $uuid)->value('id') ?? abort(404));
Route::bind('peserta', fn (string $uuid) => Peserta::where('uuid', $uuid)->value('id') ?? abort(404));
Route::bind('pimpinan', fn (string $uuid) => Pimpinan::where('uuid', $uuid)->value('id') ?? abort(404));
Route::bind('admin_user', function (string $val) {
    return Admin::where('uuid', $val)->orWhere('id', $val)->value('id') ?? abort(404);
});
Route::bind('berita', fn (string $uuid) => Berita::where('uuid', $uuid)->firstOrFail());
Route::bind('galeri_album', fn (string $uuid) => GaleriAlbum::where('uuid', $uuid)->firstOrFail());
Route::bind('galeri_foto', fn (string $uuid) => GaleriFoto::where('uuid', $uuid)->firstOrFail());
Route::bind('survei_pertanyaan', fn (string $uuid) => SurveiPertanyaan::where('uuid', $uuid)->firstOrFail());

Route::get('/', [PublikController::class, 'beranda'])->name('landing');
Route::get('/tentang', [PublikController::class, 'tentang'])->name('tentang');
Route::get('/jadwal', [PublikController::class, 'jadwal'])->name('jadwal');
Route::get('/berita', [BeritaPublikController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaPublikController::class, 'show'])->name('berita.show');
Route::get('/galeri', [GaleriPublikController::class, 'index'])->name('galeri.index');
Route::get('/galeri/{slug}', [GaleriPublikController::class, 'show'])->name('galeri.show');
Route::get('/download', [PublikController::class, 'unduhan'])->name('unduhan');

// Peserta
Route::prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/register', [PesertaAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [PesertaAuthController::class, 'register'])->name('register.submit');
    Route::get('/login', [PesertaAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [PesertaAuthController::class, 'login'])->middleware(BatasiPercobaanLogin::class . ':peserta')->name('login.submit');
    Route::post('/logout', [PesertaAuthController::class, 'logout'])->name('logout');

    // Reset Password Peserta
    Route::get('/forgot-password', [PesertaAuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [PesertaAuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password', [PesertaAuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [PesertaAuthController::class, 'resetPassword'])->name('password.update');

    Route::middleware('auth:peserta')->group(function () {
        Route::get('/dashboard', [PesertaPengajuanController::class, 'dashboard'])->name('dashboard');
        Route::get('/survei', [PesertaSurveiController::class, 'form'])->name('survei.form');
        Route::post('/survei', [PesertaSurveiController::class, 'kirim'])->middleware('throttle:10,1')->name('survei.kirim');

        Route::get('/pengajuan/step1', [PesertaPengajuanController::class, 'step1Form'])->name('pengajuan.step1');
        Route::post('/pengajuan/step1', [PesertaPengajuanController::class, 'step1Store'])->name('pengajuan.step1.submit');
        Route::get('/pengajuan/step1/edit/{pengajuan}', [PesertaPengajuanController::class, 'step1Form'])->name('pengajuan.step1.edit');
        Route::post('/pengajuan/step1/edit/{pengajuan}', [PesertaPengajuanController::class, 'step1Store'])->name('pengajuan.step1.update');
        Route::get('/pengajuan/{pengajuan}/lihat', [PesertaPengajuanController::class, 'lihat'])->name('pengajuan.lihat');
        Route::post('/pengajuan/{pengajuan}/hapus', [PesertaPengajuanController::class, 'hapus'])->name('pengajuan.hapus');

        Route::get('/pengajuan/step2/{pengajuan}', [PesertaPengajuanController::class, 'step2Form'])->name('pengajuan.step2');
        Route::post('/pengajuan/step2/{pengajuan}', [PesertaPengajuanController::class, 'step2Store'])->name('pengajuan.step2.submit');
        Route::get('/pengajuan/step3/{pengajuan}', [PesertaPengajuanController::class, 'step3Form'])->name('pengajuan.step3');
        Route::post('/pengajuan/step3/{pengajuan}', [PesertaPengajuanController::class, 'step3Store'])->name('pengajuan.step3.submit');
        Route::get('/pengajuan/step4/{pengajuan}', [PesertaPengajuanController::class, 'step4Form'])->name('pengajuan.step4');
        Route::post('/pengajuan/step4/{pengajuan}', [PesertaPengajuanController::class, 'step4Store'])->name('pengajuan.step4.submit');
        Route::get('/pengajuan/step5/{pengajuan}', [PesertaPengajuanController::class, 'step5Form'])->name('pengajuan.step5');
        Route::post('/pengajuan/step5/{pengajuan}', [PesertaPengajuanController::class, 'step5Store'])->name('pengajuan.step5.submit');
        Route::get('/pengajuan/step6/{pengajuan}', [PesertaPengajuanController::class, 'step6Form'])->name('pengajuan.step6');
        Route::post('/pengajuan/step6/{pengajuan}', [PesertaPengajuanController::class, 'step6Store'])->name('pengajuan.step6.store');
    });
});

// Panitia
Route::prefix('panitia')->name('panitia.')->group(function () {
    Route::get('/login', [PanitiaAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [PanitiaAuthController::class, 'login'])->middleware(BatasiPercobaanLogin::class . ':panitia')->name('login.submit');
    Route::post('/logout', [PanitiaAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:panitia')->group(function () {
        Route::get('/dashboard', [PanitiaPengajuanController::class, 'index'])->name('dashboard');
        Route::get('/pengajuan', [PanitiaPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{pengajuan}', [PanitiaPengajuanController::class, 'detail'])->name('pengajuan.detail');
        Route::post('/pengajuan/{pengajuan}/setujui', [PanitiaPengajuanController::class, 'setujui'])->name('pengajuan.setujui');
        Route::post('/pengajuan/{pengajuan}/kembalikan', [PanitiaPengajuanController::class, 'kembalikan'])->name('pengajuan.kembalikan');
        Route::post('/pengajuan/{pengajuan}/tolak', [PanitiaPengajuanController::class, 'tolak'])->name('pengajuan.tolak');
        Route::get('/export/nilai-proposal', [PanitiaPengajuanController::class, 'exportNilaiProposal'])->name('export.nilai.proposal');
        Route::get('/export/nilai-presentasi', [PanitiaPengajuanController::class, 'exportNilaiPresentasi'])->name('export.nilai.presentasi');
        Route::get('/laporan-nilai', [PanitiaLaporanController::class, 'index'])->name('laporan.index');
        Route::get('/ranking', [PanitiaRankingController::class, 'index'])->name('ranking.index');
        Route::get('/log-juri', [LogJuriController::class, 'index'])->name('log-juri.index');
    });
});

// Juri
Route::prefix('juri')->name('juri.')->group(function () {
    Route::get('/login', [JuriAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [JuriAuthController::class, 'login'])->middleware(BatasiPercobaanLogin::class . ':juri')->name('login.submit');
    Route::post('/logout', [JuriAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:juri')->group(function () {
        Route::get('/dashboard', [JuriPenilaianController::class, 'index'])->name('dashboard');
        Route::get('/penilaian', [JuriPenilaianController::class, 'index'])->name('penilaian.index');
        Route::get('/penilaian/daftar-proposal', [JuriPenilaianController::class, 'indexProposal'])->name('penilaian.daftar.proposal');
        Route::get('/penilaian/daftar-presentasi', [JuriPenilaianController::class, 'indexPresentasi'])->name('penilaian.daftar.presentasi');

        Route::get('/penilaian/proposal/{pengajuan}', [JuriPenilaianController::class, 'proposalForm'])->name('penilaian.proposal');
        Route::post('/penilaian/proposal/{pengajuan}/draft', [JuriPenilaianController::class, 'proposalDraft'])->name('penilaian.proposal.draft');
        Route::post('/penilaian/proposal/{pengajuan}/submit', [JuriPenilaianController::class, 'proposalSubmit'])->name('penilaian.proposal.submit');
        Route::post('/penilaian/proposal/{pengajuan}/perbaikan', [JuriPenilaianController::class, 'proposalPerbaikanSubmit'])->name('penilaian.proposal.perbaikan');

        Route::get('/penilaian/presentasi/{pengajuan}', [JuriPenilaianController::class, 'presentasiForm'])->name('penilaian.presentasi');
        Route::post('/penilaian/presentasi/{pengajuan}/draft', [JuriPenilaianController::class, 'presentasiDraft'])->name('penilaian.presentasi.draft');
        Route::post('/penilaian/presentasi/{pengajuan}/submit', [JuriPenilaianController::class, 'presentasiSubmit'])->name('penilaian.presentasi.submit');
        Route::post('/penilaian/presentasi/{pengajuan}/perbaikan', [JuriPenilaianController::class, 'presentasiPerbaikanSubmit'])->name('penilaian.presentasi.perbaikan');

        Route::get('/koreksi/proposal/{pengajuan}', [JuriKoreksiController::class, 'ajukanProposalForm'])->name('koreksi.proposal.form');
        Route::post('/koreksi/proposal/{pengajuan}', [JuriKoreksiController::class, 'ajukanProposalSubmit'])->name('koreksi.proposal.submit');

        Route::get('/koreksi/presentasi/{pengajuan}', [JuriKoreksiController::class, 'ajukanPresentasiForm'])->name('koreksi.presentasi.form');
        Route::post('/koreksi/presentasi/{pengajuan}', [JuriKoreksiController::class, 'ajukanPresentasiSubmit'])->name('koreksi.presentasi.submit');
    });
});

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware(BatasiPercobaanLogin::class . ':admin')->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminKoreksiController::class, 'index'])->name('dashboard');
        Route::get('/koreksi', [AdminKoreksiController::class, 'index'])->name('koreksi.index');
        Route::post('/koreksi/{permintaan}/setujui', [AdminKoreksiController::class, 'setujui'])->name('koreksi.setujui');
        Route::post('/koreksi/{permintaan}/tolak', [AdminKoreksiController::class, 'tolak'])->name('koreksi.tolak');

        Route::get('/akun/panitia', [AdminAkunController::class, 'panitiaIndex'])->name('akun.panitia.index');
        Route::get('/akun/panitia/create', [AdminAkunController::class, 'panitiaCreateForm'])->name('akun.panitia.create');
        Route::post('/akun/panitia', [AdminAkunController::class, 'panitiaStore'])->name('akun.panitia.store');
        Route::get('/akun/panitia/{panitia}/reset', [AdminAkunController::class, 'panitiaResetForm'])->name('akun.panitia.reset.form');
        Route::post('/akun/panitia/{panitia}/reset', [AdminAkunController::class, 'panitiaReset'])->name('akun.panitia.reset');
        Route::get('/akun/panitia/{panitia}/hapus', [AdminAkunController::class, 'panitiaHapusForm'])->name('akun.panitia.hapus.form');
        Route::post('/akun/panitia/{panitia}/hapus', [AdminAkunController::class, 'panitiaHapus'])->name('akun.panitia.hapus');

        Route::get('/akun/juri', [AdminAkunController::class, 'juriIndex'])->name('akun.juri.index');
        Route::get('/akun/juri/create', [AdminAkunController::class, 'juriCreateForm'])->name('akun.juri.create');
        Route::post('/akun/juri', [AdminAkunController::class, 'juriStore'])->name('akun.juri.store');
        Route::post('/akun/juri/{juri}/nama', [AdminAkunController::class, 'juriUpdateNama'])->name('akun.juri.nama');
        Route::get('/akun/juri/{juri}/reset', [AdminAkunController::class, 'juriResetForm'])->name('akun.juri.reset.form');
        Route::post('/akun/juri/{juri}/reset', [AdminAkunController::class, 'juriReset'])->name('akun.juri.reset');
        Route::get('/akun/juri/{juri}/hapus', [AdminAkunController::class, 'juriHapusForm'])->name('akun.juri.hapus.form');
        Route::post('/akun/juri/{juri}/hapus', [AdminAkunController::class, 'juriHapus'])->name('akun.juri.hapus');

        Route::get('/akun/peserta', [AdminAkunController::class, 'pesertaIndex'])->name('akun.peserta.index');
        Route::get('/akun/peserta/{peserta}/reset', [AdminAkunController::class, 'pesertaResetForm'])->name('akun.peserta.reset.form');
        Route::post('/akun/peserta/{peserta}/reset', [AdminAkunController::class, 'pesertaReset'])->name('akun.peserta.reset');
        Route::get('/akun/peserta/{peserta}/hapus', [AdminAkunController::class, 'pesertaHapusForm'])->name('akun.peserta.hapus.form');
        Route::post('/akun/peserta/{peserta}/hapus', [AdminAkunController::class, 'pesertaHapus'])->name('akun.peserta.hapus');

        Route::get('/akun/pimpinan', [AdminAkunController::class, 'pimpinanIndex'])->name('akun.pimpinan.index');
        Route::get('/akun/pimpinan/create', [AdminAkunController::class, 'pimpinanCreateForm'])->name('akun.pimpinan.create');
        Route::post('/akun/pimpinan', [AdminAkunController::class, 'pimpinanStore'])->name('akun.pimpinan.store');
        Route::get('/akun/pimpinan/{pimpinan}/reset', [AdminAkunController::class, 'pimpinanResetForm'])->name('akun.pimpinan.reset.form');
        Route::post('/akun/pimpinan/{pimpinan}/reset', [AdminAkunController::class, 'pimpinanReset'])->name('akun.pimpinan.reset');
        Route::get('/akun/pimpinan/{pimpinan}/hapus', [AdminAkunController::class, 'pimpinanHapusForm'])->name('akun.pimpinan.hapus.form');
        Route::post('/akun/pimpinan/{pimpinan}/hapus', [AdminAkunController::class, 'pimpinanHapus'])->name('akun.pimpinan.hapus');

        Route::get('/akun/admin', [AdminAkunController::class, 'adminIndex'])->name('akun.admin.index');
        Route::get('/akun/admin/create', [AdminAkunController::class, 'adminCreateForm'])->name('akun.admin.create');
        Route::post('/akun/admin', [AdminAkunController::class, 'adminStore'])->name('akun.admin.store');
        Route::get('/akun/admin/{admin_user}/reset', [AdminAkunController::class, 'adminResetForm'])->name('akun.admin.reset.form');
        Route::post('/akun/admin/{admin_user}/reset', [AdminAkunController::class, 'adminReset'])->name('akun.admin.reset');
        Route::get('/akun/admin/{admin_user}/hapus', [AdminAkunController::class, 'adminHapusForm'])->name('akun.admin.hapus.form');
        Route::post('/akun/admin/{admin_user}/hapus', [AdminAkunController::class, 'adminHapus'])->name('akun.admin.hapus');

        Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{pengajuan}/hapus', [AdminPengajuanController::class, 'hapusForm'])->name('pengajuan.hapus.form');
        Route::post('/pengajuan/{pengajuan}/hapus', [AdminPengajuanController::class, 'hapus'])->name('pengajuan.hapus');

        Route::get('/pengaturan', [AdminPengaturanController::class, 'form'])->name('pengaturan.form');
        Route::post('/pengaturan', [AdminPengaturanController::class, 'update'])->name('pengaturan.update');
        Route::get('/jadwal', [AdminJadwalController::class, 'index'])->name('jadwal.index');
        Route::post('/jadwal', [AdminJadwalController::class, 'update'])->name('jadwal.update');
        Route::get('/berita', [AdminBeritaController::class, 'index'])->name('berita.index');
        Route::get('/berita/create', [AdminBeritaController::class, 'create'])->name('berita.create');
        Route::post('/berita', [AdminBeritaController::class, 'store'])->name('berita.store');
        Route::get('/berita/{berita}/edit', [AdminBeritaController::class, 'edit'])->name('berita.edit');
        Route::post('/berita/{berita}', [AdminBeritaController::class, 'update'])->name('berita.update');
        Route::post('/berita/{berita}/hapus', [AdminBeritaController::class, 'destroy'])->name('berita.destroy');
        Route::get('/galeri', [AdminGaleriController::class, 'index'])->name('galeri.index');
        Route::get('/galeri/create', [AdminGaleriController::class, 'create'])->name('galeri.create');
        Route::post('/galeri', [AdminGaleriController::class, 'store'])->name('galeri.store');
        Route::get('/galeri/{galeri_album}/edit', [AdminGaleriController::class, 'edit'])->name('galeri.edit');
        Route::post('/galeri/{galeri_album}', [AdminGaleriController::class, 'update'])->name('galeri.update');
        Route::post('/galeri/{galeri_album}/hapus', [AdminGaleriController::class, 'destroy'])->name('galeri.destroy');
        Route::post('/galeri/foto/{galeri_foto}/hapus', [AdminGaleriController::class, 'destroyFoto'])->name('galeri.foto.destroy');
        Route::get('/kata-sandi', [AdminKataSandiController::class, 'form'])->name('kata-sandi.form');
        Route::post('/kata-sandi', [AdminKataSandiController::class, 'update'])->middleware('throttle:5,1')->name('kata-sandi.update');
        Route::get('/hasil-survei', [AdminSurveiController::class, 'index'])->name('survei.index');
        Route::get('/hasil-survei/partisipasi', [AdminSurveiController::class, 'partisipasi'])->name('survei.partisipasi');
        Route::get('/survei/pertanyaan', [AdminSurveiPertanyaanController::class, 'index'])->name('survei.pertanyaan.index');
        Route::get('/survei/pertanyaan/create', [AdminSurveiPertanyaanController::class, 'create'])->name('survei.pertanyaan.create');
        Route::post('/survei/pertanyaan', [AdminSurveiPertanyaanController::class, 'store'])->name('survei.pertanyaan.store');
        Route::get('/survei/pertanyaan/{survei_pertanyaan}/edit', [AdminSurveiPertanyaanController::class, 'edit'])->name('survei.pertanyaan.edit');
        Route::post('/survei/pertanyaan/{survei_pertanyaan}', [AdminSurveiPertanyaanController::class, 'update'])->name('survei.pertanyaan.update');
        Route::post('/survei/pertanyaan/{survei_pertanyaan}/toggle', [AdminSurveiPertanyaanController::class, 'toggle'])->name('survei.pertanyaan.toggle');
        Route::post('/survei/pertanyaan/{survei_pertanyaan}/hapus', [AdminSurveiPertanyaanController::class, 'destroy'])->name('survei.pertanyaan.destroy');

        Route::get('/laporan-nilai', [AdminLaporanController::class, 'index'])->name('laporan.index');
        Route::get('/ranking', [AdminRankingController::class, 'index'])->name('ranking.index');
        Route::get('/log-juri', [LogJuriController::class, 'index'])->name('log-juri.index');
        Route::get('/export/nilai-proposal', [PanitiaPengajuanController::class, 'exportNilaiProposal'])->name('export.nilai.proposal');
        Route::get('/export/nilai-presentasi', [PanitiaPengajuanController::class, 'exportNilaiPresentasi'])->name('export.nilai.presentasi');
    });
});

// Pimpinan (hanya lihat — semua rute di dalam grup auth hanya boleh GET)
Route::prefix('pimpinan')->name('pimpinan.')->group(function () {
    Route::get('/login', [PimpinanAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [PimpinanAuthController::class, 'login'])->middleware(BatasiPercobaanLogin::class . ':pimpinan')->name('login.submit');
    Route::post('/logout', [PimpinanAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth:pimpinan', PimpinanReadOnly::class])->group(function () {
        Route::get('/dashboard', [PimpinanDashboardController::class, 'index'])->name('dashboard');
        Route::get('/pengajuan', [PimpinanPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{pengajuan}', [PimpinanPengajuanController::class, 'detail'])->name('pengajuan.detail');
        Route::get('/ranking', [PimpinanRankingController::class, 'index'])->name('ranking.index');
        Route::get('/log-juri', [LogJuriController::class, 'index'])->name('log-juri.index');
        Route::get('/hasil-survei', [PimpinanSurveiController::class, 'index'])->name('survei.index');
    });
});