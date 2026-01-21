<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');
        $level = $request->get('level');
        
        $query = Achievement::latest('achieved_at');
        
        if ($category) {
            $query->ofCategory($category);
        }
        
        if ($level) {
            $query->ofLevel($level);
        }
        
        $achievements = $query->paginate(12);
        
        $stats = [
            'total' => Achievement::count(),
            'academic' => Achievement::ofCategory('academic')->count(),
            'non_academic' => Achievement::ofCategory('non_academic')->count(),
        ];
        
        return view('prestasi.index', compact('achievements', 'stats', 'category', 'level'));
    }

    public function show(Achievement $achievement)
    {
        $related = Achievement::where('id', '!=', $achievement->id)
            ->where('category', $achievement->category)
            ->latest('achieved_at')
            ->take(4)
            ->get();
        
        return view('prestasi.show', compact('achievement', 'related'));
    }
}
