<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        return \App\Models\Faq::orderBy('order', 'asc')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean'
        ]);

        $faq = \App\Models\Faq::create($validated);

        return response()->json($faq, 201);
    }

    public function show(string $id)
    {
        return \App\Models\Faq::findOrFail($id);
    }

    public function update(Request $request, string $id)
    {
        $faq = \App\Models\Faq::findOrFail($id);
        
        $validated = $request->validate([
            'question' => 'sometimes|required|string',
            'answer' => 'sometimes|required|string',
            'order' => 'sometimes|required|integer|min:0',
            'is_active' => 'boolean'
        ]);

        $faq->update($validated);

        return response()->json($faq);
    }

    public function destroy(string $id)
    {
        \App\Models\Faq::findOrFail($id)->delete();
        return response()->noContent();
    }
}
