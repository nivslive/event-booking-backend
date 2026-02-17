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
}
