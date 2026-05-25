<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Dashboard
Route::get('/', function () {
    return view('welcome');
});

// -------------------------
// Tugas 1: Routing Anggota
// -------------------------
Route::get('/anggota', function () {
    $anggota_list = [
        [
            'id'      => 1,
            'kode'    => 'AGT-001',
            'nama'    => 'Budi Santoso',
            'email'   => 'budi@email.com',
            'telepon' => '081234567890',
            'alamat'  => 'Jakarta',
            'status'  => 'Aktif',
        ],
        [
            'id'      => 2,
            'kode'    => 'AGT-002',
            'nama'    => 'Siti Rahayu',
            'email'   => 'siti@email.com',
            'telepon' => '082345678901',
            'alamat'  => 'Bandung',
            'status'  => 'Aktif',
        ],
        [
            'id'      => 3,
            'kode'    => 'AGT-003',
            'nama'    => 'Ahmad Fauzi',
            'email'   => 'ahmad@email.com',
            'telepon' => '083456789012',
            'alamat'  => 'Surabaya',
            'status'  => 'Tidak Aktif',
        ],
        [
            'id'      => 4,
            'kode'    => 'AGT-004',
            'nama'    => 'Dewi Lestari',
            'email'   => 'dewi@email.com',
            'telepon' => '084567890123',
            'alamat'  => 'Yogyakarta',
            'status'  => 'Aktif',
        ],
        [
            'id'      => 5,
            'kode'    => 'AGT-005',
            'nama'    => 'Rizky Pratama',
            'email'   => 'rizky@email.com',
            'telepon' => '085678901234',
            'alamat'  => 'Semarang',
            'status'  => 'Aktif',
        ],
    ];

    return view('anggota.index', compact('anggota_list'));
})->name('anggota.index');

Route::get('/anggota/{id}', function ($id) {
    $anggota_list = [
        1 => ['id' => 1, 'kode' => 'AGT-001', 'nama' => 'Budi Santoso',  'email' => 'budi@email.com',  'telepon' => '081234567890', 'alamat' => 'Jakarta',     'status' => 'Aktif'],
        2 => ['id' => 2, 'kode' => 'AGT-002', 'nama' => 'Siti Rahayu',   'email' => 'siti@email.com',  'telepon' => '082345678901', 'alamat' => 'Bandung',     'status' => 'Aktif'],
        3 => ['id' => 3, 'kode' => 'AGT-003', 'nama' => 'Ahmad Fauzi',   'email' => 'ahmad@email.com', 'telepon' => '083456789012', 'alamat' => 'Surabaya',    'status' => 'Tidak Aktif'],
        4 => ['id' => 4, 'kode' => 'AGT-004', 'nama' => 'Dewi Lestari',  'email' => 'dewi@email.com',  'telepon' => '084567890123', 'alamat' => 'Yogyakarta',  'status' => 'Aktif'],
        5 => ['id' => 5, 'kode' => 'AGT-005', 'nama' => 'Rizky Pratama', 'email' => 'rizky@email.com', 'telepon' => '085678901234', 'alamat' => 'Semarang',    'status' => 'Aktif'],
    ];

    if (!isset($anggota_list[$id])) {
        abort(404, 'Anggota tidak ditemukan.');
    }

    $anggota = $anggota_list[$id];
    return view('anggota.show', compact('anggota'));
})->name('anggota.show');

// ---------------------------------
// Tugas 2: Routing Kategori (MVC)
// ---------------------------------
// PENTING: route search harus dideklarasikan SEBELUM route /{id}
// agar '/kategori/search/keyword' tidak dianggap sebagai id
Route::get('/kategori/search/{keyword}', [KategoriController::class, 'search'])->name('kategori.search');
Route::get('/kategori',                  [KategoriController::class, 'index']) ->name('kategori.index');
Route::get('/kategori/{id}',             [KategoriController::class, 'show'])  ->name('kategori.show');
