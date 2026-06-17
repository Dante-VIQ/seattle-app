@extends('layouts.admin')

@section('title', 'Booking Details')

@section('header')
    <h1 class="text-xl font-semibold text-gray-900">Booking #{{ $booking->booking_reference }}</h1>
@endsection

@section('content')
    <div class="bg-white shadow rounded-lg p-6 max-w-2xl">
        <dl class="grid grid-cols-2 gap-4">
            <div><dt class="text-sm font-medium text-gray-500">Customer</dt><dd class="text-sm">{{ $booking->customer->full_name ?? 'N/A' }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Service Type</dt><dd class="text-sm">{{ $booking->service_type }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Vehicle</dt><dd class="text-sm">{{ $booking->vehicle_type }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Status</dt><dd class="text-sm"><x-badge :status="$booking->status" /></dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Pickup Location</dt><dd class="text-sm">{{ $booking->pickup_location }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Drop-off</dt><dd class="text-sm">{{ $booking->dropoff_location }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Pickup Date</dt><dd class="text-sm">{{ $booking->pickup_datetime->format('F j, Y H:i') }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Total Amount</dt><dd class="text-sm">${{ number_format($booking->total_amount, 2) }}</dd></div>
            <div class="col-span-2"><dt class="text-sm font-medium text-gray-500">Notes</dt><dd class="text-sm">{{ $booking->notes ?? '—' }}</dd></div>
        </dl>
        <div class="mt-6">
            <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn-primary">Edit</a>
            <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" class="inline ml-2">
                @csrf @method('DELETE')
                <button class="btn-danger" onclick="return confirm('Delete this booking?')">Delete</button>
            </form>
        </div>
    </div>
@endsection