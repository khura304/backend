<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        return \App\Models\Testimonial::latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $testimonial = \App\Models\Testimonial::create($validated);

        return response()->json($testimonial, 201);
    }

    public function show(string $id)
    {
        return \App\Models\Testimonial::findOrFail($id);
    }

    public function update(Request $request, string $id)
    {
        $testimonial = \App\Models\Testimonial::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'role' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'rating' => 'sometimes|required|integer|min:1|max:5',
            'image' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $testimonial->update($validated);

        return response()->json($testimonial);
    }

    public function destroy(string $id)
    {
        \App\Models\Testimonial::findOrFail($id)->delete();
        return response()->noContent();
    }
}
