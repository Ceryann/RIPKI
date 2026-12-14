<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CvProfile;
use App\Models\EmployeeProfile;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CvBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_employer_cannot_access_cv_builder_endpoints(): void
    {
        $this->get(route('employee.cv.builder'))->assertRedirect(route('login'));
        $this->post(route('employee.cv.save'), [])->assertRedirect(route('login'));
        $this->post(route('employee.cv.import-profile'))->assertRedirect(route('login'));
        $this->post(route('employee.cv.pdf'), [])->assertRedirect(route('login'));

        $employer = User::factory()->create(['role' => 'employer']);

        $this->actingAs($employer)->get(route('employee.cv.builder'))->assertForbidden();
        $this->actingAs($employer)->post(route('employee.cv.save'), [])->assertForbidden();
        $this->actingAs($employer)->post(route('employee.cv.import-profile'))->assertForbidden();
        $this->actingAs($employer)->post(route('employee.cv.pdf'), [])->assertForbidden();
    }

    public function test_seeker_can_view_and_save_cv_profile_with_empty_rows_filtered(): void
    {
        $seeker = User::factory()->member()->create([
            'name' => 'Rina Kartika',
            'email' => 'rina@example.com',
            'role' => 'seeker',
        ]);

        $this->actingAs($seeker)
            ->get(route('employee.cv.builder'))
            ->assertOk()
            ->assertSee('Rina Kartika')
            ->assertSee('rina@example.com');

        $this->actingAs($seeker)
            ->post(route('employee.cv.save'), [
                'lang' => 'id',
                'name' => 'Rina Kartika',
                'headline' => 'Backend Laravel Developer',
                'email' => 'rina@example.com',
                'phone' => '081234567890',
                'city' => 'Surabaya, Jawa Timur',
                'linkedin' => 'linkedin.com/in/rinakartika',
                'summary' => 'Berpengalaman membangun API dan aplikasi web Laravel.',
                'skills' => 'Laravel, PHP, MySQL, Git',
                'languages' => 'Indonesia (Native), Inggris (Menengah)',
                'certifications' => "Belajar Laravel - Dicoding (2025)\n",
                'experiences' => [
                    [
                        'title' => 'Web Developer Intern',
                        'company' => 'PT Teknologi Maju',
                        'location' => 'Surabaya',
                        'start' => 'Jan 2025',
                        'end' => '',
                        'bullets' => "- Membangun portal rekrutmen\n- Mempercepat query 40%",
                    ],
                    [
                        'title' => '',
                        'company' => '',
                        'location' => 'Jakarta',
                        'start' => '',
                        'end' => '',
                        'bullets' => '',
                    ],
                ],
                'educations' => [
                    [
                        'degree' => 'S1 Teknik Informatika',
                        'school' => 'Universitas Negeri Surabaya',
                        'start' => '2022',
                        'end' => '2026',
                        'gpa' => '3.85 / 4.00',
                    ],
                    [
                        'degree' => '',
                        'school' => '',
                    ],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('cv_status');

        $profile = CvProfile::where('user_id', $seeker->id)->first();
        $this->assertNotNull($profile);
        $this->assertSame('Backend Laravel Developer', $profile->data['headline']);
        $this->assertCount(1, $profile->data['experiences']);
        $this->assertCount(1, $profile->data['educations']);

        $this->actingAs($seeker)
            ->get(route('employee.cv.builder'))
            ->assertOk()
            ->assertSee('Backend Laravel Developer')
            ->assertSee('CV ATS tersimpan');
    }

    public function test_cv_builder_validates_required_fields_and_language(): void
    {
        $seeker = User::factory()->member()->create(['role' => 'seeker']);

        $this->actingAs($seeker)
            ->post(route('employee.cv.save'), [
                'lang' => 'fr',
            ])
            ->assertSessionHasErrors([
                'name' => 'Nama lengkap wajib diisi.',
                'email' => 'Email aktif wajib diisi.',
                'phone' => 'Nomor HP / WhatsApp wajib diisi.',
                'lang' => 'Bahasa CV harus Indonesia atau English.',
            ]);

        $this->assertDatabaseCount('cv_profiles', 0);
    }

    public function test_seeker_can_stream_and_download_ats_pdf_and_auto_save_profile(): void
    {
        $seeker = User::factory()->member()->create(['role' => 'employee']);

        $payload = [
            'lang' => 'en',
            'name' => 'Budi Santoso',
            'headline' => 'Fullstack Engineer',
            'email' => 'budi@example.com',
            'phone' => '081299998888',
            'city' => 'Bandung',
            'summary' => 'Software engineer focused on reliable web applications.',
            'skills' => 'PHP, Laravel, PostgreSQL',
            'experiences' => [
                [
                    'title' => 'Software Engineer',
                    'company' => 'PT Karya Digital',
                    'location' => 'Bandung',
                    'start' => 'Feb 2024',
                    'end' => '',
                    'bullets' => 'Built REST APIs for job portal',
                ],
            ],
            'educations' => [
                [
                    'degree' => 'B.Sc. Computer Science',
                    'school' => 'Institut Teknologi Bandung',
                    'start' => '2020',
                    'end' => '2024',
                    'gpa' => '3.75',
                ],
            ],
        ];

        $streamResponse = $this->actingAs($seeker)
            ->post(route('employee.cv.pdf'), $payload);

        $streamResponse->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', (string) $streamResponse->getContent());
        $this->assertDatabaseHas('cv_profiles', ['user_id' => $seeker->id]);

        $downloadResponse = $this->actingAs($seeker)
            ->post(route('employee.cv.pdf'), $payload + ['download' => '1']);

        $downloadResponse->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('attachment', (string) $downloadResponse->headers->get('content-disposition'));
        $this->assertStringContainsString('CV-budi-santoso.pdf', (string) $downloadResponse->headers->get('content-disposition'));
    }

    public function test_seeker_can_apply_to_job_directly_using_saved_ats_cv(): void
    {
        Storage::fake('local');

        $employer = User::factory()->create(['role' => 'employer']);
        $seeker = User::factory()->member()->create(['role' => 'seeker']);

        $jobPost = JobPost::create([
            'user_id' => $employer->id,
            'title' => 'Laravel Backend Developer',
            'company' => 'PT Nusantara Digital',
            'category' => 'profesional tech',
            'location' => 'Jakarta Selatan, DKI Jakarta',
            'island' => 'jawa',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Sudirman Kav. 10, Jakarta Selatan',
            'salary' => 'Rp 14.000.000',
        ]);

        // Tanpa CV ATS tersimpan, memilih cv_source=ats ditolak
        $this->actingAs($seeker)
            ->post(route('loker.apply', $jobPost), [
                'consent' => '1',
                'name' => $seeker->name,
                'email' => $seeker->email,
                'phone' => '081234567890',
                'cv_source' => 'ats',
            ])
            ->assertSessionHasErrors('cv');

        CvProfile::create([
            'user_id' => $seeker->id,
            'data' => [
                'lang' => 'id',
                'name' => $seeker->name,
                'email' => $seeker->email,
                'phone' => '081234567890',
                'headline' => 'Laravel Developer',
                'skills' => 'Laravel, PHP, MySQL',
                'experiences' => [],
                'educations' => [],
            ],
        ]);

        $this->actingAs($seeker)
            ->get(route('loker'))
            ->assertOk()
            ->assertSee('Gunakan CV ATS Tersimpan');

        $this->actingAs($seeker)
            ->post(route('loker.apply', $jobPost), [
                'consent' => '1',
                'name' => $seeker->name,
                'email' => $seeker->email,
                'phone' => '081234567890',
                'cv_source' => 'ats',
            ])
            ->assertRedirect(route('loker'))
            ->assertSessionHas('apply_success');

        $application = Application::first();
        $this->assertNotNull($application);
        Storage::disk('local')->assertExists($application->cv_path);
        $this->assertStringStartsWith('%PDF-', (string) Storage::disk('local')->get($application->cv_path));

        $this->actingAs($seeker)
            ->get(route('employee.applications.cv', $application))
            ->assertOk();
    }

    public function test_seeker_can_import_employee_profile_data_into_cv_builder_form(): void
    {
        $seeker = User::factory()->member()->create([
            'name' => 'Dina Pratama',
            'email' => 'dina@example.com',
            'role' => 'seeker',
        ]);

        // Belum ada data profil -> tolak dengan pesan error
        $this->actingAs($seeker)
            ->post(route('employee.cv.import-profile'))
            ->assertRedirect(route('employee.cv.builder'))
            ->assertSessionHas('cv_import_error');

        // Simpan CV sebelumnya untuk memastikan field khusus CV (phone, city) tetap dipertahankan
        CvProfile::create([
            'user_id' => $seeker->id,
            'data' => [
                'lang' => 'id',
                'name' => 'Dina Lama',
                'email' => 'dina@example.com',
                'phone' => '081234567890',
                'city' => 'Yogyakarta',
                'linkedin' => 'linkedin.com/in/dinapratama',
                'languages' => 'Indonesia, Inggris',
            ],
        ]);

        EmployeeProfile::create([
            'user_id' => $seeker->id,
            'bio' => 'Product Designer',
            'about' => 'Desainer produk digital dengan pengalaman 3 tahun di aplikasi mobile.',
            'experiences' => [
                [
                    'role' => 'UI/UX Designer',
                    'company' => 'PT Kreasi Nusantara',
                    'period' => 'Jan 2023 - Sekarang',
                    'description' => 'Merancang alur onboarding dan meningkatkan retensi 25%.',
                ],
            ],
            'educations' => [
                [
                    'school' => 'Universitas Gadjah Mada',
                    'degree' => 'S1 Desain Komunikasi Visual',
                    'period' => '2018 - 2022',
                    'description' => 'Cumlaude',
                ],
            ],
            'skills' => ['Figma', 'User Research', 'Design System'],
            'certifications' => [
                [
                    'id' => '01JTESTCERT000000000000001',
                    'name' => 'Google UX Design',
                    'issuer' => 'Coursera',
                    'issue_date' => '2024',
                ],
            ],
        ]);

        $response = $this->actingAs($seeker)
            ->followingRedirects()
            ->post(route('employee.cv.import-profile'));

        $response->assertOk()
            ->assertSee('Data dari Profil berhasil diimpor')
            ->assertSee('Dina Pratama')
            ->assertSee('Product Designer')
            ->assertSee('Desainer produk digital dengan pengalaman 3 tahun di aplikasi mobile.')
            ->assertSee('081234567890')
            ->assertSee('Yogyakarta')
            ->assertSee('Figma, User Research, Design System')
            ->assertSee('Google UX Design - Coursera (2024)')
            ->assertSee('PT Kreasi Nusantara')
            ->assertSee('Universitas Gadjah Mada');

        // Data tersimpan di DB belum berubah sampai user menekan Simpan Data
        $this->assertSame('Dina Lama', $seeker->cvProfile()->first()->data['name']);
    }
}
