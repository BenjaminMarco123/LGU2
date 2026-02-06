<?php

namespace App\Http\Controllers;

use App\Models\CouncilMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    public function member()
    {
        $members = CouncilMember::active()
            ->orderBy('order')
            ->orderBy('name')
            ->get();
        
        $districts = CouncilMember::distinct('district')->pluck('district');
        
        return view('committee.members', compact('members', 'districts'));
    }

    public function index()
    {
        $members = CouncilMember::withTrashed()
            ->orderBy('district')
            ->orderBy('order')
            ->paginate(20);
        
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

   public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'district' => 'required|string|max:50',
        'name' => 'required|string|max:255',
        'position' => 'required|string|max:100',
        'primary_committee' => 'required|string|max:255',
        'member_id' => 'required|string|max:50|unique:council_members',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'term_start' => 'required|date',
        'term_end' => 'nullable|date|after_or_equal:term_start',
        'photo_url' => 'nullable|url',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $memberData = [
        'district' => $request->district,
        'name' => $request->name,
        'position' => $request->position,
        'primary_committee' => $request->primary_committee,
        'professional_background' => $request->professional_background,
        'member_id' => $request->member_id,
        'email' => $request->email,
        'phone' => $request->phone,
        'office_address' => $request->office_address,
        'leadership_position' => $request->leadership_position,
        'term_start' => $request->term_start,
        'term_end' => $request->term_end,
        'photo_url' => $request->photo_url,
        'is_active' => $request->is_active ?? true,
        'order' => $request->order ?? 0,
    ];

    // Handle JSON fields
    if ($request->has('additional_committees') && $request->additional_committees !== null) {
        $memberData['additional_committees'] = is_array($request->additional_committees) 
            ? $request->additional_committees 
            : json_decode($request->additional_committees, true);
    }

    if ($request->has('educational_attainment') && $request->educational_attainment !== null) {
        $memberData['educational_attainment'] = is_array($request->educational_attainment)
            ? $request->educational_attainment
            : json_decode($request->educational_attainment, true);
    }

    $member = CouncilMember::create($memberData);

    return response()->json([
        'success' => true,
        'message' => 'Council member added successfully!',
        'data' => $member
    ]);
}

    public function show($id)
    {
        $member = CouncilMember::withTrashed()->findOrFail($id);
        return response()->json($member);
    }

    public function edit($id)
    {
        $member = CouncilMember::findOrFail($id);
        return view('admin.members.edit', compact('member'));
    }
public function update(Request $request, $id)
{
    $member = CouncilMember::findOrFail($id);

    $validator = Validator::make($request->all(), [
        'district' => 'required|string|max:50',
        'name' => 'required|string|max:255',
        'position' => 'required|string|max:100',
        'primary_committee' => 'required|string|max:255',
        'member_id' => 'required|string|max:50|unique:council_members,member_id,' . $id,
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'term_start' => 'required|date',
        'term_end' => 'nullable|date|after_or_equal:term_start',
        'photo_url' => 'nullable|url',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $memberData = [
        'district' => $request->district,
        'name' => $request->name,
        'position' => $request->position,
        'primary_committee' => $request->primary_committee,
        'professional_background' => $request->professional_background,
        'member_id' => $request->member_id,
        'email' => $request->email,
        'phone' => $request->phone,
        'office_address' => $request->office_address,
        'leadership_position' => $request->leadership_position,
        'term_start' => $request->term_start,
        'term_end' => $request->term_end,
        'photo_url' => $request->photo_url,
        'is_active' => $request->is_active ?? $member->is_active,
        'order' => $request->order ?? $member->order,
    ];

    // Handle JSON fields
    if ($request->has('additional_committees') && $request->additional_committees !== null) {
        $memberData['additional_committees'] = is_array($request->additional_committees)
            ? $request->additional_committees
            : json_decode($request->additional_committees, true);
    } else {
        $memberData['additional_committees'] = null;
    }

    if ($request->has('educational_attainment') && $request->educational_attainment !== null) {
        $memberData['educational_attainment'] = is_array($request->educational_attainment)
            ? $request->educational_attainment
            : json_decode($request->educational_attainment, true);
    } else {
        $memberData['educational_attainment'] = null;
    }

    $member->update($memberData);

    return response()->json([
        'success' => true,
        'message' => 'Council member updated successfully!',
        'data' => $member
    ]);
}

    public function destroy($id)
    {
        $member = CouncilMember::findOrFail($id);
        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Council member archived successfully!'
        ]);
    }

    public function restore($id)
    {
        $member = CouncilMember::withTrashed()->findOrFail($id);
        $member->restore();

        return response()->json([
            'success' => true,
            'message' => 'Council member restored successfully!'
        ]);
    }

    public function forceDelete($id)
    {
        $member = CouncilMember::withTrashed()->findOrFail($id);
        $member->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Council member permanently deleted!'
        ]);
    }

    public function filter(Request $request)
    {
        $members = CouncilMember::active()
            ->when($request->district, function($query) use ($request) {
                return $query->where('district', $request->district);
            })
            ->when($request->search, function($query) use ($request) {
                return $query->where(function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('primary_committee', 'like', '%' . $request->search . '%')
                      ->orWhere('position', 'like', '%' . $request->search . '%');
                });
            })
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        return response()->json($members);
    }
    public function uploadPhoto(Request $request)
{
    $request->validate([
        'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    try {
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = time() . '_' . Str::slug($request->name ?? 'member') . '.' . $photo->getClientOriginalExtension();
            
            // Store in public directory
            $path = $photo->storeAs('council-members/photos', $filename, 'public');
            
            $fileUrl = asset('storage/' . $path);
            
            return response()->json([
                'success' => true,
                'file_url' => $fileUrl,
                'file_path' => $path,
                'message' => 'Photo uploaded successfully'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'No photo uploaded'
        ], 400);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to upload photo: ' . $e->getMessage()
        ], 500);
    }
}
}