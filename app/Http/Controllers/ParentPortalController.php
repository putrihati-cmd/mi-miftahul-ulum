<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\StudentGrade;
use App\Models\GuardianMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParentPortalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $guardian = Auth::user()->guardian;
        
        if (!$guardian) {
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke Portal Orang Tua');
        }
        
        $students = $guardian->students;

        $statistics = $students->map(function ($student) {
            return [
                'student' => $student,
                'attendance' => [
                    'hadir' => Attendance::where('student_id', $student->id)
                        ->where('status', 'hadir')
                        ->whereMonth('date', now()->month)
                        ->count(),
                    'sakit' => Attendance::where('student_id', $student->id)
                        ->where('status', 'sakit')
                        ->whereMonth('date', now()->month)
                        ->count(),
                    'izin' => Attendance::where('student_id', $student->id)
                        ->where('status', 'izin')
                        ->whereMonth('date', now()->month)
                        ->count(),
                    'alpha' => Attendance::where('student_id', $student->id)
                        ->where('status', 'alpha')
                        ->whereMonth('date', now()->month)
                        ->count(),
                ],
                'latest_grades' => StudentGrade::where('student_id', $student->id)
                    ->latest()
                    ->take(5)
                    ->get(),
            ];
        });

        return view('parent.dashboard', compact('students', 'statistics', 'guardian'));
    }

    public function attendance($studentId)
    {
        $guardian = Auth::user()->guardian;
        $student = Student::findOrFail($studentId);
        
        // Check if guardian has access to this student
        if (!$guardian->students->contains($student->id)) {
            abort(403);
        }

        $attendances = Attendance::where('student_id', $studentId)
            ->orderBy('date', 'desc')
            ->paginate(20);

        $summary = [
            'hadir' => Attendance::where('student_id', $studentId)->where('status', 'hadir')->count(),
            'sakit' => Attendance::where('student_id', $studentId)->where('status', 'sakit')->count(),
            'izin' => Attendance::where('student_id', $studentId)->where('status', 'izin')->count(),
            'alpha' => Attendance::where('student_id', $studentId)->where('status', 'alpha')->count(),
        ];

        return view('parent.attendance', compact('student', 'attendances', 'summary'));
    }

    public function grades($studentId)
    {
        $guardian = Auth::user()->guardian;
        $student = Student::findOrFail($studentId);
        
        if (!$guardian->students->contains($student->id)) {
            abort(403);
        }

        $grades = StudentGrade::where('student_id', $studentId)
            ->orderBy('year', 'desc')
            ->orderBy('semester')
            ->get()
            ->groupBy(['year', 'semester']);

        return view('parent.grades', compact('student', 'grades'));
    }

    public function messages()
    {
        $guardian = Auth::user()->guardian;
        $messages = GuardianMessage::where('guardian_id', $guardian->id)
            ->with('student')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $students = $guardian->students;

        return view('parent.messages', compact('messages', 'students'));
    }

    public function sendMessage(Request $request)
    {
        $guardian = Auth::user()->guardian;
        
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject' => 'required|max:255',
            'message' => 'required',
        ]);

        GuardianMessage::create([
            'guardian_id' => $guardian->id,
            'student_id' => $validated['student_id'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        return redirect()->back()->with('success', 'Pesan berhasil dikirim!');
    }
}
