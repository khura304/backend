<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;

class DestinationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Destination::withCount('tours')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string',
        ]);

        $destination = Destination::create(array_merge(
            $request->all(),
            ['slug' => \Illuminate\Support\Str::slug($request->name)]
        ));

        return response()->json($destination, 201);
    }

    public function show($id)
    {
        $destination = Destination::with('tours')->find($id);
        if (!$destination) return response()->json(['message' => 'Not found'], 404);
        return response()->json($destination);
    }

    public function update(Request $request, $id)
    {
        $destination = Destination::find($id);
        if (!$destination) return response()->json(['message' => 'Not found'], 404);
        
        $data = $request->all();
        if ($request->has('name')) {
            $data['slug'] = \Illuminate\Support\Str::slug($request->name);
        }
        
        $destination->update($data);
        return response()->json($destination);
    }

    public function destroy($id)
    {
        $destination = Destination::find($id);
        if (!$destination) return response()->json(['message' => 'Not found'], 404);
        
        $destination->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
