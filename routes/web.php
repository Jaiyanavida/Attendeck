<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\TeacherAttendanceController;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/features', 'features')->name('features');

/*
|--------------------------------------------------------------------------
| QR Code (Public)
|--------------------------------------------------------------------------
*/

Route::view('/qr-code-page', 'qr_code')->name('qr.show');

Route::get('/qr-code', function () {
    $data = 'Registered Subject: Math 101';
    return view('qr_code', compact('data'));
})->name('qr.generate');

/*
|--------------------------------------------------------------------------
| Student / General User Registration
|--------------------------------------------------------------------------
*/

Route::view('/get_qr', 'register')->name('register_subject');

Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
Route::get('/register/success/{id}', [RegisterController::class, 'success'])->name('register.success');

/*
|--------------------------------------------------------------------------
| Teacher Authentication
|--------------------------------------------------------------------------
*/

// Teacher registration
Route::get('/teacher/register', [TeacherController::class, 'showRegister'])->name('teacher.register');
Route::post('/teacher/register', [TeacherController::class, 'register'])->name('teacher.register.submit');

// Teacher login
Route::get('/teacher/login', [TeacherController::class, 'showLogin'])->name('teacher.login');
Route::post('/teacher/login', [TeacherController::class, 'login'])->name('teacher.login.submit');

// Default login route → redirects to teacher login (needed by Laravel)
Route::get('/login', function () {
    return redirect()->route('teacher.login');
})->name('login');

/*
|--------------------------------------------------------------------------
| Register Subject Button — Redirect Logic
|--------------------------------------------------------------------------
| If teacher logged in → go to dashboard
| If not logged in → go to teacher login
|--------------------------------------------------------------------------
*/

Route::get('/register-subject', function () {
    if (Auth::guard('teacher')->check()) {
        return redirect()->route('teacher.dashboard');
    }
    return redirect()->route('teacher.login');
})->name('register.subject');

/*
|--------------------------------------------------------------------------
| Teacher Dashboard + Protected Routes
|--------------------------------------------------------------------------
*/

Route::prefix('teacher')->middleware('auth:teacher')->group(function () {

    // Dashboard
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('teacher.dashboard');

    // Subjects CRUD
    Route::get('/subjects/create', [SubjectController::class, 'create'])->name('teacher.subjects.create');
    Route::post('/subjects', [SubjectController::class, 'store'])->name('teacher.subjects.store');
    Route::put('/subjects/{subject}', [SubjectController::class, 'update'])->name('teacher.subjects.update');
    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('teacher.subjects.destroy');

    // Attendance
    Route::post('/attendance/checkin', [AttendanceController::class, 'checkin']);
    Route::get('/attendance/{subjectId}', [AttendanceController::class, 'load']);
    Route::get('/attendance/download/{subject}', [AttendanceController::class, 'download'])
        ->name('attendance.download');

    // Logout
    Route::post('/logout', [TeacherController::class, 'logout'])->name('teacher.logout');

    Route::get(
    '/teacher/attendance/{subject}/download',
    [TeacherAttendanceController::class, 'downloadAttendance']
)->name('teacher.attendance.download');

});
