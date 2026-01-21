<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * PostController (Admin)
 * 
 * CRUD konten untuk admin panel
 */
class PostController extends Controller
{
    /**
     * Tampilkan daftar posts berdasarkan type
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'story');
        
        $posts = Post::ofType($type)
            ->latest()
            ->paginate(15);
        
        $typeLabels = [
            'story' => 'Cerita',
            'article' => 'Artikel',
            'announcement' => 'Pengumuman',
        ];
        
        return view('admin.post.index', [
            'posts' => $posts,
            'type' => $type,
            'typeLabel' => $typeLabels[$type] ?? 'Konten',
        ]);
    }

    /**
     * Form buat konten baru
     */
    public function create(Request $request)
    {
        $type = $request->get('type', 'story');
        
        return view('admin.post.create', [
            'type' => $type,
        ]);
    }

    /**
     * Simpan konten baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'type' => 'required|in:story,article,announcement',
            'is_featured' => 'boolean',
            'action' => 'required|in:draft,publish',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        
        $post = new Post();
        $post->title = $validated['title'];
        $post->slug = Str::slug($validated['title']) . '-' . Str::random(5);
        $post->excerpt = $validated['excerpt'];
        $post->body = $validated['body'];
        $post->type = $validated['type'];
        $post->is_featured = $request->boolean('is_featured');
        
        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('posts', $filename, 'public');
            $post->cover_image = '/storage/' . $path;
        }
        
        if ($validated['action'] === 'publish') {
            $post->published_at = now();
        }
        
        $post->save();
        
        $message = $validated['action'] === 'publish' 
            ? 'Konten berhasil dipublikasikan!' 
            : 'Draft berhasil disimpan!';
        
        return redirect()
            ->route('admin.posts.index', ['type' => $post->type])
            ->with('success', $message);
    }

    /**
     * Form edit konten
     */
    public function edit(Post $post)
    {
        return view('admin.post.edit', [
            'post' => $post,
        ]);
    }

    /**
     * Update konten
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'is_featured' => 'boolean',
            'action' => 'required|in:draft,publish,unpublish',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_cover' => 'boolean',
        ]);
        
        $post->title = $validated['title'];
        $post->excerpt = $validated['excerpt'];
        $post->body = $validated['body'];
        $post->is_featured = $request->boolean('is_featured');
        
        // Handle cover image removal
        if ($request->boolean('remove_cover') && $post->cover_image) {
            $this->deleteOldCover($post->cover_image);
            $post->cover_image = null;
        }
        
        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old cover if exists
            if ($post->cover_image) {
                $this->deleteOldCover($post->cover_image);
            }
            
            $file = $request->file('cover_image');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('posts', $filename, 'public');
            $post->cover_image = '/storage/' . $path;
        }
        
        if ($validated['action'] === 'publish' && !$post->published_at) {
            $post->published_at = now();
        } elseif ($validated['action'] === 'unpublish') {
            $post->published_at = null;
        }
        
        $post->save();
        
        return redirect()
            ->route('admin.posts.index', ['type' => $post->type])
            ->with('success', 'Konten berhasil diperbarui!');
    }

    /**
     * Hapus konten
     */
    public function destroy(Post $post)
    {
        $type = $post->type;
        
        // Delete cover image if exists
        if ($post->cover_image) {
            $this->deleteOldCover($post->cover_image);
        }
        
        $post->delete();
        
        return redirect()
            ->route('admin.posts.index', ['type' => $type])
            ->with('success', 'Konten berhasil dihapus!');
    }
    
    /**
     * Helper: Hapus file cover lama
     */
    private function deleteOldCover(string $coverPath): void
    {
        // Convert /storage/posts/filename.jpg to posts/filename.jpg
        $relativePath = str_replace('/storage/', '', $coverPath);
        
        if (Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
