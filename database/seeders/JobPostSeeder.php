<?php

namespace Database\Seeders;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobPostSeeder extends Seeder
{
    /**
     * Isi lowongan contoh (lengkap dengan pulau, provinsi, kota, alamat, dan titik
     * koordinat agar langsung tampil di peta 3D). Aman dijalankan berulang kali.
     * Semua alamat dan titik koordinat di bawah hanyalah data contoh.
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
                'island' => 'jawa',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'address' => 'Kantor Pusat, Jl. Jenderal Gatot Subroto, Jakarta Selatan',
                'latitude' => -6.229,
                'longitude' => 106.818,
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
                'island' => 'jawa',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'address' => 'Kantor Pusat, Jl. Jenderal Gatot Subroto, Jakarta Selatan',
                'latitude' => -6.2323,
                'longitude' => 106.8186,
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
                'island' => 'jawa',
                'province' => 'Jawa Barat',
                'city' => 'Bandung',
                'address' => 'Kantor perwakilan, Jl. Asia Afrika, Bandung',
                'latitude' => -6.9218,
                'longitude' => 107.6071,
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
                'island' => 'jawa',
                'province' => 'Jawa Timur',
                'city' => 'Surabaya',
                'address' => 'Area Pelabuhan Tanjung Perak, Surabaya',
                'latitude' => -7.2,
                'longitude' => 112.733,
                'salary' => 'Rp 18.000.000 - 26.000.000',
                'badge' => 'Logistik & Maritim',
                'job_type' => 'Full-Time',
                'perk' => 'Supply Chain Management',
                'image_url' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=600&auto=format&fit=crop',
            ],

            // Lowongan contoh di luar Jawa supaya peta pulau terlihat hidup.
            [
                'title' => 'Plantation Management Trainee',
                'company' => 'PT Perkebunan Nusantara (Persero)',
                'category' => 'freshgrad bumn fmcg',
                'location' => 'Medan, Sumatera Utara',
                'island' => 'sumatera',
                'province' => 'Sumatera Utara',
                'city' => 'Medan',
                'address' => 'Kantor Regional, Jl. Letjen Suprapto, Medan',
                'latitude' => 3.585,
                'longitude' => 98.68,
                'salary' => 'Rp 8.500.000 - 11.000.000',
                'badge' => 'Fresh Graduate',
                'job_type' => 'Full-Time',
                'perk' => 'Mess dan Tunjangan Lapangan',
                'image_url' => null,
            ],
            [
                'title' => 'Refinery Process Engineer',
                'company' => 'PT Pertamina (Persero)',
                'category' => 'bumn profesional',
                'location' => 'Balikpapan, Kalimantan Timur',
                'island' => 'kalimantan',
                'province' => 'Kalimantan Timur',
                'city' => 'Balikpapan',
                'address' => 'Kompleks Kilang Balikpapan, Jl. Yos Sudarso, Balikpapan',
                'latitude' => -1.2744,
                'longitude' => 116.819,
                'salary' => 'Rp 16.000.000 - 24.000.000',
                'badge' => 'BUMN Unggulan',
                'job_type' => 'Full-Time',
                'perk' => 'Asuransi dan Tunjangan Wilayah',
                'image_url' => null,
            ],
            [
                'title' => 'Port Operations Supervisor',
                'company' => 'PT Pelabuhan Indonesia Timur',
                'category' => 'profesional logistik',
                'location' => 'Makassar, Sulawesi Selatan',
                'island' => 'sulawesi',
                'province' => 'Sulawesi Selatan',
                'city' => 'Makassar',
                'address' => 'Terminal Peti Kemas, Jl. Soekarno, Makassar',
                'latitude' => -5.1167,
                'longitude' => 119.406,
                'salary' => 'Rp 12.000.000 - 17.000.000',
                'badge' => 'Logistik & Maritim',
                'job_type' => 'Full-Time',
                'perk' => 'Shift dan Tunjangan Kinerja',
                'image_url' => null,
            ],
            [
                'title' => 'Digital Marketing Specialist (Hospitality)',
                'company' => 'Nusa Dua Resort Collection',
                'category' => 'profesional tech',
                'location' => 'Badung, Bali',
                'island' => 'balinusa',
                'province' => 'Bali',
                'city' => 'Badung',
                'address' => 'Kawasan Nusa Dua, Badung',
                'latitude' => -8.8008,
                'longitude' => 115.2305,
                'salary' => 'Rp 9.000.000 - 13.000.000',
                'badge' => 'Profesional',
                'job_type' => 'Full-Time · Hybrid',
                'perk' => 'Makan dan Akomodasi',
                'image_url' => null,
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
