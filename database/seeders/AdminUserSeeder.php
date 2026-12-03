<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        $name = env('ADMIN_NAME', 'Administrator Desa');

        if (blank($email) || blank($password)) {
            $this->warn('ADMIN_EMAIL dan ADMIN_PASSWORD belum diatur. Seeder admin dilewati.');
            return;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->warn('ADMIN_EMAIL bukan alamat email yang valid. Seeder admin dilewati.');
            return;
        }

        if (strlen($password) < 12) {
            $this->warn('ADMIN_PASSWORD minimal 12 karakter. Seeder admin dilewati.');
            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
            ]
        );

        $this->info('Akun admin siap digunakan: ' . $email);
    }

    private function warn(string $message): void
    {
        if ($this->command) {
            $this->command->warn($message);
        }
    }

    private function info(string $message): void
    {
        if ($this->command) {
            $this->command->info($message);
        }
    }
}
