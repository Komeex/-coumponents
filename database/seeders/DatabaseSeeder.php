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

         User::create([
            'name' => 'admin',
            'email' => 'komex@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'komex',
            'email' => 'komexx@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'siswa'
        ]);

            \App\Models\Kategori::factory(10)->create();
    }
}
