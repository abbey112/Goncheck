<?php

use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\UserController

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
Route::get('/admin/users', [App\Http\Controllers\AdminUserController::class, 'Index'])->name('admin.users.index');
//Route::get('/users', [App\Http\Controllers\UserController::class, 'userIndex']);
Route::get('/admin/users/create', [App\Http\Controllers\AdminUserController::class, 'create'])->name('admin.users.create');
Route::post('/admin/users', [App\Http\Controllers\AdminUserController::class, 'store'])->name('admin.users.store');
Route::post('/admin/users', [App\Http\Controllers\AdminUserController::class, 'store'])->name('admin.users.store');
Route::get('/admin/users/{user}/edit', [App\Http\Controllers\AdminUserController::class, 'edit'])->name('admin.users.edit');
Route::put('/admin/users/{user}', [App\Http\Controllers\AdminUserController::class, 'update'])->name('admin.users.update');
Route::delete('/admin/users/{user}', [App\Http\Controllers\AdminUserController::class, 'destroy'])->name('admin.users.destroy');
// Route::get('/site', [App\Http\Controllers\SiteController::class, 'Index'])->name('site.index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/users', [App\Http\Controllers\UserController::class, 'Index'])->name('users.index');
});

Route::middleware(['auth'])->group(function () {
Route::get('/site', [App\Http\Controllers\SiteController::class, 'Index'])->name('site.index');
 Route::get('/site/create', [App\Http\Controllers\SiteController::class, 'create'])->name('site.create');
 Route::post('/site', [App\Http\Controllers\SiteController::class, 'store'])->name('site.store');
 Route::get('/site/{site}/edit', [App\Http\Controllers\SiteController::class, 'edit'])->name('site.edit');
 Route::put('/site/{site}', [App\Http\Controllers\SiteController::class, 'update'])->name('site.update');
 Route::delete('/site/{site}', [App\Http\Controllers\SiteController::class, 'destroy'])->name('site.destroy');
});
 
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

