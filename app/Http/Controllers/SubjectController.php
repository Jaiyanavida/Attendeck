<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    // Store new subject
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $subject = Subject::create([
            'name' => $request->name,
            'teacher_id' => Auth::guard('teacher')->id(),
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'subject' => $subject
        ]);
    }

    // Update existing subject
    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $subject->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'subject' => $subject
        ]);
    }

    // Delete subject
    public function destroy(Subject $subject)
    {
        $subject->delete();

        return response()->json([
            'success' => true,
            'message' => 'Subject deleted successfully.'
        ]);
    }
}
