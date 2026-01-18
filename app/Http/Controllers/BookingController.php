<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(\App\Models\Booking::with('tour.destination')->where('user_id', auth()->id())->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'tour_id' => 'required|exists:tours,id',
            'travel_date' => 'required|date|after:today',
            'num_travelers' => 'required|integer|min:1',
        ]);

        $tour = \App\Models\Tour::findOrFail($request->tour_id);

        // Check availability
        $currentBookings = \App\Models\Booking::where('tour_id', $tour->id)
            ->where('travel_date', $request->travel_date)
            ->where('status', '!=', 'cancelled') // Ignore cancelled bookings
            ->sum('num_travelers');

        if (($currentBookings + $request->num_travelers) > $tour->max_travelers) {
            return response()->json(['message' => 'Tour is fully booked for this date. Available seats: ' . ($tour->max_travelers - $currentBookings)], 400);
        }

        $total_price = $tour->price * $request->num_travelers;

        $booking = \App\Models\Booking::create([
            'user_id' => auth()->id(),
            'tour_id' => $request->tour_id,
            'travel_date' => $request->travel_date,
            'num_travelers' => $request->num_travelers,
            'total_price' => $total_price,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        return response()->json($booking, 201);
    }

    public function show($id)
    {
        $booking = \App\Models\Booking::with('tour.destination')->where('user_id', auth()->id())->findOrFail($id);
        return response()->json($booking);
    }

    public function destroy($id)
    {
        $booking = \App\Models\Booking::where('user_id', auth()->id())->findOrFail($id);
        $booking->update(['status' => 'cancelled']);
        return response()->json(['message' => 'Booking cancelled']);
    }
}
