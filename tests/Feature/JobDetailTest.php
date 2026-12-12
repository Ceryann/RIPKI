<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CvProfile;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_and_employer_is_redirected_to_hr_dashboard(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $job = $this->makeJob($employer);

        $this->get(route('loker.show', $job))
            ->assertRedirect(route('login'));

        $this->actingAs($employer)
            ->get(route('loker.show', $job))
            ->assertRedirect(route('hr.dashboard'));
    }

    public function test_seeker_can_view_job_detail_with_structured_fields_and_related_jobs(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $seeker = User::factory()->create(['role' => 'seeker']);

        $job = $this->makeJob($employer, [
            'title' => 'Plant Manager AF',
            'company' => 'PT Japfa Comfeed Indonesia Tbk',
            'category' => 'profesional fmcg',
            'location' => 'Medan',
            'education' => 'S1 Teknik Industri',
            'experience' => 'Min. 3 tahun',
            'responsibilities' => ['Mengelola target produksi harian.'],
            'requirements' => ['Minimal S1 Teknik Industri.'],
            'benefits' => ['Asuransi kesehatan keluarga.'],
            'apply_url' => 'https://www.japfacomfeed.co.id/karir',
            'apply_note' => 'Daftar melalui situs karier resmi.',
        ]);

        $related = $this->makeJob($employer, [
            'title' => 'Supply Chain Lead',
            'category' => 'profesional logistik',
            'location' => 'Surabaya',
        ]);

        $unrelated = $this->makeJob($employer, [
            'title' => 'UI Designer Intern',
            'category' => 'freshgrad tech',
            'location' => 'Bandung',
        ]);

        $response = $this->actingAs($seeker)->get(route('loker.show', $job));

        $response->assertOk()
            ->assertSee('Plant Manager AF')
            ->assertSee('S1 Teknik Industri')
            ->assertSee('Min. 3 tahun')
            ->assertSee('Mengelola target produksi harian.')
            ->assertSee('Minimal S1 Teknik Industri.')
            ->assertSee('Asuransi kesehatan keluarga.')
            ->assertSee('https://www.japfacomfeed.co.id/karir')
            ->assertSee('Daftar melalui situs karier resmi.')
            ->assertSee('Supply Chain Lead')
            ->assertDontSee('UI Designer Intern');
    }

    public function test_job_detail_shows_applied_status_and_ats_cv_option_when_applicable(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $seeker = User::factory()->create(['role' => 'seeker']);
        $job = $this->makeJob($employer, ['location' => 'Jakarta Selatan']);

        CvProfile::create([
            'user_id' => $seeker->id,
            'data' => [
                'lang' => 'id',
                'name' => $seeker->name,
                'email' => $seeker->email,
                'phone' => '081234567890',
                'headline' => 'Backend Engineer',
                'skills' => 'PHP, Laravel',
                'experiences' => [],
                'educations' => [],
            ],
        ]);

        $this->actingAs($seeker)
            ->get(route('loker.show', $job))
            ->assertOk()
            ->assertSee('Lamar Lowongan Ini')
            ->assertSee('Gunakan CV ATS Tersimpan');

        Application::create([
            'job_post_id' => $job->id,
            'user_id' => $seeker->id,
            'name' => $seeker->name,
            'email' => $seeker->email,
            'phone' => '081234567890',
            'cv_path' => 'cvs/sample.pdf',
            'status' => 'baru',
        ]);

        $this->actingAs($seeker)
            ->get(route('loker.show', $job))
            ->assertOk()
            ->assertSee('Sudah Dilamar');
    }

    public function test_loker_list_and_map_data_link_to_job_detail_page(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $seeker = User::factory()->create(['role' => 'seeker']);
        $job = $this->makeJob($employer, ['location' => 'Bandung']);

        $detailUrl = route('loker.show', $job);

        $this->actingAs($seeker)
            ->get(route('loker'))
            ->assertOk()
            ->assertSee($detailUrl, false);

        $this->actingAs($seeker)
            ->getJson(route('loker.map'))
            ->assertOk()
            ->assertJsonPath('jobs.0.url', $detailUrl);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function makeJob(User $employer, array $attributes = []): JobPost
    {
        return JobPost::create($attributes + [
            'user_id' => $employer->id,
            'title' => 'Backend Engineer',
            'company' => 'PT Nusantara Tech',
            'category' => 'profesional tech',
            'location' => 'Jakarta',
            'salary' => 'Rp 10.000.000',
            'job_type' => 'Full-Time',
            'description' => 'Membangun layanan backend.',
        ]);
    }
}
