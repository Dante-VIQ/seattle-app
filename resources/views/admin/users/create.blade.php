@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Create User</h1>

    <form action="{{ route('admin.users.store') }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf
        <!-- Name -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <!-- Username -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Username (optional)</label>
            <input type="text" name="username" value="{{ old('username') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
            @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <!-- Email -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <!-- Password -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
            <input type="password" name="password_confirmation" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
        </div>
        <!-- Active -->
        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-gray-300">
                <span class="ml-2 text-sm">Active</span>
            </label>
        </div>
        <!-- Roles -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Roles</label>
            @foreach($roles as $role)
                <label class="inline-flex items-center mr-4">
                    <input type="checkbox" name="roles[]" value="{{ $role->id }}" class="rounded border-gray-300">
                    <span class="ml-1 text-sm">{{ $role->name }}</span>
                </label>
            @endforeach
            @error('roles') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create</button>
    </form>
@endsection