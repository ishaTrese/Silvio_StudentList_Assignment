<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'index']); // Full student list on home page
Route::get('/students/{student_id?}', [StudentController::class, 'index']); // Show all or a single student by ID