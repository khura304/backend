<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Get a page by slug.
     */
    public function show($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        return response()->json($page);
    }

    /**
     * List all pages (for admin).
     */
    public function index()
    {
        // Simple role check
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json(Page::all());
    }

    /**
     * Update a page.
     */
    public function update(Request $request, $slug)
    {
        // Simple role check
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $page = Page::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'title' => 'required|string',
            'hero_title' => 'nullable|string',
            'hero_subtitle' => 'nullable|string',
            'hero_image' => 'nullable|string',
            'content' => 'nullable|array'
        ]);



        $page->update($data);

        return response()->json([
            'message' => 'Page updated successfully',
            'page' => $page
        ]);
    }
    
    /**
     * Create a new page (Optional, mostly for dev/admin power users)
     */
     public function store(Request $request)
     {
         // Simple role check
         if (!auth()->check() || auth()->user()->role !== 'admin') {
             return response()->json(['message' => 'Unauthorized'], 403);
         }
 
         $data = $request->validate([
             'slug' => 'required|string|unique:pages,slug',
             'title' => 'required|string',
             'hero_title' => 'nullable|string',
             'hero_subtitle' => 'nullable|string',
             'hero_image' => 'nullable|string',
             'content' => 'nullable|array'
         ]);
 
         $page = Page::create($data);
 
         return response()->json([
             'message' => 'Page created successfully',
             'page' => $page
         ], 201);
     }
}
