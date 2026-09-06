<?php

declare(strict_types=1);

namespace App\Support;

final class ExternalVideoUrl
{
    /**
     * @var array<int, string>
     */
    private const ALLOWED_HOSTS = [
        'youtube.com',
        'www.youtube.com',
        'm.youtube.com',
        'youtu.be',
        'vimeo.com',
        'www.vimeo.com',
        'player.vimeo.com',
    ];

    public static function isAllowed(?string $url): bool
    {
        return self::normalize($url) !== null;
    }

    public static function normalize(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '' || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $parts = parse_url(trim($url));

        if (! is_array($parts) || ($parts['scheme'] ?? null) !== 'https') {
            return null;
        }

        if (isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
            return null;
        }

        $host = mb_strtolower((string) ($parts['host'] ?? ''));

        return in_array($host, self::ALLOWED_HOSTS, true) ? trim($url) : null;
    }
}
