<?php

use App\Http\Controllers\Dokter\DokterRekamMedisController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- Import Controllers ---
use App\Http\Controllers\Site\SiteController; 
use App\Http\Controllers\HomeController;

// Admin Controllers
use App\Http\Controllers\Admin\JenisHewanController;
use App\Http\Controllers\Admin\DataPemilikController;
use App\Http\Controllers\Admin\RasHewanController;
use App\Http\Controllers\Admin\DataPetController;
use App\Http\Controllers\Admin\DataKategoriController; 
use App\Http\Controllers\Admin\DataKategoriKlinisController;
use App\Http\Controllers\Admin\DataKodeTindakanTerapiController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ManagementRoleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TemuDokterController;
use App\Http\Controllers\Admin\RekamMedisController;
use App\Http\Controllers\Admin\DataTindakanController;
use App\Http\Controllers\Admin\AdminProfileController;

// Role Lain Controllers
use App\Http\Controllers\Pemilik\PemilikController;
use App\Http\Controllers\Pemilik\PemilikPetController;
use App\Http\Controllers\Pemilik\PemilikRekamMedisController;
use App\Http\Controllers\Dokter\DokterController;
use App\Http\Controllers\Dokter\DokterProfileController;
use App\Http\Controllers\Perawat\PerawatController;
use App\Http\Controllers\Resepsionis\ResepsionisController;
use App\Http\Controllers\Pemilik\PemilikProfileController;
use App\Http\Controllers\Perawat\PerawatProfileController;
use App\Http\Controllers\Resepsionis\ResepsionisProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// LANDING PAGE ROUTES
Route::get('/cek-koneksi', [SiteController::class, 'cekKoneksi'])->name('site.cek-koneksi');
Route::get('/', [SiteController::class, 'index'])->name('site.home'); 
Route::get('/home', [SiteController::class, 'index'])->name('site.home');
Route::get('/layanan', [SiteController::class, 'layanan'])->name('site.layanan');
Route::get('/struktur', [SiteController::class, 'struktur'])->name('site.struktur');
Route::get('/visi', [SiteController::class, 'visi'])->name('site.visi');

// AUTHENTICATION
Auth::routes();

// ====================================================
// ROLE: ADMIN
// ====================================================
Route::prefix('admin')->middleware(['auth', 'isAdministrator'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // --- MASTER DATA RESOURCES ---
    
    // ['as' => 'admin'] otomatis memberi nama: admin.jenis_hewan.index, dst.
    Route::resource('jenis_hewan', JenisHewanController::class, ['as' => 'admin']);
    Route::resource('data_pemilik', DataPemilikController::class, ['as' => 'admin']);
    Route::resource('ras_hewan', RasHewanController::class, ['as' => 'admin']);
    Route::resource('data_pet', DataPetController::class, ['as' => 'admin']);
    Route::resource('data_kategori', DataKategoriController::class, ['as' => 'admin']);
    Route::resource('management_role', ManagementRoleController::class, ['as' => 'admin']);

    // --- DATA KATEGORI KLINIS ---
    Route::resource('data_kategori_klinis', DataKategoriKlinisController::class)->names([
        'index'   => 'admin.kategori_klinis.index',
        'create'  => 'admin.kategori_klinis.create',
        'store'   => 'admin.kategori_klinis.store',
        'edit'    => 'admin.kategori_klinis.edit',
        'update'  => 'admin.kategori_klinis.update',
        'destroy' => 'admin.kategori_klinis.destroy',
    ]);

    // --- DATA KODE TINDAKAN TERAPI ---
    Route::resource('data_kode_tindakan_terapi', DataKodeTindakanTerapiController::class)->names([
        'index'   => 'admin.kode_tindakan_terapi.index',
        'create'  => 'admin.kode_tindakan_terapi.create',
        'store'   => 'admin.kode_tindakan_terapi.store',
        'edit'    => 'admin.kode_tindakan_terapi.edit',
        'update'  => 'admin.kode_tindakan_terapi.update',
        'destroy' => 'admin.kode_tindakan_terapi.destroy',
    ]);

    // --- DATA USER ---
    Route::resource('data_user', UserController::class)->names([
        'index'   => 'admin.data_user.index',
        'create'  => 'admin.data_user.create',
        'store'   => 'admin.data_user.store',
        'edit'    => 'admin.data_user.edit',
        'update'  => 'admin.data_user.update',
        'destroy' => 'admin.data_user.destroy',
    ]);
    
    // Reset Password User
    Route::put('/data_user/{id}/reset', [UserController::class, 'resetPassword'])->name('admin.data_user.reset');

    // --- TRANSAKSIONAL RESOURCES (FIXED) ---
    // Menambahkan ['as' => 'admin'] agar namanya menjadi admin.temu_dokter.index, dll.
    Route::resource('temu_dokter', TemuDokterController::class, ['as' => 'admin']);
    Route::resource('rekam_medis', RekamMedisController::class, ['as' => 'admin']);
    Route::resource('data_tindakan', DataTindakanController::class, ['as' => 'admin']);

    Route::get('/profile', [AdminProfileController::class, 'index'])->name('admin.profile');
    Route::put('/profile/update', [AdminProfileController::class, 'update'])->name('admin.profile.update');
    Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('admin.profile.password');

});


