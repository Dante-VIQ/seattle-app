<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\ContactMessageFilterRequest;
use App\Models\ContactMessage;
use App\Services\ContactMessageService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ContactMessageController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private ContactMessageService $messageService) {}

    public function index(ContactMessageFilterRequest $request)
    {
        // $this->authorize('viewAny', ContactMessage::class);

        $messages = ContactMessage::query()
            ->when($request->filled('status'), function ($query) use ($request) {
                if ($request->status === 'read') {
                    $query->read();
                } elseif ($request->status === 'unread') {
                    $query->unread();
                }
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%'.$request->search.'%')
                      ->orWhere('email', 'like', '%'.$request->search.'%')
                      ->orWhere('subject', 'like', '%'.$request->search.'%')
                      ->orWhere('message', 'like', '%'.$request->search.'%');
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.contact-messages.index', compact('messages'));
    }

    public function show(ContactMessage $contactMessage)
    {
        $this->authorize('view', $contactMessage);

        // Auto mark as read when viewing
        if (!$contactMessage->is_read) {
            $this->messageService->markAsRead($contactMessage);
            $contactMessage->refresh();
        }

        return view('admin.contact-messages.show', compact('contactMessage'));
    }

    public function markAsRead(ContactMessage $contactMessage)
    {
        $this->authorize('update', $contactMessage);
        $this->messageService->markAsRead($contactMessage);

        return redirect()->back()->with('success', 'Message marked as read.');
    }

    public function markAsUnread(ContactMessage $contactMessage)
    {
        $this->authorize('update', $contactMessage);
        $this->messageService->markAsUnread($contactMessage);

        return redirect()->back()->with('success', 'Message marked as unread.');
    }

    public function destroy(ContactMessage $contactMessage)
    {
        $this->authorize('delete', $contactMessage);
        $this->messageService->deleteMessage($contactMessage);

        return redirect()->route('admin.contact-messages.index')
                         ->with('success', 'Message deleted.');
    }

    public function bulkMarkRead(Request $request)
    {
        $this->authorize('update', ContactMessage::class);
        $ids = $request->input('ids', []);
        $this->messageService->bulkMarkAsRead($ids);

        return redirect()->route('admin.contact-messages.index')
                         ->with('success', 'Selected messages marked as read.');
    }

    public function bulkDelete(Request $request)
    {
        $this->authorize('delete', ContactMessage::class);
        $ids = $request->input('ids', []);
        $this->messageService->bulkDelete($ids);

        return redirect()->route('admin.contact-messages.index')
                         ->with('success', 'Selected messages deleted.');
    }
}
