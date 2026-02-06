@extends('layouts.app')

@section('content')
<div class="container max-w-full px-4 py-8 max-w-7xl">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Committee Reports</h1>
        <p class="text-gray-600">Upload PDF or DOCX files for AI-powered summarization and analysis</p>
    </div>

    <!-- Upload Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg font-semibold text-blue-800">Upload New Document</h2>
                <p class="text-sm text-gray-500">Supported formats: PDF, DOCX (Max: 10MB)</p>
            </div>
        </div>

        <!-- Upload Form -->
        <form id="uploadForm" enctype="multipart/form-data">
            @csrf
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Document Title *</label>
                        <input type="text" id="title" name="title" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Enter document title">
                    </div>

                    <div>
                        <label for="document_type" class="block text-sm font-medium text-gray-700 mb-1">Document Type *</label>
                        <select id="document_type" name="document_type" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Type</option>
                            <option value="Ordinance">Ordinance</option>
                            <option value="Resolution">Resolution</option>
                            <option value="Report">Report</option>
                            <option value="Minutes">Minutes</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="committee" class="block text-sm font-medium text-gray-700 mb-1">Committee</label>
                        <input type="text" id="committee" name="committee"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Enter committee name">
                    </div>

                    <div>
                        <label for="meeting_date" class="block text-sm font-medium text-gray-700 mb-1">Meeting Date</label>
                        <input type="date" id="meeting_date" name="meeting_date"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload Document *</label>
                    <div id="dropzone" 
                        class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center cursor-pointer hover:border-blue-400 transition-colors">
                        <div id="dropzone-content">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                            <p class="text-gray-600 font-medium mb-1">Drag & drop your file here</p>
                            <p class="text-gray-500 text-sm">or click to browse</p>
                            <p class="text-gray-400 text-xs mt-2">PDF, DOCX (Max 10MB)</p>
                        </div>
                        <input type="file" id="file" name="file" class="hidden" accept=".pdf,.docx">
                        <div id="file-preview" class="hidden mt-4"></div>
                    </div>
                    <p id="file-error" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div class="flex justify-end">
                    <button type="submit" id="uploadBtn" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-6 rounded-lg transition duration-300 flex items-center disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-upload mr-2"></i>
                        Upload & Process
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Documents Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Document Library</h2>
            <p class="text-gray-600 text-sm mt-1">AI-generated summaries and analysis available for review</p>
        </div>

        <!-- Filters -->
        <div class="px-6 py-4 bg-gray-50 border-b">
            <div class="flex flex-wrap gap-4 items-center">
                <div class="flex-1">
                    <input type="text" id="searchInput" placeholder="Search documents..." 
                        class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <select id="typeFilter" 
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Types</option>
                    <option value="Ordinance">Ordinance</option>
                    <option value="Resolution">Resolution</option>
                    <option value="Report">Report</option>
                    <option value="Minutes">Minutes</option>
                </select>
                <select id="statusFilter" 
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Status</option>
                    <option value="uploaded">Uploaded</option>
                    <option value="processing">Processing</option>
                    <option value="completed">Completed</option>
                    <option value="failed">Failed</option>
                </select>
                <button onclick="refreshDocuments()" 
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition duration-300 flex items-center">
                    <i class="fas fa-sync-alt mr-2"></i> Refresh
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Document</th>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Committee</th>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="documentsTable" class="divide-y divide-gray-200">
                    <!-- Documents will be loaded here -->
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            <div id="pagination" class="flex justify-between items-center">
                <!-- Pagination will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Loading Modal -->
    <div id="loadingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl p-8 max-w-md mx-4">
            <div class="text-center">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
                <h3 class="text-lg font-medium text-gray-800 mb-2" id="loadingTitle">Processing Document</h3>
                <p class="text-gray-600" id="loadingMessage">Analyzing content with AI...</p>
                <div class="mt-4 text-sm text-gray-500">
                    <p>This may take a few moments</p>
                    <p>Do not close this window</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Modal -->
    <div id="summaryModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-5xl w-full max-h-[90vh] overflow-hidden">
            <div class="flex justify-between items-center p-6 border-b border-gray-200 bg-blue-50">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800">AI Analysis Report</h3>
                    <p id="summaryDocumentType" class="text-sm text-gray-600 mt-1"></p>
                </div>
                <button id="closeModal" class="text-gray-400 hover:text-gray-600 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6 overflow-y-auto max-h-[70vh]">
                <div class="mb-6">
                    <h4 class="text-lg font-medium text-gray-800 mb-2">
                        <span id="summaryDocumentName" class="text-blue-600"></span>
                    </h4>
                    <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                        <span><i class="far fa-calendar mr-1"></i> <span id="summaryMeetingDate"></span></span>
                        <span><i class="fas fa-users mr-1"></i> <span id="summaryCommittee"></span></span>
                        <span><i class="fas fa-robot mr-1"></i> Generated with AI</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Summary Card -->
                    <div class="lg:col-span-2 bg-gray-50 rounded-xl p-5">
                        <div class="flex items-center mb-4">
                            <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                <i class="fas fa-file-alt text-blue-600"></i>
                            </div>
                            <h5 class="font-semibold text-gray-800 text-lg">Executive Summary</h5>
                        </div>
                        <p id="summaryContent" class="text-gray-700 leading-relaxed"></p>
                    </div>

                    <!-- Key Details Card -->
                    <div class="bg-blue-50 rounded-xl p-5">
                        <div class="flex items-center mb-4">
                            <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                <i class="fas fa-info-circle text-blue-600"></i>
                            </div>
                            <h5 class="font-semibold text-gray-800 text-lg">Document Analysis</h5>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Document Type</p>
                                <p id="summaryType" class="font-medium text-gray-800"></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">AI Confidence</p>
                                <div class="flex items-center">
                                    <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                        <div id="confidenceBar" class="bg-green-500 h-2 rounded-full" style="width: 85%"></div>
                                    </div>
                                    <span id="confidencePercent" class="text-sm font-medium">85%</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Key Topics</p>
                                <div id="summaryTopics" class="flex flex-wrap gap-2"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Key Points Card -->
                    <div class="bg-green-50 rounded-xl p-5">
                        <div class="flex items-center mb-4">
                            <div class="bg-green-100 p-2 rounded-lg mr-3">
                                <i class="fas fa-bullseye text-green-600"></i>
                            </div>
                            <h5 class="font-semibold text-gray-800 text-lg">Key Points & Findings</h5>
                        </div>
                        <ul id="keyPoints" class="space-y-3 text-gray-700"></ul>
                    </div>

                    <!-- Recommendations Card -->
                    <div class="bg-purple-50 rounded-xl p-5">
                        <div class="flex items-center mb-4">
                            <div class="bg-purple-100 p-2 rounded-lg mr-3">
                                <i class="fas fa-lightbulb text-purple-600"></i>
                            </div>
                            <h5 class="font-semibold text-gray-800 text-lg">AI Recommendations</h5>
                        </div>
                        <ul id="recommendations" class="space-y-3 text-gray-700"></ul>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-3 pt-6 border-t border-gray-200">
                    <button onclick="downloadReport()" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition duration-300 flex items-center">
                        <i class="fas fa-download mr-2"></i>Download Report
                    </button>
                    <button onclick="exportToPDF()" 
                        class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-3 px-6 rounded-lg transition duration-300 flex items-center">
                        <i class="fas fa-file-pdf mr-2"></i>Export as PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed top-4 right-4 transform translate-x-full transition-transform duration-300 z-50">
        <div class="bg-white rounded-lg shadow-lg border-l-4 p-4 max-w-sm">
            <div class="flex items-start">
                <div id="toastIcon" class="mr-3 mt-0.5"></div>
                <div class="flex-1">
                    <p id="toastTitle" class="font-medium text-gray-800"></p>
                    <p id="toastMessage" class="text-sm text-gray-600 mt-1"></p>
                </div>
                <button onclick="hideToast()" class="ml-4 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize
    loadDocuments();
    setupEventListeners();
    
    // Set today's date as default
    document.getElementById('meeting_date').valueAsDate = new Date();
});

