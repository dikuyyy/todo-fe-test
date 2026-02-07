<?php

namespace Database\Seeders;

use App\Models\Task;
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
        // Create hardcoded user
        $user = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        // Create sample tasks
        Task::create([
            'title' => 'Sample Task 1',
            'description' => 'This is a sample task',
            'status' => 'pending',
            'user_id' => $user->id,
        ]);

        Task::create([
            'title' => 'Sample Task 2',
            'description' => 'This is another sample task',
            'status' => 'done',
            'user_id' => $user->id,
        ]);
    }
}
