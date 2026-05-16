<?php

use Illuminate\Support\Facades\Route;

Route::view('/d', 'welcome')->name('home');
Route::view('/', 'index')->name('index');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::view('projects', 'pages.admin.projects')->name('admin.projects');
});

require __DIR__.'/settings.php';
