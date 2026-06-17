<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceAreaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('edit service areas');
    }

    public function rules(): array
    {
        $areaId = $this->route('service_area')->id;

        return [
            'name'         => ['required', 'string', 'max:100', Rule::unique('service_areas')->ignore($areaId)],
            'slug'         => ['nullable', 'string', 'max:120', Rule::unique('service_areas')->ignore($areaId)],
            'description'  => 'nullable|string',
            'is_active'    => 'boolean',
            'display_order'=> 'integer|min:0',
        ];
    }
}
