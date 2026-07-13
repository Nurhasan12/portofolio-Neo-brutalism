<?php

use App\Http\Controllers\ContactMessageController;
use App\Livewire\Admin\Certificates;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Experience;
use App\Livewire\Admin\Messages;
use App\Livewire\Admin\Projects;
use App\Livewire\Admin\Skills;
use App\Livewire\LandingPage;
use Illuminate\Support\Facades\Route;

// Route::view('/d', 'welcome')->name('home');
Route::livewire('/', LandingPage::class)->name('home');
Route::redirect('/index', '/')->name('index');
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');

// Halaman yang bisa diakses guest (read-only mode)
Route::get('/dashboard', Dashboard::class)->name('admin.dashboard');
Route::livewire('/projects', Projects::class)->name('admin.projects');
Route::livewire('/certificates', Certificates::class)->name('admin.certificates');
Route::livewire('/experience', Experience::class)->name('admin.experience');
Route::livewire('/skills', Skills::class)->name('admin.skills');

// Halaman yang tetap butuh login (data privat)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('/messages', Messages::class)->name('admin.messages');
});

require __DIR__.'/settings.php';
