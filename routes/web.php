<?php

use Illuminate\Support\Facades\Route;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\{
    AuthController,
    DashboardController,
    SuratBerdomisiliDiriController,
    HalamansuratController,
    UserController,
    SuratTidakMampuController,
    SuratBelumMenikahController,
    SuratSudahMenikahController,
    SuratKeluarController,
    RiwayatSuratController,
    SuratKematianController,
    KantorDesaController
};

// Halaman utama
Route::get('/', fn() => view('welcome'))->name('welcome');

// Auth (untuk guest)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Area admin & user setelah login
Route::middleware('auth')->group(function () {

    // Prefix admin
    Route::prefix('admin')->middleware('role:kades|sekretaris|staff-Tu')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/data-user', [UserController::class, 'index'])->name('data.user');

        // Manajemen user (masyarakat)
        Route::prefix('users')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('users.index');
            Route::get('/create', [UserController::class, 'create'])->name('users.create');
            Route::post('/', [UserController::class, 'store'])->name('users.store');
            Route::get('/verifikasi/{id}', [UserController::class, 'verifikasi'])->name('users.verifikasi');
            Route::post('/tolak/{id}', [UserController::class, 'tolak'])->name('users.tolak');
        });

        //Data Pengguna Kantor Desa
        Route::middleware(['role:staff-Tu|kades'])->group(function () {
            Route::get('/kantor-desa', [KantorDesaController::class, 'index'])->name('kantor-desa.index');
            Route::get('/kantor-desa/create', [KantorDesaController::class, 'create'])->name('kantor-desa.create');
            Route::post('/kantor-desa', [KantorDesaController::class, 'store'])->name('kantor-desa.store');
            Route::get('/kantor-desa/{id}/edit', [KantorDesaController::class, 'edit'])->name('kantor-desa.edit');
            Route::put('/kantor-desa/{id}', [KantorDesaController::class, 'update'])->name('kantor-desa.update');
            Route::delete('/kantor-desa/{id}', [KantorDesaController::class, 'destroy'])->name('kantor-desa.destroy');
        });

        //Riwayat-surat
        Route::middleware(['auth', 'role:staff-Tu|sekretaris|kades'])->prefix('admin')->group(function () {
            Route::get('/riwayat-surat', [RiwayatSuratController::class, 'index'])->name('admin.riwayat-surat.index');
            Route::get('/riwayat-surat/{id}', [RiwayatSuratController::class, 'detail'])->name('admin.riwayat-surat.detail');
            Route::get('/admin/riwayat-surat/download/{id}', [RiwayatSuratController::class, 'download'])->name('admin.riwayat-surat.download');
        });

        // Surat Tidak Mampu
        Route::get('/surat-tidak-mampu', [SuratTidakMampuController::class, 'index'])->name('admin.admin-datasurat.keterangan_tidak_mampu');
        Route::get('/surat-tidak-mampu/{id}/verifikasi', [SuratTidakMampuController::class, 'verifikasi'])->name('admin.surat_tidak_mampu.verifikasi');
        Route::get('/surat-tidak-mampu/{id}/buat-surat', [SuratTidakMampuController::class, 'buatSurat'])->name('admin.Buatsurat.Suket_Tidak_Mampu');
        Route::post('/surat-tidak-mampu/{id}/buat-surat', [SuratTidakMampuController::class, 'storeSurat'])->name('admin.surat_tidak_mampu.store_surat');
        Route::post('/surat-tidak-mampu/{id}/tolak', [SuratTidakMampuController::class, 'tolak'])->name('admin.surat_tidak_mampu.tolak');


        // Surat Kematian
        Route::get('/surat-kematian', [SuratkematianController::class, 'index'])->name('admin.admin-datasurat.keterangan_kematian');
        Route::get('/surat-kematian/{id}/verifikasi', [SuratkematianController::class, 'verifikasi'])->name('admin.surat_kematian.verifikasi');
        Route::get('/surat-kematian/{id}/buat-surat', [SuratkematianController::class, 'buatSurat'])->name('admin.Buatsurat.Suket_kematian');
        Route::post('/surat-kematian/{id}/buat-surat', [SuratkematianController::class, 'storeSurat'])->name('admin.surat_kematian.store_surat');
        Route::post('/surat-kematian/{id}/tolak', [SuratKematianController::class, 'tolak'])->name('admin.surat_kematian.tolak');


        //surat BerdomisiliDiri
        Route::get('/admin/surat-berdomisili-diri', [SuratBerdomisiliDiriController::class, 'index'])->name('admin.admin-datasurat.keterangan_berdomisilidiri');
        Route::get('/admin/surat-berdomisili-diri/verifikasi/{id}', [SuratBerdomisiliDiriController::class, 'verifikasi'])->name('admin.berdomisili_diri.verifikasi');
        Route::get('/admin/surat-berdomisili-diri/buat/{id}', [SuratBerdomisiliDiriController::class, 'buatSurat'])->name('admin.Buatsurat.Suket_berdomisilidiri');
        Route::post('/admin/surat-berdomisili-diri/store/{id}', [SuratBerdomisiliDiriController::class, 'storeSurat'])->name('admin.berdomisili_diri.storeSurat');
        Route::post('/admin/berdomisili-diri/tolak/{id}', [SuratBerdomisiliDiriController::class, 'tolak'])->name('admin.berdomisili_diri.tolak');
        
        
        //surat Belum Menikah
        Route::get('/admin/surat-belum-menikah', [SuratBelumMenikahController::class, 'index'])->name('admin.admin-datasurat.keterangan_belummenikah');
        Route::get('/admin/surat-belum-menikah/verifikasi/{id}', [SuratBelumMenikahController::class, 'verifikasi'])->name('admin.belum_menikah.verifikasi');
        Route::get('/admin/surat-belum-menikah/buat/{id}', [SuratBelumMenikahController::class, 'buatSurat'])->name('admin.Buatsurat.Suket_belummenikah');
        Route::post('/admin/surat-belum-menikah/store/{id}', [SuratBelumMenikahController::class, 'storeSurat'])->name('admin.belum_menikah.storeSurat');
        Route::post('/admin/belum-menikah/tolak/{id}', [SuratBelumMenikahController::class, 'tolak'])->name('admin.belum_menikah.tolak');
        
        
        //surat Sudah Menikah
        Route::get('/admin/surat-sudah-menikah', [SuratSudahMenikahController::class, 'index'])->name('admin.admin-datasurat.keterangan_sudahmenikah');
        Route::get('/admin/surat-sudah-menikah/verifikasi/{id}', [SuratSudahMenikahController::class, 'verifikasi'])->name('admin.sudah_menikah.verifikasi');
        Route::get('/admin/surat-sudah-menikah/buat/{id}', [SuratSudahMenikahController::class, 'buatSurat'])->name('admin.Buatsurat.Suket_sudahmenikah');
        Route::post('/admin/surat-sudah-menikah/store/{id}', [SuratSudahMenikahController::class, 'storeSurat'])->name('admin.sudah_menikah.storeSurat');
        Route::post('/admin/sudah-menikah/tolak/{id}', [SuratSudahMenikahController::class, 'tolak'])->name('admin.sudah_menikah.tolak');


        // Terbitkan Surat
        Route::get('/terbitkan-surat/{id}', [SuratTidakMampuController::class, 'terbitkanSurat'])->name('terbitkan.surat');
    });

    Route::middleware(['role:sekretaris|kades'])->group(function () {
        Route::get('/surat-keluar', [SuratKeluarController::class, 'index'])->name('admin.suratkeluar.index');
        Route::get('/admin/suratkeluar/detail/{id}', [SuratKeluarController::class, 'detail'])->name('admin.suratkeluar.detail');
        Route::get('/suratkeluar/{id}/terima', [SuratKeluarController::class, 'terima'])->name('admin.suratkeluar.terima');
        Route::post('/surat-keluar/{id}/update', [SuratKeluarController::class, 'update'])->name('admin.suratkeluar.update');
        Route::get('/admin/suratkeluar/cetak/{id}', [SuratKeluarController::class, 'cetakSurat'])->name('admin.suratkeluar.cetak');
        Route::get('/admin/suratkeluar/show/{id}', [SuratKeluarController::class, 'show'])->name('admin.suratkeluar.show');
    });

    // Fitur User /surat-tidak-mampu (masyarakat)
    Route::get('/user/surat-tidak-mampu', [SuratTidakMampuController::class, 'User'])->name('User.keterangan_tidak_mampu');
    Route::post('/user/surat-tidak-mampu', [SuratTidakMampuController::class, 'store'])->name('keterangan_tidak_mampu.store');

    //Fitur User /surat-kematian (masyarakat)
    Route::get('/user/surat-kematian', [SuratKematianController::class, 'User'])->name('User.keterangan_kematian');
    Route::get('/user/surat-kematian/create', [SuratKematianController::class, 'create'])->name('user.surat_kematian.create');
    Route::post('/user/surat-kematian', [SuratKematianController::class, 'store'])->name('User.keterangan_kematian.store');

    //Fitur User /surat-BerdomisiliDiri (masyarakat)
    Route::get('/user/berdomisili-diri', [SuratBerdomisiliDiriController::class, 'User'])->name('User.keterangan_berdomisiliDiri');
    Route::get('/user/ajukan-berdomisili-diri', [SuratBerdomisiliDiriController::class, 'create'])->name('User.berdomisili_diri.create');
    Route::post('/user/ajukan-berdomisili-diri', [SuratBerdomisiliDiriController::class, 'store'])->name('User.berdomisili_diri.store');
    
    //Fitur User /surat-Belum Menikah (masyarakat)
    Route::get('/user/belum-menikah', [SuratBelumMenikahController::class, 'User'])->name('User.keterangan_belummenikah');
    Route::get('/user/ajukan-belum-menikah', [SuratBelumMenikahController::class, 'create'])->name('User.belum_menikah.create');
    Route::post('/user/ajukan-belum-menikah', [SuratBelumMenikahController::class, 'store'])->name('User.belum_menikah.store');
    
    //Fitur User /surat-Sudah Menikah (masyarakat)
    Route::get('/user/sudah-menikah', [SuratSudahMenikahController::class, 'User'])->name('User.keterangan_sudahmenikah');
    Route::get('/user/ajukan-sudah-menikah', [SuratSudahMenikahController::class, 'create'])->name('User.sudah_menikah.create');
    Route::post('/user/ajukan-sudah-menikah', [SuratSudahMenikahController::class, 'store'])->name('User.sudah_menikah.store');

    // Halaman surat
    Route::get('/Halamansurat', [HalamansuratController::class, 'Halamansurat'])->name('Halamansurat');
    Route::get('/InformasiSurat', [HalamansuratController::class, 'informasiSurat'])->name('InformasiSurat');

    // Data user 
    Route::get('/users/search', [UserController::class, 'search'])->name('users.search');
    Route::get('/data-user/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/data-user/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/data-user/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    //preview surat
    Route::get('/surat_tidak_mampu/preview/{id}', [SuratTidakMampuController::class, 'previewSurat'])->name('surat_tidak_mampu.preview');

    Route::get('/surat-berdomisili-diri/preview/{id}', [SuratBerdomisiliDiriController::class, 'previewSurat'])->name('berdomisilidiri.preview');

    Route::get('/surat-belum-menikah/preview/{id}', [SuratBelumMenikahController::class, 'previewSurat'])->name('belum_menikah.preview');

    Route::get('/surat-sudah-menikah/preview/{id}', [SuratSudahMenikahController::class, 'previewSurat'])->name('sudah_menikah.preview');

    Route::get('/surat_kematian/download/{id}', [SuratkematianController::class, 'downloadSurat'])->name('surat_kematian.download');

    //download all surat-pdf
    Route::get('/coba-pdf', function () {
        $pdf = Pdf::loadView('pdf.contoh');
        return $pdf->stream('contoh-surat.pdf');
    });

    // USER DOWNLOAD SURAT PER JENIS
    Route::get('/download-surat/tidak-mampu/{id}', [SuratTidakMampuController::class, 'downloadSurat'])->name('download_tidak_mampu');
    Route::get('/download-surat/kematian/{id}', [SuratKematianController::class, 'downloadSurat'])->name('download_kematian');
    Route::get('/download-surat/berdomisilidiri/{id}', [SuratBerdomisiliDiriController::class, 'downloadSurat'])->name('user.berdomisili_diri.download'); 
    Route::get('/download-surat/belummenikah/{id}', [SuratBelumMenikahController::class, 'downloadSurat'])->name('user.belum_menikah.download'); 
    Route::get('/download-surat/sudahmenikah/{id}', [SuratSudahMenikahController::class, 'downloadSurat'])->name('user.sudah_menikah.download'); 

    Route::middleware(['auth'])->group(function () {
        Route::get('/setting', [App\Http\Controllers\UserSettingController::class, 'index'])->name('user.setting');
        Route::post('/setting', [App\Http\Controllers\UserSettingController::class, 'update'])->name('user.setting.update');
    });
});
