<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class PreventDoubleBookingMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        // The route parameter for ticket booking is usually 'id' (ticket_id) based on prompt:
        // POST /api/tickets/{id}/bookings
        $ticketId = $request->route('id'); 

        if (!$user || !$ticketId) {
            return $next($request);
        }

        $lockKey = "booking_lock:user:{$user->id}:ticket:{$ticketId}";

        // Acquire lock for 10 seconds to prevent rapid double submission
        $lock = Cache::lock($lockKey, 10);

        if (!$lock->get()) {
             return response()->json([
                 'message' => 'A booking is already in progress. Please wait.'
             ], 429);
        }

        try {
            return $next($request);
        } finally {
            $lock->release();
        }
    }
}
