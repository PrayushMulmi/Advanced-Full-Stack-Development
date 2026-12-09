
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

// Public homepage
Route::get('/', function () {
    return redirect()->route('courses.index');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get(
        "courses/search",
        [CourseController::class, "search"]
        )->name("courses.search");

    // Course routes
    Route::resource('courses', CourseController::class);

    
    // Student data endpoint for Fetch API
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student CRUD routes
    Route::resource('students', StudentController::class);


});


