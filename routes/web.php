<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $settings = App\Models\SiteSetting::pluck('value', 'key')->toArray();
    
    // Fetch latest 3 published articles
    $latest_articles = App\Models\Article::where('is_published', true)->latest()->take(3)->get();
    
    return view('welcome', compact('settings', 'latest_articles'));
});

Route::get('/katalog', function () {
    $settings = App\Models\SiteSetting::pluck('value', 'key')->toArray();
    return view('katalog', compact('settings'));
})->name('katalog');

Route::get('/produk/{id}', function ($id) {
    $settings = App\Models\SiteSetting::pluck('value', 'key')->toArray();
    return view('produk', compact('settings', 'id'));
})->name('produk.show');

Route::get('/artikel/{slug}', [ArticleController::class, 'showBySlug'])->name('articles.public.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('articles', ArticleController::class)->except(['show']);

    Route::get('/settings', [App\Http\Controllers\SiteSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [App\Http\Controllers\SiteSettingController::class, 'store'])->name('settings.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
