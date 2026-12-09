<?php

namespace App\Mail;

use App\Models\PasswordOtp;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PasswordOtpMail extends Mailable
{
    public function __construct(
        public string $otp,
        public string $name,
        public int $minutes = PasswordOtp::TTL_MINUTES,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Kode OTP Reset Kata Sandi RIPKI');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.password-otp');
    }
}
