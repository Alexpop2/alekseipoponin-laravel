<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_renders_inertia_page(): void
    {
        $this->withoutVite();

        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Home'));
    }

    public function test_home_has_seo_meta(): void
    {
        $this->withoutVite();

        $this->get('/')
            ->assertSee('<meta name="description"', false)
            ->assertSee('og:title', false)
            ->assertSee('og:image', false)
            ->assertSee('Aleksei Poponin', false);
    }
}
