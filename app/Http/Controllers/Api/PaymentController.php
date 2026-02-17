<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\PaymentService;
use App\Notifications\BookingConfirmedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function store(Request $request, $booking_id)
    {
        $booking = Booking::with('ticket')->findOrFail($booking_id);

        if ($request->user()->id !== $booking->user_id) {
             abort(403, 'Unauthorized action.');
        }

        if ($booking->status === 'confirmed') {
            return response()->json(['message' => 'Booking already paid.'], 400);
        }

        if ($booking->status === 'cancelled') {
            return response()->json(['message' => 'Booking is cancelled.'], 400);
        }

        $amount = $booking->ticket->price * $booking->quantity;

        // Process payment
        $result = $this->paymentService->process($amount);

        if (!$result->success) {
            return response()->json(['message' => 'Payment failed.'], 400);
        }

        DB::transaction(function () use ($booking, $amount) {
            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $amount,
                'status' => 'success',
            ]);

            $booking->update(['status' => 'confirmed']);
        });

        // Send notification
        $booking->user->notify(new BookingConfirmedNotification($booking));

        return response()->json(['message' => 'Payment successful', 'booking' => $booking]);
    }

    public function show(Request $request, $id)
    {
        $payment = Payment::with('booking')->findOrFail($id);

        if ($request->user()->id !== $payment->booking->user_id && $request->user()->role !== 'admin') {
             abort(403, 'Unauthorized action.');
        }

        return response()->json($payment);
    }
}
