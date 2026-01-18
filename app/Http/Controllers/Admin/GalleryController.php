<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleries = Gallery::latest()->get()->map(function ($gallery) {
            $gallery->image_url = $gallery->type === 'local' 
                ? asset('storage/' . $gallery->path) 
                : $gallery->path;
            return $gallery;
        });

        return response()->json($galleries);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required_without:url|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url' => 'required_without:image|url',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'is_active' => true,
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('gallery', 'public');
            $data['path'] = $path;
            $data['type'] = 'local';
        } else {
            $data['path'] = $request->url;
            $data['type'] = 'url';
        }

        $gallery = Gallery::create($data);
        
        $gallery->image_url = $gallery->type === 'local' 
            ? asset('storage/' . $gallery->path) 
            : $gallery->path;

        return response()->json($gallery, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $gallery->update($request->only(['title', 'description', 'is_active']));

        return response()->json($gallery);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gallery = Gallery::findOrFail($id);

        if ($gallery->type === 'local' && Storage::disk('public')->exists($gallery->path)) {
            Storage::disk('public')->delete($gallery->path);
        }

        $gallery->delete();

        return response()->json(['message' => 'Gallery image deleted successfully']);
    }
}
