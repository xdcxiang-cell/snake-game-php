<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/snake', function () {
    return view('snake');
})->name('snake');

Route::get('/snake/test', function () {
    return view('test');
})->name('snake.test');

Route::get('/snake/documentation', function () {
    return view('documentation');
})->name('snake.documentation');

require __DIR__.'/settings.php';
