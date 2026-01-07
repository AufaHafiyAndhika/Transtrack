<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin 1
        $admin1 = User::create([
            'name' => 'Administrator',
            'email' => 'admin@transtrack.com',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'is_active' => true,
        ]);
        $admin1->assignRole('admin');

        // Create Admin 2
        $admin2 = User::create([
            'name' => 'Admin Dua',
            'email' => 'admin2@transtrack.com',
            'password' => Hash::make('password'),
            'phone' => '081234567800',
            'is_active' => true,
        ]);
        $admin2->assignRole('admin');

        // Create Teknisi 1
        $teknisi1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@transtrack.com',
            'password' => Hash::make('password'),
            'phone' => '081234567891',
            'is_active' => true,
        ]);
        $teknisi1->assignRole('teknisi');

        // Create Teknisi 2
        $teknisi2 = User::create([
            'name' => 'Agus Pratama',
            'email' => 'agus@transtrack.com',
            'password' => Hash::make('password'),
            'phone' => '081234567892',
            'is_active' => true,
        ]);
        $teknisi2->assignRole('teknisi');

        // Create Teknisi 3
        $teknisi3 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@transtrack.com',
            'password' => Hash::make('password'),
            'phone' => '081234567893',
            'is_active' => true,
        ]);
        $teknisi3->assignRole('teknisi');
    }
}

