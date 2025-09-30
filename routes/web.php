<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CageController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AuthController;

Route::get('/', [CageController::class, 'index'])->name('cages.index');

// Cages (клетки) — CRUD для всех (создавать/редактировать/удалять может любой, но удаление запрещено, если есть животные)
Route::resource('cages', CageController::class);
Route::resource('animals', AnimalController::class);

// Animals — многие операции требуют авторизации
Route::get('animals', [AnimalController::class, 'index'])->name('animals.index');
Route::get('animals/{animal}', [AnimalController::class, 'show'])->name('animals.show');

Route::middleware('auth')->group(function () {
    Route::get('animals/create', [AnimalController::class, 'create'])->name('animals.create');
    Route::post('animals', [AnimalController::class, 'store'])->name('animals.store');
    Route::get('animals/{animal}/edit', [AnimalController::class, 'edit'])->name('animals.edit');
    Route::put('animals/{animal}', [AnimalController::class, 'update'])->name('animals.update');
    Route::delete('animals/{animal}', [AnimalController::class, 'destroy'])->name('animals.destroy');

    Route::get('cages/create', [CageController::class, 'create'])->name('cages.create');
    Route::get('cages/{cage}/edit', [CageController::class, 'edit'])->name('cages.edit');
    Route::put('cages/{cage}', [CageController::class, 'update'])->name('cages.update');
    Route::delete('cages/{cage}', [CageController::class, 'destroy'])->name('cages.destroy');
});

// Auth routes — логин доступен по /login, НЕ включаем в навигацию
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
