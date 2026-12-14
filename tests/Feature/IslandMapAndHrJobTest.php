<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPost;
use App\Models\User;
use Database\Seeders\JobPostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IslandMapAndHrJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_loker_builds_island_map_jobs_for_jobs_with_regions_and_marks_applied_jobs(): void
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
            'latitude' => -6.225,
            'longitude' => 106.8095,
            'salary' => 'Rp 15.000.000 - 20.000.000',
            'badge' => 'Profesional',
            'job_type' => 'Full-Time',
        ]);

        // Lowongan tanpa titik koordinat tetap tampil memakai perkiraan pusat kota
        $medanJob = JobPost::create([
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

        // Lowongan lama tanpa data wilayah tidak ikut dihitung di peta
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
            ->assertSee('id="peta-lowongan"', false)
            ->assertViewHas('mapVersion')
            ->assertViewHas('mapJobs');

        $mapJobs = collect($response->viewData('mapJobs'));
        $this->assertCount(2, $mapJobs);

        $jakartaItem = $mapJobs->firstWhere('id', $jakartaJob->id);
        $this->assertNotNull($jakartaItem);
        $this->assertSame('jawa', $jakartaItem['island']);
        $this->assertSame('DKI Jakarta', $jakartaItem['province']);
        $this->assertSame('Jakarta Selatan', $jakartaItem['city']);
        $this->assertSame(-6.225, $jakartaItem['lat']);
        $this->assertSame(106.8095, $jakartaItem['lng']);
        $this->assertFalse($jakartaItem['approx']);
        $this->assertTrue($jakartaItem['applied']);

        $medanItem = $mapJobs->firstWhere('id', $medanJob->id);
        $this->assertNotNull($medanItem);
        $this->assertTrue($medanItem['approx']);
        $this->assertFalse($medanItem['applied']);
        $this->assertEqualsWithDelta(3.5952, $medanItem['lat'], 0.05);
        $this->assertEqualsWithDelta(98.6722, $medanItem['lng'], 0.05);
    }

    public function test_loker_map_data_endpoint_enforces_authorization_and_updates_version(): void
    {
        $this->get(route('loker.map'))->assertRedirect(route('login'));

        $employer = User::factory()->create(['role' => 'employer']);
        $seeker = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($employer)->get(route('loker.map'))->assertForbidden();

        $firstResponse = $this->actingAs($seeker)->getJson(route('loker.map'));
        $firstResponse->assertOk()
            ->assertJsonStructure(['version', 'generated_at', 'jobs'])
            ->assertJsonCount(0, 'jobs');
        $this->assertStringContainsString('no-store', (string) $firstResponse->headers->get('Cache-Control'));

        $firstVersion = $firstResponse->json('version');

        JobPost::create([
            'user_id' => $employer->id,
            'title' => 'Data Engineer Surabaya',
            'company' => 'PT Jatim Digital',
            'category' => 'profesional tech',
            'location' => 'Surabaya, Jawa Timur',
            'island' => 'jawa',
            'province' => 'Jawa Timur',
            'city' => 'Surabaya',
            'address' => 'Jl. Basuki Rahmat No. 5, Surabaya',
            'latitude' => -7.265,
            'longitude' => 112.741,
            'salary' => 'Rp 14.000.000',
            'job_type' => 'Full-Time',
        ]);

        $secondResponse = $this->actingAs($seeker)->getJson(route('loker.map'));
        $secondResponse->assertOk()
            ->assertJsonCount(1, 'jobs')
            ->assertJsonPath('jobs.0.title', 'Data Engineer Surabaya')
            ->assertJsonPath('jobs.0.approx', false);

        $this->assertNotSame($firstVersion, $secondResponse->json('version'));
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
                'latitude' => -1.2412,
                'longitude' => 116.8581,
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
        $this->assertSame(-1.2412, $job->latitude);
        $this->assertSame(116.8581, $job->longitude);
        $this->assertSame('Full-Time · Remote', $job->job_type);
        $this->assertSame('Fresh Graduate', $job->badge);
        $this->assertStringContainsString('Kualifikasi & Keahlian:', $job->description);

        $lokerResponse = $this->actingAs($seeker)->get(route('loker'));
        $lokerResponse->assertOk()->assertViewHas('mapJobs');

        $mapJobs = $lokerResponse->viewData('mapJobs');
        $this->assertCount(1, $mapJobs);
        $this->assertSame('Cloud Reliability Engineer', $mapJobs[0]['title']);
        $this->assertFalse($mapJobs[0]['approx']);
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
                'latitude',
                'longitude',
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
            'latitude' => -6.225,
            'longitude' => 106.8095,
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

        $this->actingAs($employer)
            ->post(route('hr.pasang.store'), array_merge($basePayload, [
                'island' => 'jawa',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'latitude' => 15.0,
                'longitude' => 200.0,
            ]))
            ->assertSessionHasErrors([
                'latitude' => 'Titik lokasi berada di luar wilayah Indonesia.',
                'longitude' => 'Titik lokasi berada di luar wilayah Indonesia.',
            ]);

        // Koordinat Surabaya tidak boleh dipakai untuk lowongan di Jakarta Selatan (> 120 km)
        $this->actingAs($employer)
            ->post(route('hr.pasang.store'), array_merge($basePayload, [
                'island' => 'jawa',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'latitude' => -7.2575,
                'longitude' => 112.7521,
            ]))
            ->assertSessionHasErrors('latitude');

        $this->assertDatabaseCount('job_posts', 0);
    }

    public function test_job_post_seeder_populates_regional_jobs_idempotently(): void
    {
        $this->seed(JobPostSeeder::class);
        $this->seed(JobPostSeeder::class);

        $this->assertDatabaseCount('job_posts', 25);

        $islands = JobPost::query()
            ->whereNotNull('island')
            ->distinct()
            ->pluck('island')
            ->sort()
            ->values()
            ->all();

        $this->assertSame(['jawa', 'sumatera'], $islands);
        $this->assertSame(21, JobPost::query()->whereNotNull('island')->whereNotNull('province')->whereNotNull('city')->count());
        $this->assertSame(4, JobPost::query()->whereNull('island')->count());
    }

    public function test_employer_can_publish_job_with_cover_image_and_apply_url_and_syncs_with_loker(): void
    {
        Storage::fake(JobPost::IMAGE_DISK);

        $employer = User::factory()->create([
            'name' => 'PT Karya Nusantara',
            'role' => 'employer',
        ]);
        $seeker = User::factory()->create(['role' => 'seeker']);

        $basePayload = [
            'title' => 'Product Manager',
            'job_type' => 'Full-Time',
            'work_mode' => 'Hybrid',
            'career_level' => 'profesional',
            'industry' => 'tech',
            'island' => 'jawa',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Jenderal Sudirman Kav. 52, Jakarta Selatan',
            'latitude' => -6.225,
            'longitude' => 106.8095,
            'salary' => 'Rp 18.000.000 - 25.000.000',
            'description' => 'Memimpin roadmap produk digital perusahaan.',
        ];

        // URL tidak valid ditolak
        $this->actingAs($employer)
            ->post(route('hr.pasang.store'), $basePayload + [
                'apply_url' => 'javascript:alert(1)',
                'image_url' => 'not-a-url',
            ])
            ->assertSessionHasErrors(['apply_url', 'image_url']);

        // Unggah gambar + link karier resmi
        $imageFile = UploadedFile::fake()->image('poster.jpg', 800, 450);

        $this->actingAs($employer)
            ->post(route('hr.pasang.store'), $basePayload + [
                'image' => $imageFile,
                'apply_url' => 'https://karir.karyanusantara.co.id/product-manager',
            ])
            ->assertRedirect(route('hr.pasang'))
            ->assertSessionHas('post_success');

        $job = JobPost::firstOrFail();
        $rawPath = $job->getRawOriginal('image_url');
        $this->assertIsString($rawPath);
        $this->assertStringStartsWith(JobPost::IMAGE_DIR.'/', $rawPath);
        Storage::disk(JobPost::IMAGE_DISK)->assertExists($rawPath);
        $this->assertSame('https://karir.karyanusantara.co.id/product-manager', $job->apply_url);

        // Endpoint gambar sampul bisa diakses
        $this->get($job->image_url)->assertOk();

        // Sinkron tampil di Bursa Lowongan & Detail Lowongan
        $this->actingAs($seeker)
            ->get(route('loker'))
            ->assertOk()
            ->assertSee($job->image_url, false);

        $this->actingAs($seeker)
            ->get(route('loker.show', $job))
            ->assertOk()
            ->assertSee('https://karir.karyanusantara.co.id/product-manager', false)
            ->assertSee('Buka Situs Karier Resmi');

        // Menghapus lowongan ikut membersihkan file gambar sampul
        $job->delete();
        Storage::disk(JobPost::IMAGE_DISK)->assertMissing($rawPath);
    }
}
