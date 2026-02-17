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
}
