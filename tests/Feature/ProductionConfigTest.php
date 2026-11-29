<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProductionConfigTest extends TestCase
{
    /** Without a DB, the defaults must not point at database drivers if .env omits them. */
    public function test_driver_defaults_do_not_need_a_database(): void
    {
        $this->assertStringContainsString("env('CACHE_STORE', 'file')", file_get_contents(config_path('cache.php')));
        $this->assertStringContainsString("env('SESSION_DRIVER', 'file')", file_get_contents(config_path('session.php')));
        $this->assertStringContainsString("env('QUEUE_CONNECTION', 'sync')", file_get_contents(config_path('queue.php')));
    }
}
