<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class RegisterController extends Controller
{
    // Show registration form
    public function create()
    {
        return view('register'); // your form Blade
    }

    // Handle form submission
    public function store(Request $request)
    {
        // Validate form input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'required|string|max:50',
            'course' => 'required|string|max:100',
            'department' => 'required|string|max:100',
        ]);

        // Save student to database
        $student = Student::create($validated);

        // Generate QR code (SVG)
        $qrContent = "Name: {$student->name}\nYear: {$student->year}\nCourse: {$student->course}\nDepartment: {$student->department}";

        $qrSvg = QrCode::format('svg') // SVG avoids Imagick
            ->size(200)
            ->errorCorrection('H')
            ->generate($qrContent);

        // Store QR code in public storage
        $qrCodePath = 'qrcodes/student_' . $student->id . '.svg';
        Storage::disk('public')->put($qrCodePath, $qrSvg);

        // Update student with QR path
        $student->update(['qr_code' => $qrCodePath]);

        // Redirect to success page showing QR code
        return redirect()->route('register.success', $student->id);
    }

    // Show registration success page with QR code
    public function success($id)
    {
        $student = Student::findOrFail($id);
        return view('register-success', compact('student'));
    }
}
