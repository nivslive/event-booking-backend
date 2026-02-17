<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    public function test_organizer_can_create_event()
    {
        $organizer = User::factory()->create(['role' => 'organizer']);

        $response = $this->actingAs($organizer)->postJson('/api/events', [
            'title' => 'Test Event',
            'description' => 'Description',
            'date' => now()->addWeek()->toDateTimeString(),
            'location' => 'Venue',
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['title' => 'Test Event']);
    }

    public function test_customer_cannot_create_event()
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($customer)->postJson('/api/events', [
            'title' => 'Test Event',
            'description' => 'Description',
            'date' => now()->addWeek()->toDateTimeString(),
            'location' => 'Venue',
        ]);

        $response->assertStatus(403);
    }

    public function test_can_list_events()
    {
        Event::factory(3)->create();

        $response = $this->getJson('/api/events');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_organizer_can_update_own_event()
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $organizer->id]);

        $response = $this->actingAs($organizer)->putJson("/api/events/{$event->id}", [
            'title' => 'Updated Event Title',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Updated Event Title']);
        
        $this->assertEquals('Updated Event Title', $event->fresh()->title);
    }

    public function test_organizer_cannot_update_others_event()
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $otherOrganizer = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $otherOrganizer->id]);

        $response = $this->actingAs($organizer)->putJson("/api/events/{$event->id}", [
            'title' => 'Hacked Event',
        ]);

        $response->assertStatus(403);
    }

    public function test_organizer_can_delete_own_event()
    {
        $organizer = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $organizer->id]);

        $response = $this->actingAs($organizer)->deleteJson("/api/events/{$event->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_create_event_validation_errors()
    {
        $organizer = User::factory()->create(['role' => 'organizer']);

        $response = $this->actingAs($organizer)->postJson('/api/events', [
            'title' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'description', 'date', 'location']);
    }
}
