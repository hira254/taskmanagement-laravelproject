<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AuthController;

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', function () {
    if (!session()->has('user')) {
        return redirect('/login');
    }
    return view('dashboard');
});

Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');
Route::get('/dashboard', function () {
    if (!session()->has('user')) {
        return redirect('/login')->with('error', 'Please login first.');
    }
    return view('dashboard', ['user' => session('user')]);
});
use App\Http\Controllers\TaskController;

Route::get('/tasks', function () {
    if (!session()->has('user')) {
        return redirect('/login');
    }
    return app(TaskController::class)->index();
})->name('tasks.index');

Route::get('/tasks/create', function () {
    if (!session()->has('user')) {
        return redirect('/login');
    }
    return app(TaskController::class)->create();
})->name('tasks.create');

Route::post('/tasks', function () {
    if (!session()->has('user')) {
        return redirect('/login');
    }
    return app(TaskController::class)->store(request());
})->name('tasks.store');


Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
