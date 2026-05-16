<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Projects;
use App\Livewire\Admin\Certificates;
use App\Livewire\Admin\Experience;
use App\Livewire\Admin\Skills;

Route::view('/d', 'welcome')->name('home');
Route::view('/', 'index')->name('index');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('admin.dashboard');
    Route::livewire('/projects', Projects::class)->name('admin.projects');
    Route::livewire('/certificates', Certificates::class)->name('admin.certificates');
    Route::livewire('/experience', Experience::class)->name('admin.experience');
    Route::livewire('/skills', Skills::class)->name('admin.skills');
});

require __DIR__.'/settings.php';
