<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('contact.show');
    }

    public function send(ContactRequest $request): RedirectResponse
    {
        $contact = $request->safe()->only(['name', 'email', 'message']);

        Mail::to(config('church.email'))
            ->send(
                (new ContactMessage(
                    name: $contact['name'],
                    email: $contact['email'],
                    body: $contact['message'],
                ))->replyTo($contact['email'], $contact['name'])
            );

        return redirect()
            ->route('contact.show')
            ->with('success', 'Votre message a été envoyé. Nous vous répondrons dès que possible.');
    }
}
