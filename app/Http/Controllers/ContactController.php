<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function __invoke(ContactRequest $request): RedirectResponse
    {
        // Honeypot: bots fill the hidden "website" field. Pretend success, send nothing.
        if (filled($request->input('website'))) {
            return back()->with('message', 'Your message has been sent');
        }

        Mail::to('alekseipoponin@alekseipoponin.com')->send(new ContactMessage(
            $request->string('name')->toString(),
            $request->string('email')->toString(),
            $request->string('message')->toString(),
        ));

        return back()->with('message', 'Your message has been sent');
    }
}
