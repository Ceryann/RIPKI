<?php

namespace Database\Seeders;

use App\Http\Controllers\CvBuilderController;
use App\Http\Controllers\HrJobController;
use App\Models\Application;
use App\Models\CvProfile;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Data dummy untuk mencoba portal HR: satu akun HR, lowongan aktif, pelamar, dan CV.
 * Semua nama, email, dan nomor telepon di sini fiktif.
 *
 * Jalankan:  php artisan db:seed --class=DummyHrSeeder
 * Aman dijalankan berulang: data yang sudah ada tidak digandakan atau diubah statusnya.
 */
class DummyHrSeeder extends Seeder
{
    private const PASSWORD = 'DemoRipki2026!';

    private const HR_EMAIL = 'hrd@suksesselalu.ac.id';

    private const COMPANY = 'PT Sukses Selalu';

    /** posisi => [jenjang, industri, pulau, provinsi, kota, gaji, deskripsi] */
    private const JOBS = [
        'Backend Laravel Developer' => ['profesional', 'tech', 'jawa', 'DKI Jakarta', 'Jakarta Selatan', 'Rp 8 - 12 Juta', 'Membangun dan merawat API serta basis data aplikasi internal.'],
        'UI/UX Designer' => ['freshgrad', 'tech', 'jawa', 'Jawa Barat', 'Bandung', 'Rp 5 - 7 Juta', 'Merancang alur dan tampilan aplikasi web dan mobile.'],
        'Staff Gudang dan Logistik' => ['freshgrad', 'logistik', 'jawa', 'Jawa Timur', 'Surabaya', 'Rp 4,5 - 5,5 Juta', 'Mencatat keluar masuk barang dan menjaga akurasi stok.'],
        'Management Trainee Keuangan' => ['freshgrad', 'bumn', 'jawa', 'DKI Jakarta', 'Jakarta Pusat', 'Rp 6 - 8 Juta', 'Program pelatihan bergilir di divisi keuangan dan operasional.'],
        'Supervisor Produksi' => ['profesional', 'fmcg', 'jawa', 'Jawa Timur', 'Surabaya', 'Rp 7 - 9 Juta', 'Memimpin tim produksi dan memantau target harian serta mutu.'],
    ];

    /** nama => [posisi terakhir, pendidikan, kota, keahlian] */
    private const SEEKERS = [
        'Andi Saputra' => ['Junior Web Developer', 'S1 Teknik Informatika', 'Jakarta Selatan', 'PHP, Laravel, MySQL, Git'],
        'Bunga Lestari' => ['Desainer Grafis', 'S1 Desain Komunikasi Visual', 'Bandung', 'Figma, Prototyping, Riset Pengguna'],
        'Cahyo Nugroho' => ['Admin Gudang', 'SMK Logistik', 'Surabaya', 'Excel, Stock Opname, Forklift'],
        'Dewi Anggraini' => ['Magang Keuangan', 'S1 Akuntansi', 'Jakarta Timur', 'Akuntansi, Excel, Analisis Laporan'],
        'Eko Prasetyo' => ['Leader Produksi', 'D3 Teknik Industri', 'Sidoarjo', 'Lean, 5S, Kepemimpinan'],
        'Fitri Handayani' => ['Backend Developer', 'S1 Sistem Informasi', 'Depok', 'Laravel, PostgreSQL, REST API'],
        'Gilang Ramadhan' => ['Fresh Graduate', 'S1 Manajemen', 'Bogor', 'Public Speaking, Excel, Analisis Bisnis'],
        'Hana Permata' => ['UI Designer', 'S1 Informatika', 'Cimahi', 'Figma, Design System, HTML, CSS'],
    ];

    /**
     * [pelamar, posisi, status, hari sejak melamar, CV dibuka setelah sekian hari (null = belum)]
     * Dua lamaran sengaja lewat tenggat untuk memperlihatkan tanda "Terbengkalai".
     */
    private const APPLICATIONS = [
        ['Andi Saputra', 'Backend Laravel Developer', 'baru', 1, null],
        ['Fitri Handayani', 'Backend Laravel Developer', 'wawancara', 10, 2],
        ['Bunga Lestari', 'UI/UX Designer', 'diproses', 6, 1],
        ['Hana Permata', 'UI/UX Designer', 'baru', 3, null],
        ['Cahyo Nugroho', 'Staff Gudang dan Logistik', 'diterima', 20, 3],
        ['Eko Prasetyo', 'Staff Gudang dan Logistik', 'ditolak', 18, 4],
        ['Dewi Anggraini', 'Management Trainee Keuangan', 'baru', 17, null],
        ['Gilang Ramadhan', 'Management Trainee Keuangan', 'baru', 16, null],
        ['Eko Prasetyo', 'Supervisor Produksi', 'baru', 5, 2],
        ['Andi Saputra', 'UI/UX Designer', 'baru', 0, null],
    ];

