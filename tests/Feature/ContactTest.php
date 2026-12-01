<?php

use App\Mail\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

test('the contact page is accessible', function () {
    $this->get(route('contact.show'))
        ->assertOk()
        ->assertSee('Nous contacter')
        ->assertSee('name="name"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="message"', false)
        ->assertSee('name="_token"', false);
});

test('the contact form rejects an invalid email and preserves input', function () {
    $this->from(route('contact.show'))
        ->post(route('contact.send'), [
            'name' => 'Marie Exemple',
            'email' => 'adresse-invalide',
            'message' => 'Voici un message suffisamment long.',
        ])
        ->assertRedirect(route('contact.show'))
        ->assertSessionHasErrors(['email'])
        ->assertSessionHasInput('name', 'Marie Exemple')
        ->assertSessionHasInput('message', 'Voici un message suffisamment long.');
});

test('the contact form accepts valid input and sends the message', function () {
    Mail::fake();

    $this->from(route('contact.show'))
        ->post(route('contact.send'), [
            'name' => 'Marie Exemple',
            'email' => 'marie@example.org',
            'message' => 'Voici un message suffisamment long.',
        ])
        ->assertRedirect(route('contact.show'))
        ->assertSessionHas('success');

    Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) {
        return $mail->hasTo(config('church.email'))
            && $mail->name === 'Marie Exemple'
            && $mail->email === 'marie@example.org'
            && str_contains($mail->body, 'message suffisamment long');
    });
});

test('rejects a contact message when the honeypot is filled', function () {
    Mail::fake();

    $this->from(route('contact.show'))
        ->post(route('contact.send'), [
            'name' => 'Robot Exemple',
            'email' => 'robot@example.org',
            'message' => 'Voici un message automatisé suffisamment long.',
            'website' => 'https://spam.example',
        ])
        ->assertRedirect(route('contact.show'))
        ->assertSessionHasErrors(['website']);

    Mail::assertNothingSent();
});
