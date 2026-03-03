<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateChurchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $churchId = $this->route('id');
        
        return [
            'name' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|max:50|unique:churches,code,' . $churchId,
            'logo' => 'nullable|image|max:2048',
            'is_active' => 'sometimes|boolean',
        ];
    }
}