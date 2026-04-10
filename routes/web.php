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

Route::middleware(['auth'])->group(function () {
    Route::get('/edit-profile', [App\Http\Controllers\UserController::class, 'editProfileForm'])->name('edit.profile.form');
    Route::put('/edit-profile', [App\Http\Controllers\UserController::class, 'editProfile'])->name('edit.profile');
});

Route::middleware([CheckRole::class . ':admin'])->group(function () {
    Route::get('/category', [App\Http\Controllers\CategoryController::class, 'showCategory'])->name('show.category');
    Route::get('/add-category', [App\Http\Controllers\CategoryController::class, 'addCategoryForm'])->name('add.category.form');
    Route::post('/add-category', [App\Http\Controllers\CategoryController::class, 'addCategory'])->name('add.category');
    Route::get('/edit-category/{id}', [App\Http\Controllers\CategoryController::class, 'editCategoryForm'])->name('edit.category.form');
    Route::put('/edit-category/{id}', [App\Http\Controllers\CategoryController::class, 'editCategory'])->name('edit.category');
    Route::delete('/delete-category/{id}', [App\Http\Controllers\CategoryController::class, 'deleteCategory'])->name('delete.category');

    Route::get('/admin', [App\Http\Controllers\UserController::class, 'showAdmin'])->name('show.admin');
    Route::get('/operator', [App\Http\Controllers\UserController::class, 'showOperator'])->name('show.operator');
    Route::get('/add-user', [App\Http\Controllers\UserController::class, 'addUserForm'])->name('add.user.form');
    Route::post('/add-user', [App\Http\Controllers\UserController::class, 'addUser'])->name('add.user');
    Route::get('/edit-user/{id}', [App\Http\Controllers\UserController::class, 'editUserForm'])->name('edit.user.form');
    Route::put('/edit-user/{id}', [App\Http\Controllers\UserController::class, 'editUser'])->name('edit.user');
    Route::delete('/delete-user/{id}', [App\Http\Controllers\UserController::class, 'deleteUser'])->name('delete.user');
    Route::get('/export-admins', [App\Http\Controllers\UserController::class, 'exportAdmins'])->name('export.admins');
    Route::get('/export-operators', [App\Http\Controllers\UserController::class, 'exportOperators'])->name('export.operators');
});
Route::middleware([CheckRole::class . ':admin,operator'])->group(function () {
    Route::get('/item', [App\Http\Controllers\ItemController::class, 'showItem'])->name('show.item');
    Route::get('/add-item', [App\Http\Controllers\ItemController::class, 'showFormAddItem'])->name('add.item.form');
    Route::post('/add-item', [App\Http\Controllers\ItemController::class, 'addItem'])->name('add.item');
    Route::get('/edit-item/{id}', [App\Http\Controllers\ItemController::class, 'editItemForm'])->name('edit.item.form');
    Route::put('/edit-item/{id}', [App\Http\Controllers\ItemController::class, 'editItem'])->name('edit.item');
    Route::delete('/delete-item/{id}', [App\Http\Controllers\ItemController::class, 'deleteItem'])->name('delete.item');
    Route::get('/export-items', [App\Http\Controllers\ItemController::class, 'exportItems'])->name('export.items');
});
Route::middleware([CheckRole::class . ':admin,operator'])->group(function () {
    Route::get('/lending', [App\Http\Controllers\LendingController::class, 'showLending'])->name('show.lending');
    Route::get('/lending-item/{itemId}', [App\Http\Controllers\LendingController::class, 'showLendingsByItem'])->name('show.lending.by.item');
    Route::get('/add-lending', [App\Http\Controllers\LendingController::class, 'addLendingForm'])->name('add.lending.form');
    Route::post('/add-lending', [App\Http\Controllers\LendingController::class, 'addLending'])->name('add.lending');
    Route::get('/edit-lending/{id}', [App\Http\Controllers\LendingController::class, 'editLendingForm'])->name('edit.lending.form');
    Route::put('/edit-lending/{id}', [App\Http\Controllers\LendingController::class, 'editLending'])->name('edit.lending');
    Route::delete('/delete-lending/{id}', [App\Http\Controllers\LendingController::class, 'deleteLending'])->name('delete.lending');
    Route::get('/export-lendings', [App\Http\Controllers\LendingController::class, 'exportLendings'])->name('export.lendings');
});