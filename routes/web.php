<?php

use App\Http\Controllers\PageController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

foreach (config('portfolio.locales') as $prefix => $locale) {
    Route::prefix($prefix === 'en' ? '' : $prefix)->name("$prefix.")->middleware(SetLocale::class.":$locale")->group(function () {
        Route::get('/', [PageController::class, 'home'])->name('home');
        Route::get('projects/{slug}', [PageController::class, 'project'])->name('project');
        Route::get('about', [PageController::class, 'about'])->name('about');
    });
}

Route::get('sitemap.xml', [PageController::class, 'sitemap']);

// Addresses of the first version, in Portuguese.
Route::permanentRedirect('portfolio/projetos', '/pt');
Route::permanentRedirect('portfolio/sobre', '/pt/about');
