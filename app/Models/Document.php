<?php
// app/Models/Document.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'original_filename',
        'file_path',
        'file_type',
        'file_size',
        'type',
        'committee',
        'meeting_date',
        'status',
        'summary',
        'key_points',
        'recommendations',
        'topics',
        'ai_detected_type',
        'confidence',
        'raw_ai_response',
        'error_message',
    ];

    protected $casts = [
        'key_points' => 'array',
        'recommendations' => 'array',
        'topics' => 'array',
        'meeting_date' => 'date',
        'file_size' => 'integer',
        'confidence' => 'integer',
    ];

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'uploaded' => 'bg-gray-100 text-gray-800',
            'processing' => 'bg-yellow-100 text-yellow-800',
            'completed' => 'bg-green-100 text-green-800',
            'failed' => 'bg-red-100 text-red-800',
        ];
        
        return $badges[$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    public function getTypeBadgeAttribute()
    {
        $badges = [
            'Ordinance' => 'bg-purple-100 text-purple-800',
            'Resolution' => 'bg-blue-100 text-blue-800',
            'Report' => 'bg-green-100 text-green-800',
            'Minutes' => 'bg-yellow-100 text-yellow-800',
            'Other' => 'bg-gray-100 text-gray-800',
        ];
        
        return $badges[$this->type] ?? 'bg-gray-100 text-gray-800';
    }
}