<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
Route::get('/students', [StudentController::class, 'showAll']);
Route::get('/student/{id}', [StudentController::class, 'index']);

