<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MusicaController;

Route::get('/musica',[MusicaController::Class,'getMusicas']);
Route::get('/musica/{id}',[MusicaController::Class,'getMusica']);
Route::post('/musica',[MusicaController::Class,'createMusica']);
Route::put('/musica/{id}',[MusicaController::Class,'updateMusica']);
Route::delete('/musica/{id}',[MusicaController::Class,'deleteMusica']);