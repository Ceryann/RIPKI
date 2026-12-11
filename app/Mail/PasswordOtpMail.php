<?php

namespace App\Mail;

use App\Models\PasswordOtp;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PasswordOtpMail extends Mailable
{
    public const PURPOSE_RESET = 'reset';

    public const PURPOSE_CHANGE = 'change';

    public function __construct(
        public string $otp,
        public string $name,
        public int $minutes = PasswordOtp::TTL_MINUTES,
        public string $purpose = self::PURPOSE_RESET,
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->purpose === self::PURPOSE_CHANGE
            ? 'Kode OTP Ubah Kata Sandi RIPKI'
            : 'Kode OTP Reset Kata Sandi RIPKI';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.password-otp');
    }
}
