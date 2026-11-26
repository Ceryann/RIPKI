<?php

namespace Database\Seeders;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobPostSeeder extends Seeder
{
    /**
     * Isi 4 lowongan awal. Aman dijalankan berulang kali.
     */
    public function run(): void
    {
        // Akun pemilik lowongan contoh. Sandi acak, jadi tidak bisa dipakai login.
        $employer = User::firstOrCreate(
            ['email' => 'demo@ripki.test'],
            ['name' => 'RIPKI Demo', 'password' => Str::random(40), 'role' => 'employer'],
        );

        $jobs = [
            [
                'title' => 'Cloud Infrastructure & DevOps Engineer',
                'company' => 'PT Telkom Indonesia (Persero) Tbk',
                'category' => 'bumn tech',
                'location' => 'Jakarta Selatan',
                'salary' => 'Rp 15.000.000 - 22.000.000',
                'badge' => 'BUMN Unggulan',
                'job_type' => 'Full-Time',
                'perk' => 'Asuransi BUMN',
                'image_url' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=600&auto=format&fit=crop',
            ],
            [
                'title' => 'Officer Development Program (ODP) Risk & Finance',
                'company' => 'Bank Mandiri (Persero) Tbk',
                'category' => 'freshgrad bumn',
                'location' => 'Nasional',
                'salary' => 'Rp 10.000.000 - 14.500.000',
                'badge' => 'Fresh Graduate ODP',
                'job_type' => 'Full-Time',
                'perk' => 'Terbuka S1 Semua Jurusan',
                'image_url' => 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?q=80&w=600&auto=format&fit=crop',
            ],
            [
                'title' => 'Senior Data Analytics Lead (E-Commerce)',
                'company' => 'Shopee International Hub',
                'category' => 'profesional remote tech',
                'location' => 'Bandung / WFH',
                'salary' => 'Rp 24.000.000 - 35.000.000',
                'badge' => 'Senior Professional',
                'job_type' => 'Remote OK',
                'perk' => 'Min. 4 Thn Pengalaman',
                'image_url' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?q=80&w=600&auto=format&fit=crop',
            ],
            [
                'title' => 'Operations Superintendent & Port Logistics Lead',
                'company' => 'PT Pelindo Multi Terminal',
                'category' => 'profesional logistik',
                'location' => 'Surabaya',
                'salary' => 'Rp 18.000.000 - 26.000.000',
                'badge' => 'Logistik & Maritim',
                'job_type' => 'Full-Time',
                'perk' => 'Supply Chain Management',
                'image_url' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=600&auto=format&fit=crop',
            ],
        ];

        foreach ($jobs as $job) {
            JobPost::updateOrCreate(
                ['title' => $job['title'], 'company' => $job['company']],
                $job + ['user_id' => $employer->id],
            );
        }
    }
}