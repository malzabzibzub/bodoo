<?php

use App\Http\Controllers\PesawatController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\AuthController;
use App\Models\Pesawat;
use Illuminate\Container\Attributes\Auth;

// Route::get('/', function () {
//     return Inertia::render('welcome');
// })->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::get('dashboard', function () {
//         return Inertia::render('dashboard');
//     })->name('dashboard');
// });

// require __DIR__.'/settings.php';
// require __DIR__.'/auth.php';

Route::get('/', [PesawatController::class, 'index'])->name('listpesawat.index');

Route::resource('tbpesawat', PesawatController::class);
// Route::resource('tbobat', ObatController::class);
