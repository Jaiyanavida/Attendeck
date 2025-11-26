<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject; // Import your Subject model
use Illuminate\Support\Facades\Auth; // Optional, for auth

class SubjectController extends Controller
{
    // Show the create subject form
    public function create()
    {
        return view('register_subject'); // Make sure this Blade file exists
    }

    // Store a new subject via AJAX
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $teacher = auth('teacher')->user();
        if (!$teacher) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $subject = new Subject();
        $subject->name = $request->name;
        $subject->description = $request->description;
        $subject->teacher_id = $teacher->id;
        $subject->save();

        return response()->json([
            'success' => true,
            'subject' => $subject
        ]);
    }
}
