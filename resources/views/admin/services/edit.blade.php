@extends('layouts.admin')

@section('title', 'Edit Service')

@section('header')
    <h1 class="text-xl font-semibold text-gray-900">Edit Service: {{ $service->name }}</h1>
@endsection

@section('content')
    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow max-w-2xl">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" value="{{ old('name', $service->name) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <!-- Slug -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $service->slug) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
            </div>
            <!-- Short Desc -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Short Description</label>
                <textarea name="short_description" rows="2" class="mt-1 block w-full rounded border-gray-300 shadow-sm">{{ old('short_description', $service->short_description) }}</textarea>
            </div>
            <!-- Full Desc -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Full Description</label>
                <textarea name="description" rows="4" class="mt-1 block w-full rounded border-gray-300 shadow-sm">{{ old('description', $service->description) }}</textarea>
            </div>
            <!-- Icon -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Icon</label>
                <input type="text" name="icon" value="{{ old('icon', $service->icon) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
            </div>
            <!-- Image -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Image</label>
                @if($service->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="h-16 rounded">
                    </div>
                @endif
                <input type="file" name="image" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <!-- Price -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Base Price</label>
                <input type="number" step="0.01" name="base_price" value="{{ old('base_price', $service->base_price) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
            </div>
            <!-- Price Label -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Price Label</label>
                <input type="text" name="price_label" value="{{ old('price_label', $service->price_label) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
            </div>
            <!-- Active -->
            <div>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }} class="rounded border-gray-300">
                    <span class="ml-2 text-sm">Active</span>
                </label>
            </div>
            <!-- Display Order -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Display Order</label>
                <input type="number" name="display_order" value="{{ old('display_order', $service->display_order) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <a href="{{ route('admin.services.index') }}" class="mr-3 px-4 py-2 border border-gray-300 rounded text-sm">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">Update Service</button>
        </div>
    </form>
@endsection