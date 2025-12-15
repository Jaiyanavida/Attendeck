<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TeacherAttendanceController extends Controller
{
    public function downloadAttendance($subjectId)
{
    return Excel::download(
        new AttendanceExport($subjectId),
        'attendance_subject_'.$subjectId.'.xlsx'
    );
}
}
