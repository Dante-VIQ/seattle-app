<?php

// app/Http/Requests/UpdateBookingRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('edit bookings');
    }

    public function rules(): array
    {
        return [
            'customer_id'      => 'required|exists:customers,id',
            'pickup_location'  => 'required|string|max:255',
            'dropoff_location' => 'required|string|max:255',
            'pickup_datetime'  => 'required|date|after:now',
            'service_type'     => 'required|string|max:50',
            'vehicle_type'     => 'required|string|max:50',
            'status'           => 'required|in:pending,confirmed,in_progress,completed,cancelled',
            'notes'            => 'nullable|string|max:1000',
            'total_amount'     => 'nullable|numeric|min:0',
        ];
    }
}
