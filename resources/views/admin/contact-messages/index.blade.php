@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('header')
    <h1 class="text-xl font-semibold text-gray-900">Contact Messages</h1>
@endsection

@section('content')
    <!-- Filter bar -->
    <form method="GET" class="mb-4 flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search messages..." class="block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <select name="status" class="block w-full rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">All</option>
                <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>Unread</option>
                <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Read</option>
            </select>
        </div>
        <div>
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Filter</button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.contact-messages.index') }}" class="ml-2 px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Clear</a>
            @endif
        </div>
    </form>

    <!-- Bulk actions (via small form) -->
    <form id="bulk-form" method="POST" class="mb-4">
        @csrf
        <div class="flex gap-2">
            <button type="button" onclick="submitBulk('{{ route('admin.contact-messages.bulk-mark-read') }}')" class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded hover:bg-green-200">Mark Read</button>
            <button type="button" onclick="if(confirm('Delete selected messages?')) submitBulk('{{ route('admin.contact-messages.bulk-delete') }}')" class="px-3 py-1 bg-red-100 text-red-800 text-sm rounded hover:bg-red-200">Delete</button>
        </div>
    </form>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 w-4"><input type="checkbox" id="select-all" class="rounded border-gray-300"></th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($messages as $message)
                    <tr class="{{ !$message->is_read ? 'bg-blue-50' : '' }}">
                        <td class="px-4 py-4"><input type="checkbox" name="ids[]" value="{{ $message->id }}" class="rounded border-gray-300 message-checkbox"></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $message->is_read ? 'bg-gray-100 text-gray-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $message->is_read ? 'Read' : 'New' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.contact-messages.show', $message) }}" class="text-gray-900 hover:underline">{{ $message->name }}</a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $message->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ Str::limit($message->subject, 40) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $message->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.contact-messages.show', $message) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">View</a>
                            <form action="{{ route('admin.contact-messages.destroy', $message) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this message?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">No messages found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $messages->links() }}
    </div>

    @push('scripts')
    <script>
        document.getElementById('select-all').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.message-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });

        function submitBulk(action) {
            const form = document.getElementById('bulk-form');
            form.action = action;
            form.submit();
        }
    </script>
    @endpush
@endsection