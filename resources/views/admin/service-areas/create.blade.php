@extends('layouts.admin')

@section('title', 'Add Service Area')

@section('header')
    <h1 class="text-xl font-semibold text-gray-900">Add New Service Area</h1>
@endsection

@section('content')
    <form action="{{ route('admin.service-areas.store') }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Slug (auto-generated if empty)</label>
                <input type="text" name="slug" value="{{ old('slug') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Description (optional)</label>
                <textarea name="description" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center gap-6">
                <div class="flex-1">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Active</span>
                    </label>
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700">Display Order</label>
                    <input type="number" name="display_order" value="{{ old('display_order', 0) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <a href="{{ route('admin.service-areas.index') }}" class="mr-3 px-4 py-2 border border-gray-300 rounded text-sm">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">Create Area</button>
        </div>
    </form>
@endsection