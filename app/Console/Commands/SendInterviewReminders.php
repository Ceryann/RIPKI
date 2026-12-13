<?php

namespace App\Console\Commands;

use App\Mail\InterviewNotificationMail;
use App\Models\Interview;
use App\Services\InterviewNotifier;
use Illuminate\Console\Command;

class SendInterviewReminders extends Command
{
    protected $signature = 'interviews:remind {--hours=24 : Kirim pengingat untuk wawancara dalam rentang jam ini}';

    protected $description = 'Antrekan email pengingat untuk wawancara terkonfirmasi yang akan datang.';

    public function handle(InterviewNotifier $notifier): int
    {
        $hours = max(1, (int) $this->option('hours'));
        $sent = 0;

        // chunkById (bukan each): reminder_sent_at diubah selagi iterasi, jadi himpunan hasil ikut berubah.
        Interview::query()
            ->where('status', Interview::STATUS_CONFIRMED)
            ->whereNull('reminder_sent_at')
            ->whereBetween('scheduled_at', [now(), now()->addHours($hours)])
            ->with('application.jobPost.employer')
            ->chunkById(100, function ($interviews) use ($notifier, &$sent) {
                foreach ($interviews as $interview) {
                    $notifier->notifyApplicant($interview, InterviewNotificationMail::KIND_REMINDER);
                    $notifier->notifyEmployer($interview, InterviewNotificationMail::KIND_REMINDER);

                    $interview->forceFill(['reminder_sent_at' => now()])->save();
                    $sent++;
                }
            });

        $this->info("{$sent} pengingat wawancara diantrekan.");

        return self::SUCCESS;
    }
}
