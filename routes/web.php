<?php

use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LendingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CheckRole;

Route::get('/', function () {
    return view('lending');
});

Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'loginUser'])->name('login.post');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logoutUser'])->name('logout');
Route::get('/category', [App\Http\Controllers\CategoryController::class, 'showCategory'])->name('show.category');
Route::get('/add-category', [App\Http\Controllers\CategoryController::class, 'addCategoryForm'])->name('add.category.form');
Route::post('/add-category', [App\Http\Controllers\CategoryController::class, 'addCategory'])->name('add.category');
Route::get('/edit-category/{id}', [App\Http\Controllers\CategoryController::class, 'editCategoryForm'])->name('edit.category.form');
Route::put('/edit-category/{id}', [App\Http\Controllers\CategoryController::class, 'editCategory'])->name('edit.category');
Route::delete('/delete-category/{id}', [App\Http\Controllers\CategoryController::class, 'deleteCategory'])->name('delete.category');



