<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function createSession(Request $request)
    {
        $request->validate(['booking_id' => 'required|exists:bookings,id']);

        $booking = \App\Models\Booking::with('tour')->where('user_id', auth()->id())->findOrFail($request->booking_id);

        if ($booking->payment_status === 'paid') {
            return response()->json(['message' => 'Booking already paid'], 400);
        }

        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        $frontendUrl = $request->header('Origin') ?? env('FRONTEND_URL');

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $booking->tour->title,
                        ],
                        'unit_amount' => $booking->total_price * 100,
                    ],
                    'quantity' => 1,
                ]
            ],
            'mode' => 'payment',
            'success_url' => $frontendUrl . '/dashboard?payment=success&booking_id=' . $booking->id . '&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $frontendUrl . '/dashboard?payment=cancel',
            'client_reference_id' => $booking->id,
        ]);

        return response()->json(['url' => $session->url]);
    }

    public function handleSuccess(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'session_id' => 'required|string'
        ]);

        $booking = \App\Models\Booking::where('user_id', auth()->id())->findOrFail($request->booking_id);

        if ($booking->payment_status === 'paid') {
            return response()->json(['message' => 'Booking already paid']);
        }

        try {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
            $session = \Stripe\Checkout\Session::retrieve($request->session_id);

            if ($session->payment_status !== 'paid') {
                return response()->json(['message' => 'Payment not verified'], 400);
            }

            // Verify the booking ID matches
            if ($session->client_reference_id != $booking->id) {
                return response()->json(['message' => 'Invalid payment session'], 400);
            }

            $booking->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'transaction_id' => $session->payment_intent // Store payment intent ID
            ]);

            return response()->json(['message' => 'Payment successful and booking confirmed']);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Payment verification failed: ' . $e->getMessage()], 500);
        }
    }
}
