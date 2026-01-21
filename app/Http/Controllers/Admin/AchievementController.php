<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::latest()->paginate(15);
        return view('admin.achievements.index', compact('achievements'));
    }

    public function create()
    {
        return view('admin.achievements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'competition' => 'required|max:255',
            'category' => 'required|in:academic,non_academic,school',
            'level' => 'required|in:school,district,city,province,national,international',
            'rank' => 'required|in:juara_1,juara_2,juara_3,harapan,finalis,peserta',
            'participant' => 'required|max:255',
            'achieved_at' => 'required|date',
            'organizer' => 'nullable|max:255',
            'description' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['title'] . '-' . now()->format('Ymd'));

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('achievements', 'public');
        }

        Achievement::create($validated);

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Prestasi berhasil ditambahkan!');
    }

    public function edit(Achievement $achievement)
    {
        return view('admin.achievements.edit', compact('achievement'));
    }

    public function update(Request $request, Achievement $achievement)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'competition' => 'required|max:255',
            'category' => 'required|in:academic,non_academic,school',
            'level' => 'required|in:school,district,city,province,national,international',
            'rank' => 'required|in:juara_1,juara_2,juara_3,harapan,finalis,peserta',
            'participant' => 'required|max:255',
            'achieved_at' => 'required|date',
            'organizer' => 'nullable|max:255',
            'description' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('achievements', 'public');
        }

        $achievement->update($validated);

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Prestasi berhasil diperbarui!');
    }

    public function destroy(Achievement $achievement)
    {
        $achievement->delete();
        return redirect()->route('admin.achievements.index')
            ->with('success', 'Prestasi berhasil dihapus!');
    }
}
