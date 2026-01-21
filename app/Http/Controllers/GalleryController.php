<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::published()
            ->with(['images' => fn($q) => $q->orderBy('order')->limit(1)])
            ->latest('event_date')
            ->paginate(12);
        
        return view('galeri.index', compact('galleries'));
    }

    public function show(Gallery $gallery)
    {
        $gallery->load('images');
        
        return view('galeri.show', compact('gallery'));
    }
}