    /** Pelamar tambahan: setiap nama depan dipasangkan dengan setiap nama belakang (23 x 4 = 92). */
    private const FIRST_NAMES = [
        'Agus', 'Anisa', 'Bayu', 'Citra', 'Dimas', 'Elsa', 'Fajar', 'Gita', 'Hendra', 'Indah', 'Joko', 'Kartika',
        'Lukman', 'Maya', 'Nanda', 'Oki', 'Putri', 'Rizky', 'Sari', 'Taufik', 'Vina', 'Wahyu', 'Yusuf',
    ];

    private const LAST_NAMES = ['Wijaya', 'Maharani', 'Santoso', 'Kusuma'];

    /** posisi yang dilamar => [pengalaman terakhir, pendidikan, keahlian] untuk pelamar tambahan */
    private const PROFILES = [
        'Backend Laravel Developer' => ['Web Developer', 'S1 Teknik Informatika', 'PHP, Laravel, MySQL, REST API'],
        'UI/UX Designer' => ['Desainer Produk', 'S1 Desain Komunikasi Visual', 'Figma, Wireframe, Riset Pengguna'],
        'Staff Gudang dan Logistik' => ['Staf Gudang', 'SMK Logistik', 'Excel, Stock Opname, Pengiriman'],
        'Management Trainee Keuangan' => ['Magang Keuangan', 'S1 Akuntansi', 'Akuntansi, Excel, Presentasi'],
        'Supervisor Produksi' => ['Operator Senior', 'D3 Teknik Industri', 'Lean, 5S, Kontrol Mutu'],
    ];

    private const CITIES = ['Jakarta Selatan', 'Jakarta Timur', 'Bandung', 'Surabaya', 'Depok', 'Bekasi', 'Bogor', 'Tangerang'];

    /**
     * [status, hari sejak melamar (minimum, variasi), CV dibuka setelah sekian hari]
     * Yang belum dibuka paling lama 6 hari, supaya HR dummy tidak langsung kena sanksi.
     */
    private const STAGES = [
        ['baru', 0, 7, null],
        ['baru', 2, 5, 1],
        ['diproses', 5, 9, 2],
        ['wawancara', 8, 10, 2],
        ['diterima', 15, 10, 3],
        ['ditolak', 12, 10, 4],
        ['baru', 0, 4, null],
    ];

    public function run(): void
    {
        // Sandi akun dummy tertulis di repositori publik, jadi tidak boleh ada di server produksi.
        if (app()->isProduction()) {
            $this->command?->error('DummyHrSeeder tidak dijalankan di lingkungan produksi.');

            return;
        }

        $employer = $this->user(self::HR_EMAIL, self::COMPANY, 'employer');
        $jobs = $this->seedJobs($employer);
        $seekers = $this->seedSeekers();

        // Kolom ini baru ada setelah migration fitur status lamaran.
        $tracksViews = Schema::hasColumn('applications', 'viewed_at');

        foreach (self::APPLICATIONS as [$name, $title, $status, $daysAgo, $openedAfter]) {
            $this->seedApplication($seekers[$name], $jobs[$title], $status, $daysAgo, $openedAfter, $tracksViews);
        }

        $this->seedManyApplicants($jobs, $tracksViews);

        $this->command?->info('Akun HR dummy : '.self::HR_EMAIL.' / '.self::PASSWORD);
        $this->command?->info('Akun pelamar  : andi@example.com atau pelamar001@example.com / '.self::PASSWORD);
    }

    private function user(string $email, string $name, string $role): User
    {
        $user = User::firstOrNew(['email' => $email]);

        if (! $user->exists) {
            $user->forceFill([
                'name' => $name,
                'password' => self::PASSWORD,
                'role' => $role,
            ])->save();
        }

        return $user;
    }

