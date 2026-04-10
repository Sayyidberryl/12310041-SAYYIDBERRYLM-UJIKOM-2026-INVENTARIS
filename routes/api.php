<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/get-admin', [UserController::class, 'getAdmin']);
Route::get('/get-operator', [UserController::class, 'getOperator']);
Route::post('/add-user', [UserController::class, 'addUser']);
Route::put('/update-user/{id}', [UserController::class, 'updateUser']);
Route::delete('/delete-user/{id}', [UserController::class, 'deleteUser']);

