<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tour;

class TourController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Tour::with('destination')
            ->withCount(['reviews' => function ($q) {
                $q->where('status', 'approved');
            }])
            ->withAvg(['reviews' => function ($q) {
                $q->where('status', 'approved');
            }], 'rating');

        if ($request->has('featured')) {
            $query->where('is_featured', true);
        }

        if ($request->has('destination_id')) {
            $query->where('destination_id', $request->destination_id);
        }

        // New Search Filters
        if ($request->has('destination')) {
            $dest = $request->destination;
            $query->whereHas('destination', function($q) use ($dest) {
                $q->where('name', 'like', "%{$dest}%")
                  ->orWhere('city', 'like', "%{$dest}%");
            });
        }

        if ($request->has('budget')) {
            $query->where('price', '<=', $request->budget);
        }

        // Date Range Search
        if ($request->has('start_date')) {
            $query->where('start_date', '>=', $request->start_date);
        }
        // Legacy support for 'date' param as start_date
        elseif ($request->has('date')) {
             $query->where('start_date', '>=', $request->date);
        }

        if ($request->has('end_date')) {
            // Find tours that start before or on the end date
            // This logic assumes we are looking for tours available within the range
            $query->where('start_date', '<=', $request->end_date);
        }

        if ($request->has('min_duration')) {
            $query->where('duration_days', '>=', $request->min_duration);
        }

        if ($request->has('max_duration')) {
            $query->where('duration_days', '<=', $request->max_duration);
        }

        // Sorting
        if ($request->has('sort_by')) {
            $sortField = $request->sort_by;
            $sortOrder = $request->input('sort_order', 'asc');
            
            // Allow sorting by price, duration, or created_at
            if (in_array($sortField, ['price', 'duration_days', 'created_at'])) {
                $query->orderBy($sortField, $sortOrder);
            }
        } else {
            // Default sort
            $query->orderBy('created_at', 'desc');
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'duration_days' => 'required|integer',
        ]);

        $tour = Tour::create(array_merge(
            $request->all(),
            ['slug' => \Illuminate\Support\Str::slug($request->title)]
        ));

        return response()->json($tour, 201);
    }

    public function show($id)
    {
        $tour = Tour::with('destination')
            ->withCount(['reviews' => function ($q) {
                $q->where('status', 'approved');
            }])
            ->withAvg(['reviews' => function ($q) {
                $q->where('status', 'approved');
            }], 'rating')
            ->find($id);
        if (!$tour) return response()->json(['message' => 'Not found'], 404);
        return response()->json($tour);
    }

    public function update(Request $request, $id)
    {
        $tour = Tour::find($id);
        if (!$tour) return response()->json(['message' => 'Not found'], 404);
        
        $tour->update($request->all());
        return response()->json($tour);
    }

    public function destroy($id)
    {
        $tour = Tour::find($id);
        if (!$tour) return response()->json(['message' => 'Not found'], 404);
        
        $tour->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
