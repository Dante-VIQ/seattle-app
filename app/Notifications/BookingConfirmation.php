<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingConfirmation extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Booking Confirmation – ' . $this->booking->booking_reference)
            ->greeting('Hello ' . $notifiable->first_name . '!')
            ->line('Your booking has been created successfully.')
            ->line('Reference: ' . $this->booking->booking_reference)
            ->line('Pickup: ' . $this->booking->pickup_location)
            ->line('Drop-off: ' . $this->booking->dropoff_location)
            ->line('Date & Time: ' . $this->booking->pickup_datetime->format('F j, Y, g:i a'))
            ->action('View Booking', url('/admin/bookings/' . $this->booking->id))
            ->line('Thank you for choosing Seattle Mobility!');
    }
}