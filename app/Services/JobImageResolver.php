<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Memilih gambar bawaan (ilustrasi di public/assets/job-defaults) untuk lowongan
 * yang belum punya `image_url`, berdasarkan kategori, judul, dan nama perusahaan.
 */
class JobImageResolver
{
    public const DIRECTORY = 'assets/job-defaults/';

    private const DEFAULT_NAME = 'default';

    /**
     * Kata kunci per ilustrasi. Urutan penting: yang pertama cocok dipakai.
     * Nama berkas = kunci + ".svg".
     *
     * @var array<string, list<string>>
     */
    private const KEYWORDS = [
        'tambang' => ['freeport', 'amman', 'pt vale', 'tambang', 'pertambangan', 'mining', 'mineral', 'energy', 'energi', 'panel surya'],
        'tech' => ['engineer', 'developer', 'software', 'quality assurance', 'devops', 'data analyst', 'programmer'],
        'kantor' => ['accounting', 'akuntan', 'admin', 'document', 'legal', 'regulatory', 'p & ga', 'general affairs'],
        'logistik' => ['logistik', 'logistic', 'kereta', 'masinis', 'supply chain', 'pelabuhan'],
        'keuangan' => ['bank', 'perbankan', 'banking', 'finance', 'keuangan'],
        'manufaktur' => ['pabrik', 'plant', 'manufaktur', 'produksi', 'fmcg'],
    ];

    /**
     * URL gambar bawaan untuk lowongan dengan data berikut.
     */
    public function resolve(?string $title, ?string $company, ?string $category): string
    {
        return asset(self::DIRECTORY.$this->nameFor($title, $company, $category).'.svg');
    }

    /**
     * Nama ilustrasi (tanpa ekstensi) yang paling cocok.
     */
    public function nameFor(?string $title, ?string $company, ?string $category): string
    {
        $labels = array_filter(explode(' ', Str::lower((string) $category)));

        // Lowongan remote selalu memakai ilustrasi kerja dari rumah.
        if (in_array('remote', $labels, true)) {
            return 'remote';
        }

        $text = Str::lower(trim($title.' '.$company.' '.$category));

        foreach (self::KEYWORDS as $name => $keywords) {
            if (Str::contains($text, $keywords)) {
                return $name;
            }
        }

        return self::DEFAULT_NAME;
    }
}
