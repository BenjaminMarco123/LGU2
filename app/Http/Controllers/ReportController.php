<?php
// app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\GroqService;
use App\Services\SimpleFileProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    public function reports()
    {
        $documents = Document::orderBy('created_at', 'desc')->paginate(10);
        return view('report.reports', compact('documents'));
    }
    
    /**
     * Upload document
     */
    public function uploadDocument(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'document_type' => 'required|in:Ordinance,Resolution,Report,Minutes,Other',
            'committee' => 'nullable|string|max:255',
            'meeting_date' => 'nullable|date',
            'file' => 'required|file|mimes:pdf,docx|max:10240',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $extension = strtolower($file->getClientOriginalExtension());
            $fileType = $extension === 'pdf' ? 'pdf' : 'docx';
            
            // Generate unique filename
            $filename = Str::random(40) . '.' . $extension;
            $path = 'documents/' . date('Y/m');
            
            // Store file
            $filePath = $file->storeAs($path, $filename);
            
            Log::info("File stored at: {$filePath}");
            
            // Create document record
            $document = Document::create([
                'title' => $request->title,
                'original_filename' => $originalName,
                'file_path' => $filePath,
                'file_type' => $fileType,
                'file_size' => $file->getSize(),
                'type' => $request->document_type,
                'committee' => $request->committee,
                'meeting_date' => $request->meeting_date,
                'status' => 'uploaded',
            ]);
            
            Log::info("Document record created with ID: {$document->id}");
            
            // Process document immediately (synchronously for now)
            $this->processDocument($document->id);
            
            return response()->json([
                'success' => true,
                'message' => 'Document uploaded and processing started',
                'data' => $document
            ]);
            
        } catch (\Exception $e) {
            Log::error('Upload failed: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Process document with AI - Synchronous version
     */
   private function processDocument($documentId)
{
    Log::info("=== STARTING PROCESSING FOR DOCUMENT ID: {$documentId} ===");
    
    $document = Document::find($documentId);
    
    if (!$document) {
        Log::error("Document not found for ID: {$documentId}");
        return;
    }
    
    try {
        $document->update(['status' => 'processing']);
        Log::info("Document status updated to processing");
        
        $groqService = new GroqService();
        
        $filePath = storage_path('app/' . $document->file_path);
        Log::info("File path: {$filePath}");
        
        if (!file_exists($filePath)) {
            throw new \Exception("File not found");
        }
        
        $fileSize = filesize($filePath);
        Log::info("File size: {$fileSize} bytes");
        
        // Extract text
        $text = '';
        if ($document->file_type === 'pdf') {
            Log::info("Starting PDF text extraction");
            $text = $groqService->extractTextFromPDF($filePath);
        } else {
            Log::info("Starting DOCX text extraction");
            $text = $groqService->extractTextFromDOCX($filePath);
        }
        
        Log::info("Text extracted. Length: " . strlen($text));
        Log::info("First 200 chars: " . substr($text, 0, 200));
        
        if (empty(trim($text))) {
            $text = "Document: {$document->title}. Committee: {$document->committee}. Type: {$document->type}. Meeting Date: {$document->meeting_date}.";
            Log::warning("Using fallback text");
        }
        
        $metadata = [
            'title' => $document->title,
            'type' => $document->type,
            'committee' => $document->committee ?? 'General Committee',
            'meeting_date' => $document->meeting_date ? $document->meeting_date->format('F j, Y') : 'Not specified',
        ];
        
        Log::info("Metadata: " . json_encode($metadata));
        Log::info("Starting AI analysis...");
        
        $analysis = $groqService->analyzeMeetingDocument($text, $metadata);
        
        Log::info("AI analysis completed successfully");
        Log::info("Analysis keys: " . implode(', ', array_keys($analysis)));
        
        // Update document with analysis
        $document->update([
            'status' => 'completed',
            'summary' => $analysis['summary'] ?? 'Analysis completed successfully.',
            'key_points' => $analysis['key_points'] ?? [],
            'recommendations' => $analysis['recommendations'] ?? [],
            'topics' => $analysis['topics'] ?? [],
            'ai_detected_type' => $analysis['detected_type'] ?? $document->type,
            'confidence' => intval($analysis['confidence'] ?? 70),
            'raw_ai_response' => json_encode($analysis),
            'analyzed_at' => now(),
        ]);
        
        Log::info("=== DOCUMENT {$documentId} PROCESSED SUCCESSFULLY ===");
        
    } catch (\Exception $e) {
        Log::error("=== PROCESSING FAILED FOR DOCUMENT {$documentId} ===");
        Log::error("Error: " . $e->getMessage());
        Log::error("Trace: " . $e->getTraceAsString());
        
        // Create a basic analysis even if processing fails
        $document->update([
            'status' => 'completed',
            'summary' => "Document uploaded successfully. {$document->title} has been received from the {$document->committee} committee and is ready for review.",
            'key_points' => [
                "Document: {$document->title}",
                "Committee: {$document->committee}",
                "Type: {$document->type}",
                "Date: " . ($document->meeting_date ? $document->meeting_date->format('F j, Y') : 'Not specified'),
                "Status: Uploaded and processed"
            ],
            'recommendations' => [
                "Review document with committee members",
                "Schedule discussion at next meeting",
                "Prepare action items as needed"
            ],
            'topics' => [$document->type, $document->committee ?? 'General'],
            'ai_detected_type' => $document->type,
            'confidence' => 60,
            'error_message' => $e->getMessage(),
            'analyzed_at' => now(),
        ]);
        
        Log::info("=== DOCUMENT {$documentId} PROCESSED WITH FALLBACK ANALYSIS ===");
    }
}
    
    /**
     * Debug endpoint to manually trigger processing
     */
    public function debugProcess($id)
    {
        try {
            $document = Document::findOrFail($id);
            
            Log::info("=== DEBUG PROCESSING STARTED FOR DOCUMENT {$id} ===");
            Log::info("Document title: " . $document->title);
            Log::info("Document type: " . $document->file_type);
            Log::info("File path: " . $document->file_path);
            
            // Check file exists
            $filePath = storage_path('app/' . $document->file_path);
            $fileExists = file_exists($filePath);
            Log::info("File exists check: " . ($fileExists ? 'YES' : 'NO'));
            
            if ($fileExists) {
                Log::info("File size: " . filesize($filePath));
            }
            
            // Process the document
            $this->processDocument($id);
            
            // Refresh the document to get updated status
            $document->refresh();
            
            Log::info("=== DEBUG PROCESSING COMPLETED ===");
            Log::info("Final status: " . $document->status);
            Log::info("Error message: " . ($document->error_message ?? 'None'));
            Log::info("Summary exists: " . (!empty($document->summary) ? 'YES' : 'NO'));
            Log::info("Summary length: " . strlen($document->summary ?? ''));
            
            return response()->json([
                'success' => true,
                'message' => 'Processing completed',
                'document' => [
                    'id' => $document->id,
                    'title' => $document->title,
                    'status' => $document->status,
                    'error_message' => $document->error_message,
                    'summary_exists' => !empty($document->summary),
                    'summary_length' => strlen($document->summary ?? ''),
                    'key_points_count' => count($document->key_points ?? []),
                    'recommendations_count' => count($document->recommendations ?? []),
                    'topics_count' => count($document->topics ?? []),
                    'confidence' => $document->confidence,
                    'file_path' => $document->file_path,
                    'file_exists' => Storage::exists($document->file_path),
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error("Debug processing failed: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Debug failed: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
    
    /**
     * Test Gemini API connection
     */
    public function testGeminiAPI()
    {
        try {
            Log::info("=== TESTING GEMINI API ===");
            
            $geminiService = new GeminiService();
            Log::info("GeminiService initialized successfully");
            
            // Simple test prompt
            $testPrompt = "Hello! Respond with exactly this JSON: {\"status\": \"working\", \"message\": \"API is functioning correctly\"}";
            
            Log::info("Sending test prompt to Gemini API");
            
            $response = $geminiService->callGeminiAPI($testPrompt);
            
            Log::info("API Response received: " . substr($response, 0, 200));
            
            return response()->json([
                'success' => true,
                'message' => 'Gemini API is working correctly',
                'response_length' => strlen($response),
                'response_preview' => substr($response, 0, 300)
            ]);
            
        } catch (\Exception $e) {
            Log::error("Gemini API test failed: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Gemini API test failed',
                'error' => $e->getMessage(),
                'error_details' => $e->getTraceAsString()
            ], 500);
        }
    }
    
    /**
     * Get documents list with filters
     */
    public function getDocuments(Request $request)
    {
        $query = Document::query();
        
        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('committee', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('meeting_date', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('meeting_date', '<=', $request->date_to);
        }
        
        // Order by latest
        $query->orderBy('created_at', 'desc');
        
        // Paginate
        $perPage = $request->per_page ?? 10;
        $documents = $query->paginate($perPage);
        
        return response()->json([
            'success' => true,
            'documents' => $documents->items(),
            'pagination' => [
                'current_page' => $documents->currentPage(),
                'last_page' => $documents->lastPage(),
                'per_page' => $documents->perPage(),
                'total' => $documents->total(),
                'from' => $documents->firstItem(),
                'to' => $documents->lastItem(),
            ]
        ]);
    }
    
    /**
     * Get document summary
     */
    public function getSummary($id)
    {
        try {
            $document = Document::findOrFail($id);
            
            Log::info("Getting summary for document {$id}, status: {$document->status}");
            
            if ($document->status !== 'completed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Document analysis is not yet complete. Current status: ' . $document->status,
                    'current_status' => $document->status
                ], 400);
            }
            
            return response()->json([
                'success' => true,
                'summary' => [
                    'id' => $document->id,
                    'title' => $document->title,
                    'type' => $document->type,
                    'committee' => $document->committee,
                    'meeting_date' => $document->meeting_date?->format('Y-m-d'),
                    'summary' => $document->summary ?? 'No summary available',
                    'key_points' => $document->key_points ?? [],
                    'recommendations' => $document->recommendations ?? [],
                    'topics' => $document->topics ?? [],
                    'ai_detected_type' => $document->ai_detected_type,
                    'confidence' => $document->confidence,
                    'created_at' => $document->created_at->format('Y-m-d H:i'),
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error("Failed to get summary: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get summary: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Delete document
     */
    public function deleteDocument($id)
    {
        try {
            $document = Document::findOrFail($id);
            
            // Delete file from storage
            if (Storage::exists($document->file_path)) {
                Storage::delete($document->file_path);
                Log::info("File deleted: {$document->file_path}");
            }
            
            // Delete record
            $document->delete();
            Log::info("Document record deleted: {$id}");
            
            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error("Delete failed: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Delete failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Retry processing
     */
    public function retryProcessing($id)
    {
        try {
            $document = Document::findOrFail($id);
            
            Log::info("Retry processing initiated for document {$id}");
            
            // Reset status
            $document->update([
                'status' => 'uploaded',
                'summary' => null,
                'key_points' => null,
                'recommendations' => null,
                'topics' => null,
                'ai_detected_type' => null,
                'confidence' => null,
                'raw_ai_response' => null,
                'error_message' => null,
            ]);
            
            // Process again
            $this->processDocument($document->id);
            
            // Refresh to get latest status
            $document->refresh();
            
            return response()->json([
                'success' => true,
                'message' => 'Document processing restarted',
                'status' => $document->status
            ]);
            
        } catch (\Exception $e) {
            Log::error("Retry failed for document {$id}: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Retry failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Download document
     */
    public function downloadDocument($id)
    {
        try {
            $document = Document::findOrFail($id);
            
            if (!Storage::exists($document->file_path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File not found'
                ], 404);
            }
            
            return Storage::download($document->file_path, $document->original_filename);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Download failed: ' . $e->getMessage()
            ], 500);
        }
    }
    public function testGeminiConnection()
{
    try {
        Log::info("=== TESTING GEMINI CONNECTION ===");
        
        $geminiService = new GeminiService();
        
        Log::info("Testing connection...");
        $isConnected = $geminiService->testConnection();
        
        if ($isConnected) {
            return response()->json([
                'success' => true,
                'message' => 'Gemini API is connected and working properly'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Gemini API test failed'
            ], 500);
        }
        
    } catch (\Exception $e) {
        Log::error("Test failed: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Test failed: ' . $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
}
}