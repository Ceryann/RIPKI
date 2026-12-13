<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Akun pencari kerja untuk uji coba. firstOrCreate supaya
        // `php artisan db:seed` bisa dijalankan berulang tanpa error email ganda.
        $testUser = User::firstOrNew(['email' => 'test@example.com']);

        if (! $testUser->exists) {
            $testUser->forceFill([
                'name' => 'Test User',
                'password' => 'password',
                'role' => 'seeker',
            ])->save();
        }

        // Data lowongan kerja Indonesia (beserta akun HR penampungnya).
        $this->call([
            JobPostSeeder::class,
        ]);
    }
}
