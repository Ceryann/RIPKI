<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPost;
use App\Models\User;
use Database\Seeders\JobPostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IslandMapAndHrJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_loker_builds_island_map_tree_for_jobs_with_regions_and_marks_applied_jobs(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $seeker = User::factory()->create(['role' => 'seeker']);

        $jakartaJob = JobPost::create([
            'user_id' => $employer->id,
            'title' => 'Backend Engineer Jakarta',
            'company' => 'PT Nusantara Tech',
            'category' => 'profesional tech',
            'location' => 'Jakarta Selatan, DKI Jakarta',
            'island' => 'jawa',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Jenderal Sudirman Kav. 52, Jakarta Selatan',
            'salary' => 'Rp 15.000.000 - 20.000.000',
            'badge' => 'Profesional',
            'job_type' => 'Full-Time',
        ]);

        JobPost::create([
            'user_id' => $employer->id,
            'title' => 'Operations Lead Medan',
            'company' => 'PT Sumatera Logistik',
            'category' => 'profesional logistik',
            'location' => 'Medan, Sumatera Utara',
            'island' => 'sumatera',
            'province' => 'Sumatera Utara',
            'city' => 'Medan',
            'address' => 'Jl. Letjen Suprapto No. 12, Medan',
            'salary' => 'Rp 11.000.000 - 15.000.000',
            'badge' => 'Profesional',
            'job_type' => 'Full-Time',
        ]);

        // Lowongan lama tanpa data wilayah tidak ikut dihitung di peta pulau
        JobPost::create([
            'user_id' => $employer->id,
            'title' => 'Legacy Remote Role',
            'company' => 'PT Lama',
            'category' => 'remote tech',
            'location' => 'Remote',
            'salary' => 'Rp 10.000.000',
            'job_type' => 'Full-Time',
        ]);

        Application::create([
            'job_post_id' => $jakartaJob->id,
            'user_id' => $seeker->id,
            'name' => $seeker->name,
            'email' => $seeker->email,
            'phone' => '081234567890',
            'cv_path' => 'cvs/sample.pdf',
            'status' => 'baru',
        ]);

        $response = $this->actingAs($seeker)->get(route('loker'));

        $response->assertOk()
            ->assertSee('id="peta-pulau"', false)
            ->assertViewHas('mapTotal', 2);

        $mapData = $response->viewData('mapData');

        $this->assertSame(1, $mapData['jawa']['total']);
        $this->assertSame('DKI Jakarta', $mapData['jawa']['provinces'][0]['name']);
        $this->assertSame('Jakarta Selatan', $mapData['jawa']['provinces'][0]['cities'][0]['name']);
        $this->assertSame('Backend Engineer Jakarta', $mapData['jawa']['provinces'][0]['cities'][0]['jobs'][0]['title']);
        $this->assertTrue($mapData['jawa']['provinces'][0]['cities'][0]['jobs'][0]['applied']);

        $this->assertSame(1, $mapData['sumatera']['total']);
        $this->assertSame('Medan', $mapData['sumatera']['provinces'][0]['cities'][0]['name']);
        $this->assertFalse($mapData['sumatera']['provinces'][0]['cities'][0]['jobs'][0]['applied']);

        $this->assertSame(0, $mapData['papua']['total']);
        $this->assertSame([], $mapData['papua']['provinces']);
    }

    public function test_guest_and_seeker_cannot_access_hr_job_posting_endpoints(): void
    {
        $this->get(route('hr.pasang'))->assertRedirect(route('login', ['role' => 'employer']));
        $this->post(route('hr.pasang.store'), [])->assertRedirect(route('login', ['role' => 'employer']));

        $seeker = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($seeker)->get(route('hr.pasang'))->assertForbidden();
        $this->actingAs($seeker)->post(route('hr.pasang.store'), [])->assertForbidden();
    }

    public function test_employer_can_view_and_publish_job_with_region_fields_and_it_appears_on_island_map(): void
    {
        $employer = User::factory()->create([
            'name' => 'PT Energi Borneo',
            'role' => 'employer',
        ]);
        $seeker = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($employer)
            ->get(route('hr.pasang'))
            ->assertOk()
            ->assertViewHas('regions');

        $this->actingAs($employer)
            ->post(route('hr.pasang.store'), [
                'title' => 'Cloud Reliability Engineer',
                'job_type' => 'Full-Time',
                'work_mode' => 'Remote',
                'career_level' => 'freshgrad',
                'industry' => 'tech',
                'island' => 'kalimantan',
                'province' => 'Kalimantan Timur',
                'city' => 'Balikpapan',
                'address' => 'Kompleks Perkantoran Sudirman No. 88, Balikpapan',
                'salary' => 'Rp 12.000.000 - 16.000.000',
                'perk' => 'Asuransi Kesehatan Keluarga',
                'description' => 'Mengelola infrastruktur cloud dan otomasi deployment harian.',
                'requirements' => 'Minimal S1 Informatika dan menguasai Linux serta Docker.',
            ])
            ->assertRedirect(route('hr.pasang'))
            ->assertSessionHas('post_success', [
                'title' => 'Cloud Reliability Engineer',
                'place' => 'Balikpapan, Kalimantan Timur',
            ]);

        $job = JobPost::first();
        $this->assertNotNull($job);
        $this->assertSame($employer->id, $job->user_id);
        $this->assertSame('PT Energi Borneo', $job->company);
        $this->assertSame('freshgrad tech remote', $job->category);
        $this->assertSame('Balikpapan, Kalimantan Timur', $job->location);
        $this->assertSame('kalimantan', $job->island);
        $this->assertSame('Kalimantan Timur', $job->province);
        $this->assertSame('Balikpapan', $job->city);
        $this->assertSame('Kompleks Perkantoran Sudirman No. 88, Balikpapan', $job->address);
        $this->assertSame('Full-Time · Remote', $job->job_type);
        $this->assertSame('Fresh Graduate', $job->badge);
        $this->assertStringContainsString('Kualifikasi & Keahlian:', $job->description);

        $lokerResponse = $this->actingAs($seeker)->get(route('loker'));
        $lokerResponse->assertOk()->assertViewHas('mapTotal', 1);

        $mapData = $lokerResponse->viewData('mapData');
        $this->assertSame(1, $mapData['kalimantan']['total']);
        $this->assertSame('Cloud Reliability Engineer', $mapData['kalimantan']['provinces'][0]['cities'][0]['jobs'][0]['title']);
    }

    public function test_hr_job_posting_validates_required_fields_and_region_hierarchy(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);

        $this->actingAs($employer)
            ->post(route('hr.pasang.store'), [])
            ->assertSessionHasErrors([
                'title',
                'job_type',
                'work_mode',
                'career_level',
                'industry',
                'island',
                'province',
                'city',
                'address',
                'salary',
                'description',
            ]);

        $basePayload = [
            'title' => 'Frontend Developer',
            'job_type' => 'Full-Time',
            'work_mode' => 'Onsite',
            'career_level' => 'profesional',
            'industry' => 'tech',
            'island' => 'sumatera',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Jenderal Sudirman No. 10, Jakarta Selatan',
            'salary' => 'Rp 14.000.000',
            'description' => 'Membangun antarmuka pengguna responsif.',
        ];

        $this->actingAs($employer)
            ->post(route('hr.pasang.store'), $basePayload)
            ->assertSessionHasErrors([
                'province' => 'Provinsi tidak sesuai dengan pulau yang dipilih.',
            ]);

        $this->actingAs($employer)
            ->post(route('hr.pasang.store'), array_merge($basePayload, [
                'island' => 'jawa',
                'province' => 'DKI Jakarta',
                'city' => 'Surabaya',
            ]))
            ->assertSessionHasErrors([
                'city' => 'Kota tidak sesuai dengan provinsi yang dipilih.',
            ]);

        $this->actingAs($employer)
            ->post(route('hr.pasang.store'), array_merge($basePayload, [
                'island' => 'jawa',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'address' => 'Jl. A',
            ]))
            ->assertSessionHasErrors([
                'address' => 'Alamat terlalu pendek. Tulis nama jalan, nomor, atau nama gedung.',
            ]);

        $this->assertDatabaseCount('job_posts', 0);
    }

    public function test_job_post_seeder_populates_regional_jobs_idempotently(): void
    {
        $this->seed(JobPostSeeder::class);
        $this->seed(JobPostSeeder::class);

        $this->assertDatabaseCount('job_posts', 8);

        $islands = JobPost::query()
            ->whereNotNull('island')
            ->distinct()
            ->pluck('island')
            ->sort()
            ->values()
            ->all();

        $this->assertSame(['balinusa', 'jawa', 'kalimantan', 'sulawesi', 'sumatera'], $islands);
    }
}
