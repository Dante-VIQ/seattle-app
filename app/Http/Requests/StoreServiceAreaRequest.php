<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceAreaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create service areas');
    }

    public function rules(): array
    {
        return [
            'name'         => 'required|string|max:100|unique:service_areas,name',
            'slug'         => 'nullable|string|max:120|unique:service_areas,slug',
            'description'  => 'nullable|string',
            'is_active'    => 'boolean',
            'display_order'=> 'integer|min:0',
        ];
    }
}
