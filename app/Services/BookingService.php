<?php

// app/Services/BookingService.php
namespace App\Services;

use App\Models\Booking;
use App\Notifications\BookingConfirmation;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function createBooking(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            $booking = Booking::create($data);

            // Send confirmation notification (queued)
            if ($booking->customer && $booking->customer->email) {
                $booking->customer->notify((new BookingConfirmation($booking))->delay(now()->addSeconds(10)));
            }

            // later: log activity

            return $booking;
        });
    }

    public function updateBooking(Booking $booking, array $data): Booking
    {
        return DB::transaction(function () use ($booking, $data) {
            $oldStatus = $booking->status;
            $booking->update($data);

            // If status changed to confirmed, maybe send another notification?
            if ($oldStatus !== $booking->status && $booking->status === 'confirmed') {
                // Notify customer about status change (optional)
            }

            return $booking->fresh();
        });
    }

    public function deleteBooking(Booking $booking): void
    {
        $booking->delete();  // soft delete
    }

    public function updateStatus(Booking $booking, string $status): Booking
    {
        return $this->updateBooking($booking, ['status' => $status]);
    }
}