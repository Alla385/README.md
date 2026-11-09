<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\CityController;

// Главная страница с кнопками
Route::get('/', function () {
    return view('welcome');
});

// Полноценный CRUD для студентов
Route::resource('students', StudentsController::class);

// Полноценный CRUD для городов (контроллер мы создали ранее)
Route::resource('cities', CityController::class);