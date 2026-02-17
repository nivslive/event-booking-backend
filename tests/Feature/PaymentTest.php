<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Notifications\BookingConfirmedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_pay_booking()
    {
        Notification::fake();

        $user = User::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'quantity' => 1,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->postJson("/api/bookings/{$booking->id}/payment");

        $response->assertStatus(200);
        $this->assertEquals('confirmed', $booking->fresh()->status);
        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'status' => 'success',
        ]);

        Notification::assertSentTo(
            $user,
            BookingConfirmedNotification::class
        );
    }

    public function test_cannot_pay_already_paid_booking()
    {
        $user = User::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->postJson("/api/bookings/{$booking->id}/payment");

        $response->assertStatus(400)
            ->assertJson(['message' => 'Booking already paid.']);
    }

    public function test_cannot_pay_cancelled_booking()
    {
        $user = User::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'status' => 'cancelled',
        ]);

        $response = $this->actingAs($user)->postJson("/api/bookings/{$booking->id}/payment");

        $response->assertStatus(400)
            ->assertJson(['message' => 'Booking is cancelled.']);
    }
}
