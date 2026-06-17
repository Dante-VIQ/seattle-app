<?php

// app/Http/Requests/UpdateServiceRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('edit services');
    }

    public function rules(): array
    {
        $serviceId = $this->route('service')->id;

        return [
            'name'              => ['required', 'string', 'max:100', Rule::unique('services')->ignore($serviceId)],
            'slug'              => ['nullable', 'string', 'max:120', Rule::unique('services')->ignore($serviceId)],
            'short_description' => 'nullable|string|max:300',
            'description'       => 'nullable|string',
            'icon'              => 'nullable|string|max:50',
            'image'             => 'nullable|image|max:2048',
            'base_price'        => 'nullable|numeric|min:0',
            'price_label'       => 'nullable|string|max:100',
            'is_active'         => 'boolean',
            'display_order'     => 'integer|min:0',
        ];
    }
}
