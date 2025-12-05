<?php

use App\Http\Controllers\CardController;
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::middleware('auth')->group(function(){
    Route::get('/card/create', [CardController::class, 'create'])
    ->name('card.create');
    Route::post('/card/create', [CardController::class, 'store']);
    Route::get('/cards', [CardController::class, 'index'])
    ->name('cards');
    Route::get('/card/update/{card}', [CardController::class, 'edit'])
    ->name('card.update');
    Route::patch('/card/update/{card}', [CardController::class, 'update']);
    Route::delete('/card/delete/{card}', [CardController::class, 'destroy'])
    ->name('card.delete');

    Route::get('/game/initialize', [GameController::class, 'index'])
    ->name('game.initialize');
    Route::get('/game/turn', [GameController::class, 'turn'])->name('game.turn');
    Route::post('/game/battle', [GameController::class, 'battle'])->name('game.battle');
    Route::get('/game', [GameController::class, 'initial'])->name('game');
});