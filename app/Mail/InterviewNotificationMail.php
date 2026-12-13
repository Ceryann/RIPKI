<?php

namespace App\Mail;

use App\Models\Interview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InterviewNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public const KIND_PROPOSED = 'proposed';

    public const KIND_CANCELLED = 'cancelled';

    public const KIND_CONFIRMED = 'confirmed';

    public const KIND_DECLINED = 'declined';

    public const KIND_REMINDER = 'reminder';

    public const AUDIENCE_APPLICANT = 'applicant';

    public const AUDIENCE_EMPLOYER = 'employer';

    public function __construct(
        public Interview $interview,
        public string $kind,
        public string $audience = self::AUDIENCE_APPLICANT,
    ) {}

    public function envelope(): Envelope
    {
        $title = $this->interview->application->jobPost->title;

        $subject = match ($this->kind) {
            self::KIND_PROPOSED => 'Undangan wawancara: '.$title,
            self::KIND_CANCELLED => 'Jadwal wawancara dibatalkan: '.$title,
            self::KIND_CONFIRMED => 'Pelamar mengonfirmasi wawancara: '.$title,
            self::KIND_DECLINED => 'Pelamar menolak jadwal wawancara: '.$title,
            default => 'Pengingat wawancara: '.$title,
        };

        return new Envelope(subject: $subject.' - RIPKI');
    }

    public function content(): Content
    {
        $application = $this->interview->application;

        return new Content(
            view: 'emails.interview',
            with: [
                'application' => $application,
                'job' => $application->jobPost,
                'openUrl' => $this->audience === self::AUDIENCE_EMPLOYER
                    ? route('hr.lamaran.show', $application)
                    : route('employee.applications.show', $application),
            ],
        );
    }
}
