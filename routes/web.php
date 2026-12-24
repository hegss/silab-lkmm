<?php

use App\Livewire\Jadwal\AbsensiIndex;
use App\Livewire\Jadwal\KlaimPiketIndex;
use App\Livewire\Jadwal\PiketIndex;
use App\Livewire\Jadwal\PraktikumIndex;
use App\Livewire\Lab\DamageReportIndex;
use App\Livewire\Lab\LabIndex;
use App\Livewire\Lab\LabManager;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware(['auth', 'role:admin,asisten'])->group(function () {
    // Route Manajemen Lab & Inventory
    Route::get('/lab/ruangan', LabIndex::class)->name('lab.index');
    Route::get('/lab/denah-pc', LabManager::class)->name('lab.denah');
    Route::get('/lab/laporan-kerusakan', DamageReportIndex::class)->name('lab.laporan-kerusakan');

    // Route Jadwal Praktikum & Absensi
    Route::get('/jadwal/praktikum', PraktikumIndex::class)->name('jadwal.praktikum');
    Route::get('/jadwal/absensi', AbsensiIndex::class)->name('jadwal.absensi');
    Route::get('/jadwal/piket', PiketIndex::class)->name('jadwal.piket');
    Route::get('/jadwal/klaim-piket', KlaimPiketIndex::class)->name('jadwal.klaim-piket');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
