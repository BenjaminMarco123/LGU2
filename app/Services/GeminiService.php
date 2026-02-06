<?php
// app/Services/GeminiService.php - UPDATED WITH UTF-8 FIX

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Exception;
use App\Models\Document;

class GeminiService
{
    protected $apiKey;
    protected $model;
    protected $timeout = 120;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key', env('GEMINI_API_KEY'));
        $this->model = config('services.gemini.model', env('GEMINI_MODEL', 'gemini-1.5-flash'));
        
        Log::info("GeminiService initialized with model: {$this->model}");
        
        if (empty($this->apiKey)) {
            Log::error("GEMINI_API_KEY is not set in environment variables");
            throw new Exception("GEMINI_API_KEY is not configured");
        }
    }

    /**
     * Extract text from PDF with UTF-8 sanitization
     */
    public function extractTextFromPDF($filePath)
    {
        try {
            if (!file_exists($filePath)) {
                throw new Exception("File not found: {$filePath}");
            }
            
            $fileSize = filesize($filePath);
            Log::info("PDF file size: {$fileSize} bytes");
            
            $pdfContent = file_get_contents($filePath);
            
            if (empty($pdfContent)) {
                throw new Exception("PDF file is empty");
            }
            
            if (strpos($pdfContent, '%PDF-') !== 0) {
                throw new Exception("File is not a valid PDF");
            }
            
            $text = '';
            
            // Method 1: Try to extract text from PDF
            if (preg_match_all('/\(([^)]+)\)/', $pdfContent, $matches)) {
                foreach ($matches[1] as $match) {
                    $text .= $match . ' ';
                }
            }
            
            // Method 2: Fallback extraction
            if (empty(trim($text))) {
                // Remove binary characters and normalize
                $text = $this->sanitizeText($pdfContent);
            }
            
            // Method 3: Try stream extraction
            if (empty(trim($text))) {
                if (preg_match_all('/stream\s*(.*?)\s*endstream/si', $pdfContent, $streamMatches)) {
                    foreach ($streamMatches[1] as $stream) {
                        $stream = trim($stream);
                        // Try to decode FlateDecode streams
                        if (strpos($stream, 'FlateDecode') !== false && function_exists('gzuncompress')) {
                            $stream = preg_replace('/.*FlateDecode.*/s', '', $stream);
                            $stream = trim($stream);
                            @$decoded = gzuncompress($stream);
                            if ($decoded !== false) {
                                $text .= $this->sanitizeText($decoded) . ' ';
                            }
                        }
                    }
                }
            }
            
            $text = trim($text);
            
            if (empty($text)) {
                Log::warning("Could not extract text from PDF using standard methods");
                $text = "This PDF document appears to be scanned or contains non-extractable text.";
            }
            
            // UTF-8 sanitization
            $text = $this->sanitizeUTF8($text);
            
            // Truncate to reasonable length
            if (strlen($text) > 12000) {
                $text = substr($text, 0, 12000) . '... [text truncated for analysis]';
            }
            
            Log::info("Extracted text length: " . strlen($text));
            
            return $text;
            
        } catch (Exception $e) {
            Log::error("PDF text extraction failed: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Sanitize text to remove non-UTF-8 characters
     */
    private function sanitizeText($text)
    {
        // Remove non-printable characters
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', ' ', $text);
        // Replace multiple spaces with single space
        $text = preg_replace('/\s+/', ' ', $text);
        // Remove control characters
        $text = preg_replace('/[^\PC\s]/u', ' ', $text);
        return trim($text);
    }

    /**
     * UTF-8 sanitization
     */
    private function sanitizeUTF8($text)
    {
        // First, try mb_convert_encoding if available
        if (function_exists('mb_convert_encoding')) {
            $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8');
        }
        
        // Remove invalid UTF-8 characters
        $text = preg_replace('/[\x00-\x1F\x7F\xA0]/u', ' ', $text);
        
        // Use iconv if available
        if (function_exists('iconv')) {
            $text = @iconv('UTF-8', 'UTF-8//IGNORE', $text);
            if ($text === false) {
                $text = '';
            }
        }
        
        // Ensure UTF-8 encoding
        if (!mb_check_encoding($text, 'UTF-8')) {
            $text = utf8_encode($text);
        }
        
        return trim($text);
    }

    /**
     * Extract text from DOCX with UTF-8 handling
     */
    public function extractTextFromDOCX($filePath)
    {
        try {
            if (!file_exists($filePath)) {
                throw new Exception("File not found: {$filePath}");
            }
            
            $tempDir = storage_path('app/temp/' . uniqid());
            if (!mkdir($tempDir, 0755, true)) {
                throw new Exception("Could not create temp directory");
            }
            
            $tempFile = $tempDir . '/document.zip';
            copy($filePath, $tempFile);
            
            $zip = new \ZipArchive();
            if ($zip->open($tempFile) === TRUE) {
                $zip->extractTo($tempDir);
                $zip->close();
            } else {
                throw new Exception("Could not open DOCX file as ZIP");
            }
            
            $documentFile = $tempDir . '/word/document.xml';
            if (!file_exists($documentFile)) {
                throw new Exception("Could not find document.xml in DOCX file");
            }
            
            $xmlContent = file_get_contents($documentFile);
            
            // Clean XML content
            $text = strip_tags($xmlContent);
            
            // Decode HTML entities
            $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            
            // UTF-8 sanitization
            $text = $this->sanitizeUTF8($text);
            
            $text = preg_replace('/\s+/', ' ', $text);
            $text = trim($text);
            
            $this->deleteDirectory($tempDir);
            
            if (empty($text)) {
                throw new Exception("Could not extract text from DOCX");
            }
            
            if (strlen($text) > 12000) {
                $text = substr($text, 0, 12000) . '... [text truncated for analysis]';
            }
            
            Log::info("DOCX text extraction successful. Length: " . strlen($text));
            
            return $text;
            
        } catch (Exception $e) {
            Log::error("DOCX text extraction failed: " . $e->getMessage());
            
            if (isset($tempDir) && is_dir($tempDir)) {
                $this->deleteDirectory($tempDir);
            }
            
            throw $e;
        }
    }

    /**
     * Delete directory recursively
     */
    private function deleteDirectory($dir)
    {
        if (!is_dir($dir)) {
            return;
        }
        
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? $this->deleteDirectory($path) : unlink($path);
        }
        
        rmdir($dir);
    }

    /**
     * Analyze document with Gemini AI
     */
    public function analyzeDocument($text, $metadata = [])
    {
        try {
            Log::info("Starting document analysis with text length: " . strlen($text));
            
            // Sanitize input text
            $text = $this->sanitizeUTF8($text);
            
            $prompt = $this->buildAnalysisPrompt($text, $metadata);
            Log::info("Prompt built successfully. Length: " . strlen($prompt));
            
            // Add delay to avoid rate limiting
            sleep(1);
            
            $response = $this->callGeminiAPI($prompt);
            Log::info("API Response received. Length: " . strlen($response));
            
            $parsed = $this->parseAIResponse($response);
            Log::info("Response parsed successfully");
            
            return $parsed;
            
        } catch (Exception $e) {
            Log::error("AI analysis failed: " . $e->getMessage());
            throw new Exception("AI analysis failed: " . $e->getMessage());
        }
    }

    /**
     * Build analysis prompt with UTF-8 safe formatting
     */
    private function buildAnalysisPrompt($text, $metadata)
    {
        $title = $this->sanitizeUTF8($metadata['title'] ?? 'Document');
        $type = $this->sanitizeUTF8($metadata['type'] ?? 'Unknown');
        $committee = $this->sanitizeUTF8($metadata['committee'] ?? 'Not specified');
        
        $textToAnalyze = empty(trim($text)) ? 
            "This document could not be automatically processed for full text extraction." : 
            $this->sanitizeUTF8($text);
        
        // Truncate text to avoid token limits
        $maxLength = 10000;
        if (strlen($textToAnalyze) > $maxLength) {
            $textToAnalyze = substr($textToAnalyze, 0, $maxLength) . "... [content truncated]";
        }
        
        return <<<PROMPT
Analyze this document and provide a structured summary.

METADATA:
Title: {$title}
Type: {$type}
Committee: {$committee}

CONTENT:
{$textToAnalyze}

Please provide:
1. A concise executive summary
2. Document type (Ordinance, Resolution, Report, Minutes, or Other)
3. Confidence level (1-100%)
4. Key topics
5. Key points
6. Recommendations

Respond ONLY with valid JSON in this format:
{
    "summary": "Summary here",
    "detected_type": "Type here",
    "confidence": 85,
    "topics": ["topic1", "topic2"],
    "key_points": ["point1", "point2"],
    "recommendations": ["recommendation1", "recommendation2"]
}
PROMPT;
    }

    /**
     * Call Gemini API with UTF-8 safe JSON encoding
     */
    public function callGeminiAPI($prompt)
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->apiKey}";
        
        Log::info("Calling Gemini API - Model: {$this->model}");
        
        // Sanitize prompt
        $prompt = $this->sanitizeUTF8($prompt);
        
        if (empty(trim($prompt))) {
            throw new Exception("Prompt cannot be empty");
        }
        
        $data = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.2,
                'topP' => 0.95,
                'maxOutputTokens' => 1500,
            ]
        ];
        
        // UTF-8 safe JSON encoding
        $jsonData = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error("JSON encoding error details:");
            Log::error("Error: " . json_last_error_msg());
            Log::error("Data preview: " . substr(print_r($data, true), 0, 500));
            
            // Try alternative encoding
            array_walk_recursive($data, function(&$value) {
                if (is_string($value)) {
                    $value = $this->sanitizeUTF8($value);
                }
            });
            
            $jsonData = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_IGNORE);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("JSON encoding failed even after sanitization: " . json_last_error_msg());
            }
        }
        
        Log::info("Payload size: " . strlen($jsonData) . " bytes");
        
        $ch = curl_init();
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonData,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json; charset=utf-8',
            ],
            // SSL fixes for local development
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        curl_close($ch);
        
        Log::info("HTTP Code: {$httpCode}");
        
        if ($error) {
            throw new Exception("Network error: {$error}");
        }
        
        if ($httpCode === 403) {
            throw new Exception("API key invalid or permissions insufficient. Check your Google AI Studio settings and ensure billing is enabled.");
        }
        
        if ($httpCode === 429) {
            throw new Exception("Rate limit exceeded. Please try again in a few minutes.");
        }
        
        if ($httpCode !== 200) {
            $errorInfo = json_decode($response, true);
            $errorMsg = isset($errorInfo['error']['message']) ? $errorInfo['error']['message'] : "HTTP {$httpCode}";
            throw new Exception("API error: {$errorMsg}");
        }
        
        $decoded = json_decode($response, true);
        
        if (!$decoded || !isset($decoded['candidates'][0]['content']['parts'][0]['text'])) {
            throw new Exception("Invalid response from API");
        }
        
        $text = $decoded['candidates'][0]['content']['parts'][0]['text'];
        Log::info("Response text length: " . strlen($text));
        
        return $text;
    }

    /**
     * Parse AI response
     */
    private function parseAIResponse($response)
    {
        Log::info("Parsing AI response");
        
        $response = $this->sanitizeUTF8($response);
        $response = trim($response);
        
        // Try to extract JSON
        $jsonStart = strpos($response, '{');
        $jsonEnd = strrpos($response, '}');
        
        if ($jsonStart !== false && $jsonEnd !== false) {
            $jsonStr = substr($response, $jsonStart, $jsonEnd - $jsonStart + 1);
            $result = json_decode($jsonStr, true);
            
            if (json_last_error() === JSON_ERROR_NONE && is_array($result)) {
                return $this->normalizeResponse($result);
            }
        }
        
        // Try direct parse
        $result = json_decode($response, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($result)) {
            return $this->normalizeResponse($result);
        }
        
        // Fallback
        Log::warning("Could not parse JSON, using fallback");
        return $this->createFallbackResponse($response);
    }
    
    /**
     * Normalize response
     */
    private function normalizeResponse($result)
    {
        $defaults = [
            'summary' => '',
            'detected_type' => 'Other',
            'confidence' => 50,
            'topics' => [],
            'key_points' => [],
            'recommendations' => []
        ];
        
        $result = array_merge($defaults, $result);
        
        // Sanitize all string values
        foreach ($result as $key => $value) {
            if (is_string($value)) {
                $result[$key] = $this->sanitizeUTF8($value);
            } elseif (is_array($value)) {
                foreach ($value as $k => $v) {
                    if (is_string($v)) {
                        $result[$key][$k] = $this->sanitizeUTF8($v);
                    }
                }
            }
        }
        
        return $result;
    }

    /**
     * Create fallback response
     */
    private function createFallbackResponse($response)
    {
        $summary = $this->sanitizeUTF8(substr($response, 0, 500));
        
        return [
            'summary' => $summary ?: 'Document analysis completed.',
            'detected_type' => 'Other',
            'confidence' => 30,
            'topics' => ['analysis'],
            'key_points' => ['Document processed successfully'],
            'recommendations' => ['Review original document for details']
        ];
    }
    
    /**
     * Test connection with simple prompt
     */
    public function testConnection()
    {
        try {
            Log::info("Testing Gemini API connection");
            
            $testPrompt = "Say 'OK'";
            
            $response = $this->callGeminiAPI($testPrompt);
            
            if (!empty($response)) {
                Log::info("Test successful. Response: " . substr($response, 0, 100));
                return true;
            }
            
            return false;
            
        } catch (\Exception $e) {
            Log::error("Connection test failed: " . $e->getMessage());
            return false;
        }
    }
}