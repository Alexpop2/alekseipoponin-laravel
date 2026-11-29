<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\RateLimiter;
use RuntimeException;
use Tests\TestCase;

class ContactTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        RateLimiter::clear('contact');
    }

    private function longEmail(): string
    {
        // 254 chars total: 64-char local part + '@' + 189-char domain made of labels
        $local = str_repeat('a', 64);
        $domain = str_repeat('b', 62).'.'.str_repeat('c', 62).'.'.str_repeat('d', 59).'.com';

        return $local.'@'.$domain;
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Алексей',
            'email' => 'visitor@example.com',
            'message' => "Hello!\nSecond line <script>x</script>",
        ], $overrides);
    }

    public function test_valid_message_is_mailed(): void
    {
        $email = $this->longEmail();
        $this->assertSame(254, strlen($email));

        $this->from('/')->post('/mail', $this->payload(['email' => $email]))
            ->assertRedirect('/')
            ->assertSessionHas('message', 'Your message has been sent');

        Mail::assertSent(ContactMessage::class, fn (ContactMessage $m) => $m->hasTo('alekseipoponin@alekseipoponin.com')
            && $m->hasReplyTo($email)
            && $m->hasFrom('noreply@alekseipoponin.com')
            && $m->senderName === 'Алексей');
    }

    public function test_mail_body_escapes_html(): void
    {
        $html = (new ContactMessage('Алексей', 'visitor@example.com', '<script>x</script>'))->render();

        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('Алексей', $html);
    }

    public function test_validation(): void
    {
        $this->from('/')->post('/mail', [])->assertSessionHasErrors(['name', 'email', 'message']);

        $this->from('/')->post('/mail', $this->payload([
            'name' => str_repeat('n', 101),
            'email' => 'not-an-email',
            'message' => str_repeat('m', 5001),
        ]))->assertSessionHasErrors(['name', 'email', 'message']);

        Mail::assertNothingSent();
    }

    public function test_honeypot_fakes_success(): void
    {
        $this->from('/')->post('/mail', $this->payload(['website' => 'http://spam']))
            ->assertRedirect('/')
            ->assertSessionHas('message', 'Your message has been sent');

        Mail::assertNothingSent();
    }

    public function test_rate_limit_returns_validation_error(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->from('/')->post('/mail', $this->payload())->assertSessionHasNoErrors();
        }

        $this->from('/')->post('/mail', $this->payload())
            ->assertRedirect('/')
            ->assertSessionHasErrors(['message' => 'Too many messages. Please try again in a minute.']);

        Mail::assertSentCount(5);
    }

    public function test_mail_failure_shows_friendly_error(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('Connection refused'));

        $this->from('/')->post('/mail', $this->payload())
            ->assertRedirect('/')
            ->assertSessionHasErrors(['message' => 'Sorry, the message could not be sent. Please email me directly.']);
    }

    public function test_expired_csrf_token_redirects_back_with_error(): void
    {
        $request = Request::create('/mail', 'POST', [], [], [], ['HTTP_REFERER' => 'http://localhost/', 'HTTP_X_INERTIA' => 'true']);
        $request->setLaravelSession($this->app['session.store']);
        $this->app->instance('request', $request);

        $response = $this->app->make(ExceptionHandler::class)->render($request, new TokenMismatchException);

        $this->assertSame(302, $response->getStatusCode());
        $this->assertSame('http://localhost/', $response->headers->get('Location'));
        $this->assertSame(
            'Your session expired. Please press Send again.',
            $this->app['session.store']->get('errors')?->first('message'),
        );
    }
}
