<?php

namespace App\Http\Requests\DocumentType;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDocumentTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $typeId = $this->route('documentType')?->getKey();

        return [
            'name' => ['sometimes', 'string', 'max:255', 'unique:document_types,name,' . $typeId],
            'description' => ['nullable', 'string'],
            'retention_days' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}

