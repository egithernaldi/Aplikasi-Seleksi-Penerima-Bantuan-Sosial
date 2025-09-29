<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\KandidatController;
use App\Http\Controllers\KorongController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\MAUTController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PenerimaBantuanController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PeriodeKriteriaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SAWController;
use App\Http\Controllers\SubKriteriaController;
use App\Http\Controllers\TOPSISController;
use App\Http\Controllers\WargaController;
use Illuminate\Support\Facades\Route;

// Gambar
Route::get('images/private/{folder}/{filename}', function ($folder, $filename) {
    $path = storage_path('app/private/images/' . $folder . '/' . $filename);

    if (!file_exists($path)) {
        abort(500);
    }

    $file = file_get_contents($path);
    $type = mime_content_type($path);

    return response($file)->header('Content-Type', $type);
})->name('show-image');

// Route untuk halaman utama
Route::get('/', function () {
    return view('Auth.login');
});
Route::fallback(function () {
    return view('errors.404')->with('notFound', true);
});

// Route::get('/dashboard1', function () {
//     return view('content.layouts.app');
// });

// Routes untuk autentikasi
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login-action', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // halaman awal
    Route::get('/dashboard', [MainController::class, 'index'])->name('dashboard');

    // Halaman Manajemen Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile-index')->middleware('role:Sekretaris Nagari');
    Route::get('/profile-create', [ProfileController::class, 'create'])->name('profile-create')->middleware('role:Sekretaris Nagari');
    Route::post('/profile-store', [ProfileController::class, 'store'])->name('profile-store')->middleware('role:Sekretaris Nagari');
    Route::get('/profile-delete/{id}', [ProfileController::class, 'destroy'])->name('profile-delete')->middleware('role:Sekretaris Nagari');
    Route::get('/profile-edit/{id}', [ProfileController::class, 'edit'])->name('profile-edit')->middleware('role:Sekretaris Nagari');
    Route::put('/profile-update/{id}', [ProfileController::class, 'update'])->name('profile-update');
    Route::get('/profile-edit', [ProfileController::class, 'editprofile'])->name('profile-editprofile');
    Route::post('/theme/update', [ProfileController::class, 'tema'])->name('theme.update');

    // Halaman Korong
    Route::get('korong', [KorongController::class, 'index'])->name('korong-index')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::get('korong-create', [KorongController::class, 'create'])->name('korong-create')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::post('korong-store', [KorongController::class, 'store'])->name('korong-store')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::get('korong-delete/{id}', [KorongController::class, 'destroy'])->name('korong-delete')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::get('korong-edit/{id}', [KorongController::class, 'edit'])->name('korong-edit')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::put('korong-update/{id}', [KorongController::class, 'update'])->name('korong-update')->middleware('role:Sekretaris Nagari,Wali Nagari');

    // Halaman Data Warga
    Route::get('/warga', [WargaController::class, 'index'])->name('warga-index');
    Route::get('/warga-korong', [WargaController::class, 'index-korong'])->name('warga-index-korong');
    Route::get('/warga-create', [WargaController::class, 'create'])->name('warga-create')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::post('/warga-store', [WargaController::class, 'store'])->name('warga-store')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::get('/warga-delete/{nik}', [WargaController::class, 'destroy'])->name('warga-delete')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::get('/warga-edit/{nik}', [WargaController::class, 'edit'])->name('warga-edit')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::post('/warga-update/{nik}', [WargaController::class, 'update'])->name('warga-update')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::get('/warga-export', [WargaController::class, 'export'])->name('warga-export')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::post('/warga-import', [WargaController::class, 'import'])->name('warga-import')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::get('/warga-show/{nik}', [WargaController::class, 'show'])->name('warga-show');
    Route::get('/warga-keluarga/{nik}', [WargaController::class, 'keluarga'])->name('warga-keluarga');

    // Halaman Data Bantuan
    Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan-index')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::get('/bantuan-create', [BantuanController::class, 'create'])->name('bantuan-create')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::post('/bantuan-store', [BantuanController::class, 'store'])->name('bantuan-store')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::get('/bantuan-delete/{id}', [BantuanController::class, 'destroy'])->name('bantuan-delete')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::get('/bantuan-edit/{id}', [BantuanController::class, 'edit'])->name('bantuan-edit')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::put('/bantuan-update/{id}', [BantuanController::class, 'update'])->name('bantuan-update')->middleware('role:Sekretaris Nagari,Wali Nagari');

    // Halaman Data Periode
    Route::get('/periode', [PeriodeController::class, 'index'])->name('periode-index')->middleware('role:Sekretaris Nagari,Wali Nagari,Kasi Kesejahteraan');
    Route::get('/periode-create', [PeriodeController::class, 'create'])->name('periode-create')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::post('/periode-store', [PeriodeController::class, 'store'])->name('periode-store')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::get('/periode-delete/{id}', [PeriodeController::class, 'destroy'])->name('periode-delete')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::get('/periode-edit/{id}', [PeriodeController::class, 'edit'])->name('periode-edit')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::put('/periode-update/{id}', [PeriodeController::class, 'update'])->name('periode-update')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::get('/notifikasi/{id}', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');

    // Halaman Data Periode Kriteria
    Route::get('/periode-kriteria/{id}', [PeriodeKriteriaController::class, 'show'])->name('periode-kriteria')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');
    Route::post('/periode-kriteria-store', [PeriodeKriteriaController::class, 'store'])->name('periode-kriteria-store')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');

    // Halaman Data Kriteria
    Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria-index')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');
    Route::get('/kriteria-create', [KriteriaController::class, 'create'])->name('kriteria-create')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');
    Route::post('/kriteria-store', [KriteriaController::class, 'store'])->name('kriteria-store')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');
    Route::get('/kriteria-delete/{id}', [KriteriaController::class, 'destroy'])->name('kriteria-delete')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');
    Route::get('/kriteria-edit/{id}', [KriteriaController::class, 'edit'])->name('kriteria-edit')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');
    Route::put('/kriteria-update/{id}', [KriteriaController::class, 'update'])->name('kriteria-update')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');
    Route::get('/kriteria-show/{id}', [KriteriaController::class, 'show'])->name('kriteria-show')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');

    // Halaman Data SubKriteria
    Route::get('/subkriteria', [SubKriteriaController::class, 'index'])->name('subkriteria-index')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');
    Route::get('/subkriteria-create', [SubKriteriaController::class, 'create'])->name('subkriteria-create')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');
    Route::post('/subkriteria-store', [SubKriteriaController::class, 'store'])->name('subkriteria-store')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');
    Route::get('/subkriteria-delete/{id}', [SubKriteriaController::class, 'destroy'])->name('subkriteria-delete')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');
    Route::get('/subkriteria-edit/{id}', [SubKriteriaController::class, 'edit'])->name('subkriteria-edit')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');
    Route::post('/subkriteria-update/{id}', [SubKriteriaController::class, 'update'])->name('subkriteria-update')->middleware('role:Sekretaris Nagari,Kasi Kesejahteraan');

    // Halaman Data Kandidat
    Route::get('/kandidat', [KandidatController::class, 'index'])->name('kandidat-index')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::get('/kandidat-create', [KandidatController::class, 'create'])->name('kandidat-create')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::post('/kandidat-store', [KandidatController::class, 'store'])->name('kandidat-store')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::get('/kandidat-show/{id}', [KandidatController::class, 'show'])->name('kandidat-show')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::get('/kandidat-detail/{id}', [KandidatController::class, 'detail'])->name('kandidat-detail')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::post('/kandidat-status', [KandidatController::class, 'status'])->name('kandidat-status')->middleware('role:Wali Nagari');

    // Halaman Penilaian
    Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian-index')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::get('/penilaian-create', [PenilaianController::class, 'create'])->name('penilaian-create')->middleware('role:Sekretaris Nagari,Wali Korong');
    Route::post('/penilaian-store', [PenilaianController::class, 'store'])->name('penilaian-store')->middleware('role:Sekretaris Nagari,Wali Korong');
    Route::get('/penilaian-show/{id}', [PenilaianController::class, 'show'])->name('penilaian-show')->middleware('role:Sekretaris Nagari,Wali Nagari,Wali Korong');
    Route::get('/penilaian-show/{id_periode}/{id_korong}', [PenilaianController::class, 'edit'])->name('penilaian-edit')->middleware('role:Sekretaris Nagari,Wali Korong');
    Route::put('/penilaian/update', [PenilaianController::class, 'update'])->name('penilaian-update')->middleware('role:Sekretaris Nagari,Wali Korong');
    Route::get('/penilaian-lihat/{id}', [PenilaianController::class, 'show'])->name('penilaian-lihat')->middleware('role:Sekretaris Nagari,Wali Korong,Wali Nagari');
    Route::get('/penilaian-lihat/{id_periode}/{id_korong}', [PenilaianController::class, 'lihat'])->name('penilaian-lihat')->middleware('role:Sekretaris Nagari,Wali Korong,Wali Nagari');

    // Halaman Hasil SAW
    Route::get('/saw', [SAWController::class, 'index'])->name('saw-index');
    Route::get('/saw-show/{id}', [SAWController::class, 'show'])->name('saw-show');
    Route::post('/saw-save', [SAWController::class, 'save'])->name('saw-save')->middleware('role:Sekretaris Nagari,Wali Korong');
    Route::get('/saw-cetak', [SAWController::class, 'cetak'])->name('saw-cetak');

    // Halaman Hasil Topsis
    Route::get('/topsis', [TOPSISController::class, 'index'])->name('topsis-index');
    Route::get('/topsis-show/{id}', [TOPSISController::class, 'show'])->name('topsis-show');
    Route::post('/topsis-save', [TOPSISController::class, 'save'])->name('topsis-save')->middleware('role:Sekretaris Nagari,Wali Korong');
    Route::get('/topsis-cetak', [TOPSISController::class, 'cetak'])->name('topsis-cetak');

    // Halaman Hasil MAUT
    Route::get('/maut', [MAUTController::class, 'index'])->name('maut-index');
    Route::get('/maut-show/{id}', [MAUTController::class, 'show'])->name('maut-show');
    Route::post('/maut-save', [MAUTController::class, 'save'])->name('maut-save')->middleware('role:Sekretaris Nagari,Wali Korong');
    Route::get('/maut-cetak', [MAUTController::class, 'cetak'])->name('maut-cetak');

    // Halaman Penerima Bantuan
    Route::get('/penerima-bantuan', [PenerimaBantuanController::class, 'index'])->name('penerima-bantuan-index');
    Route::get('/penerima-bantuan/{id}', [PenerimaBantuanController::class, 'show'])->name('penerima-bantuan-show');
    Route::post('/penerima-bantuan-save', [PenerimaBantuanController::class, 'save'])->name('penerima-bantuan-save')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::get('/penerima-bantuan-cetak', [PenerimaBantuanController::class, 'cetak'])->name('penerima-bantuan-cetak');
    // Route untuk cek no surat

    Route::post('/check-no-surat', [PenerimaBantuanController::class, 'checkNoSurat'])->name('check-no-surat');
    Route::post('/update-no-surat', [PenerimaBantuanController::class, 'updateNoSurat'])->name('update-no-surat')->middleware('role:Sekretaris Nagari,Wali Nagari');
    Route::post('/update-multiple-no-surat', [PenerimaBantuanController::class, 'updateMultipleNoSurat'])->name('update-multiple-no-surat')->middleware('role:Sekretaris Nagari,Wali Nagari');
});
