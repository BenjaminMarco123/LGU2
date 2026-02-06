<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'vote' => 'required|in:approve,reject,abstain',
            'remarks' => [
                'nullable',
                'string',
                'max:1000',
                Rule::requiredIf($this->input('vote') === 'reject')
            ],
            'suggestions' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'vote.required' => 'Please select a vote option.',
            'vote.in' => 'Vote must be approve, reject, or abstain.',
            'remarks.required' => 'Remarks are required when rejecting a document.',
            'remarks.max' => 'Remarks cannot exceed 1000 characters.',
            'suggestions.max' => 'Suggestions cannot exceed 1000 characters.',
        ];
    }
}