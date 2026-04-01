<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Guru;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat user untuk testing login
        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // Buat data guru sample
        Guru::create([
            'nip' => '198501012010011001',
            'nama_guru' => 'Budi Santoso',
        ]);

        Guru::create([
            'nip' => '199002152015012002',
            'nama_guru' => 'Siti Aminah',
        ]);
    }
}
