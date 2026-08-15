<?php

namespace App\Mail;

use App\Models\Alumni;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Alumni $alumni, public string $token) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Reset your MCC Alumni password');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reset-password',
            with: [
                'name' => $this->alumni->full_name,
                'link' => route('password.reset', ['token' => $this->token]).'?email='.urlencode($this->alumni->email),
            ],
        );
    }
}
