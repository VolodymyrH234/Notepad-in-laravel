<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\NoteApiController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/notes', [NoteApiController::class, 'index']);
Route::post('/notes', [NoteApiController::class, 'store']);
Route::get('/notes/{note}', [NoteApiController::class, 'show']);
Route::patch('/notes/{note}', [NoteApiController::class, 'update']);
Route::delete('/notes/{note}', [NoteApiController::class, 'destroy']);