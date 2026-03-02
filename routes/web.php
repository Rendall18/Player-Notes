<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayerNoteController;
use App\Http\Controllers\PlayerNoteMediaController;
use App\Models\PlayerNote;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return redirect()->route('players.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'can:viewAny,' . PlayerNote::class])->group(function () {
    Route::get('/players', [PlayerNoteController::class, 'players'])
        ->name('players.index');
    Route::get('/players/{playerId}/notes', [PlayerNoteController::class, 'index'])
        ->name('players.notes');
    Route::get('/player-notes/media/{media}', [PlayerNoteMediaController::class, 'show'])
        ->name('player-notes.media.show');
});

require __DIR__.'/auth.php';
