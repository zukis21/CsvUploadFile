<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileUploadController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [FileUploadController::class, 'index'])->name('upload.index');
