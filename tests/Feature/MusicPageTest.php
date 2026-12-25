<?php

namespace Tests\Feature;

use Tests\TestCase;

class MusicPageTest extends TestCase
{
    public function test_music_opens_the_newest_album(): void
    {
        $this->get('/music')->assertRedirect('/music/sands-of-war');
    }

    public function test_album_page_links_every_store(): void
    {
        $page = $this->get('/music/sands-of-war')->assertOk()->assertSee('Coming soon');

        foreach (config('music.albums.sands-of-war.stores') as $store) {
            $this->assertFileExists(resource_path("icons/{$store['icon']}.svg"));
            $page->assertSee('href="'.e($store['url']).'"', false);
        }
        foreach (config('music.albums.sands-of-war.soon') as $store) {
            $page->assertSee($store['name']);
        }
        $page->assertSee('On other platforms')->assertSee('Amazon Music');
        foreach (['.webp', '.jpg', '-blur.webp'] as $end) {
            $this->assertFileExists(public_path('assets/music/sands-of-war'.$end));
        }
    }

    public function test_unknown_album(): void
    {
        $this->get('/music/nothing')->assertNotFound();
    }
}
