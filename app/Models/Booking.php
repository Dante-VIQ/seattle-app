<?php

// app/Models/Booking.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_reference',
        'customer_id',
        'pickup_location',
        'dropoff_location',
        'pickup_datetime',
        'service_type',
        'vehicle_type',
        'status',
        'notes',
        'total_amount',
    ];

    protected $casts = [
        'pickup_datetime' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($booking) {
            $booking->booking_reference = self::generateReference();
        });
    }

    public static function generateReference(): string
    {
        do {
            $ref = 'BK-' . strtoupper(Str::random(8));
        } while (self::where('booking_reference', $ref)->exists());

        return $ref;
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Status helpers
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    // ... other helpers as needed
}