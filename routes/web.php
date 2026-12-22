<?php

use App\Http\Controllers\Admin\EditorImageController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
 | Public website: Livewire multi-file page components in resources/views/pages.
 | Menu items and buttons resolve through page_url() in app/helpers.php, so
 | commenting a route out turns its links into "#".
 */
Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/about-us', 'pages::about')->name('about');
Route::livewire('/financial-health-quiz', 'pages::quiz')->name('quiz');
Route::livewire('/compatibility-check', 'pages::compatibility')->name('compatibility-check');
Route::livewire('/core-services', 'pages::services')->name('services');
Route::livewire('/core-services/{slug}', 'pages::service-detail')->name('services.show');
Route::livewire('/consultancy-services', 'pages::consultancy')->name('consultancy');
Route::livewire('/consultancy-services/{slug}', 'pages::service-detail')->name('consultancy.show');
Route::livewire('/knowledge-center', 'pages::knowledge')->name('knowledge');
Route::livewire('/news', 'pages::news')->name('news');
Route::livewire('/videos', 'pages::videos')->name('videos');
Route::livewire('/compliance', 'pages::compliance')->name('compliance');
Route::livewire('/partner-with-us', 'pages::partner')->name('partner');
Route::livewire('/contact-us', 'pages::contact')->name('contact');

/*
 | Admin panel: resources/views/pages/admin
 */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/login', 'pages::admin.login')->middleware('guest')->name('login');

    Route::middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
        Route::livewire('/', 'pages::admin.dashboard')->name('dashboard');
        Route::livewire('/enquiries', 'pages::admin.enquiries')->name('enquiries');
        Route::livewire('/partners', 'pages::admin.partners')->name('partners');
        Route::livewire('/services', 'pages::admin.services')->name('services');
        Route::livewire('/services/create', 'pages::admin.service-form')->name('services.create');
        Route::livewire('/services/{service}/edit', 'pages::admin.service-form')->name('services.edit');
        Route::livewire('/videos', 'pages::admin.videos')->name('videos');
        Route::livewire('/testimonials', 'pages::admin.testimonials')->name('testimonials');
        Route::post('/editor/images', EditorImageController::class)->middleware('throttle:60,1')->name('editor.images');
        Route::livewire('/settings', 'pages::admin.settings')->name('settings');
        Route::livewire('/account', 'pages::admin.account')->name('account');
        Route::get('/export/{type}', ExportController::class)->whereIn('type', ['enquiries', 'partners'])->name('export');

        Route::post('/logout', function () {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect()->route('admin.login');
        })->name('logout');
    });
});
