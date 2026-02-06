<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'update_description' => 'nullable|string|max:1000',
            'update_files' => 'nullable|array',
            'update_files.*' => 'file|mimes:pdf|max:10240', // 10MB max
        ];
    }

    public function messages(): array
    {
        return [
            'update_description.max' => 'Update description cannot exceed 1000 characters.',
            'update_files.*.mimes' => 'All updated files must be PDF format.',
            'update_files.*.max' => 'File size cannot exceed 10MB.',
        ];
    }
}
