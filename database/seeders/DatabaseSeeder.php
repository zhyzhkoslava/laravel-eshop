<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         User::factory()->create([
             'name' => 'Admin',
             'email' => 'admin@gmail.com',
             'is_admin' => true,
             'password' => '12345678',
             'email_verified_at' => now(),
             'remember_token' => Str::random(10),
         ]);

         $this->call([
             CategorySeeder::class,
             ProductSeeder::class,
             FilterSeeder::class
         ]);
    }
}
