<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\ExternalVideoUrl;
use PHPUnit\Framework\TestCase;

final class ExternalVideoUrlTest extends TestCase
{
    public function test_it_allows_youtube_and_vimeo_https_urls(): void
    {
        $this->assertTrue(ExternalVideoUrl::isAllowed('https://www.youtube.com/watch?v=asah'));
        $this->assertTrue(ExternalVideoUrl::isAllowed('https://vimeo.com/123456'));
    }

    public function test_it_rejects_unsafe_or_untrusted_urls(): void
    {
        $this->assertFalse(ExternalVideoUrl::isAllowed('http://www.youtube.com/watch?v=asah'));
        $this->assertFalse(ExternalVideoUrl::isAllowed('https://evil.example/video'));
        $this->assertNull(ExternalVideoUrl::normalize('javascript:alert(1)'));
    }
}
