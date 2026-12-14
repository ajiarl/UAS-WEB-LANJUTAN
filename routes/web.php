<?php

use App\Http\Controllers\Admin\AdmissionWaveController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MajorController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// Public Landing Page & PPDB Registration
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/daftar', [LandingController::class, 'registerForm'])->name('ppdb.register');
Route::post('/daftar', [LandingController::class, 'storeRegistration'])->name('ppdb.register.store');
Route::get('/bukti-pendaftaran/{registrationNumber}', [LandingController::class, 'receipt'])->name('ppdb.receipt');
Route::get('/cek-status', [LandingController::class, 'checkStatus'])->name('ppdb.status');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Panel (Protected by auth middleware)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pendaftar', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/pendaftar/export-csv', [RegistrationController::class, 'exportCsv'])->name('registrations.export');
    Route::get('/pendaftar/{registration}', [RegistrationController::class, 'show'])->name('registrations.show');
    Route::patch('/pendaftar/{registration}/status', [RegistrationController::class, 'updateStatus'])->name('registrations.status');
    Route::delete('/pendaftar/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');

    Route::resource('jurusan', MajorController::class)
        ->names('majors')
        ->parameters(['jurusan' => 'major'])
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('gelombang', AdmissionWaveController::class)
        ->names('waves')
        ->parameters(['gelombang' => 'wave'])
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('pengumuman', AnnouncementController::class)
        ->names('announcements')
        ->parameters(['pengumuman' => 'announcement'])
        ->only(['index', 'store', 'update', 'destroy']);

    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
});
