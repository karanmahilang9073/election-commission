<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\VoterStatusController;
use App\Http\Controllers\WinnerController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Add this route to show the form
Route::get('/candidates/create', [CandidateController::class, 'create'])
    ->middleware(['auth'])
    ->name('candidates.create');

// This route will handle the form submission
Route::post('/candidates', [CandidateController::class, 'store'])
    ->middleware(['auth'])
    ->name('candidates.store');

// Add this new route for the candidates page
Route::get('/candidates', [CandidateController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('candidates.index');

//voting status route
Route::get('/voter/status', [VoterStatusController::class, 'index'])
    ->middleware(['auth'])
    ->name('voter.status');


//winner route
Route::get('/results/winner', [WinnerController::class, 'index'])
    ->middleware(['auth'])
    ->name('results.winner');


Route::post('/votes/{candidate}', [VoteController::class, 'store'])
    ->middleware(['auth'])
    ->name('votes.store');




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
