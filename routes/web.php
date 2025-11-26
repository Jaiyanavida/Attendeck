<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AttendanceController;

// Public Routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/features', function () {
    return view('features');
})->name('features');

// QR Code Routes (Public)
Route::get('/qr-code-page', function () {
    return view('qr_code');
})->name('qr.show');

Route::get('/qr-code', function () {
    $data = 'Registered Subject: Math 101';
    return view('qr_code', compact('data'));
})->name('qr.generate');

// General User Auth Routes
Route::get('/register_subject', function () {
    return view('auth.register_subject');
})->name('register_subject');

Route::get('/register', [RegisterController::class, 'create'])->name('register.form');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
Route::get('/register/success/{id}', [RegisterController::class, 'success'])->name('register.success');

// Teacher Registration & Login
Route::get('/teacher/register', [TeacherController::class, 'showRegister'])->name('teacher.register');
Route::post('/teacher/register', [TeacherController::class, 'register'])->name('teacher.register.submit');

Route::get('/teacher/login', [TeacherController::class, 'showRegister'])->name('teacher.login');
Route::post('/teacher/login', [TeacherController::class, 'register'])->name('teacher.login.submit');

Route::post('/teacher/logout', [TeacherController::class, 'logout'])->name('teacher.logout');

// Ensure default 'login' route exists so Laravel's auth middleware can redirect to route('login')
Route::get('/login', function () {
    return redirect()->route('teacher.login');
})->name('login');
// Teacher-Protected Routes
Route::middleware('auth:teacher')->group(function () {

    // Dashboard
    Route::get('/teacher/dashboard', [TeacherController::class, 'dashboard'])->name('teacher.dashboard');

    // Subjects (Teacher Only)
    Route::get('/teacher/subjects/create', [SubjectController::class, 'create'])->name('teacher.subjects.create');
    Route::post('/teacher/subjects', [SubjectController::class, 'store'])->name('teacher.subjects.store');

    // Attendance QR Scanner
    Route::get('/teacher/attendance/scan', [AttendanceController::class, 'scanner'])->name('attendance.scanner');
    Route::post('/teacher/attendance/checkin', [AttendanceController::class, 'checkin'])->name('attendance.checkin');
    Route::post('/attendance/checkin/{student_id}', [AttendanceController::class, 'checkin'])->name('attendance.checkin');
});
