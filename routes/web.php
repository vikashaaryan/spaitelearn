<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
 
   // permissions routes
    Route::get('/permission/create', [PermissionController::class, 'create'])->name('permission.create');
    Route::post('/permission', [PermissionController::class, 'store'])->name('permission.store');
    Route::get('/permission/list', [PermissionController::class, 'index'])->name('permission.index');
    Route::get('/permission/{id}/edit', [PermissionController::class, 'edit'])->name('permission.edit');
    Route::post('/permission/{id}', [PermissionController::class, 'update'])->name('permission.update');
    Route::delete('/permission', [PermissionController::class, 'destroy'])->name('permission.destroy');

    //roles routes
    Route::get('/roles/create',[RoleController::class,'create'])->name('roles.create');
    Route::post('/roles',[RoleController::class,'store'])->name('roles.store');
    Route::get('/roles/list',[RoleController::class,'index'])->name('roles.index');
    Route::get('/roles/{id}/edit',[RoleController::class,'edit'])->name('roles.edit');
    Route::post('/roles/{id}',[RoleController::class,'update'])->name('roles.update');
    Route::delete('/role',[RoleController::class,'destroy'])->name('roles.destroy');

    
    //article routes
    Route::get('/article/create',[ArticleController::class,'create'])->name('articles.create');
    Route::post('/article',[ArticleController::class,'store'])->name('articles.store');
    Route::get('/article/list',[ArticleController::class,'index'])->name('articles.index');
    Route::get('/article/{id}/edit',[ArticleController::class,'edit'])->name('articles.edit');
    Route::post('/article/{id}',[ArticleController::class,'update'])->name('articles.update');
    Route::delete('/article',[ArticleController::class,'destroy'])->name('articles.destroy');

    // Users routes
    Route::get('/users/list', [UserController::class, 'index'])->name('users.index'); 
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::post('/users/{id}', [UserController::class, 'update'])->name('users.update');
    // Route::delete('/users', [UserController::class, '

});

require __DIR__.'/auth.php';
