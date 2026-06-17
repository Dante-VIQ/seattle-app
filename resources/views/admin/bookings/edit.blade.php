@extends('layouts.admin')

@section('title', 'Edit Booking')

@section('header')
    <h1 class="text-xl font-semibold text-gray-900">Edit Booking #{{ $booking->booking_reference }}</h1>
@endsection

@section('content')
    <form action="{{ route('admin.bookings.update', $booking) }}" method="POST" class="bg-white p-6 rounded shadow max-w-2xl">
        @csrf @method('PUT')

        {{-- Same fields as create, with value="old('field', $booking->field)" --}}

        <div class="mt-6 flex justify-end">
            <a href="{{ route('admin.bookings.index') }}" class="mr-3 px-4 py-2 border border-gray-300 rounded text-sm">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">Update Booking</button>
        </div>
    </form>
@endsection