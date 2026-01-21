<?php

namespace App\Http\Controllers;

use App\Models\Post;

/**
 * PostController
 * 
 * Controller untuk menampilkan konten (cerita, artikel, pengumuman)
 */
class PostController extends Controller
{
    /**
     * Tampilkan daftar cerita
     */
    public function stories()
    {
        $posts = Post::published()
            ->stories()
            ->latest('published_at')
            ->paginate(9);
        
        return view('post.index', [
            'posts' => $posts,
            'type' => 'story',
            'title' => 'Cerita Kami',
            'subtitle' => 'Kisah dan momen kehidupan di MI Miftahul Ulum',
        ]);
    }

    /**
     * Tampilkan daftar artikel
     */
    public function articles()
    {
        $posts = Post::published()
            ->articles()
            ->latest('published_at')
            ->paginate(9);
        
        return view('post.index', [
            'posts' => $posts,
            'type' => 'article',
            'title' => 'Artikel',
            'subtitle' => 'Wawasan pendidikan untuk orang tua dan masyarakat',
        ]);
    }

    /**
     * Tampilkan daftar pengumuman
     */
    public function announcements()
    {
        $posts = Post::published()
            ->announcements()
            ->latest('published_at')
            ->paginate(9);
        
        return view('post.index', [
            'posts' => $posts,
            'type' => 'announcement',
            'title' => 'Pengumuman',
            'subtitle' => 'Informasi penting dari MI Miftahul Ulum',
        ]);
    }

    /**
     * Tampilkan detail cerita
     */
    public function showStory(string $slug)
    {
        $post = Post::published()
            ->stories()
            ->where('slug', $slug)
            ->firstOrFail();
        
        $relatedPosts = Post::published()
            ->stories()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();
        
        return view('post.show', compact('post', 'relatedPosts'));
    }

    /**
     * Tampilkan detail artikel
     */
    public function showArticle(string $slug)
    {
        $post = Post::published()
            ->articles()
            ->where('slug', $slug)
            ->firstOrFail();
        
        $relatedPosts = Post::published()
            ->articles()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();
        
        return view('post.show', compact('post', 'relatedPosts'));
    }

    /**
     * Tampilkan detail pengumuman
     */
    public function showAnnouncement(string $slug)
    {
        $post = Post::published()
            ->announcements()
            ->where('slug', $slug)
            ->firstOrFail();
        
        $relatedPosts = Post::published()
            ->announcements()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();
        
        return view('post.show', compact('post', 'relatedPosts'));
    }
}
