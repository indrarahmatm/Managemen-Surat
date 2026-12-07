<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed one demo account for every role.
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'Admin Arsip', 'email' => 'admin@surat.test', 'role' => 'admin'],
            ['name' => 'Operator Surat', 'email' => 'operator@surat.test', 'role' => 'operator'],
            ['name' => 'Pimpinan', 'email' => 'viewer@surat.test', 'role' => 'viewer'],
        ];

        foreach ($accounts as $account) {
            User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => 'password',
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
