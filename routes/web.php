
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DiaryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileController;

// LANDING PAGE (SEBELUM LOGIN)
Route::view('/', 'user.landing')->name('landing');

// HALAMAN USER (WAJIB LOGIN)
Route::middleware('auth')->group(function () {

    Route::get('/beranda', [HomeController::class, 'beranda'])
        ->name('user.beranda');

    Route::get('/explore', [HomeController::class, 'explore'])
        ->name('user.explore');

    Route::get('/profile', function () {
    $likes = auth()->user()->likes()->with('diary')->get();

    return view('user.profile', compact('likes'));
    })->name('user.profile');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('user.profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
    ->name('user.profile.update');

    Route::post('/diary/{diary}/like', [LikeController::class, 'toggle'])
    ->name('diary.like');

});


// HALAMAN ADMIN (WAJIB LOGIN)
Route::middleware('auth')->group(function () {

    // Menampilkan atau mengambil data
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/data-diary', [DiaryController::class, 'index'])
        ->name('admin.data-diary');

    Route::get('/admin/data-diary/create', [DiaryController::class, 'create'])
        ->name('admin.diary.create');

    Route::get('/admin/search-diary', [DiaryController::class, 'search'])
    ->name('admin.diary.search');

    // Mengirim atau menyimpan data baru
    Route::post('/admin/data-diary', [DiaryController::class, 'store'])
        ->name('admin.diary.store');
    
    Route::get('/admin/data-diary/{diary}', [DiaryController::class, 'show'])
    ->name('admin.diary.show');

    Route::get('/admin/data-diary/{diary}/edit', [DiaryController::class, 'edit'])
        ->name('admin.diary.edit');

    // Memperbarui data
    Route::put('/admin/data-diary/{diary}', [DiaryController::class, 'update'])
        ->name('admin.diary.update');
   
        // Hapus data
    Route::delete('/admin/data-diary/{diary}', [DiaryController::class, 'destroy'])
        ->name('admin.diary.destroy');

});


// AUTH
require __DIR__.'/auth.php';
