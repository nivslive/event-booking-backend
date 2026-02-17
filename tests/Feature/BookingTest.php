<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_book_ticket()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create(['quantity' => 10]);

        $response = $this->actingAs($user)->postJson("/api/tickets/{$ticket->id}/bookings", [
            'quantity' => 2,
        ]);

        $response->assertStatus(201);
        $this->assertEquals(8, $ticket->fresh()->quantity);
        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'ticket_id' => $ticket->id,
            'quantity' => 2,
        ]);
    }

    public function test_cannot_book_more_than_available()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create(['quantity' => 1]);

        $response = $this->actingAs($user)->postJson("/api/tickets/{$ticket->id}/bookings", [
            'quantity' => 2,
        ]);

        $response->assertStatus(400);
        $this->assertEquals(1, $ticket->fresh()->quantity);
    }

    public function test_user_can_cancel_booking()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create(['quantity' => 10]);
        
        $booking = $user->bookings()->create([
            'ticket_id' => $ticket->id,
            'quantity' => 2,
            'status' => 'pending',
        ]);
        
        // Decrease ticket quantity manually as it was done in controller for store
        $ticket->decrement('quantity', 2);

        $response = $this->actingAs($user)->putJson("/api/bookings/{$booking->id}/cancel");

        $response->assertStatus(200);
        $this->assertEquals('cancelled', $booking->fresh()->status);
        $this->assertEquals(10, $ticket->fresh()->quantity);
    }

    public function test_cannot_cancel_already_cancelled_booking()
    {
        $user = User::factory()->create();
        $booking = $user->bookings()->create([
            'ticket_id' => Ticket::factory()->create()->id,
            'quantity' => 1,
            'status' => 'cancelled',
        ]);

        $response = $this->actingAs($user)->putJson("/api/bookings/{$booking->id}/cancel");

        $response->assertStatus(400);
    }
}
