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
            'images/artwork/project-finance.jpg' => ['finance', 'financial', 'analysis', 'analytics', 'spreadsheet', 'data'],
            'images/artwork/project-video.jpg' => ['film', 'filmmaking', 'video', 'cinema'],
            'images/artwork/project-music.jpg' => ['music', 'song', 'audio', 'sound'],
            'images/artwork/project-3d.jpg' => ['3d', 'three-dimensional', 'modelling', 'modeling', 'spatial', 'visualisation', 'visualization'],
            'images/artwork/project-games.jpg' => ['game', 'interactive', 'quiz', 'gamification'],
            'images/artwork/project-ai-integrations.jpg' => ['agent', 'automation', 'workflow', 'mcp', 'integration'],
            'images/artwork/project-websites.jpg' => ['code', 'coding', 'developer', 'website', 'web ', 'vibe', 'app building', 'application'],
            'images/artwork/project-branding.jpg' => ['brand', 'design', 'visual art', 'drawing', 'creative', 'image', 'content', 'storytelling'],
            'images/artwork/project-ecommerce.jpg' => ['business', 'marketing', 'commerce', 'entrepreneur', 'social media'],
            'images/artwork/scene-collaborative-learning.jpg' => ['team', 'organisation', 'organization', 'leadership'],
        ];

        foreach ($subjects as $path => $keywords) {
            if (Str::contains($subject, $keywords)) {
                return $path;
            }
        }

        return 'images/artwork/scene-hands-on-creative.jpg';
    }
}
