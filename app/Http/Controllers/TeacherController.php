<?php

namespace App\Http\Controllers;

use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::active()->ordered()->get();
        
        // Group by position
        $kepalaSekolah = $teachers->firstWhere('position', 'Kepala Madrasah');
        $guru = $teachers->where('position', '!=', 'Kepala Madrasah');
        
        return view('guru-staff', compact('teachers', 'kepalaSekolah', 'guru'));
    }

    public function show(Teacher $teacher)
    {
        return view('guru-staff.show', compact('teacher'));
    }
}
