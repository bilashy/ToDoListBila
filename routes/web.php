<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ToDoListController;
use App\Http\Controllers\DaftarTugasController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('todolist', ToDoListController::class);
Route::resource('todolist.tugas', DaftarTugasController::class)->except(['show']);


