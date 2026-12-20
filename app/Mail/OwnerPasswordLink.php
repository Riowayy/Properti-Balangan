<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OwnerPasswordLink extends Mailable
{
    public function __construct(public User $account, private string $token, private bool $reset) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->reset ? 'Reset kata sandi akun pemilik' : 'Pengaturan akun pemilik Properti Balangan');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.owner-password-link', with: [
            'reset' => $this->reset,
            'url' => rtrim(config('app.url'), '/').route('owner.password.edit', ['token' => $this->token, 'email' => $this->account->email], false),
            'minutes' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire'),
        ]);
    }
}
