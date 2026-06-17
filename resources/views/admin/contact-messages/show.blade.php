@extends('layouts.admin')

@section('title', 'Message Details')

@section('header')
    <h1 class="text-xl font-semibold text-gray-900">Message from {{ $contactMessage->name }}</h1>
@endsection

@section('content')
    <div class="bg-white shadow rounded-lg p-6 max-w-2xl">
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="text-sm text-gray-900">{{ $contactMessage->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="text-sm text-gray-900"><a href="mailto:{{ $contactMessage->email }}" class="text-blue-600 hover:underline">{{ $contactMessage->email }}</a></dd>
            </div>
            @if($contactMessage->phone)
            <div>
                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                <dd class="text-sm text-gray-900">{{ $contactMessage->phone }}</dd>
            </div>
            @endif
            <div>
                <dt class="text-sm font-medium text-gray-500">Date</dt>
                <dd class="text-sm text-gray-900">{{ $contactMessage->created_at->format('F j, Y, g:i a') }}</dd>
            </div>
        </div>
        <div>
            <dt class="text-sm font-medium text-gray-500">Subject</dt>
            <dd class="text-sm text-gray-900 font-semibold mb-2">{{ $contactMessage->subject ?? '(No subject)' }}</dd>
        </div>
        <div>
            <dt class="text-sm font-medium text-gray-500">Message</dt>
            <dd class="text-sm text-gray-900 mt-1 whitespace-pre-wrap">{{ $contactMessage->message }}</dd>
        </div>

        <div class="mt-6 flex items-center gap-4">
            @if($contactMessage->is_read)
                <form action="{{ route('admin.contact-messages.mark-unread', $contactMessage) }}" method="POST">
                    @csrf @method('PUT')
                    <button type="submit" class="text-sm text-gray-600 hover:underline">Mark as Unread</button>
                </form>
            @else
                <form action="{{ route('admin.contact-messages.mark-read', $contactMessage) }}" method="POST">
                    @csrf @method('PUT')
                    <button type="submit" class="text-sm text-blue-600 hover:underline">Mark as Read</button>
                </form>
            @endif
            <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-sm text-red-600 hover:underline">Delete</button>
            </form>
            <a href="{{ route('admin.contact-messages.index') }}" class="text-sm text-gray-600 hover:underline ml-auto">Back to list</a>
        </div>
    </div>
@endsection