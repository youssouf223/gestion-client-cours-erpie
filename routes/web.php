<?php

use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ClientController::class, 'index'])->name('clients.index');
Route::get('/create', [ClientController::class, 'create'])->name('clients.create');
Route::post('/store', [ClientController::class, 'store'])->name('clients.store');
Route::get('/edit/{id}', [ClientController::class, 'edit'])->name('clients.edit');
Route::put('/update/{id}', [ClientController::class, 'update'])->name('clients.update');
Route::delete('/destroy/{id}', [ClientController::class, 'destroy'])->name('clients.destroy');
