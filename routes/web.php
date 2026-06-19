<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CocheController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'form'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/logout', function () {
    session()->flush(); //borra toda la session
    return redirect('/login');
})->name('logout');

Route::get('/coches', [CocheController::class, 'index'])->name('coches.index');
Route::get('/coches/create', [CocheController::class, 'create'])->name('coches.create');
Route::post('/coches', [CocheController::class, 'store'])->name('coches.store');
Route::delete('/coches/{id}', [CocheController::class, 'destroy'])->name('coches.destroy');