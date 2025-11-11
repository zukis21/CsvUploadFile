<?php

use App\Http\Controllers\FileUploadController;
use Illuminate\Support\Facades\Route;

Route::post('/upload', [FileUploadController::class, 'store']);
Route::get('/uploads', [FileUploadController::class, 'list']);
Route::get('/uploads/{id}', [FileUploadController::class, 'show']);
