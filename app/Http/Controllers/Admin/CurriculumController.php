<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CurriculumStructure;
use App\Models\AcademicCalendar;
use App\Models\CurriculumDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CurriculumController extends Controller
{
    // ========== Struktur Kurikulum ==========
    public function structureIndex()
    {
        $structures = CurriculumStructure::orderBy('grade')->orderBy('order')->get()->groupBy('grade');
        return view('admin.curriculum.structure-index', compact('structures'));
    }

    public function structureStore(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|max:255',
            'type' => 'required|in:wajib,muatan_lokal,kepesantrenan',
            'grade' => 'required|integer|min:1|max:6',
            'hours_per_week' => 'required|integer|min:1',
            'description' => 'nullable',
        ]);

        CurriculumStructure::create($validated);

        return back()->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    public function structureUpdate(Request $request, CurriculumStructure $structure)
    {
        $validated = $request->validate([
            'subject' => 'required|max:255',
            'type' => 'required|in:wajib,muatan_lokal,kepesantrenan',
            'hours_per_week' => 'required|integer|min:1',
        ]);

        $structure->update($validated);

        return back()->with('success', 'Mata pelajaran berhasil diperbarui!');
    }

    public function structureDestroy(CurriculumStructure $structure)
    {
        $structure->delete();
        return back()->with('success', 'Mata pelajaran berhasil dihapus!');
    }

    // ========== Kalender Akademik ==========
    public function calendarIndex()
    {
        $events = AcademicCalendar::orderBy('start_date')->paginate(15);
        return view('admin.curriculum.calendar-index', compact('events'));
    }

    public function calendarStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'type' => 'required|in:semester,libur,ujian,ppdb,kegiatan',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'color' => 'nullable|max:20',
        ]);

        AcademicCalendar::create($validated);

        return back()->with('success', 'Event berhasil ditambahkan!');
    }

    public function calendarDestroy(AcademicCalendar $event)
    {
        $event->delete();
        return back()->with('success', 'Event berhasil dihapus!');
    }

    // ========== Dokumen Kurikulum ==========
    public function documentIndex()
    {
        $documents = CurriculumDocument::orderBy('type')->paginate(15);
        return view('admin.curriculum.document-index', compact('documents'));
    }

    public function documentStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'type' => 'required|in:kosp,atp,prota,promes,silabus,modul_ajar',
            'description' => 'nullable',
            'content' => 'nullable',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('file')) {
            $validated['file'] = $request->file('file')->store('curriculum-docs', 'public');
        }

        CurriculumDocument::create($validated);

        return back()->with('success', 'Dokumen berhasil ditambahkan!');
    }

    public function documentDestroy(CurriculumDocument $document)
    {
        $document->delete();
        return back()->with('success', 'Dokumen berhasil dihapus!');
    }
}
