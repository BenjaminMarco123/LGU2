<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'pr_po_id' => 'required|string|max:255|unique:documents,pr_po_id',
            'document_type' => 'required|in:ordinance,resolution',
            'description' => 'nullable|string|max:1000',
            
            // Required files
            'committee_report' => 'required|file|mimes:pdf|max:10240', // 10MB max
            
            // Optional files
            'amended_version' => 'nullable|file|mimes:pdf|max:10240',
            'minutes_extract' => 'nullable|file|mimes:pdf|max:10240',
            'deed_donation' => 'nullable|file|mimes:pdf|max:10240',
            'deed_sale' => 'nullable|file|mimes:pdf|max:10240',
            'moa' => 'nullable|file|mimes:pdf|max:10240',
            'project_evaluation' => 'nullable|file|mimes:pdf|max:10240',
            'subdivision_plan' => 'nullable|file|mimes:pdf|max:10240',
            'similarity_cert' => 'nullable|file|mimes:pdf|max:10240',
            'committee_cert' => 'nullable|file|mimes:pdf|max:10240',
            'publication_cert' => 'nullable|file|mimes:pdf|max:10240',
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The document title is required.',
            'pr_po_id.required' => 'The PR/PO ID is required.',
            'pr_po_id.unique' => 'This PR/PO ID already exists in the system.',
            'document_type.required' => 'Please select a document type.',
            'document_type.in' => 'Document type must be either ordinance or resolution.',
            'committee_report.required' => 'Committee Report is required.',
            'committee_report.mimes' => 'Committee Report must be a PDF file.',
            '*.mimes' => 'All uploaded files must be PDF format.',
            '*.max' => 'File size cannot exceed 10MB.',
        ];
    }

    /**
     * Get custom attribute names for error messages.
     */
    public function attributes(): array
    {
        return [
            'pr_po_id' => 'PR/PO ID',
            'committee_report' => 'Committee Report',
            'amended_version' => 'Amended Version',
            'minutes_extract' => 'Minutes Extract',
            'deed_donation' => 'Deed of Donation',
            'deed_sale' => 'Deed of Sale',
            'moa' => 'Memorandum of Agreement',
            'project_evaluation' => 'Project Evaluation Sheet',
            'subdivision_plan' => 'Subdivision Plan',
            'similarity_cert' => 'Similarity Check Certification',
            'committee_cert' => 'Committee Referral Certification',
            'publication_cert' => 'Publication Certification',
        ];
    }
}