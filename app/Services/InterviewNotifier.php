<?php

namespace App\Services;

use App\Mail\InterviewNotificationMail;
use App\Models\Interview;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Antrekan email wawancara ke pelamar atau HR. Kegagalan antrean hanya dicatat,
 * tidak boleh menggagalkan aksi yang sedang dikerjakan pengguna.
 */
class InterviewNotifier
{
    public function notifyApplicant(Interview $interview, string $kind): void
    {
        $this->queue(
            $interview->application->email,
            new InterviewNotificationMail($interview, $kind, InterviewNotificationMail::AUDIENCE_APPLICANT),
        );
    }

    public function notifyEmployer(Interview $interview, string $kind): void
    {
        $this->queue(
            $interview->application->jobPost->employer?->email,
            new InterviewNotificationMail($interview, $kind, InterviewNotificationMail::AUDIENCE_EMPLOYER),
        );
    }

    private function queue(?string $email, InterviewNotificationMail $mail): void
    {
        if (blank($email)) {
            return;
        }

        try {
            Mail::to($email)->queue($mail);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
