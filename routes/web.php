<?php

use Illuminate\Support\Facades\Route;

// Halaman Login
Route::view('/', 'auth.login')->name('login');

// Halaman Dashboard
Route::view('/dashboard', 'dashboard')->name('dashboard');

// Halaman Tabel Pengajuan Umum
Route::view('/pengajuan-umum', 'pengajuan.index')->name('pengajuan.index');

// Halaman Form Buat Ajuan
Route::view('/pengajuan-umum/buat', 'pengajuan.create')->name('pengajuan.create');

// Simulasi SweetAlert Berhasil
Route::post('/pengajuan-umum/simulasi-sukses', function () {
    return redirect()->route('pengajuan.index')->with('success', 'Data berhasil disimpan!');
})->name('pengajuan.sukses');