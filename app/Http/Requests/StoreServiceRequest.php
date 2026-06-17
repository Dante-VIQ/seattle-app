<?php

// app/Http/Requests/StoreServiceRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create services');
    }

    public function rules(): array
    {
        return [
            'name'              => 'required|string|max:100|unique:services,name',
            'slug'              => 'nullable|string|max:120|unique:services,slug',
            'short_description' => 'nullable|string|max:300',
            'description'       => 'nullable|string',
            'icon'              => 'nullable|string|max:50',
            'image'             => 'nullable|image|max:2048',       // if uploading
            'base_price'        => 'nullable|numeric|min:0',
            'price_label'       => 'nullable|string|max:100',
            'is_active'         => 'boolean',
            'display_order'     => 'integer|min:0',
        ];
    }
}
