<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_belongs_to_event(): void
    {
        $event = Event::factory()->create();
        $ticket = Ticket::factory()->create(['event_id' => $event->id]);

        $this->assertInstanceOf(Event::class, $ticket->event);
        $this->assertEquals($event->id, $ticket->event->id);
    }

    public function test_ticket_has_bookings(): void
    {
        $ticket = Ticket::factory()->create();
        $booking = Booking::factory()->create(['ticket_id' => $ticket->id]);

        $this->assertTrue($ticket->bookings->contains($booking));
        $this->assertEquals(1, $ticket->bookings->count());
    }
}
