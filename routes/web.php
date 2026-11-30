<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| O CSRF não é mais um grupo explícito: o middleware do grupo `web` já
| valida o token em todo POST/PUT/PATCH/DELETE (no 4.2 só os três POSTs
| abaixo eram protegidos, pelo filtro `csrf`).
|
| Os redirecionamentos dos middlewares `auth` e `guest` (antes, filtros
| em app/filters.php) estão configurados em bootstrap/app.php.
|
*/

// Unauthenticated group
Route::middleware('guest')->group(function () {

    // Create an account (POST)
    Route::post('/create', [AccountController::class, 'postCreate'])->name('account-create-post');

    // Sign in (POST)
    Route::post('/sign-in', [AccountController::class, 'postSignIn'])->name('account-sign-in-post');

    // Student registration (POST)
    Route::post('/student-registration', [StudentController::class, 'postRegistration'])->name('student-registration-post');

    // Sign in (GET)
    Route::get('/sign-in', [AccountController::class, 'getSignIn'])->name('account-sign-in');

    // Create an account (GET)
    Route::get('/create', [AccountController::class, 'getCreate'])->name('account-create');

    // Student Registeration form
    Route::get('/student-registration', [StudentController::class, 'getRegistration'])->name('student-registration');

    // Render search books panel
    Route::get('/book', [BooksController::class, 'searchBook'])->name('search-book');

});

// Main books Controlller left public so that it could be used without logging in too
Route::resource('books', BooksController::class);

// Authenticated group
Route::middleware('auth')->group(function () {

    // Home Page of Control Panel
    Route::get('/', [HomeController::class, 'home'])->name('home');

    // Render Add Books panel
    Route::get('/add-books', [BooksController::class, 'renderAddBooks'])->name('add-books');

    // Render All Books panel
    Route::get('/all-books', [BooksController::class, 'renderAllBooks'])->name('all-books');

    // Students
    Route::get('/registered-students', [StudentController::class, 'renderStudents'])->name('registered-students');

    // Render students approval panel
    Route::get('/students-for-approval', [StudentController::class, 'renderApprovalStudents'])->name('students-for-approval');

    // Main students Controlller resource
    Route::resource('student', StudentController::class);

    // Issue Logs
    Route::get('/issue-return', [LogController::class, 'renderIssueReturn'])->name('issue-return');

    // Render logs panel
    Route::get('/currently-issued', [LogController::class, 'renderLogs'])->name('currently-issued');

    // Main Logs Controlller resource
    Route::resource('issue-log', LogController::class);

    // Devolução de exemplar via POST (substitui o GET /issue-log/{id}/edit)
    Route::post('/issue-log/{id}/return', [LogController::class, 'returnCopy'])->name('issue-log-return');

    // Sign out (GET)
    Route::get('/sign-out', [AccountController::class, 'getSignOut'])->name('account-sign-out');

});
