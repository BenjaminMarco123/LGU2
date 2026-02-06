<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CouncilMember;
use App\Models\Document;
use App\Models\Meeting;


class APIController extends Controller
{
    public function index(Request $request)
    {
        $district = $request->query('district'); // optional filter

        $members = CouncilMember::query()
            ->active()
            ->byDistrict($district)
            ->orderBy('order')
            ->get()
            ->map(function ($member) {
                return [
                    'id' => $member->id,
                    'member_id' => $member->member_id,
                    'name' => $member->name,
                    'district' => $member->district,
                    'position' => $member->position,
                    'leadership_position' => $member->leadership_position,
                    'full_position' => $member->full_position,
                    'primary_committee' => $member->primary_committee,
                    'additional_committees' => $member->additional_committees,
                    'educational_attainment' => $member->educational_attainment,
                    'professional_background' => $member->professional_background,
                    'email' => $member->email,
                    'phone' => $member->phone,
                    'office_address' => $member->office_address,
                    'photo_url' => $member->photo_url,
                    'term_start' => $member->term_start,
                    'term_end' => $member->term_end,
                    'is_current_term' => $member->is_current_term,
                    'is_active' => $member->is_active,
                ];
            });

        return response()->json([
            'status' => true,
            'count' => $members->count(),
            'data' => $members
        ]);
    }

    // GET /api/council-members/{id}
    public function show($id)
    {
        $member = CouncilMember::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $member
        ]);
    }


    
     public function document(Request $request)
    {
        $status = $request->query('status');
        $type = $request->query('type');
        $committee = $request->query('committee');

        $documents = Document::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($type, fn ($q) => $q->where('type', $type))
            ->when($committee, fn ($q) => $q->where('committee', $committee))
            ->latest()
            ->get()
            ->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'title' => $doc->title,
                    'original_filename' => $doc->original_filename,
                    'file_path' => $doc->file_path,
                    'file_type' => $doc->file_type,
                    'file_size' => $doc->file_size,
                    'type' => $doc->type,
                    'type_badge' => $doc->type_badge,
                    'committee' => $doc->committee,
                    'meeting_date' => $doc->meeting_date,
                    'status' => $doc->status,
                    'status_badge' => $doc->status_badge,
                    'summary' => $doc->summary,
                    'key_points' => $doc->key_points,
                    'recommendations' => $doc->recommendations,
                    'topics' => $doc->topics,
                    'ai_detected_type' => $doc->ai_detected_type,
                    'confidence' => $doc->confidence,
                    'created_at' => $doc->created_at,
                ];
            });

        return response()->json([
            'status' => true,
            'count' => $documents->count(),
            'data' => $documents
        ]);
    }

    // GET /api/documents/{id}
    public function docu($id)
    {
        $doc = Document::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => [
                'id' => $doc->id,
                'title' => $doc->title,
                'original_filename' => $doc->original_filename,
                'file_path' => $doc->file_path,
                'file_type' => $doc->file_type,
                'file_size' => $doc->file_size,
                'type' => $doc->type,
                'type_badge' => $doc->type_badge,
                'committee' => $doc->committee,
                'meeting_date' => $doc->meeting_date,
                'status' => $doc->status,
                'status_badge' => $doc->status_badge,
                'summary' => $doc->summary,
                'key_points' => $doc->key_points,
                'recommendations' => $doc->recommendations,
                'topics' => $doc->topics,
                'ai_detected_type' => $doc->ai_detected_type,
                'confidence' => $doc->confidence,
                'raw_ai_response' => $doc->raw_ai_response,
                'error_message' => $doc->error_message,
                'created_at' => $doc->created_at,
            ]
        ]);
    }
    public function meeting(Request $request)
    {
        $committee = $request->query('committee');
        $status = $request->query('status');
        $upcoming = $request->query('upcoming');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $meetings = Meeting::query()
            ->when($committee, fn ($q) => $q->byCommittee($committee))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($upcoming, fn ($q) => $q->upcoming())
            ->when($startDate, fn ($q) => $q->byDateRange($startDate, $endDate))
            ->orderBy('date')
            ->orderBy('time')
            ->get()
            ->map(function ($meeting) {
                return [
                    'id' => $meeting->id,
                    'title' => $meeting->title,
                    'description' => $meeting->description,
                    'date' => $meeting->date,
                    'time' => $meeting->time,
                    'formatted_date' => $meeting->formatted_date,
                    'formatted_time' => $meeting->formatted_time,
                    'is_upcoming' => $meeting->is_upcoming,
                    'location_type' => $meeting->location_type,
                    'location_display' => $meeting->location_display,
                    'status' => $meeting->status,
                    'committees' => $meeting->committees,
                    'agenda' => $meeting->agenda,
                    'minutes' => $meeting->minutes,
                    'created_by' => $meeting->created_by,
                    'created_at' => $meeting->created_at,
                ];
            });

        return response()->json([
            'status' => true,
            'count' => $meetings->count(),
            'data' => $meetings
        ]);
    }
     public function meet($id)
    {
        $meeting = Meeting::with(['creator', 'councilMembers'])->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => [
                'id' => $meeting->id,
                'title' => $meeting->title,
                'description' => $meeting->description,
                'date' => $meeting->date,
                'time' => $meeting->time,
                'formatted_date' => $meeting->formatted_date,
                'formatted_time' => $meeting->formatted_time,
                'is_upcoming' => $meeting->is_upcoming,
                'location_type' => $meeting->location_type,
                'location_display' => $meeting->location_display,
                'status' => $meeting->status,
                'committees' => $meeting->committees,
                'agenda' => $meeting->agenda,
                'minutes' => $meeting->minutes,

                'creator' => $meeting->creator ? [
                    'id' => $meeting->creator->id,
                    'name' => $meeting->creator->name,
                    'email' => $meeting->creator->email,
                ] : null,

                'invited_members' => $meeting->invited_members,
                'confirmed_members' => $meeting->confirmed_members,

                'attendees' => $meeting->councilMembers->map(function ($member) {
                    return [
                        'id' => $member->id,
                        'name' => $member->name,
                        'position' => $member->full_position,
                        'status' => $member->pivot->status,
                        'attended' => (bool) $member->pivot->attended,
                    ];
                }),

                'created_at' => $meeting->created_at,
            ]
        ]);
    }
}
