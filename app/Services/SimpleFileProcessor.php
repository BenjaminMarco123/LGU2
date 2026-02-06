<?php
// app/Services/SimpleFileProcessor.php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class SimpleFileProcessor
{
    /**
     * Extract text from any file (simple method)
     */
    public function extractText($filePath, $fileType)
    {
        try {
            Log::info("Simple text extraction for: {$filePath}, Type: {$fileType}");
            
            if (!file_exists($filePath)) {
                throw new \Exception("File not found");
            }
            
            // Get file content
            $content = file_get_contents($filePath);
            
            // For text-based files, try to extract readable content
            $text = $this->extractReadableContent($content);
            
            if (empty($text)) {
                // If no readable text, create a placeholder
                $text = "Document uploaded successfully. Content analysis required.";
            }
            
            Log::info("Text extracted. Length: " . strlen($text));
            
            return $text;
            
        } catch (\Exception $e) {
            Log::error("Simple extraction failed: " . $e->getMessage());
            return "Unable to extract full text. Document uploaded for review.";
        }
    }
    
    /**
     * Extract readable content from binary
     */
    private function extractReadableContent($content)
    {
        $text = '';
        
        // Convert to string and extract readable characters
        $length = strlen($content);
        
        for ($i = 0; $i < $length; $i++) {
            $char = $content[$i];
            $ord = ord($char);
            
            // Keep printable ASCII and common punctuation
            if (($ord >= 32 && $ord <= 126) || 
                $char === "\n" || $char === "\r" || $char === "\t" ||
                $char === ' ' || $char === '.' || $char === ',' || 
                $char === '!' || $char === '?' || $char === ':' ||
                $char === ';' || $char === '-' || $char === '(' ||
                $char === ')' || $char === '[' || $char === ']' ||
                $char === '{' || $char === '}' || $char === '<' ||
                $char === '>' || $char === '/' || $char === '\\' ||
                $char === '\'' || $char === '"') {
                $text .= $char;
            } elseif ($ord > 127) {
                // Try UTF-8
                $text .= ' ';
            }
        }
        
        // Clean up
        $text = preg_replace('/\s+/', ' ', $text);
        $text = preg_replace('/[^\w\s,.?!:;\-\'"()\[\]{}<>\/\\\\]/u', ' ', $text);
        
        return trim($text);
    }
}