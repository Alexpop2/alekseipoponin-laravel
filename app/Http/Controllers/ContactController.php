<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function __invoke(ContactRequest $request): RedirectResponse
    {
        // Honeypot: bots fill the hidden "website" field. Pretend success, send nothing.
        if (filled($request->input('website'))) {
            return back()->with('message', 'Your message has been sent');
        }

        try {
            Mail::to('alekseipoponin@alekseipoponin.com')->send(new ContactMessage(
                $request->string('name')->toString(),
                $request->string('email')->toString(),
                $request->string('message')->toString(),
            ));
        } catch (Throwable $e) {
            // Mail server down, or an address Symfony Mailer rejects: log it, tell the visitor kindly.
            report($e);

            return back()
                ->withErrors(['message' => 'Sorry, the message could not be sent. Please email me directly.'])
                ->withInput();
        }

        return back()->with('message', 'Your message has been sent');
    }
}
