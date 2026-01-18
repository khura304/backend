<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomBooking;

class CustomBookingController extends Controller
{
    /**
     * Store a new custom booking request (public endpoint)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'destination' => 'nullable|string|max:255',
            'travel_date' => 'nullable|date|after:today',
            'num_travelers' => 'required|integer|min:1|max:50',
            'duration_days' => 'nullable|integer|min:1|max:365',
            'budget' => 'nullable|numeric|min:0',
            'special_requirements' => 'nullable|string|max:2000',
        ]);

        $customBooking = CustomBooking::create($validated);

        return response()->json([
            'message' => 'Custom booking request submitted successfully! We will contact you soon.',
            'data' => $customBooking
        ], 201);
    }

    /**
     * Display a listing of all custom bookings (admin only)
     */
    public function index(Request $request)
    {
        $query = CustomBooking::query();

        // Filter by status if provided
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('destination', 'like', "%{$search}%");
            });
        }

        // Sort by newest first
        $customBookings = $query->orderBy('created_at', 'desc')->get();

        return response()->json($customBookings);
    }

    /**
     * Display a single custom booking (admin only)
     */
    public function show($id)
    {
        $customBooking = CustomBooking::findOrFail($id);
        return response()->json($customBooking);
    }

    /**
     * Update the status of a custom booking (admin only)
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,contacted,completed,cancelled',
        ]);

        $customBooking = CustomBooking::findOrFail($id);
        $customBooking->update($validated);

        return response()->json([
            'message' => 'Status updated successfully',
            'data' => $customBooking
        ]);
    }

    /**
     * Delete a custom booking (admin only)
     */
    public function destroy($id)
    {
        $customBooking = CustomBooking::findOrFail($id);
        $customBooking->delete();

        return response()->json([
            'message' => 'Custom booking deleted successfully'
        ]);
    }
}
