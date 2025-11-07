<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudiLanjutController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\SettingsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\TataUsahaController;

Route::get('/search-dosen', [DosenController::class, 'search'])->name('search-dosen');
Route::get('/search-tata-usaha', [TataUsahaController::class, 'search']);
Route::get('/studi_lanjut/data', [StudiLanjutController::class, 'getData'])->name('studi_lanjut.data');
Route::post('/dosen/import', [App\Http\Controllers\DosenController::class, 'import'])->name('dosen.import');

Route::get('/studi_lanjut/by-tahun/{tahun}', [StudiLanjutController::class, 'getByTahun']);
Route::get('/dosen/export', [DosenController::class, 'export'])->name('dosen.export');

Route::put('/dosen/{id}', [DosenController::class, 'update'])->name('dosen.update');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/tata_usaha', [TataUsahaController::class, 'index'])->name('tata_usaha.index');
Route::get('/tata_usaha/create', [TataUsahaController::class, 'create'])->name('tata_usaha.create');
Route::post('/tata_usaha', [TataUsahaController::class, 'store'])->name('tata_usaha.store');
Route::get('/tata_usaha/{id}/edit', [TataUsahaController::class, 'edit'])->name('tata_usaha.edit');
Route::put('/tata_usaha/{id}', [TataUsahaController::class, 'update'])->name('tata_usaha.update');
Route::delete('/tata_usaha/{id}', [TataUsahaController::class, 'destroy'])->name('tata_usaha.destroy');

Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
Route::get('/dosen/create', [DosenController::class, 'create'])->name('dosen.create');
Route::post('/dosen', [DosenController::class, 'store'])->name('dosen.store');
Route::get('/dosen/{id}/edit', [DosenController::class, 'edit'])->name('dosen.edit');
Route::put('/dosen/{id}', [DosenController::class, 'update'])->name('dosen.update');
Route::delete('/dosen/{id}', [DosenController::class, 'destroy'])->name('dosen.destroy'); // 🟢 tambahkan ini!
Route::get('/dosen/{jurusan}', [DosenController::class, 'show'])->name('dosen.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});



// Semua route yang butuh login masuk ke middleware auth
Route::middleware(['auth'])->group(function() {

    // Dashboard route menggunakan controller yang mengirim data ke view
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Studi Lanjut
    Route::get('/studi_lanjut', [StudiLanjutController::class, 'index'])->name('studi_lanjut.index');

    // Profil & Pengaturan
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings/updatePassword', [SettingsController::class, 'updatePassword'])->name('settings.updatePassword');
    Route::post('/settings/updateRole/{user}', [SettingsController::class, 'updateRole'])->name('settings.updateRole');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// Login & Register route tanpa middleware auth
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Route untuk download file Studi Lanjut
Route::get('studi_lanjut/{id}/download/{type}', [StudiLanjutController::class, 'download'])
    ->name('studi_lanjut.download');

// Redirect halaman utama ke halaman studi lanjut
Route::get('/', function () {
    return redirect('/studi_lanjut');
});

// Resource route untuk Studi Lanjut
Route::resource('studi_lanjut', StudiLanjutController::class);

Route::get('/studi-lanjut/calendar', [StudiLanjutController::class, 'calendar'])->name('studi_lanjut.calendar');

Route::get('/studi-lanjut/{id}/download-surat', [App\Http\Controllers\StudiLanjutController::class, 'downloadSurat'])
    ->name('studi_lanjut.downloadSurat');

    Route::get('/studi-lanjut/jurusan', function () {
    return view('studi_lanjut.jurusan');
})->name('studi_lanjut.jurusan.index');

Route::get('/studi-lanjut/jurusan/{slug}', [App\Http\Controllers\StudiLanjutController::class, 'byJurusan'])
    ->name('studi_lanjut.jurusan');

    Route::get('/dosen/by-jabatan/{jabatan}', [DosenController::class, 'getByJabatan'])->name('dosen.byJabatan');

    Route::get('/api/studi-lanjut-aktif', [DashboardController::class, 'getStudiLanjutAktif']);
