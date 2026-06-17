<?php

// app/Http/Requests/ContactMessageFilterRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactMessageFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('view contact messages');
    }

    public function rules(): array
    {
        return [
            'status' => 'nullable|in:read,unread',
            'search' => 'nullable|string|max:255',
        ];
    }
}
