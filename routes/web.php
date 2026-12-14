<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\HpeminjamController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\CPeminjamanController;
use App\Http\Controllers\PengembalianController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('fasilitas', FasilitasController::class);
Route::resource('users', UserController::class);
Route::resource('CPeminjaman', CPeminjamanController::class);
Route::get('CPeminjaman', [CPeminjamanController::class, 'index'])->name('CPeminjaman.index');
Route::get('/dashboard', [FasilitasController::class, 'dashboard'])->name('dashboard');

Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{id}', [RoomController::class, 'show'])->name('rooms.show');
Route::get('/rooms/{id}/book', [RoomController::class, 'book'])->name('rooms.book');

Route::middleware(['auth'])->group(function () {
    Route::get('/ppeminjman', [PeminjamanController::class, 'index'])->name('ppeminjman.index');
    Route::post('/ppeminjman', [PeminjamanController::class, 'store'])->name('ppeminjman.store');
});
Route::get('/ppeminjman/cek-ketersediaan', [PeminjamanController::class, 'cekKetersediaan']);



Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
Route::put('/pengajuan/{id}', [PengajuanController::class, 'update'])->name('pengajuan.update');
Route::put('/cpeminjaman/{id}', [CPeminjamanController::class, 'update'])->name('cpeminjaman.update');


Route::middleware(['auth'])->group(function () {
    Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
    Route::post('/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');
});

Route::get('/hpeminjam', [HpeminjamController::class, 'index'])->name('hpeminjam.index');

Route::get('/surat', [SuratController::class, 'index'])->name('surat.index');


require __DIR__.'/auth.php';
