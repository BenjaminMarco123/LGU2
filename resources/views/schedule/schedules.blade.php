@extends('layouts.app')

@section('content')

<style>
.calendar-day {
    min-height: 80px;
    padding: 8px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.calendar-day:hover {
    background-color: #f9fafb;
    transform: scale(1.02);
}

.calendar-day.has-meeting {
    background-color: #dbeafe;
    border-color: #3b82f6;
}

.calendar-day.today {
    background-color: #fef3c7;
    border-color: #f59e0b;
}

.calendar-day.other-month {
    background-color: #f9fafb;
    color: #9ca3af;
}

.selected-member-tag {
    background-color: #dbeafe;
    border: 1px solid #93c5fd;
    border-radius: 9999px;
    padding: 6px 12px;
    font-size: 0.875rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    animation: slideIn 0.2s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-10px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.selected-member-tag button {
    background: none;
    border: none;
    color: #ef4444;
    font-size: 1.25rem;
    line-height: 1;
    cursor: pointer;
    padding: 0;
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.2s ease;
}

.selected-member-tag button:hover {
    background-color: #fee2e2;
    color: #991b1b;
}

.location-option {
    transition: all 0.2s ease;
    cursor: pointer;
}

.location-option:hover {
    background-color: #f0f9ff;
    border-color: #93c5fd;
}

.location-option.selected {
    background-color: #dbeafe;
    border-color: #3b82f6;
}

.modal-overlay {
    background-color: rgba(0, 0, 0, 0.5);
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fade-in {
    animation: fadeIn 0.3s ease-out;
}

/* Modal member selection styles */
.modal-members-list {
    max-height: 300px;
    overflow-y: auto;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background-color: #fafafa;
}

.modal-member-item {
    padding: 12px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    transition: all 0.2s ease;
}

.modal-member-item:last-child {
    border-bottom: none;
}

.modal-member-item:hover {
    background-color: #f3f4f6;
}

.modal-member-item input[type="checkbox"] {
    width: 18px;
    height: 18px;
    margin-right: 12px;
    cursor: pointer;
}

.modal-member-item label {
    flex-grow: 1;
    cursor: pointer;
    margin: 0;
}

.modal-member-name {
    font-weight: 500;
    color: #1f2937;
    display: block;
    margin-bottom: 4px;
}

.modal-member-info {
    font-size: 0.875rem;
    color: #6b7280;
}

.members-selected-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    background-color: #3b82f6;
    color: white;
    border-radius: 50%;
    font-size: 0.75rem;
    font-weight: bold;
    margin-left: 8px;
}

.empty-state {
    text-align: center;
    padding: 24px;
    color: #9ca3af;
}

.modal-member-section-title {
    font-weight: 600;
    color: #374151;
    padding: 12px;
    background-color: #e5e7eb;
    border-bottom: 1px solid #d1d5db;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
</style>

<div class="min-h-screen bg-gray-50">
    <div class="container max-w-full px-4 py-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
            <div class="mb-4 md:mb-0">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">Committee Scheduling System</h1>
                <p class="text-gray-600">Manage committee meetings, set dates, assign locations, and track timelines</p>
            </div>
            <div>
                <button id="create-meeting-btn" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg flex items-center justify-center transition duration-200">
                    <i class="fas fa-plus-circle mr-2"></i> Create Committee Meeting
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Panel - Calendar -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Calendar Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 sm:mb-0">Committee Meeting Calendar</h2>
                        <div class="flex items-center">
                            <button id="prev-month" class="p-2 bg-gray-100 hover:bg-gray-200 rounded-lg mr-2">
                                <i class="fas fa-chevron-left text-gray-600"></i>
                            </button>
                            <h3 id="current-month" class="text-lg font-bold text-gray-800 mx-2">March 2023</h3>
                            <button id="next-month" class="p-2 bg-gray-100 hover:bg-gray-200 rounded-lg ml-2">
                                <i class="fas fa-chevron-right text-gray-600"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Calendar -->
                    <div class="mb-6">
                        <!-- Weekday Headers -->
                        <div class="grid grid-cols-7 gap-1 mb-2">
                            <div class="text-center font-medium text-gray-500 py-2">Sun</div>
                            <div class="text-center font-medium text-gray-500 py-2">Mon</div>
                            <div class="text-center font-medium text-gray-500 py-2">Tue</div>
                            <div class="text-center font-medium text-gray-500 py-2">Wed</div>
                            <div class="text-center font-medium text-gray-500 py-2">Thu</div>
                            <div class="text-center font-medium text-gray-500 py-2">Fri</div>
                            <div class="text-center font-medium text-gray-500 py-2">Sat</div>
                        </div>
                        
                        <!-- Calendar Days -->
                        <div id="calendar-days" class="grid grid-cols-7 gap-1">
                            <!-- Calendar days will be populated by JavaScript -->
                        </div>
                    </div>
                    
                    <!-- Legend -->
                    <div class="border-t pt-4">
                        <h4 class="font-medium text-gray-700 mb-3">Calendar Legend</h4>
                        <div class="flex flex-wrap gap-4">
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-blue-100 border border-blue-300 rounded mr-2"></div>
                                <span class="text-sm text-gray-600">Meeting Scheduled</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-white border border-gray-300 rounded mr-2"></div>
                                <span class="text-sm text-gray-600">Available Date</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-gray-100 rounded mr-2"></div>
                                <span class="text-sm text-gray-600">Previous/Next Month</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Meetings Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Upcoming Committee Meetings</h2>
                    <div id="meetings-list" class="space-y-4">
                        @foreach($upcomingMeetings as $meeting)
                        <div class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-150">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between">
                                <div class="flex-grow mb-3 md:mb-0 md:mr-4">
                                    <h3 class="font-semibold text-gray-800 mb-2">{{ $meeting->title }}</h3>
                                    <div class="flex items-center text-gray-600 mb-1">
                                        <i class="fas fa-calendar-day text-gray-400 mr-2 w-4"></i>
                                        <span class="text-sm">{{ $meeting->formatted_date }} at {{ $meeting->formatted_time }}</span>
                                    </div>
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas {{ $meeting->location_type === 'onsite' ? 'fa-building' : 'fa-video' }} text-gray-400 mr-2 w-4"></i>
                                        <span class="text-sm">{{ $meeting->location_display }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($meeting->committees as $committee)
                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs font-medium px-3 py-1 rounded-full">
                                            {{ $committee }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @if($upcomingMeetings->isEmpty())
                            <div class="text-center py-8">
                                <p class="text-gray-500">No upcoming meetings scheduled</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Panel -->
            <div class="space-y-8">
                <!-- District Filter Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Filter by District</h2>
                    <div class="flex flex-wrap gap-2" id="district-filter">
                        <label class="inline-flex items-center">
                            <input type="radio" name="district" value="" class="sr-only peer" checked>
                            <span class="px-4 py-2 border border-blue-300 rounded-lg text-blue-600 hover:bg-blue-50 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 cursor-pointer transition duration-150">
                                All Districts
                            </span>
                        </label>
                        @foreach($districts as $districtItem)
                        <label class="inline-flex items-center">
                            <input type="radio" name="district" value="{{ $districtItem->district }}" class="sr-only peer">
                            <span class="px-4 py-2 border border-blue-300 rounded-lg text-blue-600 hover:bg-blue-50 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 cursor-pointer transition duration-150">
                                District {{ $districtItem->district }} ({{ $districtItem->member_count }})
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Committee Members Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-800">Committee Members</h2>
                        <span id="member-count" class="text-gray-500">{{ $councilMembers->flatten()->count() }} members</span>
                    </div>
                    <div id="members-list" class="max-h-96 overflow-y-auto pr-2">
                        @foreach($councilMembers as $districtNum => $members)
                        <div class="district-section mb-6 {{ !$loop->first ? 'border-t pt-6' : '' }}">
                            <h3 class="font-semibold text-gray-800 mb-3">District {{ $districtNum }}</h3>
                            <div class="space-y-3">
                                @foreach($members as $member)
                                <div class="member-item flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-150">
                                    <input type="checkbox" 
                                           id="member-{{ $member->id }}" 
                                           value="{{ $member->id }}"
                                           class="member-checkbox h-5 w-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mr-3">
                                    <div class="flex-grow">
                                        <label for="member-{{ $member->id }}" class="font-medium text-gray-800 cursor-pointer">{{ $member->name }}</label>
                                        <p class="text-sm text-gray-500 mt-1">{{ $member->position }} • {{ $member->primary_committee }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Committee Statistics Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6">Committee Statistics</h2>
                    <div class="space-y-5">
                        @php
                            $committeeStats = [];
                            foreach($councilMembers->flatten() as $member) {
                                $committee = $member->primary_committee;
                                if (!isset($committeeStats[$committee])) {
                                    $committeeStats[$committee] = 0;
                                }
                                $committeeStats[$committee]++;
                            }
                            arsort($committeeStats);
                        @endphp
                        
                        @foreach($committeeStats as $committee => $count)
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-medium text-gray-700">{{ $committee }}</span>
                                <span class="text-sm font-medium text-blue-600">{{ $count }} members</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                @php
                                    $maxCount = max($committeeStats);
                                    $percentage = $maxCount > 0 ? ($count / $maxCount) * 100 : 0;
                                @endphp
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Meeting Modal -->
<div id="meeting-modal" class="fixed inset-0 z-[9999] items-center justify-center hidden">
    <!-- Background overlay -->
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
    
    <!-- Modal panel -->
    <div class="relative z-[10000] bg-white rounded-lg shadow-xl transform transition-all max-w-2xl w-full mx-auto my-8 max-h-[90vh] overflow-y-auto">
        <div class="bg-white px-6 py-4 border-b border-gray-200 sticky top-0 z-10">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900" id="modal-title">Create Committee Meeting</h3>
                <button type="button" id="close-modal" class="text-gray-400 hover:text-gray-500 hover:bg-gray-100 rounded-lg p-1 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        
        <form id="meeting-form" class="px-6 pb-6">
            @csrf
            <div class="space-y-6 mt-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="meeting-title" class="block text-sm font-medium text-gray-700 mb-2">Meeting Title <span class="text-red-500">*</span></label>
                        <input type="text" id="meeting-title" name="title" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" 
                               placeholder="e.g., Budget Review Meeting"
                               required>
                    </div>
                    <div>
                        <label for="meeting-committees" class="block text-sm font-medium text-gray-700 mb-2">Committees Involved <span class="text-red-500">*</span></label>
                        <select id="meeting-committees" name="committees[]" multiple
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                required>
                            @foreach($committees as $committee)
                                <option value="{{ $committee }}">{{ $committee }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="meeting-date" class="block text-sm font-medium text-gray-700 mb-2">Date <span class="text-red-500">*</span></label>
                        <input type="date" id="meeting-date" name="date" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" 
                               required>
                    </div>
                    <div>
                        <label for="meeting-time" class="block text-sm font-medium text-gray-700 mb-2">Time <span class="text-red-500">*</span></label>
                        <input type="time" id="meeting-time" name="time" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" 
                               required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Meeting Location / Platform <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div class="location-option flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:border-blue-400 transition" data-location="onsite">
                            <div class="mr-4">
                                <i class="fas fa-building text-xl text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-800">On-site Meeting</h4>
                                <p class="text-sm text-gray-600">Physical meeting location</p>
                            </div>
                        </div>
                        <div class="location-option flex items-center p-4 border border-blue-300 rounded-lg cursor-pointer selected bg-blue-50 transition" data-location="online">
                            <div class="mr-4">
                                <i class="fas fa-video text-xl text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-800">Online Meeting</h4>
                                <p class="text-sm text-gray-600">Virtual meeting platform</p>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="meeting-location" name="location_type" value="online" required>
                    <div>
                        <input type="text" id="location-details" name="location_details" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" 
                               placeholder="e.g., Conference Room A or https://meet.google.com/xxx">
                    </div>
                </div>
                
                <!-- Improved Member Selection Section -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-sm font-medium text-gray-700">Invite Committee Members <span class="text-red-500">*</span></label>
                        <span id="selected-count-badge" class="members-selected-badge" style="display: none;">0</span>
                    </div>
                    
                    <!-- Selected Members Display -->
                    <div id="selected-members-display" class="mb-4 p-4 bg-blue-50 rounded-lg border border-blue-200 min-h-[50px]">
                        <div id="selected-members" class="flex flex-wrap gap-2">
                            <span class="text-gray-500 text-sm italic">No members selected yet</span>
                        </div>
                    </div>
                    
                    <!-- Members List Section -->
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Members from List:</label>
                        <div class="modal-members-list">
                            @forelse($councilMembers as $districtNum => $members)
                                <div class="modal-member-section-title">District {{ $districtNum }}</div>
                                @foreach($members as $member)
                                    <div class="modal-member-item">
                                        <input type="checkbox" 
                                               id="modal-member-{{ $member->id }}" 
                                               value="{{ $member->id }}"
                                               class="modal-member-checkbox"
                                               data-member-id="{{ $member->id }}"
                                               data-member-name="{{ $member->name }}">
                                        <label for="modal-member-{{ $member->id }}">
                                            <span class="modal-member-name">{{ $member->name }}</span>
                                            <span class="modal-member-info">{{ $member->position }} • {{ $member->primary_committee }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            @empty
                                <div class="empty-state">
                                    <p>No committee members available</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                
                <div>
                    <label for="meeting-agenda" class="block text-sm font-medium text-gray-700 mb-2">Agenda / Description</label>
                    <textarea id="meeting-agenda" name="agenda" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                              placeholder="Enter meeting agenda, topics to discuss, or any additional details..."></textarea>
                </div>
                
                <input type="hidden" name="invited_members[]" id="invited-members-input">
            </div>
            
            <div class="mt-6 flex justify-end space-x-4 sticky bottom-0 bg-white pt-4 border-t">
                <button type="button" id="cancel-meeting" 
                        class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-150 font-medium">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-150 font-medium flex items-center">
                    <i class="fas fa-save mr-2"></i> Save Meeting
                </button>
            </div>
        </form>
    </div>
</div>
<!-- View Meeting Details Modal -->
<div id="view-meeting-modal" class="fixed inset-0 z-[9999] items-center justify-center hidden">
    <!-- Background overlay -->
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
    
    <!-- Modal panel -->
    <div class="relative z-[10000] bg-white rounded-lg shadow-xl transform transition-all max-w-4xl w-full mx-auto my-8 max-h-[90vh] overflow-y-auto">
        <div class="bg-white px-6 py-4 border-b border-gray-200 sticky top-0 z-10">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900" id="view-meeting-title">Meeting Details</h3>
                <button type="button" id="close-view-modal" class="text-gray-400 hover:text-gray-500 hover:bg-gray-100 rounded-lg p-1 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        
        <div class="px-6 pb-6">
            <!-- Meeting Header -->
            <div class="py-6 border-b border-gray-200">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4">
                    <div>
                        <h2 id="meeting-detail-title" class="text-2xl font-bold text-gray-800 mb-2"></h2>
                        <div class="flex flex-wrap items-center gap-4 text-gray-600">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-day text-gray-400 mr-2"></i>
                                <span id="meeting-detail-date"></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-clock text-gray-400 mr-2"></i>
                                <span id="meeting-detail-time"></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                                <span id="meeting-detail-location"></span>
                            </div>
                        </div>
                    </div>
                    <div id="meeting-status-badge" class="mt-4 md:mt-0"></div>
                </div>
                
                <!-- Committees -->
                <div id="meeting-committees-badges" class="flex flex-wrap gap-2 mb-4"></div>
                
                <!-- Organized by -->
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-user text-gray-400 mr-2"></i>
                    <span>Organized by: <strong id="meeting-organizer"></strong></span>
                </div>
            </div>
            
            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
                <!-- Left Column - Agenda & Details -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Agenda -->
                    <div id="agenda-section" class="bg-gray-50 rounded-lg p-5">
                        <h4 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-clipboard-list text-blue-500 mr-2"></i> Agenda
                        </h4>
                        <div id="meeting-agenda-content" class="text-gray-700 whitespace-pre-line"></div>
                    </div>
                    
                    <!-- Description -->
                    <div id="description-section" class="bg-gray-50 rounded-lg p-5">
                        <h4 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-align-left text-blue-500 mr-2"></i> Description
                        </h4>
                        <div id="meeting-description" class="text-gray-700"></div>
                    </div>
                </div>
                
                <!-- Right Column - Statistics & Members -->
                <div class="space-y-6">
                    <!-- Attendance Statistics -->
                    <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-chart-bar text-blue-500 mr-2"></i> Attendance Statistics
                        </h4>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Total Invited</span>
                                <span id="stat-total" class="font-bold text-gray-800 text-lg"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Confirmed</span>
                                <span id="stat-confirmed" class="font-bold text-green-600"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Declined</span>
                                <span id="stat-declined" class="font-bold text-red-600"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Tentative</span>
                                <span id="stat-tentative" class="font-bold text-yellow-600"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Attended</span>
                                <span id="stat-attended" class="font-bold text-blue-600"></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Invited Members -->
                    <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="text-lg font-semibold text-gray-800 flex items-center">
                                <i class="fas fa-users text-blue-500 mr-2"></i> Invited Members
                            </h4>
                            <span id="member-count-badge" class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full"></span>
                        </div>
                        <div id="members-list-container" class="max-h-60 overflow-y-auto space-y-3 pr-2">
                            <!-- Members will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Meeting Minutes Section -->
            <div id="minutes-section" class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-5 hidden">
                <h4 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-file-alt text-blue-500 mr-2"></i> Meeting Minutes
                </h4>
                <div id="meeting-minutes" class="text-gray-700 whitespace-pre-line"></div>
                <div id="minutes-date" class="mt-3 text-sm text-gray-500"></div>
            </div>
            
            <!-- Action Buttons -->
            <div class="mt-6 pt-6 border-t border-gray-200 flex justify-end space-x-4">
                <button type="button" id="close-view-details" 
                        class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-150 font-medium">
                    Close
                </button>
                <button type="button" id="edit-meeting-btn" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-150 font-medium flex items-center">
                    <i class="fas fa-edit mr-2"></i> Edit Meeting
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize variables
    let currentDate = new Date();
    let selectedMembers = new Map(); // Use Map to store {memberId: memberName}
    
    // DOM Elements
    const calendarDaysEl = document.getElementById('calendar-days');
    const currentMonthEl = document.getElementById('current-month');
    const prevMonthBtn = document.getElementById('prev-month');
    const nextMonthBtn = document.getElementById('next-month');
    const meetingModal = document.getElementById('meeting-modal');
    const closeModalBtn = document.getElementById('close-modal');
    const cancelMeetingBtn = document.getElementById('cancel-meeting');
    const createMeetingBtn = document.getElementById('create-meeting-btn');
    const meetingForm = document.getElementById('meeting-form');
    const locationOptions = document.querySelectorAll('.location-option');
    const meetingLocationInput = document.getElementById('meeting-location');
    const meetingCommitteesSelect = document.getElementById('meeting-committees');
    const selectedMembersEl = document.getElementById('selected-members');
    const selectedDisplayEl = document.getElementById('selected-members-display');
    const selectedCountBadge = document.getElementById('selected-count-badge');
    const invitedMembersInput = document.getElementById('invited-members-input');
    
    // Initialize Select2-like functionality
    function initializeSelect2() {
        meetingCommitteesSelect.style.cssText = `
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        `;
    }
    
    // Render calendar
    function renderCalendar() {
        const month = currentDate.getMonth();
        const year = currentDate.getFullYear();
        const today = new Date();
        
        // Month names
        const monthNames = [
            "January", "February", "March", "April", "May", "June",
            "July", "August", "September", "October", "November", "December"
        ];
        
        // Update current month display
        currentMonthEl.textContent = `${monthNames[month]} ${year}`;
        
        // Clear previous calendar days
        calendarDaysEl.innerHTML = '';
        
        // Get first day of the month
        const firstDay = new Date(year, month, 1);
        // Get last day of the month
        const lastDay = new Date(year, month + 1, 0);
        // Get number of days in the month
        const daysInMonth = lastDay.getDate();
        // Get the day of the week for the first day (0 = Sunday, 1 = Monday, etc.)
        const startingDay = firstDay.getDay();
        
        // Previous month days
        const prevMonthLastDay = new Date(year, month, 0).getDate();
        
        // Render previous month's trailing days
        for (let i = 0; i < startingDay; i++) {
            const day = document.createElement('div');
            day.className = 'calendar-day other-month';
            day.innerHTML = `<div class="text-right text-gray-400">${prevMonthLastDay - startingDay + i + 1}</div>`;
            calendarDaysEl.appendChild(day);
        }
        
        // Current month days
        const meetingsByDate = @json($meetingsByDate ?? []);
        
        for (let day = 1; day <= daysInMonth; day++) {
            const dayEl = document.createElement('div');
            dayEl.className = 'calendar-day';
            
            // Format date string
            const dateStr = `${year}-${(month + 1).toString().padStart(2, '0')}-${day.toString().padStart(2, '0')}`;
            dayEl.dataset.date = dateStr;
            
            // Check if today
            const isToday = today.getDate() === day && 
                          today.getMonth() === month && 
                          today.getFullYear() === year;
            
            if (isToday) {
                dayEl.classList.add('today');
            }
            
            // Check if has meetings
            const hasMeeting = meetingsByDate.hasOwnProperty(dateStr);
            if (hasMeeting) {
                dayEl.classList.add('has-meeting');
                dayEl.innerHTML = `
                    <div class="flex justify-between items-start">
                        <div class="font-semibold">${day}</div>
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">Meeting</span>
                    </div>
                `;
            } else {
                dayEl.innerHTML = `<div class="font-semibold">${day}</div>`;
            }
            
            // Add click event
            dayEl.addEventListener('click', () => openMeetingModal(dateStr));
            
            calendarDaysEl.appendChild(dayEl);
        }
        
        // Next month days (to fill the grid)
        const totalCells = 42; // 6 weeks * 7 days
        const remainingCells = totalCells - (startingDay + daysInMonth);
        
        for (let i = 1; i <= remainingCells; i++) {
            const day = document.createElement('div');
            day.className = 'calendar-day other-month';
            day.innerHTML = `<div class="text-right text-gray-400">${i}</div>`;
            calendarDaysEl.appendChild(day);
        }
    }
    
    // Update selected members display
    function updateSelectedMembersDisplay() {
        if (selectedMembers.size === 0) {
            selectedMembersEl.innerHTML = '<span class="text-gray-500 text-sm italic">No members selected yet</span>';
            selectedCountBadge.style.display = 'none';
        } else {
            selectedMembersEl.innerHTML = '';
            selectedMembers.forEach((memberName, memberId) => {
                const tag = document.createElement('div');
                tag.className = 'selected-member-tag';
                tag.dataset.memberId = memberId;
                tag.innerHTML = `
                    ${memberName}
                    <button type="button" class="remove-member" data-member-id="${memberId}">&times;</button>
                `;
                selectedMembersEl.appendChild(tag);
            });
            selectedCountBadge.textContent = selectedMembers.size;
            selectedCountBadge.style.display = 'inline-flex';
        }
        updateInvitedMembersInput();
    }
    
    // Update invited members input
    function updateInvitedMembersInput() {
        invitedMembersInput.value = Array.from(selectedMembers.keys()).join(',');
    }
    
    // Open meeting modal
    function openMeetingModal(date = null) {
        // Reset form
        meetingForm.reset();
        
        // Reset selected members
        selectedMembers.clear();
        updateSelectedMembersDisplay();
        
        // Uncheck all member checkboxes
        document.querySelectorAll('.modal-member-checkbox').forEach(cb => {
            cb.checked = false;
        });
        
        // Set default location to online
        locationOptions.forEach(option => {
            option.classList.remove('selected', 'bg-blue-50', 'border-blue-300');
            if (option.dataset.location === 'online') {
                option.classList.add('selected', 'bg-blue-50', 'border-blue-300');
            }
        });
        meetingLocationInput.value = 'online';
        
        // Set date if provided
        if (date) {
            document.getElementById('meeting-date').value = date;
        } else {
            // Set default to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('meeting-date').value = today;
        }
        
        // Set default time to next hour
        const now = new Date();
        const nextHour = new Date(now.getTime() + 60 * 60 * 1000);
        const defaultTime = `${nextHour.getHours().toString().padStart(2, '0')}:00`;
        document.getElementById('meeting-time').value = defaultTime;
        
        // Reset committees select
        meetingCommitteesSelect.selectedIndex = -1;
        
        // Show modal
        meetingModal.classList.remove('hidden');
        meetingModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    // Close meeting modal
    function closeMeetingModal() {
        meetingModal.classList.add('hidden');
        meetingModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    
    // Initialize event listeners
    function initEventListeners() {
        // Previous month button
        prevMonthBtn.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar();
        });
        
        // Next month button
        nextMonthBtn.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar();
        });
        
        // Create meeting button
        createMeetingBtn.addEventListener('click', () => {
            openMeetingModal();
        });
        
        // Close modal buttons
        closeModalBtn.addEventListener('click', closeMeetingModal);
        cancelMeetingBtn.addEventListener('click', closeMeetingModal);
        
        // Click outside modal to close
        meetingModal.addEventListener('click', (e) => {
            if (e.target === meetingModal) {
                closeMeetingModal();
            }
        });
        
        // Location selection
        locationOptions.forEach(option => {
            option.addEventListener('click', () => {
                locationOptions.forEach(opt => {
                    opt.classList.remove('selected', 'bg-blue-50', 'border-blue-300');
                });
                option.classList.add('selected', 'bg-blue-50', 'border-blue-300');
                meetingLocationInput.value = option.dataset.location;
            });
        });
        
        // Modal member selection (FIXED)
        document.querySelectorAll('.modal-member-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const memberId = this.value;
                const memberName = this.getAttribute('data-member-name');
                
                if (this.checked) {
                    selectedMembers.set(memberId, memberName);
                } else {
                    selectedMembers.delete(memberId);
                }
                updateSelectedMembersDisplay();
            });
        });
        
        // Remove member tag by clicking X
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-member')) {
                e.preventDefault();
                const memberId = e.target.getAttribute('data-member-id');
                selectedMembers.delete(memberId);
                
                // Uncheck the corresponding checkbox
                const checkbox = document.querySelector(`#modal-member-${memberId}`);
                if (checkbox) {
                    checkbox.checked = false;
                }
                
                updateSelectedMembersDisplay();
            }
        });
        
        // District filter
        document.querySelectorAll('#district-filter input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const district = this.value;
                window.location.href = `{{ route('schedules') }}?district=${district}`;
            });
        });
        
        // Form submission
       // Form submission - MODERN VERSION WITH MODAL CLOSE FIRST
meetingForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Validate at least one member is selected
    if (selectedMembers.size === 0) {
        Swal.fire({
            icon: 'info',
            title: 'Select Members',
            html: `
                <div class="flex flex-col items-center">
                    <i class="fas fa-users text-4xl text-blue-500 mb-4"></i>
                    <p class="text-gray-700">Please select at least one committee member to invite to the meeting.</p>
                </div>
            `,
            confirmButtonText: 'OK',
            confirmButtonColor: '#3b82f6',
        });
        return;
    }
    
    // Show loading SWAL
    const loadingSwal = Swal.fire({
        title: 'Scheduling Meeting...',
        html: `
            <div class="flex flex-col items-center">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500 mb-4"></div>
                <p class="text-gray-600">Please wait while we save your meeting details...</p>
            </div>
        `,
        allowOutsideClick: false,
        showConfirmButton: false,
        showClass: {
            popup: 'animate__animated animate__fadeIn'
        }
    });
    
    try {
        // Prepare form data
        const formData = new FormData(this);
        
        // Clear any existing invited_members entries and add selected ones
        formData.delete('invited_members[]');
        selectedMembers.forEach((memberName, memberId) => {
            formData.append('invited_members[]', memberId);
        });
        
        const response = await fetch('{{ route("meetings.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData
        });
        
        const data = await response.json();
        
        // Close loading SWAL
        await Swal.close();
        
        if (response.ok) {
            // Close modal immediately
            closeMeetingModal();
            
            // Wait for modal to close (300ms for animation)
            await new Promise(resolve => setTimeout(resolve, 300));
            
            // Show success message
            Swal.fire({
                icon: 'success',
                title: 'Meeting Scheduled!',
                html: `
                    <div class="flex flex-col items-center">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-calendar-check text-4xl text-green-600"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">Success!</h3>
                        <p class="text-gray-600 text-center mb-4">${data.message}</p>
                        <div class="bg-blue-50 p-4 rounded-lg w-full mb-4">
                            <p class="text-blue-700 flex items-center justify-center">
                                <i class="fas fa-paper-plane mr-2"></i>
                                Invitations sent to <strong class="ml-1">${selectedMembers.size}</strong> members
                            </p>
                        </div>
                    </div>
                `,
                confirmButtonText: 'View Calendar',
                confirmButtonColor: '#10b981',
                showCancelButton: true,
                cancelButtonText: 'Close',
                cancelButtonColor: '#6b7280',
                showClass: {
                    popup: 'animate__animated animate__fadeIn animate__faster'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    renderCalendar();
                    window.location.reload();
                }
            });
            
        } else {
            // Show error message
            Swal.fire({
                icon: 'error',
                title: 'Something went wrong',
                text: data.message || 'Please try again.',
                confirmButtonText: 'Try Again',
                confirmButtonColor: '#ef4444',
            });
        }
    } catch (error) {
        // Close loading SWAL if it's still open
        Swal.close();
        
        // Show network error
        Swal.fire({
            icon: 'error',
            title: 'Connection Error',
            html: `
                <div class="flex flex-col items-center">
                    <i class="fas fa-wifi text-4xl text-red-500 mb-4"></i>
                    <p class="text-gray-700">Unable to connect. Please check your internet connection.</p>
                </div>
            `,
            confirmButtonText: 'Retry',
            confirmButtonColor: '#ef4444',
        });
        console.error('Error:', error);
    }
});
    }
    
    // Initialize the application
    function initApp() {
        initializeSelect2();
        renderCalendar();
        initEventListeners();
    }
    
    // Start the app
    initApp();
});
</script>
@endsection