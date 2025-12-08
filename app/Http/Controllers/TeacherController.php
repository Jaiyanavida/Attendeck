<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Attendance;
use App\Models\Student;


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
       Auth::guard('teacher')->login($teacher);

        return redirect()->route('teacher.dashboard');
    }

    // Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $teacher = Teacher::where('email', $request->email)->first();

        if (!$teacher) {
            return back()->withErrors(['login' => 'Full name not found'])->withInput();
        }

        if (!Hash::check($request->password, $teacher->password)) {
            return back()->withErrors(['login' => 'Password incorrect'])->withInput();
        }

        Auth::guard('teacher')->login($teacher);
        $request->session()->regenerate();

        return redirect()->route('teacher.dashboard');
    }

    public function registerSubject()
{
    if (Auth::check()) {
        return redirect()->route('teacher.dashboard'); // already logged in
    }

    return redirect()->route('login'); // not logged in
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

    // Fetch attendance for a subject
    public function getAttendance($subjectId)
    {
        // Join with students to get full name
        $attendances = Attendance::where('subject_id', $subjectId)
            ->join('students', 'attendances.student_id', '=', 'students.id')
            ->select('students.fullname as student_name', 'attendances.checked_in_at')
            ->get();

        return response()->json($attendances);
    }

    // Check-in endpoint
    public function checkin(Request $request)
{
    $request->validate([
        'student_id' => 'required',
        'subject_id' => 'required',
    ]);

    $attendance = Attendance::updateOrCreate(
        [
            'student_id' => $request->student_id,
            'subject_id' => $request->subject_id,
        ],
        [
            'checked_in_at' => now()
        ]
    );

    return response()->json(['success' => true, 'attendance' => $attendance]);
}

    public function logout(Request $request)
{
    Auth::guard('teacher')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('teacher.login');
}

}

