<?php

namespace Tests\Feature;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class JobRegionResolverTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string, string, string}>
     */
    public static function locations(): array
    {
        return [
            'kota biasa' => ['Surabaya', 'jawa', 'Jawa Timur', 'Surabaya'],
            'kota dengan provinsi' => ['Medan, Sumatera Utara', 'sumatera', 'Sumatera Utara', 'Medan'],
            'nama terpanjang menang' => ['Tangerang Selatan', 'jawa', 'Banten', 'Tangerang Selatan'],
            'Jakarta tanpa arah' => ['Jakarta (Penempatan Seluruh Indonesia)', 'jawa', 'DKI Jakarta', 'Jakarta Pusat'],
            'kota dengan keterangan' => ['Bandung / WFH', 'jawa', 'Jawa Barat', 'Bandung'],
        ];
    }

    #[DataProvider('locations')]
    public function test_saving_job_fills_region_from_location_text(string $location, string $island, string $province, string $city): void
    {
        $job = $this->makeJob(['location' => $location]);

        $this->assertSame($island, $job->island);
        $this->assertSame($province, $job->province);
        $this->assertSame($city, $job->city);
    }

    public function test_job_with_known_city_but_no_region_columns_appears_on_map_data(): void
    {
        $seeker = User::factory()->create(['role' => 'seeker']);
        $job = $this->makeJob(['title' => 'Admin Gudang', 'location' => 'Surabaya']);

        $this->actingAs($seeker)
            ->getJson(route('loker.map'))
            ->assertOk()
            ->assertJsonCount(1, 'jobs')
            ->assertJsonPath('jobs.0.id', $job->id)
            ->assertJsonPath('jobs.0.city', 'Surabaya')
            ->assertJsonPath('jobs.0.approx', true);
    }

    public function test_job_without_work_location_stays_off_the_map(): void
    {
        $seeker = User::factory()->create(['role' => 'seeker']);
        $job = $this->makeJob(['location' => 'Remote (Seluruh Indonesia)']);

        $this->assertNull($job->island);
        $this->assertNull($job->city);

        $this->actingAs($seeker)
            ->getJson(route('loker.map'))
            ->assertOk()
            ->assertJsonCount(0, 'jobs');
    }

    public function test_region_already_chosen_by_hr_is_not_overwritten(): void
    {
        $job = $this->makeJob([
            'location' => 'Surabaya',
            'island' => 'kalimantan',
            'province' => 'Kalimantan Timur',
            'city' => 'Balikpapan',
        ]);

        $this->assertSame('Balikpapan', $job->fresh()->city);
    }

    public function test_map_version_changes_when_a_job_with_location_is_added(): void
    {
        $seeker = User::factory()->create(['role' => 'seeker']);

        $before = $this->actingAs($seeker)->getJson(route('loker.map'))->json('version');
        $this->makeJob(['location' => 'Bandung']);
        $after = $this->actingAs($seeker)->getJson(route('loker.map'))->json('version');

        $this->assertNotSame($before, $after);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function makeJob(array $attributes): JobPost
    {
        $employer = User::factory()->create(['role' => 'employer']);

        return JobPost::create($attributes + [
            'user_id' => $employer->id,
            'title' => 'Staf Operasional',
            'company' => 'PT Contoh',
            'category' => 'profesional',
            'location' => 'Surabaya',
            'salary' => 'Rp 6.000.000',
        ]);
    }
}
