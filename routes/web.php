<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/klinik', function () {
    return 'Sistem Informasi Klinik';
});

Route::resource('pasien', PatientController::class);
Route::get('/pasien/{id}', [PatientController::class, 'show']);

Route::resource('dokter', DoctorController::class);
Route::resource('poli', PoliController::class);

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/tentang', function () {
    return 'Sistem Informasi Klinik Dikembangkan menggunakan Laravel';
});

Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal.index');
Route::get('/jadwal/{hari}', [ScheduleController::class, 'show']);