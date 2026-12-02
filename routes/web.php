
<?php

use Illuminate\Support\Facades\Route;

// ==========================
// HALAMAN UTAMA
// ==========================

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('auth.login');
});


// ==========================
// USER / PEGAWAI
// ==========================

// Data Pegawai
Route::view('/pegawai', 'pegawai.index');
Route::view('/pegawai/create', 'pegawai.create');
Route::view('/pegawai/edit/{id}', 'pegawai.edit');

// Data Dokumen
Route::view('/dokumen', 'dokumen.index');
Route::view('/dokumen/create', 'dokumen.create');
Route::view('/dokumen/edit/{id}', 'dokumen.edit');

// Pengajuan Cuti
Route::view('/cuti', 'cuti.index');
Route::view('/cuti/create', 'cuti.create');
Route::view('/cuti/edit/{id}', 'cuti.edit');


// ==========================
// ADMIN / KEPALA KEPEGAWAIAN
// ==========================

Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::view('/', 'admin.index')->name('dashboard');

    // Laporan Data Pegawai
    Route::view('/laporan/pegawai', 'admin.laporan.pegawai')
    ->name('laporan.pegawai');


    // Data Pegawai
    Route::view('/pegawai', 'admin.pegawai.index')->name('pegawai.index');
    Route::view('/pegawai/create', 'admin.pegawai.create')->name('pegawai.create');
    Route::view('/pegawai/edit/{id}', 'admin.pegawai.edit')->name('pegawai.edit');


    // Riwayat Penempatan
    Route::view('/riwayat', 'admin.riwayat.index')->name('riwayat.index');
    Route::view('/riwayat/create', 'admin.riwayat.create')->name('riwayat.create');
    Route::view('/riwayat/edit/{id}', 'admin.riwayat.edit')->name('riwayat.edit');


    // Verifikasi Dokumen Kepegawaian
    Route::view('/dokumen', 'admin.dokumen.index')->name('dokumen.index');
    Route::view('/dokumen/edit/{id}', 'admin.dokumen.edit')->name('dokumen.edit');


    // Persetujuan Pengajuan Cuti
    Route::view('/cuti', 'admin.cuti.index')->name('cuti.index');
    Route::view('/cuti/edit/{id}', 'admin.cuti.edit')->name('cuti.edit');

});
