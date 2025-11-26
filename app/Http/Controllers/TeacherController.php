<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    // Registration
    public function register(Request $request)
    {
        // Validate inputs based on existing `teacher` table columns
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ]);

        $teacher = Teacher::create([
            'fullname' => $request->fullname,
            'email' => $request->email,
            'course' => $request->course,
            'department' => $request->department,
            'password' => Hash::make($request->password),
        ]);

        // Log in using default guard
        Auth::login($teacher);

        return redirect()->route('teacher.dashboard');
    }

    // Login
    public function login(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string',
            'password' => 'required|string',
        ]);

        $teacher = Teacher::where('fullname', $request->fullname)->first();

        if (!$teacher) {
            return back()->withErrors(['login' => 'Full name not found'])->withInput();
        }

        if (!Hash::check($request->password, $teacher->password)) {
            return back()->withErrors(['login' => 'Password incorrect'])->withInput();
        }

        Auth::login($teacher);

        return redirect()->route('teacher.dashboard');
    }

    // Show registration form
    public function showRegister()
    {
        return view('register_subject');
    }

    // Show login form
    public function showLogin()
    {
        // return existing auth login view if present
        if (view()->exists('auth.login')) {
            return view('auth.login');
        }

        // fallback: show the register_subject view which contains login toggle
        return view('register_subject');
    }

    // Dashboard
    public function dashboard()
{
    $teacher = auth()->guard('teacher')->user();

    // Fetch teacher subjects
    $subjects = \App\Models\Subject::where('teacher_id', $teacher->id)->get();

    return view('teacher.dashboard', compact('teacher', 'subjects'));
}



    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
