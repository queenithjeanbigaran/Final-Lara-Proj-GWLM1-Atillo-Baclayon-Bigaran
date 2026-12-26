<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrNew(['email' => 'admin@library.test'])->forceFill([
            'name' => 'ShelfWise Admin',
            'password' => 'password',
            'role' => 'admin',
        ])->save();

        User::firstOrNew(['email' => 'staff@library.test'])->forceFill([
            'name' => 'ShelfWise Staff',
            'password' => 'password',
            'role' => 'staff',
        ])->save();

        $this->call(Member2Seeder::class);
        $this->call(Member3Seeder::class);
    }
}
