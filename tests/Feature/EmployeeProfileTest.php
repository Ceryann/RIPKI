<?php

namespace Tests\Feature;

use App\Models\EmployeeProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_employer_cannot_access_employee_profile_page(): void
    {
        $this->get(route('employee.profile.show'))
            ->assertRedirect(route('login'));

        $employer = User::factory()->create(['role' => 'employer']);

        $this->actingAs($employer)
            ->get(route('employee.profile.show'))
            ->assertForbidden();
    }

    public function test_employee_can_view_and_update_full_profile_with_photo(): void
    {
        Storage::fake('local');

        $seeker = User::factory()->create(['role' => 'seeker', 'name' => 'Rina Awal']);

        $this->actingAs($seeker)
            ->get(route('employee.profile.show'))
            ->assertOk()
            ->assertSee('Profil Pelamar')
            ->assertSee('Experience')
            ->assertSee('Education')
            ->assertSee('Licenses &amp; Certifications', false)
            ->assertSee('Skill');

        $photo = UploadedFile::fake()->image('avatar.jpg', 300, 300);

        $this->actingAs($seeker)
            ->patch(route('employee.profile.update'), [
                'has_profile_sections' => '1',
                'name' => 'Rina Wijaya',
                'bio' => 'Backend Engineer · Laravel & Go',
                'about' => 'Berpengalaman 4 tahun membangun sistem backend berskala tinggi.',
                'photo' => $photo,
                'experiences' => [
                    [
                        'role' => 'Senior Backend Developer',
                        'company' => 'PT Nusantara Digital',
                        'period' => '2023 - Sekarang',
                        'description' => 'Merancang API dan optimasi database.',
                    ],
                    [
                        'role' => '',
                        'company' => '',
                        'period' => '',
                        'description' => '',
                    ],
                ],
                'educations' => [
                    [
                        'school' => 'Institut Teknologi Bandung',
                        'degree' => 'S1 Informatika',
                        'period' => '2018 - 2022',
                        'description' => 'Cum Laude',
                    ],
                ],
                'skills_text' => 'Laravel, PHP, MySQL, laravel, Docker',
            ])
            ->assertRedirect()
            ->assertSessionHas('profile_status');

        $seeker->refresh();
        $profile = $seeker->employeeProfile;

        $this->assertSame('Rina Wijaya', $seeker->name);
        $this->assertNotNull($profile);
        $this->assertSame('Backend Engineer · Laravel & Go', $profile->bio);
        $this->assertSame('Berpengalaman 4 tahun membangun sistem backend berskala tinggi.', $profile->about);
        $this->assertCount(1, $profile->experiences);
        $this->assertSame('Senior Backend Developer', $profile->experiences[0]['role']);
        $this->assertCount(1, $profile->educations);
        $this->assertSame('Institut Teknologi Bandung', $profile->educations[0]['school']);
        $this->assertSame(['Laravel', 'PHP', 'MySQL', 'Docker'], $profile->skills);
        $this->assertNotNull($profile->photo_path);
        Storage::disk('local')->assertExists($profile->photo_path);

        // Foto profil bisa diakses oleh pemiliknya
        $this->actingAs($seeker)
            ->get(route('employee.profile.photo'))
            ->assertOk();

        // Hapus foto profil menghapus file dari disk
        $oldPhoto = $profile->photo_path;
        $this->actingAs($seeker)
            ->delete(route('employee.profile.photo.destroy'))
            ->assertRedirect();

        $this->assertNull($profile->fresh()->photo_path);
        Storage::disk('local')->assertMissing($oldPhoto);
    }

    public function test_employee_can_upload_download_and_delete_certificate_portfolio(): void
    {
        Storage::fake('local');

        $seeker = User::factory()->create(['role' => 'seeker']);
        $otherSeeker = User::factory()->create(['role' => 'seeker']);

        $certFile = UploadedFile::fake()->create('aws-cert.pdf', 200, 'application/pdf');

        $this->actingAs($seeker)
            ->post(route('employee.profile.certifications.store'), [
                'cert_name' => 'AWS Certified Developer',
                'cert_issuer' => 'Amazon Web Services',
                'cert_issue_date' => 'Mei 2025',
                'cert_url' => 'https://aws.amazon.com/verification/123',
                'cert_file' => $certFile,
            ])
            ->assertRedirect()
            ->assertSessionHas('cert_status');

        $profile = EmployeeProfile::query()->where('user_id', $seeker->id)->firstOrFail();
        $this->assertCount(1, $profile->certifications);
        $cert = $profile->certifications[0];

        $this->assertSame('AWS Certified Developer', $cert['name']);
        $this->assertSame('Amazon Web Services', $cert['issuer']);
        $this->assertNotNull($cert['file_path']);
        Storage::disk('local')->assertExists($cert['file_path']);

        // Pemilik bisa melihat sertifikatnya, pelamar lain tidak
        $this->actingAs($seeker)
            ->get(route('employee.profile.certifications.file', $cert['id']))
            ->assertOk();

        $this->actingAs($otherSeeker)
            ->get(route('employee.profile.certifications.file', $cert['id']))
            ->assertNotFound();

        // Hapus sertifikat juga menghapus file dari storage
        $filePath = $cert['file_path'];
        $this->actingAs($seeker)
            ->delete(route('employee.profile.certifications.destroy', $cert['id']))
            ->assertRedirect()
            ->assertSessionHas('cert_status');

        $this->assertSame([], $profile->fresh()->certifications);
        Storage::disk('local')->assertMissing($filePath);
    }
}
