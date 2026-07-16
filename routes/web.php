<?php

use App\Http\Controllers\ProfileController;
use App\Models\Mahasiswa;
use App\Models\Nilai;
use App\Models\ProgramStudi;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $totalProdi = ProgramStudi::count();
    $totalMahasiswa = Mahasiswa::count();
    $totalNilai = Nilai::count();
    $mahasiswas = Mahasiswa::with('programStudi')->latest()->take(5)->get();

    return view('dashboard', compact('totalProdi', 'totalMahasiswa', 'totalNilai', 'mahasiswas'));
})->middleware(['auth', 'verified'])->name('dashboard');

use App\Http\Controllers\ProgramStudiController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\NilaiController;

Route::middleware('auth')->group(function () {
    Route::resource('prodi', ProgramStudiController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('nilai', NilaiController::class);
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
