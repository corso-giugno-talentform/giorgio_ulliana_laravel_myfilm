<?php

use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/films',[FilmController::class, 'index'])->name('films.index');
Route::get('/films/create',[FilmController::class, 'create'])->name('films.create');
Route::get('/films/store',[FilmController::class, 'store'])->name('films.store');
Route::get('/films/{film}',[FilmController::class, 'store'])->name('films.show');
