<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_organizer_can_create_ticket_for_own_event()
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $organizer->id]);

        $response = $this->actingAs($organizer)->postJson("/api/events/{$event->id}/tickets", [
            'type' => 'VIP',
            'price' => 100.00,
            'quantity' => 50,
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['type' => 'VIP']);
        
        $this->assertEquals(1, $event->tickets()->count());
    }

    public function test_organizer_cannot_create_ticket_for_others_event()
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $otherOrganizer = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $otherOrganizer->id]);

        $response = $this->actingAs($organizer)->postJson("/api/events/{$event->id}/tickets", [
            'type' => 'VIP',
            'price' => 100.00,
            'quantity' => 50,
        ]);

        $response->assertStatus(403);
    }

    public function test_organizer_can_update_own_ticket()
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $organizer->id]);
        $ticket = Ticket::factory()->create(['event_id' => $event->id]);

        $response = $this->actingAs($organizer)->putJson("/api/tickets/{$ticket->id}", [
            'price' => 150.00,
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['price' => 150.00]);
        
        $this->assertEquals(150.00, $ticket->fresh()->price);
    }

    public function test_organizer_can_delete_own_ticket()
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $organizer->id]);
        $ticket = Ticket::factory()->create(['event_id' => $event->id]);

        $response = $this->actingAs($organizer)->deleteJson("/api/tickets/{$ticket->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }
}
