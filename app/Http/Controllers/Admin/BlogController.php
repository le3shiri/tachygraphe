<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    

    public function index()
    {
        $posts = BlogPost::with('author')->latest()->paginate(10);
        return view('admin.blog.index', compact('posts'));
    }

    public function create() { return view('admin.blog.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_fr'   => 'required|string|max:255',
            'content_fr' => 'required|string',
            'excerpt_fr' => 'nullable|string',
            'category'   => 'nullable|string|max:100',
            'published'  => 'boolean',
        ]);
        $data['slug']       = Str::slug($data['title_fr']) . '-' . Str::random(4);
        $data['user_id']    = auth()->id();
        $data['published_at'] = $data['published'] ? now() : null;
        BlogPost::create($data);
        return redirect()->route('admin.blog.index')->with('success', 'Article publié.');
    }

    public function show(BlogPost $blog) { return view('admin.blog.show', compact('blog')); }
    public function edit(BlogPost $blog) { return view('admin.blog.edit', compact('blog')); }

    public function update(Request $request, BlogPost $blog)
    {
        $data = $request->validate([
            'title_fr'   => 'required|string|max:255',
            'content_fr' => 'required|string',
            'excerpt_fr' => 'nullable|string',
            'category'   => 'nullable|string|max:100',
            'published'  => 'boolean',
        ]);
        if ($data['published'] && !$blog->published_at) {
            $data['published_at'] = now();
        }
        $blog->update($data);
        return redirect()->route('admin.blog.index')->with('success', 'Article mis à jour.');
    }

    public function destroy(BlogPost $blog)
    {
        $blog->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Article supprimé.');
    }
}
