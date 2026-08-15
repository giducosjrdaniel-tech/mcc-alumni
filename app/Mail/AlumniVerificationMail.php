<?php

namespace App\Mail;

use App\Models\Alumni;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AlumniVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Alumni $alumni) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Verify your MCC Alumni account');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.verify',
            with: [
                'name' => $this->alumni->full_name,
                'code' => $this->alumni->otp_code,
                'link' => route('verification.verify', $this->alumni->verification_token),
            ],
        );
    }
}
