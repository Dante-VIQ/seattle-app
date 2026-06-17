@extends('layouts.admin')

@section('title', 'Create Booking')

@section('header')
    <h1 class="text-xl font-semibold text-gray-900">Create New Booking</h1>
@endsection

@section('content')
    <form action="{{ route('admin.bookings.store') }}" method="POST" class="bg-white p-6 rounded shadow max-w-2xl">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Customer -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Customer</label>
                <select name="customer_id" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    <option value="">Select Customer</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->full_name }} ({{ $customer->email }})
                        </option>
                    @endforeach
                </select>
                @error('customer_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Service Type -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Service Type</label>
                <select name="service_type" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    <option value="airport_transfer" {{ old('service_type') == 'airport_transfer' ? 'selected' : '' }}>Airport Transfer</option>
                    <option value="hourly" {{ old('service_type') == 'hourly' ? 'selected' : '' }}>Hourly</option>
                    <option value="point_to_point" {{ old('service_type') == 'point_to_point' ? 'selected' : '' }}>Point to Point</option>
                    <option value="event" {{ old('service_type') == 'event' ? 'selected' : '' }}>Event</option>
                </select>
                @error('service_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Vehicle Type -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Vehicle Type</label>
                <select name="vehicle_type" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    <option value="sedan" {{ old('vehicle_type') == 'sedan' ? 'selected' : '' }}>Sedan</option>
                    <option value="suv" {{ old('vehicle_type') == 'suv' ? 'selected' : '' }}>SUV</option>
                    <option value="van" {{ old('vehicle_type') == 'van' ? 'selected' : '' }}>Van</option>
                    <option value="luxury" {{ old('vehicle_type') == 'luxury' ? 'selected' : '' }}>Luxury</option>
                </select>
                @error('vehicle_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Pickup Location -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Pickup Location</label>
                <input type="text" name="pickup_location" value="{{ old('pickup_location') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" placeholder="Enter pickup address" required>
                @error('pickup_location') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Drop-off Location -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Drop-off Location</label>
                <input type="text" name="dropoff_location" value="{{ old('dropoff_location') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" placeholder="Enter drop-off address" required>
                @error('dropoff_location') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Pickup Datetime -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Pickup Date & Time</label>
                <input type="datetime-local" name="pickup_datetime" value="{{ old('pickup_datetime') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                @error('pickup_datetime') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Total Amount -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Total Amount ($)</label>
                <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" placeholder="0.00">
                @error('total_amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                </select>
            </div>

            <!-- Notes -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Notes</label>
                <textarea name="notes" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm">{{ old('notes') }}</textarea>
                @error('notes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('admin.bookings.index') }}" class="mr-3 px-4 py-2 border border-gray-300 rounded text-sm">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">Create Booking</button>
        </div>
    </form>
@endsection