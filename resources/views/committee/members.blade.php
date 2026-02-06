@extends('layouts.app')

@section('styles')
<style>
    .member-card {
        transition: all 0.3s ease;
    }
    .member-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    .qc-primary {
        color: #0d4f9e;
    }
    .qc-secondary {
        color: #f9c926;
    }
    .bg-qc-primary {
        background-color: #0d4f9e;
    }
    .bg-qc-secondary {
        background-color: #f9c926;
    }
    .hover-lift:hover {
        transform: translateY(-4px);
        transition: transform 0.2s ease;
    }
    .member-photo {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border: 3px solid white;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }
    .photo-preview {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
    }
</style>
@endsection

@section('content')
    <header class="sticky top-0 z-10 bg-white shadow-sm">
        <div class="container max-w-full px-4">
            <div class="flex flex-col md:flex-row justify-between items-center py-4">
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="bg-blue-600 p-3 rounded-xl mr-4">
                        <i class="fas fa-landmark text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="heading-font text-2xl md:text-3xl font-bold text-blue-600">Quezon City Council</h1>
                        <p class="text-gray-600">23rd Council - Board Member Directory</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="hidden md:block text-right border-r pr-4">
                        <p class="text-sm text-gray-500">Presiding Officer</p>
                        <p class="font-semibold text-blue-600">Vice Mayor Gian Carlo G. Sotto</p>
                    </div>
                    <button type="button" 
                            onclick="openAddModal()"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                        <i class="fas fa-plus mr-2"></i> ADD NEW MEMBER
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="container max-w-full px-4 py-8">
        <!-- Page Title and Controls -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div>
                <h2 class="heading-font text-3xl font-bold text-blue-600 mb-2">Council Board Members</h2>
                <p class="text-gray-600">Comprehensive directory of all council members and their assignments</p>
            </div>
            <div class="mt-4 md:mt-0 flex space-x-3">
                <div class="relative">
                    <input type="text" 
                           id="searchInput" 
                           placeholder="Search members..." 
                           class="pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64">
                    <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                </div>
                <select id="districtFilter" class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Districts</option>
                    @foreach($districts as $district)
                    <option value="{{ $district }}">{{ $district }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Loading State -->
        <div id="loadingState" class="text-center py-12 hidden">
            <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-blue-500"></div>
            <p class="mt-4 text-gray-600">Loading council members...</p>
        </div>

        <!-- Board Member Grid -->
        <div id="membersGrid" class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
            @foreach($members as $member)
                @include('committee.card', ['member' => $member])
            @endforeach
        </div>
        
        <!-- Empty State Template -->
        <div id="emptyState" class="hidden text-center py-16">
            <div class="bg-white rounded-xl shadow-sm p-8 max-w-md mx-auto">
                <div class="bg-gray-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-user-slash text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-700 mb-3">No Members Found</h3>
                <p class="text-gray-600 mb-6">Try adjusting your search or filter to find the council member you're looking for.</p>
                <button id="resetFilters" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition">
                    Reset All Filters
                </button>
            </div>
        </div>
    </main>

    <!-- Add/Edit Member Modal -->
    <div id="memberModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center pb-3 border-b">
                <h3 class="text-2xl font-bold text-gray-800" id="modalTitle">Add New Council Member</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            
            <form id="memberForm" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" id="memberId" name="id">
                
                <!-- Photo Upload Section -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-4">Official Photo</label>
                    <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8">
                        <!-- Photo Preview -->
                        <div class="flex flex-col items-center">
                            <div id="photoPreviewContainer" class="relative">
                                <img id="photoPreview" src="{{ asset('images/default-avatar.png') }}" 
                                     alt="Photo Preview" 
                                     class="w-32 h-32 object-cover rounded-full border-4 border-white shadow-lg">
                                <div id="photoRemoveBtn" 
                                     class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center cursor-pointer hidden"
                                     onclick="removePhoto()">
                                    <i class="fas fa-times text-xs"></i>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Click or drag photo to upload</p>
                        </div>
                        
                        <!-- Upload Area -->
                        <div class="flex-1">
                            <div id="photoUploadArea" 
                                 class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition"
                                 onclick="document.getElementById('photoInput').click()">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-3"></i>
                                    <p class="text-sm font-medium text-gray-700 mb-1">Upload Official Photo</p>
                                    <p class="text-xs text-gray-500">Drag & drop or click to browse</p>
                                    <p class="text-xs text-gray-500 mt-2">Recommended: 400x400px, JPG or PNG, Max 2MB</p>
                                </div>
                                <input type="file" 
                                       id="photoInput" 
                                       name="photo"
                                       accept="image/*"
                                       class="hidden">
                            </div>
                            <div id="photoProgress" class="mt-4 hidden">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs text-gray-600">Uploading...</span>
                                    <span id="photoProgressPercent" class="text-xs text-gray-600">0%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div id="photoProgressBar" class="bg-blue-500 h-2 rounded-full" style="width: 0%"></div>
                                </div>
                            </div>
                            <input type="hidden" id="photoUrl" name="photo_url" value="">
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">District *</label>
                            <select name="district" id="district" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                <option value="">Select District</option>
                                <option value="District I">District I</option>
                                <option value="District II">District II</option>
                                <option value="District III">District III</option>
                                <option value="District IV">District IV</option>
                                <option value="District V">District V</option>
                                <option value="District VI">District VI</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                            <input type="text" name="name" id="name" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Position *</label>
                            <input type="text" name="position" id="position" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Leadership Position</label>
                            <input type="text" name="leadership_position" id="leadership_position" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>
                    
                    <!-- Committee Information -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Primary Committee *</label>
                            <input type="text" name="primary_committee" id="primary_committee" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Additional Committees</label>
                            <div id="additionalCommitteesContainer">
                                <div class="flex space-x-2 mb-2">
                                    <input type="text" name="additional_committees[]" class="flex-1 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter committee name">
                                    <button type="button" onclick="removeCommitteeField(this)" class="px-3 py-3 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="button" onclick="addCommitteeField()" class="mt-2 text-blue-600 hover:text-blue-800 flex items-center text-sm">
                                <i class="fas fa-plus mr-1"></i> Add Another Committee
                            </button>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Member ID *</label>
                            <input type="text" name="member_id" id="member_id" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        </div>
                    </div>
                </div>
                
                <!-- Educational Attainment -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Educational Attainment</label>
                    <div id="educationContainer">
                        <div class="flex space-x-2 mb-2">
                            <input type="text" name="educational_attainment[]" class="flex-1 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Degree - University">
                            <button type="button" onclick="removeEducationField(this)" class="px-3 py-3 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" onclick="addEducationField()" class="mt-2 text-blue-600 hover:text-blue-800 flex items-center text-sm">
                        <i class="fas fa-plus mr-1"></i> Add Education
                    </button>
                </div>
                
                <!-- Professional Background -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Professional Background</label>
                    <textarea name="professional_background" id="professional_background" rows="3" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                </div>
                
                <!-- Contact Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" id="email" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                        <input type="text" name="phone" id="phone" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
                
                <!-- Office Address -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Office Address</label>
                    <textarea name="office_address" id="office_address" rows="2" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                </div>
                
                <!-- Term Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Term Start *</label>
                        <input type="date" name="term_start" id="term_start" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Term End</label>
                        <input type="date" name="term_end" id="term_end" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
                
                <!-- Status -->
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" class="h-4 w-4 text-blue-500 rounded">
                        <label for="is_active" class="ml-2 text-sm text-gray-700">Active Member</label>
                    </div>
                    <div>
                        <label class="text-sm text-gray-700 mr-2">Display Order:</label>
                        <input type="number" name="order" id="order" min="0" value="0" class="w-20 p-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
                
                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <button type="button" onclick="closeModal()" class="px-6 py-2.5 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                        Cancel
                    </button>
                    <button type="submit" id="submitButton" class="px-6 py-2.5 bg-blue-500 text-white rounded-lg hover:bg-blue-700 transition flex items-center">
                        <i class="fas fa-save mr-2"></i> Save Member
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Profile Modal -->
    <div id="profileModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center pb-3 border-b">
                <h3 class="text-2xl font-bold text-gray-800" id="profileTitle">Member Profile</h3>
                <button onclick="closeProfileModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            
            <div id="profileContent" class="mt-6">
                <!-- Profile content will be loaded here -->
            </div>
        </div>
    </div>

<script>
// CSRF Token for AJAX requests
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
let currentPhotoFile = null;

// Initialize functions on page load
document.addEventListener('DOMContentLoaded', function() {
    initPhotoUpload();
    addCommitteeField(); // Add initial committee field
    addEducationField(); // Add initial education field
});

// Modal Functions
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add New Council Member';
    document.getElementById('memberForm').reset();
    document.getElementById('memberId').value = '';
    document.getElementById('photoPreview').src = "{{ asset('images/default-avatar.png') }}";
    document.getElementById('photoUrl').value = '';
    document.getElementById('photoRemoveBtn').classList.add('hidden');
    document.getElementById('is_active').checked = true;
    currentPhotoFile = null;
    
    // Reset dynamic fields
    document.getElementById('additionalCommitteesContainer').innerHTML = '';
    document.getElementById('educationContainer').innerHTML = '';
    addCommitteeField();
    addEducationField();
    
    // Set today's date as default for term start
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('term_start').value = today;
    
    document.getElementById('memberModal').classList.remove('hidden');
}

