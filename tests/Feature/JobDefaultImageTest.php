<?php

namespace Tests\Feature;

use App\Models\JobPost;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class JobDefaultImageTest extends TestCase
{
    public function test_job_without_image_uses_default_illustration_for_its_field(): void
    {
        $job = new JobPost([
            'title' => 'Backend Engineer',
            'company' => 'Transjakarta',
            'category' => 'profesional tech',
        ]);

        $this->assertStringEndsWith('/assets/job-defaults/tech.svg', $job->image_url);
    }

    public function test_job_with_own_image_keeps_it(): void
    {
        $job = new JobPost([
            'title' => 'Backend Engineer',
            'company' => 'Transjakarta',
            'category' => 'profesional tech',
            'image_url' => 'https://example.test/gambar-sendiri.jpg',
        ]);

        $this->assertSame('https://example.test/gambar-sendiri.jpg', $job->image_url);
    }

    #[DataProvider('illustrationCases')]
    public function test_default_illustration_matches_job_field(string $title, string $company, string $category, string $expected): void
    {
        $job = new JobPost(compact('title', 'company', 'category'));

        $this->assertStringEndsWith("/assets/job-defaults/{$expected}.svg", $job->image_url);
    }

    /**
     * @return array<string, array{string, string, string, string}>
     */
    public static function illustrationCases(): array
    {
        return [
            'remote menang atas bidang lain' => ['Data Engineer (Remote)', 'Portcast', 'remote tech logistik profesional', 'remote'],
            'tambang' => ['Fresh Graduate Program (FGP) 2026', 'PT Freeport Indonesia', 'freshgrad', 'tambang'],
            'administrasi' => ['Accounting', 'Vectorlabs Indonesia', 'profesional fmcg', 'kantor'],
            'logistik' => ['Masinis (Formasi Operasional Perkeretaapian)', 'PT Kereta Api Indonesia (Persero)', 'bumn logistik', 'logistik'],
            'perbankan' => ['Officer Development Program (ODP) 2026', 'Bank Mandiri', 'freshgrad bumn', 'keuangan'],
            'manufaktur' => ['Plant Manager AF', 'PT Japfa Comfeed Indonesia Tbk', 'profesional fmcg', 'manufaktur'],
            'tidak dikenali memakai default' => ['Management Development Program 2026', 'Lippo Indonesia', 'freshgrad', 'default'],
        ];
    }
}
