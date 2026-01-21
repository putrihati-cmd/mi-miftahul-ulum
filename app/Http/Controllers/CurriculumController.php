<?php

namespace App\Http\Controllers;

use App\Models\CurriculumStructure;
use App\Models\AcademicCalendar;
use App\Models\CurriculumDocument;

class CurriculumController extends Controller
{
    public function index()
    {
        $structures = CurriculumStructure::orderBy('grade')
            ->orderBy('order')
            ->get()
            ->groupBy('grade');

        return view('kurikulum.index', compact('structures'));
    }

    public function calendar()
    {
        $events = AcademicCalendar::orderBy('start_date')->get();
        $upcoming = AcademicCalendar::upcoming()->take(5)->get();

        return view('kurikulum.calendar', compact('events', 'upcoming'));
    }

    public function documents()
    {
        $documents = CurriculumDocument::published()
            ->orderBy('type')
            ->get()
            ->groupBy('type');

        return view('kurikulum.documents', compact('documents'));
    }

    public function showDocument($slug)
    {
        $document = CurriculumDocument::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('kurikulum.document-show', compact('document'));
    }
}