function openEditModal(memberId) {
    fetch(`/api/council-members/${memberId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Failed to fetch member data');
            }
            return response.json();
        })
        .then(member => {
            console.log('Member data loaded:', member); // Debug log
            
            document.getElementById('modalTitle').textContent = 'Edit Council Member';
            document.getElementById('memberId').value = member.id;
            document.getElementById('district').value = member.district || '';
            document.getElementById('name').value = member.name || '';
            document.getElementById('position').value = member.position || '';
            document.getElementById('leadership_position').value = member.leadership_position || '';
            document.getElementById('primary_committee').value = member.primary_committee || '';
            document.getElementById('member_id').value = member.member_id || '';
            document.getElementById('professional_background').value = member.professional_background || '';
            document.getElementById('email').value = member.email || '';
            document.getElementById('phone').value = member.phone || '';
            document.getElementById('office_address').value = member.office_address || '';
            document.getElementById('term_start').value = member.term_start || '';
            document.getElementById('term_end').value = member.term_end || '';
            document.getElementById('is_active').checked = member.is_active || false;
            document.getElementById('order').value = member.order || 0;
            
            // Set photo if exists
            if (member.photo_url) {
                document.getElementById('photoPreview').src = member.photo_url;
                document.getElementById('photoUrl').value = member.photo_url;
                document.getElementById('photoRemoveBtn').classList.remove('hidden');
            } else {
                document.getElementById('photoPreview').src = "{{ asset('images/default-avatar.png') }}";
                document.getElementById('photoRemoveBtn').classList.add('hidden');
            }
            
            // Set additional committees
            const committeesContainer = document.getElementById('additionalCommitteesContainer');
            committeesContainer.innerHTML = '';
            
            let additionalCommittees = [];
            try {
                if (typeof member.additional_committees === 'string') {
                    additionalCommittees = JSON.parse(member.additional_committees);
                } else if (Array.isArray(member.additional_committees)) {
                    additionalCommittees = member.additional_committees;
                }
            } catch (e) {
                console.error('Error parsing additional committees:', e);
                additionalCommittees = [];
            }
            
            if (additionalCommittees && additionalCommittees.length > 0) {
                additionalCommittees.forEach((committee) => {
                    addCommitteeField(committee);
                });
            } else {
                addCommitteeField();
            }
            
            // Set educational attainment
            const educationContainer = document.getElementById('educationContainer');
            educationContainer.innerHTML = '';
            
            let educationalAttainment = [];
            try {
                if (typeof member.educational_attainment === 'string') {
                    educationalAttainment = JSON.parse(member.educational_attainment);
                } else if (Array.isArray(member.educational_attainment)) {
                    educationalAttainment = member.educational_attainment;
                }
            } catch (e) {
                console.error('Error parsing educational attainment:', e);
                educationalAttainment = [];
            }
            
            if (educationalAttainment && educationalAttainment.length > 0) {
                educationalAttainment.forEach((education) => {
                    addEducationField(education);
                });
            } else {
                addEducationField();
            }
            
            document.getElementById('memberModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error loading member:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load member data: ' + error.message
            });
        });
}

function closeModal() {
    document.getElementById('memberModal').classList.add('hidden');
}

// View Profile Functions
function viewProfile(memberId) {
    fetch(`/api/council-members/${memberId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Failed to fetch member data');
            }
            return response.json();
        })
        .then(member => {
            const photoUrl = member.photo_url || "{{ asset('images/default-avatar.png') }}";
            const fullPosition = member.position + (member.leadership_position ? ' & ' + member.leadership_position : '');
            
            let additionalCommittees = [];
            let educationalAttainment = [];
            
            try {
                additionalCommittees = typeof member.additional_committees === 'string' 
                    ? JSON.parse(member.additional_committees) 
                    : member.additional_committees || [];
                
                educationalAttainment = typeof member.educational_attainment === 'string'
                    ? JSON.parse(member.educational_attainment)
                    : member.educational_attainment || [];
            } catch (e) {
                console.error('Error parsing data:', e);
            }
            
            const profileHtml = `
                <div class="flex flex-col md:flex-row gap-8">
                    <!-- Left Column - Photo & Basic Info -->
                    <div class="md:w-1/3">
                        <div class="flex flex-col items-center">
                            <img src="${photoUrl}" alt="${member.name}" class="w-48 h-48 object-cover rounded-full border-4 border-blue-100 mb-4">
                            <h3 class="text-2xl font-bold text-gray-800 text-center">${member.name}</h3>
                            <p class="text-blue-600 font-medium text-center">${fullPosition}</p>
                            <div class="mt-2 bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">
                                ${member.district}
                            </div>
                        </div>
                        
                        <div class="mt-6 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Member ID</label>
                                <p class="text-lg font-semibold text-gray-800">${member.member_id}</p>
                            </div>
                            
                            ${member.email ? `
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Email</label>
                                <p class="text-gray-800">${member.email}</p>
                            </div>
                            ` : ''}
                            
                            ${member.phone ? `
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Phone</label>
                                <p class="text-gray-800">${member.phone}</p>
                            </div>
                            ` : ''}
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Status</label>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${member.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">
                                    ${member.is_active ? 'Active' : 'Inactive'}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column - Detailed Info -->
                    <div class="md:w-2/3 space-y-6">
                        <!-- Primary Committee -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-2 flex items-center">
                                <i class="fas fa-briefcase text-blue-500 mr-2"></i> Primary Committee
                            </h4>
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <p class="text-lg font-bold text-blue-700">${member.primary_committee}</p>
                            </div>
                        </div>
                        
                        <!-- Additional Committees -->
                        ${additionalCommittees.length > 0 ? `
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-2 flex items-center">
                                <i class="fas fa-tasks text-purple-500 mr-2"></i> Additional Committees
                            </h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <ul class="space-y-2">
                                    ${additionalCommittees.map(committee => `
                                        <li class="flex items-start">
                                            <i class="fas fa-circle text-xs text-blue-500 mt-1.5 mr-2"></i>
                                            <span class="text-gray-700">${committee}</span>
                                        </li>
                                    `).join('')}
                                </ul>
                            </div>
                        </div>
                        ` : ''}
                        
                        <!-- Educational Attainment -->
                        ${educationalAttainment.length > 0 ? `
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-2 flex items-center">
                                <i class="fas fa-graduation-cap text-green-500 mr-2"></i> Educational Attainment
                            </h4>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <ul class="space-y-2">
                                    ${educationalAttainment.map(education => `
                                        <li class="flex items-start">
                                            <i class="fas fa-circle text-xs text-green-500 mt-1.5 mr-2"></i>
                                            <span class="text-gray-700">${education}</span>
                                        </li>
                                    `).join('')}
                                </ul>
                            </div>
                        </div>
                        ` : ''}
                        
                        <!-- Professional Background -->
                        ${member.professional_background ? `
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-2 flex items-center">
                                <i class="fas fa-briefcase-medical text-orange-500 mr-2"></i> Professional Background
                            </h4>
                            <div class="bg-orange-50 p-4 rounded-lg">
                                <p class="text-gray-700 whitespace-pre-line">${member.professional_background}</p>
                            </div>
                        </div>
                        ` : ''}
                        
                        <!-- Term Information -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 mb-2 flex items-center">
                                <i class="fas fa-calendar-alt text-red-500 mr-2"></i> Term Information
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-500">Term Start</label>
                                    <p class="text-gray-800 font-medium">${new Date(member.term_start).toLocaleDateString('en-US', { 
                                        year: 'numeric', 
                                        month: 'long', 
                                        day: 'numeric' 
                                    })}</p>
                                </div>
                                ${member.term_end ? `
                                <div class="bg-gray-50 p-3 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-500">Term End</label>
                                    <p class="text-gray-800 font-medium">${new Date(member.term_end).toLocaleDateString('en-US', { 
                                        year: 'numeric', 
                                        month: 'long', 
                                        day: 'numeric' 
                                    })}</p>
                                </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('profileTitle').textContent = `${member.name}'s Profile`;
            document.getElementById('profileContent').innerHTML = profileHtml;
            document.getElementById('profileModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error loading profile:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load member profile'
            });
        });
}

