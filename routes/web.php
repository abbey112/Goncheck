<?php

use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\UserController

Route::get('/', function () {
    return view('welcome');
});

//admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
Route::get('/admin/users', [App\Http\Controllers\AdminUserController::class, 'Index'])->name('admin.users.index');
//Route::get('/users', [App\Http\Controllers\UserController::class, 'userIndex']);
Route::get('/admin/users/create', [App\Http\Controllers\AdminUserController::class, 'create'])->name('admin.users.create');
Route::post('/admin/users', [App\Http\Controllers\AdminUserController::class, 'store'])->name('admin.users.store');
//Route::post('/admin/users', [App\Http\Controllers\AdminUserController::class, 'store'])->name('admin.users.store');
Route::get('/admin/users/{user}/edit', [App\Http\Controllers\AdminUserController::class, 'edit'])->name('admin.users.edit');
Route::put('/admin/users/{user}', [App\Http\Controllers\AdminUserController::class, 'update'])->name('admin.users.update');
Route::delete('/admin/users/{user}', [App\Http\Controllers\AdminUserController::class, 'destroy'])->name('admin.users.destroy');
// Route::get('/site', [App\Http\Controllers\SiteController::class, 'Index'])->name('site.index');
});

//users routes
Route::middleware(['auth'])->group(function () {
    Route::get('/users', [App\Http\Controllers\UserController::class, 'Index'])->name('users.index');
});

//sites routes
Route::middleware(['auth'])->group(function () {
Route::get('/site', [App\Http\Controllers\SiteController::class, 'Index'])->name('site.index');
 Route::get('/site/create', [App\Http\Controllers\SiteController::class, 'create'])->name('site.create');
 Route::post('/site', [App\Http\Controllers\SiteController::class, 'store'])->name('site.store');
 Route::get('/site/{site}/edit', [App\Http\Controllers\SiteController::class, 'edit'])->name('site.edit');
 Route::put('/site/{site}', [App\Http\Controllers\SiteController::class, 'update'])->name('site.update');
 Route::delete('/site/{site}', [App\Http\Controllers\SiteController::class, 'destroy'])->name('site.destroy');
});

//equipment routes
Route::middleware(['auth'])->group(function () {
    Route::get('/equipment', [App\Http\Controllers\EquipmentController::class, 'index'])->name('equipment.index');
    Route::get('/equipment/create', [App\Http\Controllers\EquipmentController::class, 'create'])->name('equipment.create');
    Route::post('/equipment', [App\Http\Controllers\EquipmentController::class, 'store'])->name('equipment.store');
     Route::get('/equipment/{equipment}/edit', [App\Http\Controllers\EquipmentController::class, 'edit'])->name('equipment.edit');
     Route::put('/equipment/{equipment}', [App\Http\Controllers\EquipmentController::class, 'update'])->name('equipment.update');
    Route::delete('/equipment/{equipment}', [App\Http\Controllers\EquipmentController::class, 'destroy'])->name('equipment.destroy');
});

//Inspection Routes
Route::middleware(['auth'])->group(function () {
Route::get('/inspection', [App\Http\Controllers\InspectionController::class, 'index'])->name('inspection.index');
Route::get('/inspection/create', [App\Http\Controllers\InspectionController::class, 'create'])->name('inspection.create');
Route::post('/inspection', [App\Http\Controllers\InspectionController::class, 'store'])->name('inspection.store');
Route::get('/inspection/{inspection}/edit', [App\Http\Controllers\InspectionController::class, 'edit'])->name('inspection.edit');
Route::put('/inspection/{inspection}', [App\Http\Controllers\InspectionController::class, 'update'])->name('inspection.update');
Route::delete('/inspection/{inspection}', [App\Http\Controllers\InspectionController::class, 'destroy'])->name('inspection.destroy');
});

//Accidents Routes
Route::middleware(['auth'])->group(function () {
Route::get('/accident', [App\Http\Controllers\AccidentController::class, 'index'])->name('accident.index');
Route::get('/inspection/create', [App\Http\Controllers\InspectionController::class, 'create'])->name('inspection.create');
Route::post('/inspection', [App\Http\Controllers\InspectionController::class, 'store'])->name('inspection.store');
Route::get('/inspection/{inspection}/edit', [App\Http\Controllers\InspectionController::class, 'edit'])->name('inspection.edit');
Route::put('/inspection/{inspection}', [App\Http\Controllers\InspectionController::class, 'update'])->name('inspection.update');
Route::delete('/inspection/{inspection}', [App\Http\Controllers\InspectionController::class, 'destroy'])->name('inspection.destroy');
});
 
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

