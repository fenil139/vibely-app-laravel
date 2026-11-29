<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlbumsController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SongsController;
use App\Http\Controllers\UsersController;

Route::get('/',[DashboardController::class,'index'])->name('home');
Route::get('/album',[AlbumsController::class,'albumlst'])->name('albums');
Route::get('/artist',[ArtistController::class,'artistlist'])->name('artist');
Route::get('/category',[CategoriesController::class,'category'])->name('categories');
Route::get('/message',[MessagesController::class,'message'])->name('messages');
Route::get('/notify',[NotificationController::class,'notify'])->name('notification');
Route::get('/settings',[SettingsController::class,'setting'])->name('settings');
Route::get('/songs',[SongsController::class,'songlst'])->name('songs');
Route::get('/users',[UsersController::class,'userlst'])->name('users');