function closeProfileModal() {
    document.getElementById('profileModal').classList.add('hidden');
}

// Photo Upload Functions
function initPhotoUpload() {
    const uploadArea = document.getElementById('photoUploadArea');
    const photoInput = document.getElementById('photoInput');
    
    // Click to upload
    photoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        handlePhotoSelect(file);
    });
    
    // Drag and drop functionality
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, preventDefaults, false);
    });
    
    ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, unhighlight, false);
    });
    
    uploadArea.addEventListener('drop', function(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length > 0) {
            handlePhotoSelect(files[0]);
        }
    });
}

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

function highlight() {
    document.getElementById('photoUploadArea').classList.add('border-blue-500', 'bg-blue-50');
}

function unhighlight() {
    document.getElementById('photoUploadArea').classList.remove('border-blue-500', 'bg-blue-50');
}

function handlePhotoSelect(file) {
    if (!file) return;
    
    // Validate file type
    if (!file.type.match('image.*')) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid File',
            text: 'Please upload an image file (JPG, PNG, GIF, etc.)'
        });
        return;
    }
    
    // Validate file size (2MB max)
    if (file.size > 2 * 1024 * 1024) {
        Swal.fire({
            icon: 'error',
            title: 'File Too Large',
            text: 'Please upload an image smaller than 2MB'
        });
        return;
    }
    
    currentPhotoFile = file;
    
    // Show preview
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('photoPreview').src = e.target.result;
        document.getElementById('photoRemoveBtn').classList.remove('hidden');
    };
    reader.readAsDataURL(file);
    
    // Upload to server
    uploadPhoto(file);
}

