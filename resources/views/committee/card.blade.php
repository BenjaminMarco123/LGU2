<div class="member-card bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 hover-lift">
    <!-- Card Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6">
        <div class="flex justify-between items-start">
            <div>
                <div class="inline-block bg-yellow-400 px-3 py-1 rounded-full text-sm font-semibold mb-3 text-gray-800">{{ $member->district }}</div>
                <h3 class="text-2xl font-bold text-white mb-1">{{ $member->name }}</h3>
                <div class="flex items-center text-blue-100">
                    <i class="fas fa-user-circle mr-2"></i>
                    <span class="font-medium">{{ $member->position }}{{ $member->leadership_position ? ' & ' . $member->leadership_position : '' }}</span>
                </div>
            </div>
            <div class="relative">
                @if($member->photo_url)
                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-16 h-16 object-cover rounded-full border-2 border-white">
                @else
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center border-2 border-white">
                    <i class="fas fa-user-tie text-white text-xl"></i>
                </div>
                @endif
                <div class="absolute bottom-0 right-0 bg-green-500 w-3 h-3 rounded-full border-2 border-white"></div>
            </div>
        </div>
    </div>
    
    <!-- Card Body -->
    <div class="p-6">
        <!-- Committee Assignment -->
        <div class="mb-6">
            <div class="flex items-center mb-3">
                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                    <i class="fas fa-briefcase text-blue-600"></i>
                </div>
                <h4 class="font-bold text-gray-800">Committee Assignment</h4>
            </div>
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                <p class="font-semibold text-lg text-blue-700">{{ $member->primary_committee }}</p>
                <p class="text-gray-600 text-sm mt-2">{{ Str::limit($member->professional_background, 100) }}</p>
            </div>
        </div>
        
        <!-- Educational Attainment -->
        @if($member->educational_attainment && is_array($member->educational_attainment))
        <div class="mb-6">
            <div class="flex items-center mb-3">
                <div class="bg-green-100 p-2 rounded-lg mr-3">
                    <i class="fas fa-graduation-cap text-green-600"></i>
                </div>
                <h4 class="font-bold text-gray-800">Educational Attainment</h4>
            </div>
            <div class="space-y-2">
                @foreach(array_slice($member->educational_attainment, 0, 2) as $education)
                <div class="flex items-start">
                    <i class="fas fa-circle text-xs text-blue-600 mt-1.5 mr-2"></i>
                    <span class="text-gray-700 text-sm">{{ $education }}</span>
                </div>
                @endforeach
                @if(count($member->educational_attainment) > 2)
                <div class="text-sm text-blue-600 font-medium mt-2">
                    + {{ count($member->educational_attainment) - 2 }} more
                </div>
                @endif
            </div>
        </div>
        @endif
        
        <!-- Contact/Footer -->
        <div class="pt-4 border-t border-gray-100">
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-500">
                    Member ID: <span class="font-semibold text-gray-700">{{ $member->member_id }}</span>
                </div>
                <div class="flex space-x-2">
                    <button onclick="viewProfile({{ $member->id }})" 
                            class="text-blue-600 hover:text-blue-800 transition p-2" title="View Profile">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button onclick="openEditModal({{ $member->id }})" 
                            class="text-blue-600 hover:text-blue-800 transition p-2" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="deleteMember({{ $member->id }}, '{{ addslashes($member->name) }}')" 
                            class="text-red-500 hover:text-red-700 transition p-2" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>