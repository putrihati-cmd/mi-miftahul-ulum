<?php

namespace App\Http\Controllers;

use App\Models\Post;

/**
 * HomeController
 * 
 * Controller untuk halaman utama (homepage)
 */
class HomeController extends Controller
{
    /**
     * Tampilkan homepage dengan konten dinamis
     */
    public function index()
    {
        // Featured announcement terbaru
        $featuredAnnouncement = Post::published()
            ->announcements()
            ->featured()
            ->latest('published_at')
            ->first();
        
        // 3 featured stories
        $featuredStories = Post::published()
            ->stories()
            ->featured()
            ->latest('published_at')
            ->take(3)
            ->get();
        
        // 3 artikel terbaru
        $latestArticles = Post::published()
            ->articles()
            ->latest('published_at')
            ->take(3)
            ->get();
        
        return view('home', compact(
            'featuredAnnouncement',
            'featuredStories',
            'latestArticles'
        ));
    }
}
