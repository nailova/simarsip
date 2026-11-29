<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SptController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\DisposisiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LandingController;


// =====================================================
// LANDING PAGE
// =====================================================

// Halaman utama website
Route::get('/', [LandingController::class, 'index'])
    ->name('landing');


// =====================================================
// DASHBOARD COUNT
// =====================================================
//
// Endpoint ini digunakan oleh landing page untuk mengambil:
// - Surat Masuk
// - Surat Keluar
// - SPT
// - Arsip
//
// Data dihitung oleh Laravel di server.
//

Route::get('/dashboard/counts', [LandingController::class, 'counts'])
    ->name('dashboard.counts');


// =====================================================
// LOGIN
// =====================================================

// Halaman Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');


// =====================================================
// PROSES LOGIN
// =====================================================

Route::post('/login', function () {

    // ============================
    // VALIDASI CAPTCHA
    // ============================

    $captcha = request('g-recaptcha-response');

    if (!$captcha) {
        return back()
            ->withInput(request()->only('email', 'remember'))
            ->with(
                'error',
                'Silakan centang CAPTCHA terlebih dahulu.'
            );
    }


    // ============================
    // VERIFIKASI GOOGLE reCAPTCHA
    // ============================

    $response = Http::asForm()->post(
        'https://www.google.com/recaptcha/api/siteverify',
        [
            'secret'   => env('RECAPTCHA_SECRET_KEY'),
            'response' => $captcha,
            'remoteip' => request()->ip(),
        ]
    );


    if (!$response->json('success')) {
        return back()
            ->withInput(request()->only('email', 'remember'))
            ->with(
                'error',
                'Verifikasi CAPTCHA gagal. Silakan coba lagi.'
            );
    }


    // ============================
    // PROSES LOGIN
    // ============================

    $login = request('email');
    $password = request('password');

    $field = filter_var(
        $login,
        FILTER_VALIDATE_EMAIL
    ) ? 'email' : 'username';


    if (Auth::attempt([
        $field => $login,
        'password' => $password,
    ])) {

        // Regenerate session setelah login
        request()->session()->regenerate();

        // Masuk ke dashboard
        return redirect()->route('dashboard', [
            'login' => 'success'
        ]);
    }


    // ============================
    // LOGIN GAGAL
    // ============================

    return back()
        ->withInput(
            request()->only('email', 'remember')
        )
        ->with(
            'error',
            'Username/email atau password salah.'
        );

})->middleware('throttle:5,1')->name('login.submit');


// =====================================================
// HALAMAN YANG WAJIB LOGIN
// =====================================================

