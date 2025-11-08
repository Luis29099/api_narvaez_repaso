<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('categories', [CategoryController::class,'index'])->name('api.v1.categories.index');
 Route::post('categories', [CategoryController::class,'store'])->name('api.v1.categories.store');
 Route::get('categories/{category}', [CategoryController::class,'show'])->name('api.v1.categories.show');

 Route::get('messages', [MessageController::class,'index'])->name('api.v1.messages.index');
 Route::post('messages', [MessageController::class,'store'])->name('api.v1.messages.store');
 Route::get('messages/{message}', [MessageController::class,'show'])->name('api.v1.messages.show');
 
 Route::get('notifications', [NotificationController::class,'index'])->name('api.v1.notifications.index');
 Route::post('notifications', [NotificationController::class,'store'])->name('api.v1.notifications.store');
 Route::get('notifications/{notification}', [NotificationController::class,'show'])->name('api.v1.notifications.show');
 
 Route::get('profiles', [ProfileController::class,'index'])->name('api.v1.profiles.index');
 Route::post('profiles', [ProfileController::class,'store'])->name('api.v1.profiles.store');
 Route::get('profiles/{profile}', [ProfileController::class,'show'])->name('api.v1.profiles.show');
 
  Route::get('publications', [PublicationController::class,'index'])->name('api.v1.publications.index');
 Route::post('publications', [PublicationController::class,'store'])->name('api.v1.publications.store');
 Route::get('publications/{publication}', [PublicationController::class,'show'])->name('api.v1.publications.show');
 
 Route::get('roles', [RoleController::class,'index'])->name('api.v1.roles.index');
 Route::post('roles', [RoleController::class,'store'])->name('api.v1.roles.store');
 Route::get('roles/{role}', [RoleController::class,'show'])->name('api.v1.roles.show');

  Route::get('users', [UserController::class,'index'])->name('api.v1.users.index');
 Route::post('users', [UserController::class,'store'])->name('api.v1.users.store');
 Route::get('users/{user}', [UserController::class,'show'])->name('api.v1.users.show');