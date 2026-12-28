<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\ProfileController;
use App\Models\Category;
use App\Models\Meal;
use Illuminate\Support\Facades\Route;

// Public Restaurant Menu Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authenticated Admin Dashboard
Route::get('/dashboard', function () {
    $categoriesCount = Category::count();
    $mealsCount = Meal::count();

    return view('dashboard', compact('categoriesCount', 'mealsCount'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Protected Admin & Profile Routes
Route::middleware('auth')->group(function () {
    // Food Categories CRUD (index, store, destroy)
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Restaurant Meals CRUD (index, store, destroy)
    Route::get('/meals', [MealController::class, 'index'])->name('meals.index');
    Route::post('/meals', [MealController::class, 'store'])->name('meals.store');
    Route::delete('/meals/{meal}', [MealController::class, 'destroy'])->name('meals.destroy');

    // Profile (from Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
