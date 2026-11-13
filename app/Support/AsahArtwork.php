<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Illustrative artwork for programme cards without published course photography.
 *
 * These are editorial examples, never represented as verified learner work.
 * Publishing a real course cover always takes precedence over this fallback.
 */
final class AsahArtwork
{
    public static function course(?string $category, string $title): string
    {
        $subject = Str::lower(trim(($category ?? '').' '.$title));

        $subjects = [
            'images/asah-v2/project-finance.jpg' => ['finance', 'financial', 'analysis', 'analytics', 'spreadsheet', 'data'],
            'images/asah-v2/project-video.jpg' => ['film', 'filmmaking', 'video', 'cinema'],
            'images/asah-v2/project-music.jpg' => ['music', 'song', 'audio', 'sound'],
            'images/asah-v2/project-3d.jpg' => ['3d', 'three-dimensional', 'modelling', 'modeling', 'spatial', 'visualisation', 'visualization'],
            'images/asah-v2/project-games.jpg' => ['game', 'interactive', 'quiz', 'gamification'],
            'images/asah-v2/project-ai-integrations.jpg' => ['agent', 'automation', 'workflow', 'mcp', 'integration'],
            'images/asah-v2/project-websites.jpg' => ['code', 'coding', 'developer', 'website', 'web ', 'vibe', 'app building', 'application'],
            'images/asah-v2/project-branding.jpg' => ['brand', 'design', 'visual art', 'drawing', 'creative', 'image', 'content', 'storytelling'],
            'images/asah-v2/project-ecommerce.jpg' => ['business', 'marketing', 'commerce', 'entrepreneur', 'social media'],
            'images/asah-v2/scene-collaborative-learning.jpg' => ['team', 'organisation', 'organization', 'leadership'],
        ];

        foreach ($subjects as $path => $keywords) {
            if (Str::contains($subject, $keywords)) {
                return $path;
            }
        }

        return 'images/asah-v2/scene-hands-on-creative.jpg';
    }
}
