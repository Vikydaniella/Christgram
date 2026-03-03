<?php

namespace App\Services;

class ContentModerationService
{
    // Ungodly words/phrases to flag
    private array $flaggedWords = [
        // Profanity
        'damn', 'hell', 'shit', 'fuck', 'ass', 'bitch', 'bastard',
        // Blasphemy
        'goddamn', 'jesus christ', 'omg', 'oh my god',
        // Sexual content
        'sex', 'porn', 'nude', 'xxx', 'nsfw',
        // Violence
        'kill', 'murder', 'suicide', 'bomb',
        // Hate speech
        'hate', 'racist', 'nazi',
    ];

    public function moderateContent(string $content): string
    {
        $content = strtolower($content);
        
        foreach ($this->flaggedWords as $word) {
            if (str_contains($content, $word)) {
                return 'flagged';
            }
        }
        
        return 'approved';
    }

    public function getFlaggedWords(): array
    {
        return $this->flaggedWords;
    }
}