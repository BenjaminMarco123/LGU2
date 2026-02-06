<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CouncilMember extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'district',
        'name',
        'position',
        'primary_committee',
        'additional_committees',
        'educational_attainment',
        'professional_background',
        'member_id',
        'email',
        'phone',
        'office_address',
        'photo_url',
        'leadership_position',
        'term_start',
        'term_end',
        'is_active',
        'order'
    ];

    protected $casts = [
        'additional_committees' => 'array',
        'educational_attainment' => 'array',
        'is_active' => 'boolean',
        'term_start' => 'date',
        'term_end' => 'date'
    ];

    // Scope for active members
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope for district
    public function scopeByDistrict($query, $district)
    {
        if ($district) {
            return $query->where('district', $district);
        }
        return $query;
    }

    // Accessor for full position
    public function getFullPositionAttribute()
    {
        $position = $this->position;
        if ($this->leadership_position) {
            $position .= " & " . $this->leadership_position;
        }
        return $position;
    }

    // Check if term is current
    public function getIsCurrentTermAttribute()
    {
        $now = now();
        return $this->term_start <= $now && (!$this->term_end || $this->term_end >= $now);
    }
}