function uploadPhoto(file) {
    const formData = new FormData();
    formData.append('photo', file);
    formData.append('_token', csrfToken);
    
    const progressBar = document.getElementById('photoProgressBar');
    const progressPercent = document.getElementById('photoProgressPercent');
    const progressContainer = document.getElementById('photoProgress');
    
    progressContainer.classList.remove('hidden');
    progressBar.style.width = '0%';
    progressPercent.textContent = '0%';
    
    fetch('/api/upload-photo', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('photoUrl').value = data.file_url;
            progressContainer.classList.add('hidden');
            Swal.fire({
                icon: 'success',
                title: 'Photo Uploaded!',
                text: 'Official photo has been uploaded successfully',
                timer: 1500,
                showConfirmButton: false
            });
        } else {
            throw new Error(data.message || 'Upload failed');
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Upload Failed',
            text: error.message || 'Failed to upload photo. Please try again.'
        });
        progressContainer.classList.add('hidden');
    });
}

function removePhoto() {
    document.getElementById('photoPreview').src = "{{ asset('images/default-avatar.png') }}";
    document.getElementById('photoUrl').value = '';
    document.getElementById('photoRemoveBtn').classList.add('hidden');
    document.getElementById('photoInput').value = '';
    currentPhotoFile = null;
}

