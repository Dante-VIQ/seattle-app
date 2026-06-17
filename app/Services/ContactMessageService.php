<?php

// app/Services/ContactMessageService.php
namespace App\Services;

use App\Models\ContactMessage;
use Illuminate\Support\Facades\DB;

class ContactMessageService
{
    public function markAsRead(ContactMessage $message): ContactMessage
    {
        $message->markAsRead();
        return $message;
    }

    public function markAsUnread(ContactMessage $message): ContactMessage
    {
        $message->markAsUnread();
        return $message;
    }

    public function deleteMessage(ContactMessage $message): void
    {
        $message->delete();
    }

    public function bulkMarkAsRead(array $ids): void
    {
        ContactMessage::whereIn('id', $ids)->update(['is_read' => true]);
    }

    public function bulkDelete(array $ids): void
    {
        ContactMessage::whereIn('id', $ids)->delete();
    }
}
