<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Page;

/**
 * DashboardController
 * 
 * Dashboard admin dengan statistik konten
 */
class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'stories' => Post::stories()->count(),
            'articles' => Post::articles()->count(),
            'announcements' => Post::announcements()->count(),
            'pages' => Page::count(),
            'published' => Post::published()->count(),
            'drafts' => Post::whereNull('published_at')->count(),
        ];
        
        $recentPosts = Post::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('stats', 'recentPosts'));
    }
}
