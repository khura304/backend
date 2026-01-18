<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function stats()
    {
        // Simple role check
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'total_tours' => \App\Models\Tour::count(),
            'total_bookings' => \App\Models\Booking::count(),
            'total_users' => \App\Models\User::count(),
            'total_destinations' => \App\Models\Destination::count(),
            'total_revenue' => \App\Models\Booking::where('payment_status', 'paid')->sum('total_price'),
            'recent_bookings' => \App\Models\Booking::with(['user', 'tour'])->latest()->take(5)->get(),
        ]);
    }

    public function bookings()
    {
        // Simple role check
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $bookings = \App\Models\Booking::with(['user', 'tour.destination'])
            ->latest()
            ->get();

        return response()->json($bookings);
    }

    public function cancelBooking($id)
    {
        // Simple role check
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $booking = \App\Models\Booking::findOrFail($id);
        $booking->update(['status' => 'cancelled']);

        return response()->json(['message' => 'Booking cancelled successfully']);
    }

    public function reviews(Request $request)
    {
        // Simple role check
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $query = \App\Models\Review::with(['user', 'tour']);

        // Filter by status if provided
        if ($request->has('status') && in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }

        $reviews = $query->latest()->get();

        return response()->json($reviews);
    }

    public function approveReview($id)
    {
        // Simple role check
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review = \App\Models\Review::findOrFail($id);
        $review->update(['status' => 'approved']);

        return response()->json(['message' => 'Review approved successfully', 'review' => $review]);
    }

    public function rejectReview($id)
    {
        // Simple role check
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review = \App\Models\Review::findOrFail($id);
        $review->update(['status' => 'rejected']);

        return response()->json(['message' => 'Review rejected successfully', 'review' => $review]);
    }

    public function deleteReview($id)
    {
        // Simple role check
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review = \App\Models\Review::findOrFail($id);
        $review->delete();

        return response()->json(['message' => 'Review deleted successfully']);
    }
}
