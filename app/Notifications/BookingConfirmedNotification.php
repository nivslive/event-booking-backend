<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingConfirmedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('Your booking has been confirmed!')
                    ->line("Event: {$this->booking->ticket->event->title}")
                    ->line("Tickets: {$this->booking->quantity}")
                    ->action('View Booking', url('/api/bookings/' . $this->booking->id))
                    ->line('Thank you for using our application!');
    }
}
