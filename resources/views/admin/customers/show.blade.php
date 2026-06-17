@extends('layouts.admin')

@section('title', 'Customer Details')

@section('header')
    <h1 class="text-xl font-semibold text-gray-900">Customer: {{ $customer->full_name }}</h1>
@endsection

@section('content')
    <div class="bg-white shadow rounded-lg p-6 mb-6 max-w-2xl">
        <dl class="grid grid-cols-2 gap-4">
            <div><dt class="text-sm font-medium text-gray-500">Email</dt><dd class="text-sm">{{ $customer->email }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Phone</dt><dd class="text-sm">{{ $customer->phone }}</dd></div>
            <div class="col-span-2"><dt class="text-sm font-medium text-gray-500">Address</dt><dd class="text-sm">{{ $customer->address ?? '—' }}</dd></div>
        </dl>
        <div class="mt-4">
            <a href="{{ route('admin.customers.edit', $customer) }}" class="text-indigo-600 hover:underline text-sm">Edit</a>
        </div>
    </div>

    <!-- Recent Bookings -->
    <h2 class="text-lg font-medium mb-4">Recent Bookings</h2>
    @if($customer->bookings->count())
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ref</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pickup</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date/Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($customer->bookings as $booking)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="text-blue-600 hover:underline">{{ $booking->booking_reference }}</a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ Str::limit($booking->pickup_location, 30) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $booking->pickup_datetime->format('M d, Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-badge :status="$booking->status" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-gray-500">No bookings yet.</p>
    @endif
    <div class="mt-4">
        <a href="{{ route('admin.bookings.index') }}" class="text-sm text-blue-600 hover:underline">View all bookings</a>
    </div>
@endsection