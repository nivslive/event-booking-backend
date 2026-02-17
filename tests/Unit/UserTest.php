<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_have_events(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->create(['created_by' => $user->id]);

        $this->assertTrue($user->events->contains($event));
        $this->assertEquals(1, $user->events->count());
    }

    public function test_user_can_have_bookings(): void
    {
        $user = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $user->id]);

        $this->assertTrue($user->bookings->contains($booking));
        $this->assertEquals(1, $user->bookings->count());
    }

    public function test_user_has_correct_roles(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $this->assertEquals('admin', $admin->role);
        $this->assertEquals('customer', $customer->role);
    }
}
