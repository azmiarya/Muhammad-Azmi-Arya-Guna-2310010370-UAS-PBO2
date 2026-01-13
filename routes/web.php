<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('resep', ResepController::class);