// Dynamic Form Fields
function addCommitteeField(value = '') {
    const container = document.getElementById('additionalCommitteesContainer');
    const div = document.createElement('div');
    div.className = 'flex space-x-2 mb-2';
    div.innerHTML = `
        <input type="text" name="additional_committees[]" 
               class="flex-1 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
               placeholder="Enter committee name"
               value="${value}">
        <button type="button" onclick="removeCommitteeField(this)" class="px-3 py-3 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">
            <i class="fas fa-times"></i>
        </button>
    `;
    container.appendChild(div);
}

function removeCommitteeField(button) {
    const container = document.getElementById('additionalCommitteesContainer');
    if (container.children.length > 1) {
        button.parentElement.remove();
    }
}

function addEducationField(value = '') {
    const container = document.getElementById('educationContainer');
    const div = document.createElement('div');
    div.className = 'flex space-x-2 mb-2';
    div.innerHTML = `
        <input type="text" name="educational_attainment[]" 
               class="flex-1 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
               placeholder="Degree - University"
               value="${value}">
        <button type="button" onclick="removeEducationField(this)" class="px-3 py-3 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">
            <i class="fas fa-times"></i>
        </button>
    `;
    container.appendChild(div);
}

function removeEducationField(button) {
    const container = document.getElementById('educationContainer');
    if (container.children.length > 1) {
        button.parentElement.remove();
    }
}

