<?php

namespace Tests\Unit;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->create(['created_by' => $user->id]);

        $this->assertInstanceOf(User::class, $event->user);
        $this->assertEquals($user->id, $event->user->id);
    }

    public function test_event_filter_by_date_scope(): void
    {
        $date = now()->addDays(5)->format('Y-m-d');
        $event1 = Event::factory()->create(['date' => $date]);
        $event2 = Event::factory()->create(['date' => now()->addDays(10)]);

        $results = Event::filterByDate($date)->get();

        $this->assertTrue($results->contains($event1));
        $this->assertFalse($results->contains($event2));
    }

    public function test_event_search_by_title_scope(): void
    {
        $event1 = Event::factory()->create(['title' => 'Laravel Conference']);
        $event2 = Event::factory()->create(['title' => 'PHP Meetup']);

        $results = Event::searchByTitle('Laravel')->get();

        $this->assertTrue($results->contains($event1));
        $this->assertFalse($results->contains($event2));
    }
}
