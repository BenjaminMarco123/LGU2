<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SignDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'signature_name' => 'required|string|max:255',
            'signature_position' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'signature_name.required' => 'Signature name is required.',
            'signature_name.max' => 'Signature name cannot exceed 255 characters.',
            'signature_position.required' => 'Signature position is required.',
            'signature_position.max' => 'Signature position cannot exceed 255 characters.',
        ];
    }
}