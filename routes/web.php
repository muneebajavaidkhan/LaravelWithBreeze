<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return view('dashboard'); // Admin view
    } else {
        return view('user'); // User view
    }
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified','App\Http\Middleware\RoleMiddleware:admin'])->group(function () {
    Route::resource('student', StudentController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/check-role', function () {
    return "You are admin!";
})->middleware(['auth', 'App\Http\Middleware\RoleMiddleware:admin']);


require __DIR__.'/auth.php';
