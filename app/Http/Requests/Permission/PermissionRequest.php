<?php

namespace App\Http\Requests\Permission;

use Illuminate\Foundation\Http\FormRequest;

class PermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'assignable_type' => ['required', 'string'],
            'assignable_id' => ['required', 'uuid'],
            'resource_type' => ['required', 'string'],
            'resource_id' => ['required', 'uuid'],
            'ability' => ['required', 'string', 'max:100'],
            'constraints' => ['nullable', 'array'],
            'expires_at' => ['nullable', 'date'],
        ];
    }
}

