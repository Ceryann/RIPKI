<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HiringTransparencyTest extends TestCase
{
    use RefreshDatabase;

    private User $employer;

    private JobPost $job;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(Application::CV_DISK);
        $this->employer = User::factory()->create(['role' => 'employer']);
        $this->job = JobPost::create([
            'user_id' => $this->employer->id,
            'title' => 'Backend Developer',
            'company' => 'PT Contoh',
            'category' => 'tech',
            'location' => 'Jakarta',
            'salary' => 'Rp 8.000.000',
        ]);
    }

    public function test_owner_opening_cv_records_the_first_view_and_unlocks_status(): void
    {
        $application = $this->application();

        $this->actingAs($this->employer)
            ->patch(route('hr.pelamar.status', $application), ['status' => 'ditolak'])
            ->assertSessionHasErrors('status');
        $this->assertSame('baru', $application->fresh()->status);

        $this->actingAs($this->employer)->get(route('hr.pelamar.cv', $application))->assertOk();
        $firstView = $application->fresh()->viewed_at;
        $this->assertNotNull($firstView);

        $this->travel(1)->days();
        $this->actingAs($this->employer)->get(route('hr.pelamar.cv', $application))->assertOk();
        $this->assertTrue($firstView->equalTo($application->fresh()->viewed_at));

        $this->actingAs($this->employer)
            ->patch(route('hr.pelamar.status', $application), ['status' => 'diproses'])
            ->assertSessionHasNoErrors();
        $this->assertSame('diproses', $application->fresh()->status);
    }

    public function test_other_employer_cannot_see_open_or_update_an_application(): void
    {
        $application = $this->application();
        $other = User::factory()->create(['role' => 'employer']);

        $this->actingAs($other)->get(route('hr.pelamar'))->assertOk()->assertDontSee($application->email);
        $this->actingAs($other)->get(route('hr.pelamar.cv', $application))->assertForbidden();
        $this->actingAs($other)
            ->patch(route('hr.pelamar.status', $application), ['status' => 'ditolak'])
            ->assertForbidden();
        $this->assertNull($application->fresh()->viewed_at);
    }

    public function test_many_overdue_applications_block_posting_until_opened(): void
    {
        $applications = collect(range(1, 5))->map(fn () => $this->application());
        $this->travel(15)->days();

        $this->actingAs($this->employer)
            ->post(route('hr.pasang.store'), [])
            ->assertRedirect(route('hr.pasang'))
            ->assertSessionHasNoErrors();
        $this->actingAs($this->employer)->get(route('hr.pasang'))->assertSee('belum bisa memasang lowongan baru');

        $this->actingAs($this->employer)->get(route('hr.pelamar.cv', $applications->first()))->assertOk();

        // Tidak lagi diblokir: request kosong sekarang sampai ke validasi
        $this->actingAs($this->employer)
            ->post(route('hr.pasang.store'), [])
            ->assertSessionHasErrors('title');
    }

    public function test_job_is_hidden_after_reports_from_three_accounts_and_can_be_restored(): void
    {
        $seekers = User::factory()->count(3)->create(['role' => 'seeker']);
        $report = fn (User $seeker) => $this->actingAs($seeker)
            ->post(route('loker.report', $this->job), ['reason' => 'pungutan']);

        // Laporan ganda dari akun yang sama hanya dihitung sekali
        $report($seekers[0]);
        $report($seekers[0]);
        $report($seekers[1]);
        $this->assertFalse($this->job->isHidden());

        $report($seekers[2])->assertRedirect(route('loker'));
        $this->assertTrue($this->job->isHidden());

        $viewer = User::factory()->create(['role' => 'seeker']);
        $this->actingAs($viewer)->get(route('loker.show', $this->job))->assertNotFound();
        $this->actingAs($viewer)->post(route('loker.apply', $this->job))->assertSessionHas('apply_error');
        $this->assertSame(0, Application::count());

        $this->artisan('reports:review', ['--dismiss' => $this->job->id])->assertSuccessful();
        $this->actingAs($viewer)->get(route('loker.show', $this->job))->assertOk();
    }

    private function application(): Application
    {
        $seeker = User::factory()->create(['role' => 'seeker']);
        $path = 'cvs/'.$seeker->id.'.pdf';
        Storage::disk(Application::CV_DISK)->put($path, '%PDF-1.4');

        return Application::create([
            'job_post_id' => $this->job->id,
            'user_id' => $seeker->id,
            'name' => $seeker->name,
            'email' => $seeker->email,
            'phone' => '081234567890',
            'cv_path' => $path,
            'status' => 'baru',
        ]);
    }
}
