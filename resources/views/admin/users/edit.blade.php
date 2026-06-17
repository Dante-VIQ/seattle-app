@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Edit User</h1>

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf @method('PUT')
        <!-- Name -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
        </div>
        <!-- Username -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Username</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
        </div>
        <!-- Email -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
        </div>
        <!-- Password (optional) -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">New Password (leave blank to keep current)</label>
            <input type="password" name="password" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
        </div>
        <!-- Active -->
        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="rounded border-gray-300">
                <span class="ml-2 text-sm">Active</span>
            </label>
        </div>
        <!-- Roles -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Roles</label>
            @foreach($roles as $role)
                <label class="inline-flex items-center mr-4">
                    <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                        {{ $user->roles->contains($role->id) ? 'checked' : '' }} class="rounded border-gray-300">
                    <span class="ml-1 text-sm">{{ $role->name }}</span>
                </label>
            @endforeach
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    </form>
@endsection