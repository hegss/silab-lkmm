<?php

use App\Livewire\Jadwal\PraktikumIndex;
use App\Livewire\Lab\DamageReportIndex;
use App\Livewire\Lab\LabIndex;
use App\Livewire\Lab\LabManager;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware(['auth', 'role:admin,asisten'])->group(function () {
    Route::get('/lab/ruangan', LabIndex::class)->name('lab.index');
    Route::get('/lab/denah-pc', LabManager::class)->name('lab.denah');
    Route::get('/lab/laporan-kerusakan', DamageReportIndex::class)->name('lab.laporan-kerusakan');
    Route::get('/jadwal/praktikum', PraktikumIndex::class)->name('jadwal.praktikum');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
