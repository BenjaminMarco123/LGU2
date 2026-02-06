<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\CouncilMember;
use App\Models\Meeting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // Document Statistics
        $documentStats = [
            'total' => Document::count(),
            'by_type' => Document::selectRaw('type, count(*) as count')
                ->groupBy('type')
                ->get()
                ->pluck('count', 'type')
                ->toArray(),
            'processing' => Document::where('status', 'processing')->count(),
            'completed' => Document::where('status', 'completed')->count(),
            'failed' => Document::where('status', 'failed')->count(),
        ];

        // Council Member Statistics
        $councilStats = [
            'active_members' => CouncilMember::where('is_active', true)->count(),
            'total_members' => CouncilMember::count(),
            'districts' => CouncilMember::distinct('district')->count('district'),
        ];

        // Meeting Statistics
        $meetingStats = [
            'upcoming' => Meeting::where('date', '>=', now())->count(),
            'this_week' => Meeting::whereBetween('date', [now(), now()->addWeek()])->count(),
            'total' => Meeting::count(),
        ];

        // Committee Activity (top 6 most active committees)
        $committeeActivity = Document::whereNotNull('committee')
            ->selectRaw('committee, count(*) as count')
            ->groupBy('committee')
            ->orderByDesc('count')
            ->limit(6)
            ->get()
            ->pluck('count', 'committee')
            ->toArray();

        // If you need to handle multiple committees per document, you'll need a different approach
        // For now, assuming single committee per document

        // Recent Documents (without councilMembers relationship)
        $recentDocuments = Document::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Upcoming Meetings
        $upcomingMeetings = Meeting::where('date', '>=', now())
            ->orderBy('date')
            ->orderBy('time')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'documentStats',
            'councilStats',
            'meetingStats',
            'committeeActivity',
            'recentDocuments',
            'upcomingMeetings'
        ));
    }

    // API endpoint for dashboard data
    public function getDashboardData()
    {
        return response()->json([
            'documentStats' => [
                'total' => Document::count(),
                'processing' => Document::where('status', 'processing')->count(),
            ],
            'councilStats' => [
                'active_members' => CouncilMember::where('is_active', true)->count(),
            ],
            'meetingStats' => [
                'upcoming' => Meeting::where('date', '>=', now())->count(),
            ],
            'timestamp' => now()->toDateTimeString(),
        ]);
    }
}