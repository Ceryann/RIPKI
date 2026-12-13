<?php

namespace Tests\Feature;

use App\Mail\InterviewNotificationMail;
use App\Models\Application;
use App\Models\ApplicationMessage;
use App\Models\Interview;
use App\Models\JobPost;
use App\Models\ReplyTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InteractionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function employer(): User
    {
        return User::factory()->create(['role' => 'employer']);
    }

    private function seeker(): User
    {
        return User::factory()->create(['role' => 'seeker']);
    }

    private function makeApplication(?User $employer = null, ?User $seeker = null): Application
    {
        $employer ??= $this->employer();
        $seeker ??= $this->seeker();

        $job = JobPost::create([
            'user_id' => $employer->id,
            'title' => 'Backend Engineer',
            'company' => $employer->name,
            'category' => 'profesional tech',
            'location' => 'Surabaya',
            'salary' => 'Negosiasi',
        ]);

        return Application::create([
            'job_post_id' => $job->id,
            'user_id' => $seeker->id,
            'name' => 'Budi Pelamar',
            'email' => 'budi@example.test',
            'phone' => '081234567890',
            'cv_path' => 'cvs/contoh.pdf',
            'status' => 'baru',
        ]);
    }

    private function makeInterview(Application $application, string $status, string $when = '+2 days'): Interview
    {
        return $application->interviews()->create([
            'scheduled_at' => now()->modify($when),
            'duration_minutes' => 60,
            'mode' => 'online',
            'location' => 'https://meet.example.test/abc',
            'status' => $status,
        ]);
    }

    public function test_hr_can_propose_interview_and_applicant_is_notified(): void
    {
        Mail::fake();
        $employer = $this->employer();
        $application = $this->makeApplication($employer);

        $this->actingAs($employer)
            ->post(route('hr.wawancara.store', $application), [
                'scheduled_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'duration_minutes' => 60,
                'mode' => 'online',
                'location' => 'https://meet.example.test/abc',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('interviews', [
            'application_id' => $application->id,
            'status' => Interview::STATUS_PROPOSED,
        ]);
        $this->assertSame('wawancara', $application->fresh()->status);
        Mail::assertQueued(
            InterviewNotificationMail::class,
            fn (InterviewNotificationMail $mail) => $mail->hasTo('budi@example.test')
                && $mail->kind === InterviewNotificationMail::KIND_PROPOSED,
        );
    }

    public function test_second_active_interview_is_rejected_and_past_dates_are_invalid(): void
    {
        $employer = $this->employer();
        $application = $this->makeApplication($employer);
        $this->makeInterview($application, Interview::STATUS_PROPOSED);

        $this->actingAs($employer)
            ->post(route('hr.wawancara.store', $application), [
                'scheduled_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
                'duration_minutes' => 60,
                'mode' => 'online',
                'location' => 'https://meet.example.test/baru',
            ])
            ->assertSessionHasErrors('scheduled_at');

        $this->assertSame(1, $application->interviews()->count());

        $other = $this->makeApplication();
        $this->actingAs($other->jobPost->employer)
            ->post(route('hr.wawancara.store', $other), [
                'scheduled_at' => now()->subDay()->format('Y-m-d\TH:i'),
                'duration_minutes' => 60,
                'mode' => 'online',
                'location' => 'https://meet.example.test/lama',
            ])
            ->assertSessionHasErrors('scheduled_at');
    }

    public function test_hr_cannot_manage_another_employers_application(): void
    {
        $application = $this->makeApplication();
        $outsider = $this->employer();

        $this->actingAs($outsider)->get(route('hr.lamaran.show', $application))->assertForbidden();
        $this->actingAs($outsider)->get(route('hr.lamaran.cv', $application))->assertForbidden();
        $this->actingAs($outsider)
            ->patch(route('hr.lamaran.status', $application), ['status' => 'diterima'])
            ->assertForbidden();
        $this->actingAs($outsider)
            ->post(route('hr.wawancara.store', $application), [])
            ->assertForbidden();
    }

    public function test_hr_can_change_status_and_list_only_their_own_applicants(): void
    {
        $employer = $this->employer();
        $mine = $this->makeApplication($employer);
        $theirs = $this->makeApplication();
        $theirs->update(['name' => 'Pelamar Orang Lain']);

        $this->actingAs($employer)
            ->patch(route('hr.lamaran.status', $mine), ['status' => 'diproses'])
            ->assertRedirect();
        $this->assertSame('diproses', $mine->fresh()->status);

        $this->actingAs($employer)
            ->get(route('hr.lamaran.index'))
            ->assertOk()
            ->assertSee('Budi Pelamar')
            ->assertDontSee('Pelamar Orang Lain');
    }

    public function test_applicant_can_confirm_interview_and_hr_is_notified(): void
    {
        Mail::fake();
        $seeker = $this->seeker();
        $application = $this->makeApplication(null, $seeker);
        $interview = $this->makeInterview($application, Interview::STATUS_PROPOSED);

        $this->actingAs($this->seeker())
            ->post(route('employee.interviews.confirm', $interview))
            ->assertForbidden();

        $this->actingAs($seeker)
            ->post(route('employee.interviews.confirm', $interview), ['response_note' => 'Siap hadir.'])
            ->assertRedirect();

        $this->assertSame(Interview::STATUS_CONFIRMED, $interview->fresh()->status);
        Mail::assertQueued(
            InterviewNotificationMail::class,
            fn (InterviewNotificationMail $mail) => $mail->kind === InterviewNotificationMail::KIND_CONFIRMED,
        );

        // Sudah dijawab: tidak bisa dijawab dua kali.
        $this->actingAs($seeker)
            ->post(route('employee.interviews.decline', $interview))
            ->assertSessionHasErrors('interview');
    }

    public function test_applicant_can_decline_interview(): void
    {
        Mail::fake();
        $seeker = $this->seeker();
        $interview = $this->makeInterview($this->makeApplication(null, $seeker), Interview::STATUS_PROPOSED);

        $this->actingAs($seeker)
            ->post(route('employee.interviews.decline', $interview), ['response_note' => 'Bentrok jadwal.'])
            ->assertRedirect();

        $this->assertDatabaseHas('interviews', [
            'id' => $interview->id,
            'status' => Interview::STATUS_DECLINED,
            'response_note' => 'Bentrok jadwal.',
        ]);
    }

    public function test_messages_are_shared_between_hr_and_applicant_only(): void
    {
        $employer = $this->employer();
        $seeker = $this->seeker();
        $application = $this->makeApplication($employer, $seeker);

        $this->actingAs($seeker)
            ->post(route('messages.store', $application), ['body' => 'Halo, terima kasih sudah memproses.'])
            ->assertRedirect();

        $this->assertDatabaseHas('application_messages', [
            'application_id' => $application->id,
            'sender_role' => ApplicationMessage::ROLE_SEEKER,
        ]);

        // HR membuka halaman lamaran: pesan pelamar ditandai terbaca.
        $this->actingAs($employer)->get(route('hr.lamaran.show', $application))->assertOk();
        $this->assertNotNull(ApplicationMessage::first()->read_at);

        $this->actingAs($employer)
            ->post(route('messages.store', $application), ['body' => 'Kami jadwalkan wawancara minggu depan.'])
            ->assertRedirect();

        $this->actingAs($seeker)
            ->getJson(route('messages.index', ['application' => $application, 'after' => 0]))
            ->assertOk()
            ->assertJsonCount(2, 'messages')
            ->assertJsonPath('messages.1.mine', false);

        $outsider = $this->seeker();
        $this->actingAs($outsider)->getJson(route('messages.index', $application))->assertForbidden();
        $this->actingAs($outsider)->post(route('messages.store', $application), ['body' => 'Halo'])->assertForbidden();
        $this->actingAs($outsider)->get(route('employee.applications.show', $application))->assertForbidden();
    }

    public function test_applicant_detail_page_shows_interview_and_thread(): void
    {
        $seeker = $this->seeker();
        $application = $this->makeApplication(null, $seeker);
        $this->makeInterview($application, Interview::STATUS_PROPOSED);

        $this->actingAs($seeker)
            ->get(route('employee.applications.show', $application))
            ->assertOk()
            ->assertSee('Konfirmasi hadir')
            ->assertSee('Backend Engineer');
    }

    public function test_empty_message_is_rejected(): void
    {
        $seeker = $this->seeker();
        $application = $this->makeApplication(null, $seeker);

        $this->actingAs($seeker)
            ->post(route('messages.store', $application), ['body' => ''])
            ->assertSessionHasErrors('body');
    }

    public function test_reminder_command_queues_mails_once_for_confirmed_interviews(): void
    {
        Mail::fake();
        $application = $this->makeApplication();
        $soon = $this->makeInterview($application, Interview::STATUS_CONFIRMED, '+3 hours');

        $this->artisan('interviews:remind')->assertSuccessful();
        $this->artisan('interviews:remind')->assertSuccessful();

        Mail::assertQueued(InterviewNotificationMail::class, 2);
        $this->assertNotNull($soon->fresh()->reminder_sent_at);
    }

    public function test_reminder_command_ignores_unconfirmed_and_far_interviews(): void
    {
        Mail::fake();
        $this->makeInterview($this->makeApplication(), Interview::STATUS_PROPOSED, '+3 hours');
        $this->makeInterview($this->makeApplication(), Interview::STATUS_CONFIRMED, '+5 days');

        $this->artisan('interviews:remind')->assertSuccessful();

        Mail::assertNothingQueued();
    }

    public function test_hr_manages_own_reply_templates_and_sees_defaults_on_application_page(): void
    {
        $employer = $this->employer();
        $application = $this->makeApplication($employer);

        $this->actingAs($employer)
            ->post(route('hr.templates.store'), [
                'name' => 'Terima kasih singkat',
                'type' => 'umum',
                'body' => 'Halo {nama}, terima kasih sudah melamar {posisi}.',
            ])
            ->assertRedirect(route('hr.templates.index'));

        $template = ReplyTemplate::firstOrFail();

        $this->actingAs($employer)
            ->get(route('hr.lamaran.show', $application))
            ->assertOk()
            ->assertSee('Undang wawancara')
            ->assertSee('Terima kasih singkat')
            ->assertSee('Halo Budi Pelamar, terima kasih sudah melamar Backend Engineer.');

        $other = $this->employer();
        $this->actingAs($other)->patch(route('hr.templates.update', $template), [
            'name' => 'Diubah', 'type' => 'umum', 'body' => 'x',
        ])->assertForbidden();
        $this->actingAs($other)->delete(route('hr.templates.destroy', $template))->assertForbidden();

        $this->actingAs($employer)->delete(route('hr.templates.destroy', $template))->assertRedirect();
        $this->assertDatabaseCount('reply_templates', 0);
    }
}
