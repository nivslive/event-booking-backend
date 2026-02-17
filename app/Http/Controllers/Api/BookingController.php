<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        // Customer: bookings próprios
        return $request->user()->bookings()->with(['ticket.event', 'payment'])->latest()->paginate(10);
    }

    public function store(Request $request, $ticket_id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Use DB Transaction to ensure ticket quantity and booking creation are atomic
        return DB::transaction(function () use ($request, $ticket_id) {
            // Lock the ticket row for update to prevent race conditions on quantity
            $ticket = Ticket::lockForUpdate()->find($ticket_id);
            
            if (!$ticket) {
                 return response()->json(['message' => 'Ticket not found.'], 404);
            }

            if ($ticket->quantity < $request->quantity) {
                return response()->json(['message' => 'Not enough tickets available.'], 400);
            }

            $ticket->decrement('quantity', $request->quantity);

            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'ticket_id' => $ticket->id,
                'quantity' => $request->quantity,
                'status' => 'pending',
            ]);

            return response()->json($booking, 201);
        });
    }

    public function cancel(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if ($request->user()->id !== $booking->user_id && $request->user()->role !== 'admin') {
             abort(403, 'Unauthorized action.');
        }

        if ($booking->status === 'cancelled') {
             return response()->json(['message' => 'Booking already cancelled.'], 400);
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'cancelled']);
            
            // Restore ticket quantity
            $booking->ticket()->increment('quantity', $booking->quantity);
            
            // Refund payment if exists
            if ($booking->payment && $booking->payment->status === 'success') {
                $booking->payment->update(['status' => 'refunded']);
            }
        });

        return response()->json(['message' => 'Booking cancelled successfully.']);
    }
}