    /**
     * @return array<string, JobPost>
     */
    private function seedJobs(User $employer): array
    {
        $jobs = [];
        $company = $employer->name ?: self::COMPANY;

        foreach (self::JOBS as $title => [$level, $industry, $island, $province, $city, $salary, $description]) {
            [$latitude, $longitude] = config('regions')[$island]['provinces'][$province][$city];

            $jobs[$title] = JobPost::updateOrCreate(
                ['user_id' => $employer->id, 'title' => $title],
                [
                    'company' => $company,
                    'category' => $level.' '.$industry,
                    'location' => $city.', '.$province,
                    'island' => $island,
                    'province' => $province,
                    'city' => $city,
                    'address' => 'Jalan Contoh No. 1, '.$city,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'salary' => $salary,
                    'badge' => HrJobController::CAREER_LEVELS[$level],
                    'job_type' => 'Full-Time',
                    'description' => $description.' (Lowongan dummy untuk uji coba.)',
                ],
            );
        }

        return $jobs;
    }

    /**
     * @return array<string, User>
     */
    private function seedSeekers(): array
    {
        $seekers = [];
        $number = 0;

        foreach (self::SEEKERS as $name => [$headline, $school, $city, $skills]) {
            $email = strtolower(strtok($name, ' ')).'@example.com';
            $seekers[$name] = $this->seedSeeker($email, $name, ++$number, $headline, $school, $city, $skills);
        }

        return $seekers;
    }

    /**
     * @param  array<string, JobPost>  $jobs
     */
    private function seedManyApplicants(array $jobs, bool $tracksViews): void
    {
        $titles = array_keys($jobs);
        $total = count(self::FIRST_NAMES) * count(self::LAST_NAMES);

        for ($i = 0; $i < $total; $i++) {
            $name = self::FIRST_NAMES[$i % count(self::FIRST_NAMES)].' '.self::LAST_NAMES[intdiv($i, count(self::FIRST_NAMES))];
            $title = $titles[$i % count($titles)];
            [$headline, $school, $skills] = self::PROFILES[$title];

            $seeker = $this->seedSeeker(
                sprintf('pelamar%03d@example.com', $i + 1),
                $name,
                count(self::SEEKERS) + $i + 1,
                $headline,
                $school,
                self::CITIES[$i % count(self::CITIES)],
                $skills,
            );

            [$status, $minimumDays, $spread, $openedAfter] = self::STAGES[$i % count(self::STAGES)];

            $this->seedApplication($seeker, $jobs[$title], $status, $minimumDays + $i % $spread, $openedAfter, $tracksViews);
        }
    }

    private function seedSeeker(string $email, string $name, int $number, string $headline, string $school, string $city, string $skills): User
    {
        $seeker = $this->user($email, $name, 'seeker');

        CvProfile::firstOrCreate(['user_id' => $seeker->id], ['data' => [
            'lang' => 'id',
            'name' => $name,
            'headline' => $headline,
            'email' => $email,
            'phone' => sprintf('0800-0000-%04d', $number),
            'city' => $city,
            'summary' => 'Profil dummy untuk uji coba portal HR RIPKI.',
            'skills' => $skills,
            'languages' => 'Indonesia, Inggris',
            'experiences' => [[
                'title' => $headline,
                'company' => 'PT Fiktif Sejahtera',
                'location' => $city,
                'start' => '2024',
                'end' => '2026',
                'bullets' => "Menjalankan tugas harian tim\nMenyusun laporan mingguan",
            ]],
            'educations' => [['school' => 'Institut Contoh', 'degree' => $school, 'start' => '2020', 'end' => '2024']],
        ]]);

        return $seeker;
    }

    private function seedApplication(User $seeker, JobPost $job, string $status, int $daysAgo, ?int $openedAfter, bool $tracksViews): void
    {
        if (Application::query()->where('job_post_id', $job->id)->where('user_id', $seeker->id)->exists()) {
            return;
        }

        $cv = $seeker->cvProfile()->firstOrFail()->data;
        $path = 'cvs/demo-'.$seeker->id.'-'.$job->id.'.pdf';
        Storage::disk(Application::CV_DISK)->put($path, CvBuilderController::renderPdf($cv)->output());

        $appliedAt = now()->subDays($daysAgo);

        $application = new Application([
            'job_post_id' => $job->id,
            'user_id' => $seeker->id,
            'name' => $seeker->name,
            'email' => $seeker->email,
            'phone' => $cv['phone'],
            'cv_path' => $path,
            'status' => $status,
            'consented_at' => $appliedAt,
        ]);

        $application->forceFill(['created_at' => $appliedAt]);

        if ($tracksViews && $openedAfter !== null) {
            $application->forceFill(['viewed_at' => $appliedAt->copy()->addDays($openedAfter)]);
        }

        $application->save();
    }
}
