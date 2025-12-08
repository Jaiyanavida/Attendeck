<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    // Handle AJAX check-in
    public function checkin(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'subject_id' => 'required|exists:subjects,id'
        ]);

        $student_id = $request->student_id;
        $subject_id = $request->subject_id;

        // Check if student already checked in today for this subject
        $alreadyCheckedIn = Attendance::where('student_id', $student_id)
            ->where('subject_id', $subject_id)
            ->whereDate('checked_in_at', today())
            ->exists();

        if ($alreadyCheckedIn) {
            return response()->json([
                'success' => false,
                'message' => 'Student already checked in today.'
            ]);
        }

        // Record attendance
        $attendance = Attendance::create([
            'student_id' => $student_id,
            'subject_id' => $subject_id,
            'checked_in_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'attendance' => $attendance
        ]);
    }

    // Fetch attendance for a subject
    public function load($subject_id)
    {
        $attendances = Attendance::where('subject_id', $subject_id)
            ->whereDate('checked_in_at', today())
            ->get();

        return response()->json($attendances);
    }
}
