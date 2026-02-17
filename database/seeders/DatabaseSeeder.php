<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 2 Admins
        User::factory(2)->create([
            'role' => 'admin',
        ]);

        // 3 Organizers
        $organizers = User::factory(3)->create(['role' => 'organizer']);

        // 10 Customers
        $customers = User::factory(10)->create(['role' => 'customer']);

        // 5 Events (distributed among organizers)
        $events = Event::factory(5)->recycle($organizers)->create();

        // 15 Tickets (distributed among events)
        $tickets = Ticket::factory(15)->recycle($events)->create();

        // 20 Bookings (distributed among customers and tickets)
        $bookings = Booking::factory(20)
            ->recycle($customers)
            ->recycle($tickets)
            ->create([
                'status' => 'confirmed',
            ]);

        // Payments for confirmed bookings
        foreach ($bookings as $booking) {
            Payment::factory()->create([
                'booking_id' => $booking->id,
                'amount' => $booking->ticket->price * $booking->quantity,
                'status' => 'success',
            ]);
            
            // Decrease ticket quantity
            $booking->ticket->decrement('quantity', $booking->quantity);
        }
    }
}
