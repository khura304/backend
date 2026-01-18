<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate(['tour_id' => 'required|exists:tours,id']);
        
        $query = \App\Models\Review::with('user')->where('tour_id', $request->tour_id);
        
        // Only show approved reviews to non-admin users
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            $query->approved();
        }
        
        $reviews = $query->latest()->get();
        return response()->json($reviews);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5',
        ]);

        $review = \App\Models\Review::create([
            'user_id' => auth()->id(),
            'tour_id' => $request->tour_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'status' => 'pending',
        ]);

        return response()->json($review, 201);
    }

    public function update(Request $request, $id)
    {
        $review = \App\Models\Review::find($id);
        
        if (!$review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        // Check if the authenticated user owns this review
        if ($review->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'rating' => 'sometimes|integer|min:1|max:5',
            'comment' => 'sometimes|string|min:5',
        ]);

        $review->update($request->only(['rating', 'comment']));

        return response()->json($review);
    }

    public function destroy($id)
    {
        $review = \App\Models\Review::find($id);
        
        if (!$review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        // Check if the authenticated user owns this review
        if ($review->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review->delete();

        return response()->json(['message' => 'Review deleted successfully']);
    }
}