// Form Submission
document.getElementById('memberForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const memberId = document.getElementById('memberId').value;
    const isEdit = memberId !== '';
    const url = isEdit ? `/api/council-members/${memberId}` : '/api/council-members';
    const method = isEdit ? 'PUT' : 'POST';
    
    // Convert dynamic fields to arrays
    const additionalCommittees = [];
    document.querySelectorAll('input[name="additional_committees[]"]').forEach(input => {
        if (input.value.trim() !== '') {
            additionalCommittees.push(input.value.trim());
        }
    });
    
    const educationalAttainment = [];
    document.querySelectorAll('input[name="educational_attainment[]"]').forEach(input => {
        if (input.value.trim() !== '') {
            educationalAttainment.push(input.value.trim());
        }
    });
    
    // Prepare data for JSON
    const jsonData = {
        district: document.getElementById('district').value,
        name: document.getElementById('name').value,
        position: document.getElementById('position').value,
        leadership_position: document.getElementById('leadership_position').value,
        primary_committee: document.getElementById('primary_committee').value,
        member_id: document.getElementById('member_id').value,
        professional_background: document.getElementById('professional_background').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        office_address: document.getElementById('office_address').value,
        term_start: document.getElementById('term_start').value,
        term_end: document.getElementById('term_end').value || null,
        photo_url: document.getElementById('photoUrl').value,
        is_active: document.getElementById('is_active').checked,
        order: document.getElementById('order').value || 0,
        additional_committees: additionalCommittees.length > 0 ? additionalCommittees : null,
        educational_attainment: educationalAttainment.length > 0 ? educationalAttainment : null
    };
    
    // Remove null values
    Object.keys(jsonData).forEach(key => {
        if (jsonData[key] === null || jsonData[key] === undefined || jsonData[key] === '') {
            delete jsonData[key];
        }
    });
    
    // Show loading state
    const submitButton = document.getElementById('submitButton');
    const originalText = submitButton.innerHTML;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
    submitButton.disabled = true;
    
    fetch(url, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(jsonData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            });
            
            closeModal();
            loadMembers(); // Refresh the member list
        } else {
            let errorMessage = 'Operation failed';
            if (data.errors) {
                errorMessage = Object.values(data.errors).flat().join(', ');
            } else if (data.message) {
                errorMessage = data.message;
            }
            throw new Error(errorMessage);
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message
        });
    })
    .finally(() => {
        submitButton.innerHTML = originalText;
        submitButton.disabled = false;
    });
});

