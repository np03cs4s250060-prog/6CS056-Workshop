<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', fn () => redirect()->route('login'));

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('courses.index'))->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Custom routes MUST come before the resource routes.
    Route::get('courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::resource('courses', CourseController::class);

    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');
    Route::resource('students', StudentController::class);

    Route::middleware('admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
    });
});
