<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Seed Users (Harap catat data ini)
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'User Peminjam',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        // 2. Seed Products/Rooms
        Product::create([
            'name' => 'Ruang Meeting Alpha',
            'category' => 'Ruangan',
            'location' => 'Lantai 2',
            'quantity' => 1,
            'total_quantity' => 1,
            'condition' => 'Sangat Baik',
            'status' => 'Available',
        ]);

        Product::create([
            'name' => 'MacBook Pro M2',
            'category' => 'Elektronik',
            'location' => 'Lab Komputer',
            'quantity' => 5,
            'total_quantity' => 5,
            'condition' => 'Baik',
            'status' => 'Available',
        ]);
    }
}
