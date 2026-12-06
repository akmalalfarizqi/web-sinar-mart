<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Gudang\BarangController;
use App\Http\Controllers\Gudang\PesananRestokController;
use App\Http\Controllers\Gudang\PenerimaanController;
use App\Http\Controllers\Pemilik\PemilikController;
use App\Http\Controllers\Pemasok\PortalPemasokController;
use App\Http\Controllers\Kasir\KasirController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/dashboard', [PemilikController::class, 'dashboard'])->name('dashboard');
    Route::get('/verifikasi', [PemilikController::class, 'verifikasiIndex'])->name('verifikasi.index');
    Route::post('/verifikasi/{id}', [PemilikController::class, 'verifikasiProses'])->name('verifikasi.proses');
    Route::get('/transaksi', [PemilikController::class, 'transaksiIndex'])->name('transaksi.index');
    Route::post('/transaksi/{id}/duplikat', [PemilikController::class, 'tandaiDuplikat'])->name('transaksi.duplikat');
    Route::get('/retur', [PemilikController::class, 'returIndex'])->name('retur.index');
    Route::post('/retur/{id}', [PemilikController::class, 'returProses'])->name('retur.proses');
    Route::get('/shift', [PemilikController::class, 'shiftIndex'])->name('shift.index');
    Route::get('/laporan', [PemilikController::class, 'laporan'])->name('laporan');
    Route::get('/utang', [PemilikController::class, 'utangIndex'])->name('utang.index');
    Route::post('/utang/{id}/lunasi', [PemilikController::class, 'lunasiUtang'])->name('utang.lunasi');
    Route::get('/jejak', [PemilikController::class, 'jejakIndex'])->name('jejak.index');
});

Route::middleware(['auth', 'role:admin_gudang,pemilik'])->prefix('gudang')->name('gudang.')->group(function () {
    Route::get('/barang', fn () => view('layouts.app'))->name('barang.index');
    Route::get('/pesanan', [PesananRestokController::class, 'index'])->name('pesanan.index');
    Route::post('/pesanan', [PesananRestokController::class, 'store'])->name('pesanan.store');

    Route::get('/penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
    Route::post('/penerimaan', [PenerimaanController::class, 'store'])->name('penerimaan.store');
});

Route::middleware(['auth', 'role:kasir,pemilik'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/transaksi', [KasirController::class, 'transaksi'])->name('transaksi.index');
    Route::post('/transaksi/tambah', [KasirController::class, 'tambahKeranjang'])->name('transaksi.tambah');
    Route::post('/transaksi/ubah/{kode}', [KasirController::class, 'ubahKeranjang'])->name('transaksi.ubah');
    Route::post('/transaksi/hapus/{kode}', [KasirController::class, 'hapusKeranjang'])->name('transaksi.hapus');
    Route::post('/transaksi/bayar', [KasirController::class, 'bayar'])->name('transaksi.bayar');
    Route::get('/struk/{id}', [KasirController::class, 'struk'])->name('struk');

    Route::get('/shift', [KasirController::class, 'shift'])->name('shift.index');
    Route::post('/shift/buka', [KasirController::class, 'bukaShift'])->name('shift.buka');
    Route::post('/shift/tutup', [KasirController::class, 'tutupShift'])->name('shift.tutup');

    Route::get('/retur', [KasirController::class, 'retur'])->name('retur.index');
    Route::post('/retur', [KasirController::class, 'simpanRetur'])->name('retur.store');
});

Route::middleware(['auth', 'role:pemasok'])->prefix('pemasok')->name('pemasok.')->group(function () {
    Route::get('/pesanan', [PortalPemasokController::class, 'pesanan'])->name('pesanan.index');
    Route::post('/pesanan/{id}/konfirmasi', [PortalPemasokController::class, 'konfirmasiPengiriman'])->name('pesanan.konfirmasi');
    Route::get('/penerimaan', [PortalPemasokController::class, 'penerimaan'])->name('penerimaan.index');
    Route::get('/pembayaran', [PortalPemasokController::class, 'pembayaran'])->name('pembayaran.index');
});

Route::middleware(['auth', 'role:admin_gudang,pemilik'])->prefix('gudang')->name('gudang.')->group(function () {
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/tambah', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/{kode}/ubah', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/{kode}', [BarangController::class, 'update'])->name('barang.update');
    Route::patch('/barang/{kode}/nonaktifkan', [BarangController::class, 'nonaktifkan'])->name('barang.nonaktifkan');
    Route::get('/stok-menipis', [BarangController::class, 'stokMenipis'])->name('stok.menipis');
});