<?php

use App\Http\Controllers\CharacterController;
use Illuminate\Support\Facades\Route;

Route::get('/character', [CharacterController::class, 'index'])->name('character.view');
Route::get('/character/create', [CharacterController::class, 'add'])->name('character.add');
Route::post('/character/create/store', [CharacterController::class, 'store'])->name('character.store');

Route::get('/character/{character}/edit', [CharacterController::class, 'edit'])->name('character.edit');
Route::put('/character/{character}/update', [CharacterController::class, 'update'])->name('character.update');
Route::delete('/character/{character}/destroy', [CharacterController::class, 'destroy'])->name('character.destroy');
