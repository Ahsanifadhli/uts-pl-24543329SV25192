<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = env('SEED_ADMIN_PASSWORD');

        // Password akun admin tidak pernah ditulis di dalam kode.
        // Bila nilainya tidak disediakan lingkungan, seeder berhenti
        // agar tidak tercipta akun dengan password yang bisa ditebak.
        if (blank($password)) {
            throw new \RuntimeException(
                'SEED_ADMIN_PASSWORD belum diisi. Akun admin awal tidak dibuat.'
            );
        }

        // updateOrCreate dipakai, bukan firstOrCreate, supaya penggantian
        // password benar-benar diterapkan pada akun yang sudah ada.
        User::updateOrCreate(
            ['email' => 'admin@spira.test'],
            [
                'name' => 'Admin SPIRA',
                'password' => Hash::make($password),
            ]
        );
    }
}