function setupEventListeners() {
    // File upload handling
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('file');
    
    dropzone.addEventListener('click', () => fileInput.click());
    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('border-blue-500', 'bg-blue-50');
    });
    dropzone.addEventListener('dragleave', () => {
        dropzone.classList.remove('border-blue-500', 'bg-blue-50');
    });
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('border-blue-500', 'bg-blue-50');
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            handleFileSelect();
        }
    });
    
    fileInput.addEventListener('change', handleFileSelect);
    
    // Form submission
    document.getElementById('uploadForm').addEventListener('submit', handleUpload);
    
    // Modal close
    document.getElementById('closeModal').addEventListener('click', () => {
        document.getElementById('summaryModal').classList.add('hidden');
        document.getElementById('summaryModal').classList.remove('flex');
    });
    
    // Filters
    document.getElementById('searchInput').addEventListener('input', debounce(loadDocuments, 300));
    document.getElementById('typeFilter').addEventListener('change', loadDocuments);
    document.getElementById('statusFilter').addEventListener('change', loadDocuments);
}

function handleFileSelect() {
    const file = document.getElementById('file').files[0];
    if (!file) return;
    
    const fileError = document.getElementById('file-error');
    fileError.classList.add('hidden');
    
    // Validate file type
    const validTypes = ['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    if (!validTypes.includes(file.type)) {
        fileError.textContent = 'Please upload PDF or DOCX files only.';
        fileError.classList.remove('hidden');
        return;
    }
    
    // Validate file size (10MB)
    if (file.size > 10 * 1024 * 1024) {
        fileError.textContent = 'Maximum file size is 10MB.';
        fileError.classList.remove('hidden');
        return;
    }
    
    // Show file preview
    const preview = document.getElementById('file-preview');
    preview.innerHTML = `
        <div class="flex items-center justify-between bg-blue-50 p-3 rounded-lg">
            <div class="flex items-center">
                <i class="${file.type.includes('pdf') ? 'fas fa-file-pdf text-red-500' : 'fas fa-file-word text-blue-500'} text-xl mr-3"></i>
                <div>
                    <p class="font-medium text-gray-800 truncate">${file.name}</p>
                    <p class="text-sm text-gray-600">${formatFileSize(file.size)}</p>
                </div>
            </div>
            <button type="button" onclick="clearFile()" class="text-gray-400 hover:text-red-500">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    preview.classList.remove('hidden');
    document.getElementById('dropzone-content').classList.add('hidden');
}

function clearFile() {
    document.getElementById('file').value = '';
    document.getElementById('file-preview').classList.add('hidden');
    document.getElementById('dropzone-content').classList.remove('hidden');
    document.getElementById('file-error').classList.add('hidden');
}

async function handleUpload(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const file = document.getElementById('file').files[0];
    const uploadBtn = document.getElementById('uploadBtn');
    
    if (!file) {
        showToast('No file selected', 'Please select a file to upload.', 'warning');
        return;
    }
    
    // Validate form
    const title = document.getElementById('title').value;
    const documentType = document.getElementById('document_type').value;
    
    if (!title || !documentType) {
        showToast('Missing information', 'Please fill in all required fields.', 'warning');
        return;
    }
    
    // Show loading modal
    document.getElementById('loadingModal').classList.remove('hidden');
    document.getElementById('loadingModal').classList.add('flex');
    
    // Disable upload button
    uploadBtn.disabled = true;
    uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Uploading...';
    
    try {
        const response = await fetch('/api/documents/upload', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Success', 'Document uploaded and processing started.', 'success');
            clearFile();
            e.target.reset();
            document.getElementById('meeting_date').valueAsDate = new Date();
            loadDocuments();
        } else {
            showToast('Error', data.message || 'Upload failed.', 'error');
            if (data.errors) {
                console.error('Validation errors:', data.errors);
            }
        }
    } catch (error) {
        console.error('Upload error:', error);
        showToast('Error', 'Failed to upload document. Please try again.', 'error');
    } finally {
        document.getElementById('loadingModal').classList.add('hidden');
        document.getElementById('loadingModal').classList.remove('flex');
        uploadBtn.disabled = false;
        uploadBtn.innerHTML = '<i class="fas fa-upload mr-2"></i>Upload & Process';
    }
}

async function loadDocuments(page = 1) {
    const search = document.getElementById('searchInput').value;
    const type = document.getElementById('typeFilter').value;
    const status = document.getElementById('statusFilter').value;
    
    try {
        const response = await fetch(`/api/documents?page=${page}&search=${encodeURIComponent(search)}&type=${type}&status=${status}`);
        const data = await response.json();
        
        if (data.success) {
            renderDocumentsTable(data.documents);
            renderPagination(data.pagination);
        } else {
            showToast('Error', 'Failed to load documents.', 'error');
        }
    } catch (error) {
        console.error('Failed to load documents:', error);
        showToast('Error', 'Failed to load documents.', 'error');
    }
}

function refreshDocuments() {
    loadDocuments();
    showToast('Refreshing', 'Loading latest documents...', 'info');
}

function renderDocumentsTable(documents) {
    const tbody = document.getElementById('documentsTable');
    
    if (documents.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="py-8 text-center text-gray-500">
                    <i class="fas fa-folder-open text-3xl mb-3"></i>
                    <p>No documents found</p>
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = documents.map(doc => `
        <tr class="hover:bg-gray-50">
            <td class="py-4 px-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        ${doc.file_type === 'pdf' ? 
                            '<i class="fas fa-file-pdf text-red-500 text-xl"></i>' : 
                            '<i class="fas fa-file-word text-blue-500 text-xl"></i>'}
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">${doc.title}</div>
                        <div class="text-sm text-gray-500">${formatFileSize(doc.file_size)}</div>
                    </div>
                </div>
            </td>
            <td class="py-4 px-6">
                <span class="px-2 py-1 text-xs font-medium rounded-full 
                    ${doc.type === 'Ordinance' ? 'bg-purple-100 text-purple-800' : 
                      doc.type === 'Resolution' ? 'bg-blue-100 text-blue-800' : 
                      doc.type === 'Report' ? 'bg-green-100 text-green-800' : 
                      doc.type === 'Minutes' ? 'bg-yellow-100 text-yellow-800' : 
                      'bg-gray-100 text-gray-800'}">
                    ${doc.type}
                </span>
            </td>
            <td class="py-4 px-6 text-sm text-gray-900">${doc.committee || 'N/A'}</td>
            <td class="py-4 px-6 text-sm text-gray-900">${doc.meeting_date || 'N/A'}</td>
            <td class="py-4 px-6">
                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                    ${doc.status === 'completed' ? 'bg-green-100 text-green-800' : 
                      doc.status === 'processing' ? 'bg-yellow-100 text-yellow-800' : 
                      doc.status === 'failed' ? 'bg-red-100 text-red-800' : 
                      'bg-gray-100 text-gray-800'}">
                    ${doc.status === 'processing' ? '<i class="fas fa-spinner fa-spin mr-1"></i>' : 
                      doc.status === 'completed' ? '<i class="fas fa-check mr-1"></i>' : 
                      doc.status === 'failed' ? '<i class="fas fa-exclamation-circle mr-1"></i>' : 
                      '<i class="fas fa-clock mr-1"></i>'} 
                    ${doc.status}
                </span>
            </td>
            <td class="py-4 px-6">
                <div class="flex space-x-2">
                    ${doc.status === 'completed' ? `
                        <button onclick="viewSummary(${doc.id})" 
                            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition duration-300 flex items-center">
                            <i class="fas fa-eye mr-2"></i>View
                        </button>
                        <button onclick="downloadDocument(${doc.id})" 
                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium py-2 px-4 rounded-lg transition duration-300 flex items-center">
                            <i class="fas fa-download mr-2"></i>
                        </button>
                    ` : doc.status === 'processing' ? `
                        <button class="bg-gray-300 text-gray-600 text-sm font-medium py-2 px-4 rounded-lg flex items-center cursor-not-allowed" disabled>
                            <i class="fas fa-spinner fa-spin mr-2"></i>Processing
                        </button>
                    ` : `
                        <button onclick="retryProcessing(${doc.id})" 
                            class="bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition duration-300 flex items-center">
                            <i class="fas fa-redo mr-2"></i>Retry
                        </button>
                    `}
                    <button onclick="deleteDocument(${doc.id})" 
                        class="bg-red-100 hover:bg-red-200 text-red-600 text-sm font-medium py-2 px-4 rounded-lg transition duration-300 flex items-center">
                        <i class="fas fa-trash mr-2"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function renderPagination(pagination) {
    const paginationDiv = document.getElementById('pagination');
    const currentPage = pagination.current_page;
    const lastPage = pagination.last_page;
    
    if (lastPage <= 1) {
        paginationDiv.innerHTML = `
            <div class="text-sm text-gray-700">
                Showing ${pagination.from || 0} to ${pagination.to || 0} of ${pagination.total} results
            </div>
        `;
        return;
    }
    
    let html = `
        <div class="text-sm text-gray-700">
            Showing ${pagination.from} to ${pagination.to} of ${pagination.total} results
        </div>
        <div class="flex space-x-1">
    `;
    
    // Previous button
    if (currentPage > 1) {
        html += `<button onclick="loadDocuments(${currentPage - 1})" 
            class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50">
            Previous
        </button>`;
    }
    
    // Page numbers
    for (let i = 1; i <= lastPage; i++) {
        if (i === currentPage) {
            html += `<button class="px-3 py-1 border border-blue-500 bg-blue-50 text-blue-600 rounded">
                ${i}
            </button>`;
        } else if (i === 1 || i === lastPage || (i >= currentPage - 1 && i <= currentPage + 1)) {
            html += `<button onclick="loadDocuments(${i})" 
                class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50">
                ${i}
            </button>`;
        } else if (i === currentPage - 2 || i === currentPage + 2) {
            html += `<span class="px-3 py-1">...</span>`;
        }
    }
    
    // Next button
    if (currentPage < lastPage) {
        html += `<button onclick="loadDocuments(${currentPage + 1})" 
            class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50">
            Next
        </button>`;
    }
    
    html += '</div>';
    paginationDiv.innerHTML = html;
}

