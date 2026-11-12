<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Coffee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 10 regular users
        $users = User::factory(10)->create();

        // Create 100 coffee records and assign them to users
        Coffee::factory(100)
            ->recycle($users)
            ->create();

        // Create a manager account
        User::create([
            'email' => 'manager@manager.com',
            'password' => Hash::make('password'),
            'name' => 'The Manager',
            'is_manager' => true,
        ]);
    }
}
