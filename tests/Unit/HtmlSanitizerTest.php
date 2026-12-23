<?php

namespace Tests\Unit;

use App\Support\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerTest extends TestCase
{
    public function test_it_strips_dangerous_tags_event_handlers_and_javascript_urls(): void
    {
        $sanitizer = new HtmlSanitizer;

        $dirty = '<p onclick="alert(1)">Halo <strong onmouseover="evil()">Laut</strong></p>'
            .'<script>alert("xss")</script>'
            .'<iframe src="https://evil.example"></iframe>'
            .'<a href="javascript:alert(1)" target="_blank">Klik</a>'
            .'<a href="https://netranusa.org" target="_blank">Resmi</a>';

        $clean = $sanitizer->sanitize($dirty);

        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('<iframe', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('onmouseover', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('<p>Halo <strong>Laut</strong></p>', $clean);
        $this->assertStringContainsString('href="https://netranusa.org"', $clean);
        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
    }
}
