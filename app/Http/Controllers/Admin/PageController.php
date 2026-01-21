<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

/**
 * PageController (Admin)
 * 
 * Edit halaman statis dari database
 */
class PageController extends Controller
{
    /**
     * Tampilkan daftar halaman
     */
    public function index()
    {
        $pages = Page::orderBy('title')->get();
        
        return view('admin.page.index', compact('pages'));
    }

    /**
     * Form edit halaman
     */
    public function edit(Page $page)
    {
        return view('admin.page.edit', compact('page'));
    }

    /**
     * Update halaman
     */
    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);
        
        $page->update($validated);
        
        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil diperbarui!');
    }
}
