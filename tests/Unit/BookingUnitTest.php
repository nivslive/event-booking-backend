<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $booking->user);
        $this->assertEquals($user->id, $booking->user->id);
    }

    public function test_booking_belongs_to_ticket(): void
    {
        $ticket = Ticket::factory()->create();
        $booking = Booking::factory()->create(['ticket_id' => $ticket->id]);

        $this->assertInstanceOf(Ticket::class, $booking->ticket);
        $this->assertEquals($ticket->id, $booking->ticket->id);
    }

    public function test_booking_has_one_payment(): void
    {
        $booking = Booking::factory()->create();
        $payment = Payment::factory()->create(['booking_id' => $booking->id]);

        $this->assertInstanceOf(Payment::class, $booking->payment);
        $this->assertEquals($payment->id, $booking->payment->id);
    }
}
