@extends('layouts.admin')

@section('title', 'Edit Customer')

@section('header')
    <h1 class="text-xl font-semibold text-gray-900">Edit Customer: {{ $customer->full_name }}</h1>
@endsection

@section('content')
    <form action="{{ route('admin.customers.update', $customer) }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf @method('PUT')
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">First Name</label>
                <input type="text" name="first_name" value="{{ old('first_name') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                @error('first_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Last Name</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                @error('last_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Address (optional)</label>
                <textarea name="address" rows="2" class="mt-1 block w-full rounded border-gray-300 shadow-sm">{{ old('address') }}</textarea>
                @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <a href="{{ route('admin.customers.index') }}" class="mr-3 px-4 py-2 border border-gray-300 rounded text-sm">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">Save Customer</button>
        </div>
    </form>
@endsection