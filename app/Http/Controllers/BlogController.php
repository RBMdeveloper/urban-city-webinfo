<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    // public
    public function index()
    {
        $blogs = Post::latest()->paginate(6); // show 6 per page
        return view('blogs.index', compact('blogs'));
    }

    
    public function show($slug)
    {
        $blog = Post::where('slug', $slug)->firstOrFail();
        return view('blogs.show', compact('blog'));
    }

    // admin
    public function adminIndex()
    {
        $blogs = Post::latest()->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

    
    public function create()
    {
        return view('admin.blogs.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'content'     => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
        ]);

        $data = $request->only(['title', 'description', 'content']);
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('public/blogs');
            $data['image'] = basename($data['image']); // store only filename
        }

        Post::create($data);

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully!');
    }


    public function edit(Post $post)
    {
        return view('admin.blogs.edit', compact('post'));
    }

    /**
     * Admin - Update blog
     */
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'content'     => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
        ]);

        $data = $request->only(['title', 'description', 'content']);
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::delete("public/blogs/{$post->image}");
            }
            $data['image'] = $request->file('image')->store('public/blogs');
            $data['image'] = basename($data['image']);
        }

        $post->update($data);

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully!');
    }

    /**
     * Admin - Delete blog
     */
    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::delete("public/blogs/{$post->image}");
        }

        $post->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully!');
    }
    
}
