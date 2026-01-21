<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $extracurriculars = Extracurricular::active()->ordered()->get();
        $featured = $extracurriculars->where('is_featured', true);
        
        return view('ekstrakurikuler.index', compact('extracurriculars', 'featured'));
    }

    public function show(Extracurricular $extracurricular)
    {
        $others = Extracurricular::active()
            ->where('id', '!=', $extracurricular->id)
            ->ordered()
            ->take(4)
            ->get();
        
        return view('ekstrakurikuler.show', compact('extracurricular', 'others'));
    }
}
