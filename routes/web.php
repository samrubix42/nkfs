<?php

use App\Livewire\Pages;
use Illuminate\Support\Facades\Route;

Route::livewire('/', Pages\Home::class)->name('home');

/*
 | Other pages are switched off for now. Menu items and buttons that point to
 | them render as "#" (see page_url() in app/helpers.php), so uncommenting a
 | line below is all it takes to bring that page live again.
 */
// Route::livewire('/about-us', Pages\About::class)->name('about');
// Route::livewire('/core-services', Pages\Services::class)->name('services');
// Route::livewire('/consultancy-services', Pages\Consultancy::class)->name('consultancy');
// Route::livewire('/knowledge-center', Pages\Knowledge::class)->name('knowledge');
// Route::livewire('/compliance', Pages\Compliance::class)->name('compliance');
// Route::livewire('/partner-with-us', Pages\Partner::class)->name('partner');
// Route::livewire('/contact-us', Pages\Contact::class)->name('contact');
