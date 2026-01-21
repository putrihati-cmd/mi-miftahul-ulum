<?php

namespace App\Http\Controllers;

use App\Models\Page;

/**
 * PageController
 * 
 * Controller untuk halaman naratif statis dari database
 */
class PageController extends Controller
{
    /**
     * Tampilkan halaman berdasarkan slug
     */
    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        
        return view('page.show', compact('page'));
    }
}