// Load Members with filters
function loadMembers() {
    const search = document.getElementById('searchInput').value;
    const district = document.getElementById('districtFilter').value;
    
    document.getElementById('loadingState').classList.remove('hidden');
    document.getElementById('membersGrid').classList.add('hidden');
    document.getElementById('emptyState').classList.add('hidden');
    
    fetch(`/committee-members/filter?search=${encodeURIComponent(search)}&district=${encodeURIComponent(district)}`)
        .then(response => response.json())
        .then(members => {
            const grid = document.getElementById('membersGrid');
            grid.innerHTML = '';
            
            if (members.length === 0) {
                document.getElementById('emptyState').classList.remove('hidden');
            } else {
                members.forEach(member => {
                    const cardHtml = generateMemberCard(member);
                    grid.innerHTML += cardHtml;
                });
                document.getElementById('membersGrid').classList.remove('hidden');
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load members'
            });
        })
        .finally(() => {
            document.getElementById('loadingState').classList.add('hidden');
        });
}

// Generate member card HTML
function generateMemberCard(member) {
    const photoUrl = member.photo_url || "{{ asset('images/default-avatar.png') }}";
    const fullPosition = member.position + (member.leadership_position ? ' & ' + member.leadership_position : '');
    
    return `
        <div class="member-card bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 hover-lift">
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <div class="inline-block bg-yellow-400 px-3 py-1 rounded-full text-sm font-semibold mb-3 text-gray-800">${member.district}</div>
                        <h3 class="text-2xl font-bold text-white mb-1">${member.name}</h3>
                        <div class="flex items-center text-blue-100">
                            <i class="fas fa-user-circle mr-2"></i>
                            <span class="font-medium">${fullPosition}</span>
                        </div>
                    </div>
                    <div class="relative">
                        <img src="${photoUrl}" alt="${member.name}" class="w-16 h-16 object-cover rounded-full border-2 border-white">
                        <div class="absolute bottom-0 right-0 bg-green-500 w-3 h-3 rounded-full border-2 border-white"></div>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <div class="mb-6">
                    <div class="flex items-center mb-3">
                        <div class="bg-blue-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-briefcase text-blue-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-800">Committee Assignment</h4>
                    </div>
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                        <p class="font-semibold text-lg text-blue-700">${member.primary_committee}</p>
                    </div>
                </div>
                <div class="pt-4 border-t border-gray-100">
                    <div class="flex justify-between items-center">
                        <div class="text-sm text-gray-500">
                            ID: <span class="font-semibold text-gray-700">${member.member_id}</span>
                        </div>
                        <div class="flex space-x-2">
                            <button onclick="viewProfile(${member.id})" class="text-blue-600 hover:text-blue-800 transition p-2" title="View Profile">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button onclick="openEditModal(${member.id})" class="text-blue-600 hover:text-blue-800 transition p-2" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteMember(${member.id}, '${member.name.replace(/'/g, "\\'")}')" class="text-red-500 hover:text-red-700 transition p-2" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Event Listeners for filters
document.getElementById('searchInput').addEventListener('input', debounce(loadMembers, 500));
document.getElementById('districtFilter').addEventListener('change', loadMembers);
document.getElementById('resetFilters')?.addEventListener('click', function() {
    document.getElementById('searchInput').value = '';
    document.getElementById('districtFilter').value = '';
    loadMembers();
});

// Utility function for debouncing
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Delete Member Function (with SweetAlert)
function deleteMember(memberId, memberName) {
    Swal.fire({
        title: 'Are you sure?',
        text: `You are about to delete "${memberName}". This action cannot be undone!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/api/council-members/${memberId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    loadMembers();
                } else {
                    throw new Error(data.message || 'Delete failed');
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message
                });
            });
        }
    });
}

// Close modals when clicking outside
document.getElementById('memberModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

document.getElementById('profileModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeProfileModal();
    }
});
</script>
@endsection