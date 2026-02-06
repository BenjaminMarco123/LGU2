<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Meeting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'date',
        'time',
        'location_type',
        'location_details',
        'status',
        'committees',
        'invited_members',
        'confirmed_members',
        'agenda',
        'minutes',
        'created_by'
    ];

    protected $casts = [
        'date' => 'date',
        'committees' => 'array',
        'invited_members' => 'array',
        'confirmed_members' => 'array',
    ];

    protected $appends = ['formatted_date', 'formatted_time', 'location_display'];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function councilMembers()
    {
        return $this->belongsToMany(CouncilMember::class, 'meeting_attendees')
                    ->withPivot('status', 'attended')
                    ->withTimestamps();
    }

    // Accessors
    public function getFormattedDateAttribute()
    {
        return $this->date->format('F j, Y');
    }

    public function getFormattedTimeAttribute()
    {
        return date('g:i A', strtotime($this->time));
    }

    public function getLocationDisplayAttribute()
    {
        if ($this->location_type === 'online') {
            return 'Online Meeting' . ($this->location_details ? ' - ' . $this->location_details : '');
        }
        
        return 'On-site' . ($this->location_details ? ' - ' . $this->location_details : '');
    }

    public function getIsUpcomingAttribute()
    {
        $meetingDateTime = \Carbon\Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->time);
        return $meetingDateTime->isFuture();
    }

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->format('Y-m-d'))
                    ->orderBy('date')
                    ->orderBy('time');
    }

    public function scopeByCommittee($query, $committee)
    {
        return $query->whereJsonContains('committees', $committee);
    }

    public function scopeByDateRange($query, $startDate, $endDate = null)
    {
        $query->where('date', '>=', $startDate);
        
        if ($endDate) {
            $query->where('date', '<=', $endDate);
        }
        
        return $query;
    }
}