Route::middleware('auth')->group(function () {


    // =================================================
    // DASHBOARD
    // =================================================

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');


    // =================================================
    // SURAT MASUK
    // =================================================

    Route::resource(
        'surat-masuk',
        SuratMasukController::class
    );


    // Form disposisi
    Route::get(
    '/surat-masuk/{suratMasuk}/disposisi',
    [DisposisiController::class, 'create']
)->name('surat-masuk.disposisi-form');


    // Simpan disposisi
    Route::post(
    '/surat-masuk/{suratMasuk}/disposisi',
    [DisposisiController::class, 'store']
)->name('surat-masuk.disposisi');


    // Kirim surat ke pimpinan
    Route::post(
        '/surat-masuk/{suratMasuk}/kirim-pimpinan',
        [SuratMasukController::class, 'kirimKePimpinan']
    )->name('surat-masuk.kirim-pimpinan');


    // Halaman arahan pimpinan
    Route::get(
        '/surat-masuk/{suratMasuk}/arahan',
        [SuratMasukController::class, 'arahan']
    )->name('surat-masuk.arahan');


    // Simpan arahan pimpinan
    Route::post(
        '/surat-masuk/{suratMasuk}/arahan',
        [SuratMasukController::class, 'simpanArahan']
    )->name('surat-masuk.simpan-arahan');


    // Arsip surat masuk
    Route::patch(
        '/surat-masuk/{suratMasuk}/arsip',
        [SuratMasukController::class, 'arsip']
    )->name('surat-masuk.arsip');


    // =================================================
    // DISPOSISI
    // =================================================

    Route::get(
        '/disposisi',
        [DisposisiController::class, 'index']
    )->name('disposisi.index');


    Route::get(
        '/disposisi/{disposisi}',
        [DisposisiController::class, 'show']
    )->name('disposisi.show');


    Route::patch(
        '/disposisi/{disposisi}',
        [DisposisiController::class, 'update']
    )->name('disposisi.update');


    Route::patch(
        '/disposisi/{disposisi}/proses',
        [SuratMasukController::class, 'prosesDisposisi']
    )->name('disposisi.proses');


    Route::patch(
        '/disposisi/{disposisi}/selesai',
        [SuratMasukController::class, 'selesaiDisposisi']
    )->name('disposisi.selesai');


    Route::post(
        '/disposisi/{disposisi}/kirim-ke-bidang',
        [DisposisiController::class, 'kirimKeBidang']
    )->name('disposisi.kirim-ke-bidang');


    // =================================================
    // ARSIP
    // =================================================

    Route::resource(
        'arsip',
        ArsipController::class
    )->only([
        'index',
        'store',
        'destroy'
    ]);


    // =================================================
    // SURAT KELUAR
    // =================================================

    Route::get(
        '/surat-keluar/{surat_keluar}/download',
        [SuratKeluarController::class, 'download']
    )->name('surat-keluar.download');

Route::get(
    '/surat-keluar/{surat_keluar}/template',
    [SuratKeluarController::class, 'template']
)->name('surat-keluar.template');
    Route::resource(
        'surat-keluar',
        SuratKeluarController::class
    );


    // =================================================
    // SPT
    // =================================================

    Route::resource(
        'spt',
        SptController::class
    );


    // Arsip SPT
    Route::patch(
        '/spt/{spt}/archive',
        [SptController::class, 'archive']
    )->name('spt.archive');


    // Download SPT
    Route::get(
        '/spt/{spt}/download',
        [SptController::class, 'download']
    )->name('spt.download');


    // =================================================
    // LAPORAN
    // =================================================

    Route::get(
        '/laporan',
        [LaporanController::class, 'index']
    )->name('laporan.index');


    Route::get(
        '/laporan/export-pdf',
        [LaporanController::class, 'exportPdf']
    )->name('laporan.export-pdf');


    Route::get(
        '/laporan/export-excel',
        [LaporanController::class, 'exportExcel']
    )->name('laporan.export-excel');


    // =================================================
    // PEGAWAI
    // =================================================

    Route::get(
        '/pegawai',
        [PegawaiController::class, 'index']
    )->name('pegawai.index');


    Route::post(
        '/pegawai',
        [PegawaiController::class, 'store']
    )->name('pegawai.store');


    // =================================================
    // MANAJEMEN PENGGUNA
    // =================================================

    Route::get(
        '/manajemen-pengguna',
        [UserController::class, 'index']
    )->name('users.index');


    Route::get(
        '/manajemen-pengguna/create',
        [UserController::class, 'create']
    )->name('users.create');


    Route::post(
        '/manajemen-pengguna',
        [UserController::class, 'store']
    )->name('users.store');


    Route::get(
        '/manajemen-pengguna/{user}/edit',
        [UserController::class, 'edit']
    )->name('users.edit');


    Route::put(
        '/manajemen-pengguna/{user}',
        [UserController::class, 'update']
    )->name('users.update');


    Route::delete(
        '/manajemen-pengguna/{user}',
        [UserController::class, 'destroy']
    )->name('users.destroy');


    // =================================================
    // PENGATURAN
    // =================================================

    Route::get(
        '/pengaturan',
        [PengaturanController::class, 'index']
    )->name('pengaturan.index');


    Route::post(
        '/pengaturan/profil',
        [PengaturanController::class, 'updateProfil']
    )->name('pengaturan.profil');


    Route::post(
        '/pengaturan/password',
        [PengaturanController::class, 'updatePassword']
    )->name('pengaturan.password');


    Route::post(
        '/pengaturan/notifikasi',
        [PengaturanController::class, 'updateNotifikasi']
    )->name('pengaturan.notifikasi.update');

});

Route::post(
    '/surat-keluar/{surat_keluar}/archive',
    [SuratKeluarController::class, 'archive']
)->name('surat-keluar.archive');
// =====================================================
// LOGOUT
// =====================================================

Route::post('/logout', function () {

    Auth::logout();

    request()->session()->invalidate();

    request()->session()->regenerateToken();

    // Setelah logout kembali ke LANDING PAGE
    return redirect()->route('landing');

})->name('logout');
