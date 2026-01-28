<?php

use Illuminate\Support\Facades\Route;

// PUBLIC CONTROLLERS
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\ProfilController;

// AUTH
use App\Http\Controllers\AuthController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminClassroomController;
use App\Http\Controllers\Admin\AdminStudentController;
use App\Http\Controllers\Admin\AdminTeacherController;
use App\Http\Controllers\Admin\AdminGuardianController;
use App\Http\Controllers\Admin\AdminSubjectController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::get('/student', [StudentController::class, 'index'])->name('student');
Route::get('/guardian', [GuardianController::class, 'index'])->name('guardian');
Route::get('/classroom', [ClassroomController::class, 'index'])->name('classroom');
Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher');
Route::get('/subject', [SubjectController::class, 'index'])->name('subject');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN (PROTECTED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [HomeController::class, 'adminDashboard'])
            ->name('dashboard');

        Route::get('/profil', [AdminProfileController::class, 'index'])
            ->name('profil');

        Route::get('/kontak', [AdminContactController::class, 'index'])
            ->name('contact.index');

        Route::get('/classroom', [AdminClassroomController::class, 'index'])
            ->name('classroom.index');
        Route::get('/classroom/create', [AdminClassroomController::class, 'create'])
            ->name('classroom.create');
        Route::post('/classroom', [AdminClassroomController::class, 'store'])
            ->name('classroom.store');

        Route::resource('student', AdminStudentController::class)
            ->except(['create', 'show', 'edit']);

        Route::resource('teacher', AdminTeacherController::class)
            ->except(['create', 'show', 'edit']);

        Route::resource('guardian', AdminGuardianController::class)
            ->except(['create', 'show', 'edit']);

        Route::resource('subject', AdminSubjectController::class)
            ->except(['create', 'show', 'edit']);
    });
