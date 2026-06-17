@extends('layouts.admin')

@section('title', 'Edit Service Area')

@section('header')
    <h1 class="text-xl font-semibold text-gray-900">Edit Service Area: {{ $serviceArea->name }}</h1>
@endsection

@section('content')
    <form action="{{ route('admin.service-areas.update', $serviceArea) }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf @method('PUT')
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" value="{{ old('name', $serviceArea->name) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $serviceArea->slug) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" rows="3" class="mt-1 block w-full rounded border-gray-300 shadow-sm">{{ old('description', $serviceArea->description) }}</textarea>
            </div>
            <div class="flex items-center gap-6">
                <div class="flex-1">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $serviceArea->is_active) ? 'checked' : '' }} class="rounded border-gray-300">
                        <span class="ml-2 text-sm">Active</span>
                    </label>
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700">Display Order</label>
                    <input type="number" name="display_order" value="{{ old('display_order', $serviceArea->display_order) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                </div>
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <a href="{{ route('admin.service-areas.index') }}" class="mr-3 px-4 py-2 border border-gray-300 rounded text-sm">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">Update Area</button>
        </div>
    </form>
@endsection