async function viewSummary(documentId) {
    try {
        const response = await fetch(`/api/documents/${documentId}/summary`);
        const data = await response.json();
        
        if (data.success) {
            populateSummaryModal(data.summary);
            document.getElementById('summaryModal').classList.remove('hidden');
            document.getElementById('summaryModal').classList.add('flex');
        } else {
            showToast('Error', data.message || 'Failed to load summary.', 'error');
        }
    } catch (error) {
        showToast('Error', 'Failed to load summary.', 'error');
    }
}

function populateSummaryModal(summary) {
    document.getElementById('summaryDocumentName').textContent = summary.title;
    document.getElementById('summaryDocumentType').textContent = `Type: ${summary.type}`;
    document.getElementById('summaryMeetingDate').textContent = summary.meeting_date || 'N/A';
    document.getElementById('summaryCommittee').textContent = summary.committee || 'N/A';
    document.getElementById('summaryContent').textContent = summary.summary || 'No summary available.';
    document.getElementById('summaryType').textContent = summary.ai_detected_type || summary.type;
    
    // Confidence
    const confidence = summary.confidence || 85;
    document.getElementById('confidenceBar').style.width = `${confidence}%`;
    document.getElementById('confidencePercent').textContent = `${confidence}%`;
    
    // Key points
    const keyPointsList = document.getElementById('keyPoints');
    keyPointsList.innerHTML = (summary.key_points || []).map(point => 
        `<li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i>${point}</li>`
    ).join('');
    
    // Recommendations
    const recommendationsList = document.getElementById('recommendations');
    recommendationsList.innerHTML = (summary.recommendations || []).map(rec => 
        `<li class="flex items-start"><i class="fas fa-lightbulb text-yellow-500 mr-2 mt-1"></i>${rec}</li>`
    ).join('');
    
    // Topics
    const topicsDiv = document.getElementById('summaryTopics');
    topicsDiv.innerHTML = (summary.topics || []).map(topic => 
        `<span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">${topic}</span>`
    ).join('');
}

