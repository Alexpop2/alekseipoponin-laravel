<?php

namespace Tests\Feature;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

class ContentTest extends TestCase
{
    public function test_content_file_has_required_facts_and_no_forbidden_data(): void
    {
        $path = resource_path('js/content.js');
        $this->assertFileExists($path);
        $content = file_get_contents($path);

        foreach (['Senior Full Stack Web Developer', '12+', 'Amsterdam', 'nina.care', 'au pairs & babysitters', 'post@alekseipoponin.com', 'OpenD2K', '2014 — 2024', 'Inertia.js'] as $needle) {
            $this->assertStringContainsString($needle, $content);
        }

        foreach (['facebook', 'tel:', '+90', 'primakovreadings', 'patience', 'coopnotes', 'alekseipoponin@alekseipoponin.com', 't.ly/', 'v0.0.', "version:"] as $forbidden) {
            $this->assertStringNotContainsStringIgnoringCase($forbidden, $content);
        }
    }

    public function test_no_google_maps_key_in_repo(): void
    {
        $hits = [];
        foreach (['app', 'resources', 'routes', 'config', 'public'] as $dir) {
            $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(base_path($dir), RecursiveDirectoryIterator::SKIP_DOTS));
            foreach ($it as $file) {
                if (str_contains($file->getPathname(), DIRECTORY_SEPARATOR.'build'.DIRECTORY_SEPARATOR) || ! $file->isFile() || $file->getSize() > 2_000_000) {
                    continue;
                }
                $text = file_get_contents($file->getPathname());
                if (str_contains($text, 'AIzaSy') || str_contains($text, 'maps.googleapis')) {
                    $hits[] = $file->getPathname();
                }
            }
        }

        $this->assertSame([], $hits);
    }
}
