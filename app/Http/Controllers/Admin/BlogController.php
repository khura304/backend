<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);
        
        $blogs->getCollection()->transform(function ($blog) {
             if ($blog->image && !Str::startsWith($blog->image, 'http')) {
                $blog->image_url = asset('storage/' . $blog->image);
            } else {
                 $blog->image_url = $blog->image;
            }
            return $blog;
        });

        return response()->json($blogs);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable', // removed 'image' rule to allow string URLs
            'is_published' => 'boolean',
        ]);

        $data = $request->all();
        $data['author_id'] = auth()->id() ?? 1; 
        
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        } else {
             $data['slug'] = Str::slug($data['slug']);
        }
        
        $originalSlug = $data['slug'];
        $count = 1;
        while (Blog::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $count++;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        } 
        // If image is a string URL, it's already in $data['image'] from $request->all()

        $blog = Blog::create($data);
        
         if ($blog->image && !Str::startsWith($blog->image, 'http')) {
            $blog->image_url = asset('storage/' . $blog->image);
        } else {
            $blog->image_url = $blog->image;
        }

        return response()->json($blog, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $blog = Blog::findOrFail($id);
         if ($blog->image && !Str::startsWith($blog->image, 'http')) {
            $blog->image_url = asset('storage/' . $blog->image);
        } else {
            $blog->image_url = $blog->image;
        }
        return response()->json($blog);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title' => 'string|max:255',
            'image' => 'nullable',
            'is_published' => 'boolean',
        ]);

        $data = $request->except(['image']); 

        if ($request->has('slug')) {
             $data['slug'] = Str::slug($request->slug);
             if ($data['slug'] !== $blog->slug) {
                $originalSlug = $data['slug'];
                $count = 1;
                while (Blog::where('slug', $data['slug'])->where('id', '!=', $id)->exists()) {
                    $data['slug'] = $originalSlug . '-' . $count++;
                }
             }
        }

        if ($request->hasFile('image')) {
            if ($blog->image && !Str::startsWith($blog->image, 'http') && Storage::disk('public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }
            $data['image'] = $request->file('image')->store('blogs', 'public');
        } elseif ($request->has('image') && is_string($request->image)) {
             // If user switches to URL or updates URL
             $data['image'] = $request->image;
        }

        $blog->update($data);
        
         if ($blog->image && !Str::startsWith($blog->image, 'http')) {
            $blog->image_url = asset('storage/' . $blog->image);
        } else {
             $blog->image_url = $blog->image;
        }

        return response()->json($blog);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->image && !Str::startsWith($blog->image, 'http') && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return response()->json(['message' => 'Blog deleted successfully']);
    }
}
