<?php
// app/Services/GroqService.php - IMPROVED VERSION

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqService
{
    private $apiKey;
    private $apiUrl = 'https://api.groq.com/openai/v1/chat/completions';
    private $model = 'llama-3.3-70b-versatile';
    
    public function __construct()
    {
        $this->apiKey = env('GROQ_API_KEY');
        $this->model = env('GROQ_MODEL', 'llama-3.3-70b-versatile');
        
        if (empty($this->apiKey)) {
            Log::error('GROQ_API_KEY is not configured in environment');
            throw new \Exception('Groq API key is not configured. Please check your .env file.');
        }
    }
    
    /**
     * Extract text from PDF (improved method)
     */
    public function extractTextFromPDF($filePath)
    {
        try {
            Log::info("Extracting text from PDF: {$filePath}");
            
            if (!file_exists($filePath)) {
                throw new \Exception("File not found: {$filePath}");
            }
            
            $content = file_get_contents($filePath);
            $text = $this->extractTextFromContent($content);
            
            if (empty(trim($text))) {
                $text = "PDF document uploaded. Text extraction limited for scanned PDFs.";
            }
            
            Log::info("PDF extraction completed. Length: " . strlen($text));
            return $text;
            
        } catch (\Exception $e) {
            Log::error("PDF extraction failed: " . $e->getMessage());
            return "PDF document uploaded successfully.";
        }
    }
    
    /**
     * Extract text from DOCX (improved method)
     */
    public function extractTextFromDOCX($filePath)
    {
        try {
            Log::info("Extracting text from DOCX: {$filePath}");
            
            if (!file_exists($filePath)) {
                throw new \Exception("File not found: {$filePath}");
            }
            
            $content = file_get_contents($filePath);
            $text = $this->extractTextFromDOCXContent($content);
            
            if (empty(trim($text))) {
                $text = $this->extractReadableText($content);
            }
            
            if (empty(trim($text))) {
                $text = "DOCX document uploaded. Content ready for analysis.";
            }
            
            Log::info("DOCX extraction completed. Length: " . strlen($text));
            return $text;
            
        } catch (\Exception $e) {
            Log::error("DOCX extraction failed: " . $e->getMessage());
            return "DOCX document uploaded successfully.";
        }
    }
    
    /**
     * Extract text from DOCX content (ZIP-based)
     */
    private function extractTextFromDOCXContent($content)
    {
        $text = '';
        
        if (preg_match_all('/<w:t[^>]*>([^<]+)<\/w:t>/i', $content, $matches)) {
            $text = implode(' ', $matches[1]);
        }
        
        if (empty($text) && preg_match_all('/>([^<>]+?)</', $content, $matches)) {
            $text = implode(' ', $matches[1]);
        }
        
        $text = str_replace(['  ', '   ', "\n", "\r", "\t"], ' ', $text);
        $text = preg_replace('/\s+/', ' ', $text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5);
        
        return trim($text);
    }
    
    /**
     * Extract text from any content (general method)
     */
    private function extractTextFromContent($content)
    {
        $text = '';
        
        if (preg_match_all('/[A-Za-z0-9][A-Za-z0-9\s,.\-:;!?()\'"\x80-\xFF]{3,}/u', $content, $matches)) {
            $text = implode(' ', $matches[0]);
        }
        
        $text = preg_replace('/[^\PC\s]/u', ' ', $text);
        $text = preg_replace('/\s+/', ' ', $text);
        
        return trim($text);
    }
    
    /**
     * Extract readable text from binary content
     */
    private function extractReadableText($content)
    {
        $text = '';
        $length = strlen($content);
        
        for ($i = 0; $i < $length; $i++) {
            $char = $content[$i];
            $ord = ord($char);
            
            if (($ord >= 32 && $ord <= 126) || 
                $char === "\n" || $char === "\r" || $char === "\t" ||
                $char === ' ' || $char === '.' || $char === ',' || 
                $char === '!' || $char === '?' || $char === ':' ||
                $char === ';' || $char === '-' || $char === '(' ||
                $char === ')' || $char === '[' || $char === ']' ||
                $char === '{' || $char === '}' || $char === '/' ||
                $char === '\\' || $char === '\'' || $char === '"') {
                $text .= $char;
            } elseif ($ord > 127 && $ord < 255) {
                $text .= ' ';
            }
        }
        
        $text = preg_replace('/\s+/', ' ', $text);
        $text = preg_replace('/[^\w\s,.?!:;\-\'"()\[\]{}<>\/\\\\]/u', ' ', $text);
        
        return trim($text);
    }
    
    /**
     * Analyze meeting document with Groq AI (IMPROVED)
     */
    public function analyzeMeetingDocument($text, $metadata)
    {
        try {
            Log::info("Starting meeting document analysis with Groq AI");
            Log::info("Text length for analysis: " . strlen($text));
            
            $isPlaceholderText = $this->isPlaceholderText($text);
            
            if ($isPlaceholderText) {
                Log::warning("Using placeholder text, creating contextual analysis");
                return $this->createContextualAnalysis($metadata);
            }
            
            $systemPrompt = $this->buildProfessionalPrompt($metadata);
            
            $maxTextLength = 10000;
            $documentText = strlen($text) > $maxTextLength 
                ? substr($text, 0, $maxTextLength) . "... [content truncated for analysis]"
                : $text;
            
            Log::info("Sending text to Groq (first 500 chars): " . substr($documentText, 0, 500));
            
            $userMessage = "DOCUMENT CONTENT:\n{$documentText}\n\nAnalyze this meeting document thoroughly and provide detailed professional analysis.";
            
            $response = $this->callGroqAPI($systemPrompt, $userMessage);
            
            Log::info("Groq API response length: " . strlen($response));
            
            $analysis = $this->parseAIResponse($response, $metadata['type']);
            
            Log::info("Analysis completed. Type: " . $analysis['detected_type']);
            Log::info("Confidence: " . $analysis['confidence']);
            Log::info("Key points count: " . count($analysis['key_points']));
            
            return $analysis;
            
        } catch (\Exception $e) {
            Log::error("Groq analysis failed: " . $e->getMessage());
            return $this->createContextualAnalysis($metadata);
        }
    }
    
    /**
     * Check if text is just placeholder/metadata
     */
    private function isPlaceholderText($text)
    {
        $text = strtolower($text);
        
        $placeholderPatterns = [
            'document uploaded successfully',
            'content extraction limited',
            'ready for analysis',
            'full text extraction',
            'document:',
            'committee:',
            'type:',
            'meeting date:'
        ];
        
        foreach ($placeholderPatterns as $pattern) {
            if (strpos($text, $pattern) !== false) {
                return true;
            }
        }
        
        $wordCount = str_word_count($text);
        $sentenceCount = preg_match_all('/[.!?]+/', $text);
        
        return $wordCount < 20 || $sentenceCount < 2;
    }
    
    /**
     * Create contextual analysis based on metadata - IMPROVED with more specific content
     */
    private function createContextualAnalysis($metadata)
    {
        $type = $metadata['type'];
        $title = $metadata['title'];
        $committee = $metadata['committee'] ?? 'General Committee';
        $date = $metadata['meeting_date'] ?? 'Not specified';
        
        // More specific analysis templates for each document type
        $analysisTemplates = [
            'Ordinance' => [
                'summary' => "This ordinance, titled '{$title}' from the {$committee} committee dated {$date}, represents a formal legislative enactment. The document outlines specific regulations, codes, or procedural requirements that require implementation and compliance measures. Key areas requiring attention include legal review, stakeholder notification, effective date determination, and enforcement mechanisms. This ordinance may impact municipal operations, business practices, or public services depending on its scope and subject matter.",
                'key_points' => [
                    "Legislative Document: Formal ordinance requiring city council adoption",
                    "Originating Committee: {$committee}",
                    "Document Date: {$date}",
                    "Status: Requires legal counsel review and final council approval",
                    "Implementation: Effective date and enforcement procedures must be established",
                    "Scope: Establishes regulations, amendments, or new requirements",
                    "Impact Analysis: Review implications for municipal departments and public",
                    "Public Notice: Determine if public hearing or notice requirements apply"
                ],
                'recommendations' => [
                    "Schedule review meeting with City Attorney to assess legal implications and constitutional validity",
                    "Coordinate with affected departments to develop implementation plan and timeline",
                    "Prepare financial impact analysis if budget or resource allocation is affected",
                    "Develop public communication strategy including legal summaries and FAQ documents",
                    "Establish enforcement protocols and monitor compliance metrics",
                    "Set specific effective date with transition period if necessary"
                ]
            ],
            'Resolution' => [
                'summary' => "This resolution, titled '{$title}' from the {$committee} committee dated {$date}, constitutes a formal expression of the committee's position, intent, or commitment regarding a specific matter. Resolutions typically address procedural matters, policy positions, or authorizations without creating binding legal statutes. The resolution requires committee discussion, approval, and potentially city council ratification depending on scope and precedent.",
                'key_points' => [
                    "Resolution Type: Formal expression of committee intent or position",
                    "Originating Committee: {$committee}",
                    "Meeting Date: {$date}",
                    "Purpose: {$type} to address specific committee matter",
                    "Approval Status: Pending committee vote and possible council action",
                    "Scope: Addresses stated objectives and authorizations within committee authority",
                    "Legal Standing: Clarify whether council ratification is required",
                    "Timeline: Determine implementation schedule and responsible parties"
                ],
                'recommendations' => [
                    "Present resolution at next committee meeting with supporting documentation",
                    "Prepare executive summary highlighting committee concerns and proposed solutions",
                    "Identify specific vote requirements (simple majority, supermajority, unanimous consent)",
                    "Determine if city council vote or public comment period is necessary",
                    "Assign responsibility for implementation and establish progress tracking",
                    "Document voting records and minority positions for official minutes"
                ]
            ],
            'Report' => [
                'summary' => "This report, titled '{$title}' from the {$committee} committee dated {$date}, presents findings, data analysis, or status updates on specified topics within the committee's jurisdiction. The report serves as an information document for committee deliberations and may contain recommendations for policy changes or resource allocations. Committee members should review the methodology, data sources, and conclusions before taking action.",
                'key_points' => [
                    "Report Category: Informational and analytical document",
                    "Originating Committee: {$committee}",
                    "Report Date: {$date}",
                    "Primary Focus: Contains data-driven analysis and findings",
                    "Data Sources: Documentation of information gathering methods and sources",
                    "Key Findings: Identifies significant trends, issues, or achievements",
                    "Recommendations Section: Proposes specific next steps or policy changes",
                    "Supporting Evidence: Includes charts, tables, and reference materials"
                ],
                'recommendations' => [
                    "Conduct thorough review of methodology and data sources for accuracy and reliability",
                    "Analyze key findings within broader policy and budgetary context",
                    "Evaluate recommended actions for feasibility, cost-effectiveness, and impact",
                    "Schedule committee presentation to discuss findings and implementation options",
                    "Prepare questions for report authors regarding assumptions and limitations",
                    "Determine follow-up actions and assign responsibility for implementation"
                ]
            ],
            'Minutes' => [
                'summary' => "These minutes document the official proceedings of the {$committee} committee meeting held on {$date}. The minutes record attendees, agenda items discussed, decisions made, votes taken, and action items assigned. This document serves as the legal record of the meeting and requires committee approval at the next scheduled meeting. Minutes contain important information regarding committee actions and should be maintained as part of the official municipal record.",
                'key_points' => [
                    "Meeting Type: Official committee proceedings",
                    "Committee: {$committee}",
                    "Meeting Date: {$date}",
                    "Document Status: Requires formal approval at next committee meeting",
                    "Attendees: Lists present and absent committee members",
                    "Agenda Items: Documents each item discussed with decisions rendered",
                    "Voting Records: Shows vote counts for all formal actions",
                    "Action Items: Identifies assignments and responsible parties with deadlines"
                ],
                'recommendations' => [
                    "Distribute minutes to all committee members for review and corrections",
                    "Schedule approval vote at the next committee meeting",
                    "Verify accuracy of voting records and action item assignments",
                    "Follow up on action items from previous meetings to ensure completion",
                    "Ensure confidential or closed session information is properly marked",
                    "Archive approved minutes in municipal records management system"
                ]
            ],
            'Other' => [
                'summary' => "This document titled '{$title}' from the {$committee} committee dated {$date} has been uploaded for committee review and analysis. The document requires evaluation to determine its specific nature, purpose, and relevance to committee responsibilities. Committee members should review the content to identify key information and determine appropriate follow-up actions.",
                'key_points' => [
                    "Document Title: {$title}",
                    "Source: {$committee}",
                    "Date: {$date}",
                    "Type: Requires classification and evaluation",
                    "Relevance: Assess connection to committee jurisdiction and current initiatives",
                    "Required Actions: Determine if document requires committee action",
                    "Distribution: Identify stakeholders who should review document",
                    "Timeline: Establish response and action timeline"
                ],
                'recommendations' => [
                    "Review document content to properly classify and categorize",
                    "Present document summary at next committee meeting",
                    "Determine if document requires formal committee action or vote",
                    "Identify relevant policies or procedures that apply",
                    "Assign appropriate follow-up responsibility and establish timeline",
                    "Document decision and rationale in committee minutes"
                ]
            ]
        ];
        
        $template = $analysisTemplates[$type] ?? $analysisTemplates['Other'];
        
        return [
            'summary' => $template['summary'],
            'detected_type' => $type,
            'confidence' => 70,
            'topics' => array_filter([
                $type,
                $committee,
                $this->extractTopicsFromTitle($title),
                'Municipal Government',
                'Committee Business'
            ]),
            'key_points' => $template['key_points'],
            'recommendations' => $template['recommendations']
        ];
    }
    
    /**
     * Extract potential topics from title
     */
    private function extractTopicsFromTitle($title)
    {
        // Extract meaningful keywords from title
        $keywords = preg_split('/[\s\-_,()]+/', strtolower($title), -1, PREG_SPLIT_NO_EMPTY);
        $common = ['the', 'a', 'an', 'and', 'or', 'in', 'on', 'at', 'to', 'for', 'of', 'by', 'is', 'are'];
        
        $topics = array_filter($keywords, function($word) use ($common) {
            return !in_array($word, $common) && strlen($word) > 3;
        });
        
        return ucfirst(implode(' ', array_slice($topics, 0, 2))) ?: 'Committee Matter';
    }
    
    /**
     * Build IMPROVED professional system prompt with better instructions
     */
    private function buildProfessionalPrompt($metadata)
    {
        return <<<PROMPT
You are an expert government document analyst with 15+ years of experience analyzing municipal, legislative, and administrative documents. Your role is to provide comprehensive, professional analysis that helps decision-makers understand document content and implications.

DOCUMENT METADATA:
- Title: {$metadata['title']}
- Type: {$metadata['type']}
- Committee: {$metadata['committee']}
- Meeting Date: {$metadata['meeting_date']}

CRITICAL ANALYSIS REQUIREMENTS:

1. EXECUTIVE SUMMARY (150-250 words):
Provide a comprehensive, professional summary that:
- Clearly states the document's primary purpose and intent
- Identifies key stakeholders and affected parties
- Explains the significance and impact of the document
- Avoids generic or template-like language
- Uses specific references to actual content where possible

2. DOCUMENT TYPE CLASSIFICATION:
- Provide specific classification: Ordinance, Resolution, Report, Minutes, or Other
- Explain reasoning for classification based on document structure and content
- Confidence score should reflect actual analysis (50-95%), not generic 60-85%
- Consider document elements that distinguish between similar types

3. KEY TOPICS (3-5 topics):
Extract ACTUAL topics from document content such as:
- Subject matter areas (e.g., zoning, budget, public safety)
- Stakeholder groups mentioned
- Geographic areas affected
- Time-sensitive elements
- Policy domains involved

4. KEY POINTS & FINDINGS (6-8 detailed points):
Identify substantive points including:
- Specific decisions, votes, or conclusions
- Financial impacts or budget implications
- Deadlines or time-sensitive elements
- Stakeholder positions or recommendations
- Procedural requirements or next steps
- Risk factors or concerns raised
- Authorizations or powers granted
- Performance metrics or success criteria

5. ACTIONABLE RECOMMENDATIONS (4-6 specific recommendations):
Provide concrete, implementable recommendations:
- Specific actions with responsible parties
- Realistic timelines and resource requirements
- Risk mitigation strategies
- Stakeholder engagement approaches
- Measurement and evaluation methods
- Legal or compliance considerations

RESPONSE FORMAT - RETURN ONLY VALID JSON:
{
  "summary": "Detailed professional summary (150-250 words)",
  "detected_type": "DocumentType",
  "confidence": 85,
  "topics": ["Specific Topic 1", "Specific Topic 2", "Specific Topic 3"],
  "key_points": [
    "Specific, substantive point with context",
    "Another detailed finding from actual content",
    "Third important point with actionable detail"
  ],
  "recommendations": [
    "Specific, actionable recommendation with responsibility",
    "Timeline-oriented recommendation",
    "Risk mitigation recommendation"
  ]
}

QUALITY STANDARDS:
- Avoid generic, template-like responses
- Do NOT include placeholder sentences like "requires committee review"
- Use specific details and actual content references
- Provide professional language appropriate for government use
- Ensure recommendations are specific and implementable
- Confidence scores should vary based on content clarity (50-95% range)
- All content should demonstrate actual document analysis

IMPORTANT: This analysis will be used by government officials for decision-making. Provide thorough, specific, and professional content that adds genuine value.
PROMPT;
    }
    
    /**
     * Call Groq API with improved error handling
     */
    private function callGroqAPI($systemPrompt, $userMessage)
    {
        try {
            Log::info("Calling Groq API with model: {$this->model}");
            
            $httpClient = Http::timeout(90)
                ->withOptions([
                    'verify' => false,
                    'connect_timeout' => 30,
                ])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $this->apiKey,
                ]);
            
            $response = $httpClient->post($this->apiUrl, [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userMessage]
                ],
                'temperature' => 0.3, // Lower temperature for more consistent analysis
                'max_tokens' => 4000, // Increased for more detailed analysis
                'top_p' => 0.85,
            ]);
            
            Log::info("Groq API Status: " . $response->status());
            
            if (!$response->successful()) {
                $error = $response->body();
                Log::error("Groq API Error: " . $error);
                
                if ($response->status() == 401) {
                    throw new \Exception("Invalid API key");
                } elseif ($response->status() == 429) {
                    throw new \Exception("Rate limit exceeded");
                } else {
                    throw new \Exception("API Error: " . $response->status());
                }
            }
            
            $data = $response->json();
            
            if (!isset($data['choices'][0]['message']['content'])) {
                Log::error("Invalid Groq response structure: " . json_encode($data));
                throw new \Exception("Invalid API response format");
            }
            
            return $data['choices'][0]['message']['content'];
            
        } catch (\Exception $e) {
            Log::error("Groq API call failed: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Parse AI response with better JSON extraction
     */
    private function parseAIResponse($response, $defaultType)
    {
        $response = trim($response);
        Log::info("Raw AI response (first 500 chars): " . substr($response, 0, 500));
        
        // Try to extract JSON
        $jsonStart = strpos($response, '{');
        $jsonEnd = strrpos($response, '}');
        
        if ($jsonStart !== false && $jsonEnd !== false) {
            $jsonStr = substr($response, $jsonStart, $jsonEnd - $jsonStart + 1);
            Log::info("Extracted JSON: " . substr($jsonStr, 0, 500));
            
            $analysis = json_decode($jsonStr, true);
            
            if (json_last_error() === JSON_ERROR_NONE) {
                return $this->validateAnalysis($analysis, $defaultType);
            } else {
                Log::warning("JSON decode error: " . json_last_error_msg());
            }
        }
        
        // Try direct parse
        $analysis = json_decode($response, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $this->validateAnalysis($analysis, $defaultType);
        }
        
        Log::warning("Could not parse JSON, creating contextual analysis");
        return $this->createContextualAnalysis(['type' => $defaultType, 'title' => 'Document', 'committee' => 'Committee', 'meeting_date' => '']);
    }
    
    /**
     * Validate analysis with improved defaults
     */
    private function validateAnalysis($analysis, $defaultType)
    {
        $defaults = [
            'summary' => 'Document analysis completed.',
            'detected_type' => $defaultType,
            'confidence' => 70,
            'topics' => [],
            'key_points' => [],
            'recommendations' => []
        ];
        
        $analysis = array_merge($defaults, $analysis ?? []);
        
        $analysis['summary'] = trim($analysis['summary']);
        
        $analysis['topics'] = is_array($analysis['topics']) ? $analysis['topics'] : [];
        $analysis['key_points'] = is_array($analysis['key_points']) ? $analysis['key_points'] : [];
        $analysis['recommendations'] = is_array($analysis['recommendations']) ? $analysis['recommendations'] : [];
        
        // Filter out empty values
        $analysis['key_points'] = array_filter($analysis['key_points'], function($point) {
            return !empty(trim($point)) && strlen(trim($point)) > 5;
        });
        
        $analysis['recommendations'] = array_filter($analysis['recommendations'], function($rec) {
            return !empty(trim($rec)) && strlen(trim($rec)) > 5;
        });
        
        $analysis['topics'] = array_filter($analysis['topics'], function($topic) {
            return !empty(trim($topic)) && strlen(trim($topic)) > 3;
        });
        
        // Reset array indices
        $analysis['key_points'] = array_values($analysis['key_points']);
        $analysis['recommendations'] = array_values($analysis['recommendations']);
        $analysis['topics'] = array_values($analysis['topics']);
        
        // Validate type
        $validTypes = ['Ordinance', 'Resolution', 'Report', 'Minutes', 'Other'];
        if (!in_array($analysis['detected_type'], $validTypes)) {
            $analysis['detected_type'] = $defaultType;
        }
        
        // Validate confidence (wider range for more variation)
        $analysis['confidence'] = min(max(intval($analysis['confidence']), 35), 95);
        
        // Ensure we have sufficient content
        if (empty($analysis['summary']) || str_word_count($analysis['summary']) < 20) {
            $analysis['summary'] = "This document has been uploaded and is ready for committee review. Please refer to the original document and key points below for detailed information.";
        }
        
        if (count($analysis['key_points']) < 3) {
            $analysis['key_points'][] = "Document uploaded and available for committee review";
        }
        
        if (count($analysis['recommendations']) < 2) {
            $analysis['recommendations'][] = "Schedule appropriate follow-up based on document requirements";
        }
        
        return $analysis;
    }
    
    /**
     * Test connection
     */
    public function testConnection()
    {
        try {
            Log::info("Testing Groq API connection");
            
            $testPrompt = "Respond with JSON: {\"status\": \"working\", \"test\": \"successful\"}";
            $response = $this->callGroqAPI("Test assistant", $testPrompt);
            
            $result = json_decode($response, true);
            
            if (isset($result['status']) && $result['status'] === 'working') {
                Log::info("Groq API test successful");
                return true;
            }
            
            return false;
            
        } catch (\Exception $e) {
            Log::error("Groq test failed: " . $e->getMessage());
            return false;
        }
    }
}