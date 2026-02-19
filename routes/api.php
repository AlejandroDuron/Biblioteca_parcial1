<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibraryController;

Route::group(['prefix' => 'v1'], function () {
    Route::get('/books', [LibraryController::class, 'index']);
    Route::post('/loans', [LibraryController::class, 'store']);
    Route::post('/returns/{loan}', [LibraryController::class, 'returnBook']);
    Route::get('/loan-record', [LibraryController::class, 'loanRecord']);
});
