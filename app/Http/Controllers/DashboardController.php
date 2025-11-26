<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Subject;
use App\Models\Attendance;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DashboardController extends Controller
{
    public function dashboard()
{
    $teacher = auth()->guard('teacher')->user();

    // Fetch subjects linked to this teacher
    $subjects = $teacher->subjects()->get();

    // Fetch recent attendances for the teacher's subjects (last 10)
    $recentAttendances = Attendance::whereIn('subject_id', $subjects->pluck('id'))
                            ->orderBy('checked_in_at', 'desc')
                            ->take(10)
                            ->get();

    return view('teacher.dashboard', compact('teacher', 'subjects', 'recentAttendances'));
}


}
