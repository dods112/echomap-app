<?php

use App\Http\Controllers\MapController;
use App\Http\Controllers\PinController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/legacy-home', function () {
    return view('welcome', [
        'latest' => \App\Models\Pin::with('user:id,name')->where('visibility', 'Public')->latest()->take(3)->get(),
        'pinCount' => \App\Models\Pin::where('visibility', 'Public')->count(),
        'userCount' => \App\Models\User::count(),
    ]);
})->name('home.legacy');
Route::get('/map', [MapController::class, 'index'])->name('map');
Route::get('/', \App\Http\Controllers\HomeController::class)->name('home');
Route::view('/about', 'info')->name('about');
Route::get('/dashboard', fn () => redirect()->route('map'))->middleware('auth')->name('dashboard');

Route::get('/api/pins', [PinController::class, 'index']);
Route::get('/api/discover', \App\Http\Controllers\DiscoverController::class);
Route::get('/api/story-spots', [\App\Http\Controllers\StoryController::class, 'spots']);
Route::get('/api/locations', [\App\Http\Controllers\LocationController::class, 'index']);
Route::get('/api/locations/{location}', [\App\Http\Controllers\LocationController::class, 'show']);
Route::get('/api/location-story/{location}', [\App\Http\Controllers\StoryController::class, 'location']);
Route::get('/api/pins/{pin}', [PinController::class, 'show']);
Route::get('/api/story/{pin}', [\App\Http\Controllers\StoryController::class, 'show']);

Route::middleware('auth')->group(function () {
    Route::post('/api/pins', [PinController::class, 'store']);
    Route::post('/api/pins/{pin}/comments', [PinController::class, 'comment']);
    Route::post('/api/pins/{pin}/react', [PinController::class, 'react']);
    Route::post('/api/pins/{pin}/save', [PinController::class, 'save']);
    Route::post('/api/location-story/{location}/regenerate', [\App\Http\Controllers\StoryController::class, 'regenerateLocation'])->middleware('throttle:5,1');
    Route::post('/api/story/{pin}/regenerate', [\App\Http\Controllers\StoryController::class, 'regenerate'])->middleware('throttle:5,1');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'avatar'])->name('profile.avatar');
    Route::delete('/profile/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
    Route::patch('/profile/privacy', [ProfileController::class, 'privacy'])->name('profile.privacy');
    Route::patch('/profile/memories/{pin}', [\App\Http\Controllers\ProfileMemoryController::class, 'update'])->name('profile.memories.update');
    Route::delete('/profile/memories/{pin}', [\App\Http\Controllers\ProfileMemoryController::class, 'destroy'])->name('profile.memories.destroy');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';