// ====================================================
// ROLE: DOKTER
// ====================================================
Route::prefix('dokter')->middleware(['auth', 'isDokter'])->group(function () {
    
    // 1. Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Dokter\DokterController::class, 'index'])->name('dokter.dashboard');
    
    // 2. Rekam Medis (CRUD Lengkap)
    Route::get('/rekam-medis', [\App\Http\Controllers\Dokter\DokterRekamMedisController::class, 'index'])->name('dokter.rekam_medis.index');
    Route::delete('/rekam_medis/{id}', [DokterRekamMedisController::class, 'destroy'])->name('dokter.rekam_medis.destroy');

    // [TAMBAHAN BARU] Route untuk Form Periksa & Simpan
    Route::get('/rekam-medis/create', [\App\Http\Controllers\Dokter\DokterRekamMedisController::class, 'create'])->name('dokter.rekam_medis.create');
    Route::post('/rekam-medis', [\App\Http\Controllers\Dokter\DokterRekamMedisController::class, 'store'])->name('dokter.rekam_medis.store');
    
    // Route Edit & Update
    Route::get('/rekam-medis/{id}/edit', [\App\Http\Controllers\Dokter\DokterRekamMedisController::class, 'edit'])->name('dokter.rekam_medis.edit');
    Route::put('/rekam-medis/{id}', [\App\Http\Controllers\Dokter\DokterRekamMedisController::class, 'update'])->name('dokter.rekam_medis.update');

    Route::get('/profile', [DokterProfileController::class, 'index'])->name('dokter.profile');
    Route::put('/profile/update', [DokterProfileController::class, 'update'])->name('dokter.profile.update');
    Route::put('/profile/password', [DokterProfileController::class, 'updatePassword'])->name('dokter.profile.password');

});

// ====================================================
// ROLE: PERAWAT
// ====================================================
Route::prefix('perawat')->middleware(['auth', 'isPerawat'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Perawat\PerawatController::class, 'index'])->name('perawat.dashboard');

    // CRUD Rekam Medis
    // URL di browser: /perawat/rekam-medis (Pakai strip, biar rapi)
    // Nama Route: perawat.rekam_medis.index (Pakai underscore, biar cocok sama View)
    Route::resource('rekam-medis', \App\Http\Controllers\Perawat\PerawatRekamMedisController::class)
        ->names([
            'index'   => 'perawat.rekam_medis.index',
            'create'  => 'perawat.rekam_medis.create',
            'store'   => 'perawat.rekam_medis.store',
            'edit'    => 'perawat.rekam_medis.edit',
            'update'  => 'perawat.rekam_medis.update',
            'destroy' => 'perawat.rekam_medis.destroy',
            
        ])
        ->parameters([
            'rekam-medis' => 'id' // Agar parameter di controller cukup panggil $id
        ]);

    Route::get('/profile', [PerawatProfileController::class, 'index'])->name('perawat.profile');
    Route::put('/profile/update', [PerawatProfileController::class, 'update'])->name('perawat.profile.update');
    Route::put('/profile/password', [PerawatProfileController::class, 'updatePassword'])->name('perawat.profile.password');

});


// ====================================================
// ROLE: RESEPSIONIS
// ====================================================
Route::prefix('resepsionis')->middleware(['auth', 'isResepsionis'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Resepsionis\ResepsionisController::class, 'index'])->name('resepsionis.dashboard');
    Route::resource('temu_dokter', \App\Http\Controllers\Resepsionis\ResepsionisTemuDokterController::class, [
        'as' => 'resepsionis' 
    ]); 
    Route::resource('data_pemilik', \App\Http\Controllers\Resepsionis\ResepsionisPemilikController::class, [
        'as' => 'resepsionis'
    ]);
    Route::resource('data_pet', \App\Http\Controllers\Resepsionis\ResepsionisPetController::class, [
        'as' => 'resepsionis'
    ]);

    Route::get('/profile', [ResepsionisProfileController::class, 'index'])->name('resepsionis.profile');
    Route::put('/profile/update', [ResepsionisProfileController::class, 'update'])->name('resepsionis.profile.update');
    Route::put('/profile/password', [ResepsionisProfileController::class, 'updatePassword'])->name('resepsionis.profile.password');

});



// ====================================================
// ROLE: PEMILIK
// ====================================================
Route::middleware(['auth', 'isPemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    
    // Dashboard Utama Pemilik
    Route::get('dashboard', [PemilikController::class, 'index'])->name('dashboard');
    
    // Data Hewan Pasien Milik Sendiri
    Route::get('data_pet', [PemilikPetController::class, 'index'])->name('data_pet.index');
    Route::get('data_pet/{idpet}', [PemilikPetController::class, 'show'])->name('data_pet.show');
    
    // Rute Rekam Medis
    Route::get('rekam_medis', [PemilikRekamMedisController::class, 'index'])->name('rekam_medis.index');

    // --- PROFILE PEMILIK ---
    // Cukup tulis 'profile' saja, otomatis jadi 'pemilik.profile' karena grup
    Route::get('/profile', [PemilikProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [PemilikProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [PemilikProfileController::class, 'updatePassword'])->name('profile.password');
});