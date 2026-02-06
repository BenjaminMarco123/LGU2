<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\CouncilMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\MeetingInvitation;
use Illuminate\Support\Facades\Log;
Use App\Models\User;

class ScheduleController extends Controller
{
    public function schedules(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('n'));
        $district = $request->get('district');
        
        // Get meetings for the selected month
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();
        
        $meetings = Meeting::whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->orderBy('time')
            ->get();
        
        // Group meetings by date for the calendar
        $meetingsByDate = [];
        foreach ($meetings as $meeting) {
            $dateKey = $meeting->date->format('Y-m-d');
            if (!isset($meetingsByDate[$dateKey])) {
                $meetingsByDate[$dateKey] = [];
            }
            $meetingsByDate[$dateKey][] = $meeting;
        }
        
        // Get upcoming meetings
        $upcomingMeetings = Meeting::upcoming()->limit(5)->get();
        
        // Get council members grouped by district
        $districts = CouncilMember::active()
            ->select('district', DB::raw('COUNT(*) as member_count'))
            ->groupBy('district')
            ->orderBy('district')
            ->get();
        
        $councilMembers = CouncilMember::active()
            ->when($district, function($query) use ($district) {
                return $query->where('district', $district);
            })
            ->orderBy('district')
            ->orderBy('name')
            ->get()
            ->groupBy('district');
        
        // Get all committees from council members
        $committees = CouncilMember::active()
            ->select('primary_committee')
            ->distinct()
            ->pluck('primary_committee')
            ->filter()
            ->sort()
            ->values();
        
        return view('schedule.schedules', compact(
            'meetingsByDate',
            'upcomingMeetings',
            'districts',
            'councilMembers',
            'committees',
            'year',
            'month',
            'district'
        ));
    }
    
  public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'location_type' => 'required|in:onsite,online',
            'location_details' => 'nullable|string|max:500',
            'committees' => 'required|array',
            'committees.*' => 'string',
            'invited_members' => 'nullable|array',
            'invited_members.*' => 'exists:council_members,id',
            'agenda' => 'nullable|string',
        ]);
        
        $validated['created_by'] = auth()->id();
        $validated['status'] = 'scheduled';
        
        $meeting = Meeting::create($validated);
        
        // Add invited members to pivot table
        if (!empty($validated['invited_members'])) {
            $attendeesData = [];
            foreach ($validated['invited_members'] as $memberId) {
                $attendeesData[$memberId] = ['status' => 'invited'];
            }
            $meeting->councilMembers()->sync($attendeesData);
            
            // Send email notifications to all invited members
            $this->sendMeetingInvitations($meeting, $validated['invited_members']);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Meeting scheduled successfully! Invitations have been sent to all members.',
            'meeting' => $meeting
        ]);
    }
    private function sendMeetingInvitations(Meeting $meeting, array $memberIds)
    {
        try {
            $members = CouncilMember::whereIn('id', $memberIds)->get();
            $creator = User::find($meeting->created_by);
            
            foreach ($members as $member) {
                if ($member->email) {
                    Mail::to($member->email)
                        ->send(new MeetingInvitation($meeting, $member, $creator));
                }
            }
            
            // Also send confirmation to the meeting creator
            if ($creator && $creator->email) {
                Mail::to($creator->email)
                    ->send(new MeetingInvitation($meeting, null, $creator, true));
            }
            
        } catch (\Exception $e) {
            \Log::error('Failed to send meeting invitations: ' . $e->getMessage());
            // Don't throw error to user, just log it
        }
    }
    
    public function getMembersByDistrict($district)
    {
        $members = CouncilMember::active()
            ->where('district', $district)
            ->orderBy('name')
            ->get(['id', 'name', 'position', 'primary_committee']);
        
        return response()->json($members);
    }
    
    public function getMeetingsByDate($date)
    {
        $meetings = Meeting::where('date', $date)
            ->orderBy('time')
            ->with('creator')
            ->get();
        
        return response()->json($meetings);
    }
    
    public function updateMemberAttendance(Request $request, $meetingId)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:council_members,id',
            'status' => 'required|in:confirmed,declined,tentative',
            'attended' => 'boolean',
            'notes' => 'nullable|string'
        ]);
        
        $meeting = Meeting::findOrFail($meetingId);
        
        $meeting->councilMembers()->syncWithoutDetaching([
            $validated['member_id'] => [
                'status' => $validated['status'],
                'attended' => $validated['attended'] ?? false,
                'notes' => $validated['notes'] ?? null
            ]
        ]);
        
        return response()->json(['success' => true, 'message' => 'Attendance updated']);
    }
     public function view($id)
    {
        $meeting = Meeting::with([
            'creator',
            'councilMembers' => function($query) {
                $query->orderBy('district')->orderBy('name');
            }
        ])->findOrFail($id);
        
        // Get attendance statistics
        $attendanceStats = [
            'total_invited' => $meeting->councilMembers->count(),
            'confirmed' => $meeting->councilMembers->where('pivot.status', 'confirmed')->count(),
            'declined' => $meeting->councilMembers->where('pivot.status', 'declined')->count(),
            'tentative' => $meeting->councilMembers->where('pivot.status', 'tentative')->count(),
            'attended' => $meeting->councilMembers->where('pivot.attended', true)->count(),
        ];
        
        // Group members by district
        $membersByDistrict = $meeting->councilMembers->groupBy('district');
        
        return response()->json([
            'success' => true,
            'meeting' => $meeting,
            'attendanceStats' => $attendanceStats,
            'membersByDistrict' => $membersByDistrict,
            'formatted_date' => $meeting->date->format('F j, Y'),
            'formatted_time' => date('g:i A', strtotime($meeting->time)),
            'location_display' => $meeting->location_display,
        ]);
    }
}