<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['name' => 'Admin', 'email' => 'admin@example.com', 'role' => 'admin'],
            ['name' => 'Guru Contoh', 'email' => 'guru@example.com', 'role' => 'guru'],
            ['name' => 'Siswa Contoh', 'email' => 'siswa@example.com', 'role' => 'siswa'],
        ];

        foreach ($akun as $data) {
            $user = User::firstOrNew(['email' => $data['email']]);
            $user->name = $data['name'];
            $user->password = 'password123';
            $user->role = $data['role'];
            $user->save();
        }
    }
}