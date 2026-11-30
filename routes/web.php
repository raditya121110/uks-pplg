<?php

use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;
use App\Models\Siswa;
use App\Models\Obat;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $totalSiswa = Siswa::count();
    $totalObat = Obat::count();
    $totalKunjungan = Kunjungan::count();
    $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', today())->count();
    $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])->latest('tanggal_kunjungan')->take(5)->get();

    return view('dashboard', compact('totalSiswa', 'totalObat', 'totalKunjungan', 'kunjunganHariIni', 'kunjunganTerbaru'));
})->name('dashboard');

Route::resource('siswa', SiswaController::class);
Route::resource('obat', ObatController::class);

Route::get('/kunjungan/export-excel', [KunjunganController::class, 'exportExcel'])->name('kunjungan.excel');
Route::get('/kunjungan/export-pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.pdf');
Route::resource('kunjungan', KunjunganController::class);
$kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])
    ->latest('tanggal_kunjungan')
    ->latest()
    ->get(); 