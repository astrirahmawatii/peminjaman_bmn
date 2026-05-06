<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\Surat_PeminjamanController;
use App\Http\Controllers\Detail_PeminjamanController;

use Illuminate\Support\Facades\Route;


    Route::get('/login',function(){
        return view('login');
});

    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/actionLogin',[AuthController::class,'actionLogin'])->name('actionLogin');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [AuthController::class, 'login']);
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard.index');

    // Admin
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/admin/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/update/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::get('/admin/hapus/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
    
    //Barang
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang/store', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/edit/{id}', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/update/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::get('/barang/hapus/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');

    //Pegawai
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::get('/pegawai/create', [PegawaiController::class, 'create'])->name('pegawai.create');
    Route::post('/pegawai/store', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::get('/pegawai/edit/{id}', [PegawaiController::class, 'edit'])->name('pegawai.edit');
    Route::put('/pegawai/update/{id}', [PegawaiController::class, 'update'])->name('pegawai.update'); // UBAH JADI POST
    Route::get('/pegawai/hapus/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');

    //surat peminjamn
    Route::get('/surat_peminjaman', [Surat_PeminjamanController::class, 'index'])->name('surat_peminjaman.index');
    Route::get('/surat_peminjaman/create', [Surat_PeminjamanController::class, 'create'])->name('surat_peminjaman.create');
    Route::post('/surat_peminjaman/store', [Surat_PeminjamanController::class, 'store'])->name('surat_peminjaman.store');
    Route::get('/surat_peminjaman/edit/{id}', [Surat_PeminjamanController::class, 'edit'])->name('surat_peminjaman.edit');
    Route::put('/surat_peminjaman/update/{id}', [Surat_PeminjamanController::class, 'update'])->name('surat_peminjaman.update'); // UBAH JADI POST
    Route::get('/surat_peminjaman/hapus/{id}', [Surat_PeminjamanController::class, 'destroy'])->name('surat_peminjaman.destroy');
    Route::get('/surat_peminjaman/cetak/{id}', [Surat_PeminjamanController::class, 'cetak'])->name('surat_peminjaman.cetak');

     //detail peminjaman
    Route::get('/detail_peminjaman', [Detail_PeminjamanController::class, 'index'])->name('detail_peminjaman.index');
    Route::get('/detail_peminjaman/create', [Detail_PeminjamanController::class, 'create'])->name('detail_peminjaman.create');
    Route::post('/detail_peminjaman/store', [Detail_PeminjamanController::class, 'store'])->name('detail_peminjaman.store');
    Route::get('/detail_peminjaman/edit/{id}', [Detail_PeminjamanController::class, 'edit'])->name('detail_peminjaman.edit');
    Route::put('/detail_peminjaman/update/{id}', [Detail_PeminjamanController::class, 'update'])->name('detail_peminjaman.update');
    Route::delete('/detail_peminjaman/hapus/{id}', [Detail_PeminjamanController::class, 'destroy'])->name('detail_peminjaman.destroy');