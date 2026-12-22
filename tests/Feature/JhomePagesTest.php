<?php

namespace Tests\Feature;

use Tests\TestCase;

/** The App Store listing and the jhome app link to these addresses, so they must keep working. */
class JhomePagesTest extends TestCase
{
    public function test_support_page(): void
    {
        $this->get('/jhome')->assertOk()
            ->assertSee('mailto:support@alekseipoponin.com', false)
            ->assertSee(route('jhome.privacy'));
    }

    public function test_privacy_policy(): void
    {
        $this->get('/jhome/privacy')->assertOk()
            ->assertSee('Privacy policy for jhome')
            ->assertSee('Google AdMob')
            ->assertSee('support@alekseipoponin.com');
    }
}
