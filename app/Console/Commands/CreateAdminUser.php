<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create
                            {email : Email akun admin}
                            {--name=Admin RIPKI : Nama tampilan}';

    protected $description = 'Buat akun admin RIPKI (peran admin tidak bisa didaftarkan lewat halaman publik).';

    public function handle(): int
    {
        $email = Str::lower((string) $this->argument('email'));
        $password = (string) $this->secret('Kata sandi admin (minimal 12 karakter)');

        $validator = Validator::make(
            ['email' => $email, 'password' => $password],
            [
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', Password::min(12)],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User([
            'name' => (string) $this->option('name'),
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
        ]);
        $user->email_verified_at = now();
        $user->save();

        $this->info("Akun admin {$email} dibuat. Aktifkan autentikasi dua faktor di menu Keamanan setelah login.");

        return self::SUCCESS;
    }
}
