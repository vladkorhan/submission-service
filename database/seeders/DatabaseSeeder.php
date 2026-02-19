<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        User::factory()->jury()->create([
            'name' => 'Jury User',
            'email' => 'jury@example.com',
        ]);

        User::factory()->participant()->create([
            'name' => 'Participant User',
            'email' => 'participant@example.com',
        ]);
    }
}