async function downloadDocument(documentId) {
    showToast('Info', 'Downloading document...', 'info');
    window.open(`/api/documents/${documentId}/download`, '_blank');
}

async function deleteDocument(documentId) {
    if (!confirm('Are you sure you want to delete this document? This action cannot be undone.')) return;
    
    try {
        const response = await fetch(`/api/documents/${documentId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Success', 'Document deleted successfully.', 'success');
            loadDocuments();
        } else {
            showToast('Error', data.message || 'Failed to delete document.', 'error');
        }
    } catch (error) {
        showToast('Error', 'Failed to delete document.', 'error');
    }
}

async function retryProcessing(documentId) {
    try {
        const response = await fetch(`/api/documents/${documentId}/retry`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Success', 'Document processing restarted.', 'success');
            loadDocuments();
        } else {
            showToast('Error', data.message || 'Failed to restart processing.', 'error');
        }
    } catch (error) {
        showToast('Error', 'Failed to restart processing.', 'error');
    }
}

// Utility functions
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function showToast(title, message, type = 'info') {
    const toast = document.getElementById('toast');
    const toastIcon = document.getElementById('toastIcon');
    const toastTitle = document.getElementById('toastTitle');
    const toastMessage = document.getElementById('toastMessage');
    
    // Set colors and icon based on type
    let borderColor = 'border-blue-500';
    let icon = '<i class="fas fa-info-circle text-blue-500"></i>';
    
    switch(type) {
        case 'success':
            borderColor = 'border-green-500';
            icon = '<i class="fas fa-check-circle text-green-500"></i>';
            break;
        case 'error':
            borderColor = 'border-red-500';
            icon = '<i class="fas fa-exclamation-circle text-red-500"></i>';
            break;
        case 'warning':
            borderColor = 'border-yellow-500';
            icon = '<i class="fas fa-exclamation-triangle text-yellow-500"></i>';
            break;
    }
    
    toast.className = `fixed top-4 right-4 transform translate-x-full transition-transform duration-300 z-50 bg-white rounded-lg shadow-lg border-l-4 p-4 max-w-sm ${borderColor}`;
    toastIcon.innerHTML = icon;
    toastTitle.textContent = title;
    toastMessage.textContent = message;
    
    // Show toast
    toast.classList.remove('translate-x-full');
    
    // Auto hide after 5 seconds
    setTimeout(hideToast, 5000);
}

function hideToast() {
    document.getElementById('toast').classList.add('translate-x-full');
}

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

// Placeholder functions for modal actions
function downloadReport() {
    showToast('Info', 'Report download functionality will be implemented.', 'info');
}

function exportToPDF() {
    showToast('Info', 'PDF export functionality will be implemented.', 'info');
}
</script>

<script>
// Auto-refresh document status while processing
let statusCheckInterval = null;
let currentDocumentId = null;

// Enhance existing viewSummary function
const originalViewSummary = viewSummary;
viewSummary = async function(documentId) {
    currentDocumentId = documentId;
    try {
        const response = await fetch(`/api/documents/${documentId}/summary`);
        const data = await response.json();
        
        console.log('Summary API Response:', data);
        
        if (data.success) {
            populateSummaryModal(data.summary);
            
            // Force modal to display
            const modal = document.getElementById('summaryModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            // Ensure modal is visible
            modal.style.display = 'flex';
            
            console.log('Modal displayed successfully');
            
        } else if (data.current_status && data.current_status !== 'completed') {
            // Document still processing
            showToast('Still Processing', 
                `Document is still being analyzed. Current status: ${data.current_status}. Please wait...`, 
                'info');
            
            // Start polling for updates
            startStatusPolling(documentId);
            
        } else {
            showToast('Error', data.message || 'Failed to load summary.', 'error');
            console.error('Error response:', data);
        }
    } catch (error) {
        console.error('Error loading summary:', error);
        showToast('Error', 'Failed to load summary: ' + error.message, 'error');
    }
}

// Add status polling function
function startStatusPolling(documentId) {
    if (statusCheckInterval) {
        clearInterval(statusCheckInterval);
    }
    
    console.log('Starting status polling for document', documentId);
    
    // Check every 2 seconds
    statusCheckInterval = setInterval(async () => {
        try {
            const response = await fetch(`/api/documents/${documentId}`);
            const data = await response.json();
            
            if (data.documents && data.documents.length > 0) {
                const doc = data.documents[0];
                console.log('Status check result:', doc.status);
                
                if (doc.status === 'completed') {
                    console.log('Document processing completed!');
                    clearInterval(statusCheckInterval);
                    showToast('Complete', 'Document analysis completed!', 'success');
                    
                    // Auto-load summary now
                    setTimeout(() => {
                        viewSummary(documentId);
                    }, 500);
                }
            }
        } catch (error) {
            console.error('Status polling error:', error);
        }
    }, 2000);
    
    // Stop polling after 5 minutes
    setTimeout(() => {
        if (statusCheckInterval) {
            clearInterval(statusCheckInterval);
            console.log('Status polling timeout');
        }
    }, 300000);
}

// Fix modal close functionality
document.addEventListener('DOMContentLoaded', function() {
    const closeModalBtn = document.getElementById('closeModal');
    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', function() {
            const modal = document.getElementById('summaryModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modal.style.display = 'none';
            
            // Stop polling when modal closes
            if (statusCheckInterval) {
                clearInterval(statusCheckInterval);
            }
            
            currentDocumentId = null;
            console.log('Modal closed');
        });
    }
    
    // Also close modal when clicking outside
    const modal = document.getElementById('summaryModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.style.display = 'none';
                
                if (statusCheckInterval) {
                    clearInterval(statusCheckInterval);
                }
                
                currentDocumentId = null;
            }
        });
    }
});

// Enhanced document table refresh
const originalLoadDocuments = loadDocuments;
loadDocuments = async function(page = 1) {
    const search = document.getElementById('searchInput').value;
    const type = document.getElementById('typeFilter').value;
    const status = document.getElementById('statusFilter').value;
    
    try {
        const response = await fetch(`/api/documents?page=${page}&search=${encodeURIComponent(search)}&type=${type}&status=${status}`);
        const data = await response.json();
        
        console.log('Documents loaded:', data.documents.length);
        
        if (data.success) {
            renderDocumentsTable(data.documents);
            renderPagination(data.pagination);
            
            // Auto-refresh any processing documents
            const processingDocs = data.documents.filter(d => d.status === 'processing');
            if (processingDocs.length > 0) {
                console.log('Found processing documents:', processingDocs.length);
                setTimeout(() => {
                    loadDocuments(page);
                }, 3000);
            }
        } else {
            showToast('Error', 'Failed to load documents.', 'error');
        }
    } catch (error) {
        console.error('Failed to load documents:', error);
        showToast('Error', 'Failed to load documents.', 'error');
    }
}

// Enhanced summary population with validation
const originalPopulateSummaryModal = populateSummaryModal;
populateSummaryModal = function(summary) {
    console.log('Populating summary modal with:', summary);
    
    try {
        document.getElementById('summaryDocumentName').textContent = summary.title || 'Document';
        document.getElementById('summaryDocumentType').textContent = `Type: ${summary.type || 'Unknown'}`;
        document.getElementById('summaryMeetingDate').textContent = summary.meeting_date || 'N/A';
        document.getElementById('summaryCommittee').textContent = summary.committee || 'N/A';
        document.getElementById('summaryContent').textContent = summary.summary || 'No summary available.';
        document.getElementById('summaryType').textContent = summary.ai_detected_type || summary.type || 'Other';
        
        // Confidence
        const confidence = parseInt(summary.confidence) || 50;
        const confidenceBar = document.getElementById('confidenceBar');
        if (confidenceBar) {
            confidenceBar.style.width = `${Math.min(confidence, 100)}%`;
        }
        document.getElementById('confidencePercent').textContent = `${confidence}%`;
        
        // Key points
        const keyPointsList = document.getElementById('keyPoints');
        const keyPoints = Array.isArray(summary.key_points) ? summary.key_points : [];
        keyPointsList.innerHTML = keyPoints.map(point => 
            `<li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1 flex-shrink-0"></i><span>${point || 'Point'}</span></li>`
        ).join('') || '<li class="text-gray-500">No key points available</li>';
        
        // Recommendations
        const recommendationsList = document.getElementById('recommendations');
        const recommendations = Array.isArray(summary.recommendations) ? summary.recommendations : [];
        recommendationsList.innerHTML = recommendations.map(rec => 
            `<li class="flex items-start"><i class="fas fa-lightbulb text-yellow-500 mr-2 mt-1 flex-shrink-0"></i><span>${rec || 'Recommendation'}</span></li>`
        ).join('') || '<li class="text-gray-500">No recommendations available</li>';
        
        // Topics
        const topicsDiv = document.getElementById('summaryTopics');
        const topics = Array.isArray(summary.topics) ? summary.topics : [];
        topicsDiv.innerHTML = topics.map(topic => 
            `<span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">${topic || 'Topic'}</span>`
        ).join('') || '<span class="text-gray-500 text-sm">No topics available</span>';
        
        console.log('Summary modal populated successfully');
    } catch (error) {
        console.error('Error populating summary modal:', error);
        showToast('Error', 'Failed to display summary details', 'error');
    }
}

// Add console logging helper
window.debugDocument = function(docId) {
    console.log('=== DEBUG DOCUMENT', docId, '===');
    fetch(`/api/documents/${docId}?per_page=1`)
        .then(r => r.json())
        .then(data => {
            if (data.documents && data.documents[0]) {
                console.log('Document details:', data.documents[0]);
            }
        });
}

// Add style fix for modal
const style = document.createElement('style');
style.textContent = `
#summaryModal.flex {
    display: flex !important;
    animation: fadeIn 0.3s ease-in;
}

#summaryModal.hidden {
    display: none !important;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.modal-content {
    animation: slideUp 0.3s ease-out;
}

@keyframes slideUp {
    from {
        transform: translateY(20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
`;
document.head.appendChild(style);

console.log('Enhanced JavaScript loaded successfully');
</script>
@endsection