<?php

use App\Http\Controllers\EmployeeMoodleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/employees', [EmployeeMoodleController::class, 'store']);
Route::match(['put', 'patch'], '/employees/{id}', [EmployeeMoodleController::class, 'update']);
