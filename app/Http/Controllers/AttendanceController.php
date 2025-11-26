<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Subject;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // QR Check-in
    public function checkin(Request $request, $studentId)
    {
        $subjectId = $request->input('subject_id');

        if(!$subjectId){
            return response()->json(['success' => false, 'message' => 'No subject selected.']);
        }

        $student = Student::find($studentId);
        $subject = Subject::find($subjectId);

        if(!$student || !$subject){
            return response()->json(['success' => false, 'message' => 'Invalid student or subject.']);
        }

        // Save attendance
        $attendance = Attendance::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'checked_in_at' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'student_name' => $student->fullname ?? $student->name ?? 'N/A',
            'subject_name' => $subject->name,
            'checked_in_at' => $attendance->checked_in_at->format('Y-m-d H:i'),
        ]);
    }
}
