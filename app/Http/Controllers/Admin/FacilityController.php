<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $query = Facility::query()->ordered();

        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        $facilities = $query->paginate(15);

        $stats = [
            'total' => Facility::count(),
            'available' => Facility::available()->count(),
            'baik' => Facility::where('condition', 'baik')->count(),
            'perlu_perbaikan' => Facility::whereIn('condition', ['rusak_ringan', 'rusak_berat'])->count(),
        ];

        return view('admin.facilities.index', compact('facilities', 'stats'));
    }

    public function create()
    {
        return view('admin.facilities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:ruangan,peralatan,area,kendaraan,lainnya',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'capacity' => 'nullable|integer|min:0',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_available' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'facility_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('facilities', $filename, 'public');
            $validated['photo'] = '/storage/' . $path;
        }

        Facility::create($validated);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan!');
    }

    public function edit(Facility $facility)
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:ruangan,peralatan,area,kendaraan,lainnya',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'capacity' => 'nullable|integer|min:0',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_available' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_available'] = $request->boolean('is_available');

        // Handle photo removal
        if ($request->boolean('remove_photo') && $facility->photo) {
            $oldPath = str_replace('/storage/', '', $facility->photo);
            Storage::disk('public')->delete($oldPath);
            $validated['photo'] = null;
        }

        // Handle new photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($facility->photo) {
                $oldPath = str_replace('/storage/', '', $facility->photo);
                Storage::disk('public')->delete($oldPath);
            }

            $file = $request->file('photo');
            $filename = 'facility_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('facilities', $filename, 'public');
            $validated['photo'] = '/storage/' . $path;
        }

        $facility->update($validated);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui!');
    }

    public function destroy(Facility $facility)
    {
        // Delete photo if exists
        if ($facility->photo) {
            $oldPath = str_replace('/storage/', '', $facility->photo);
            Storage::disk('public')->delete($oldPath);
        }

        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus!');
    }
}
