<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::prefix('users')->controller(UserController::class)
->name('users.')
->group(function() {
    Route::get("/", 'index')->name('index');
    Route::get("/create", 'create')->name('create');
    Route::post("/", 'store')->name('store');
    Route::get("/{id}", 'edit')->name('edit');
    Route::put("/{id}", 'update')->name('update');
    Route::delete("/{id}/destroy", 'destroy')->name('destroy');
});