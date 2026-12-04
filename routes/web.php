<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'))->name('home');
Route::get('/peta', fn () => view('peta'))->name('peta');
Route::get('/lapor', fn () => view('lapor'))->name('lapor');
Route::get('/posko', fn () => view('posko'))->name('posko');
Route::get('/analitik', fn () => view('analitik'))->name('analitik');
Route::get('/command-center', fn () => view('command-center'))->name('command-center');
Route::get('/legacy', fn () => view('welcome'))->name('legacy');
