<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $query = Facility::query()->available()->ordered();

        // Filter by type
        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        $facilities = $query->get();

        // Group by type
        $groupedFacilities = $facilities->groupBy('type');

        // Stats
        $stats = [
            'total' => Facility::count(),
            'available' => Facility::available()->count(),
            'baik' => Facility::where('condition', 'baik')->count(),
            'perlu_perbaikan' => Facility::whereIn('condition', ['rusak_ringan', 'rusak_berat'])->count(),
        ];

        // Types for filter
        $types = [
            'ruangan' => 'Ruangan',
            'peralatan' => 'Peralatan',
            'area' => 'Area Outdoor',
            'kendaraan' => 'Kendaraan',
            'lainnya' => 'Lainnya',
        ];

        return view('fasilitas.index', compact('facilities', 'groupedFacilities', 'stats', 'types'));
    }

    public function show($slug)
    {
        $facility = Facility::where('slug', $slug)->firstOrFail();

        // Related facilities (same type)
        $relatedFacilities = Facility::where('type', $facility->type)
            ->where('id', '!=', $facility->id)
            ->available()
            ->limit(4)
            ->get();

        return view('fasilitas.show', compact('facility', 'relatedFacilities'));
    }
}
