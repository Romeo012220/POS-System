<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create or get Main Branch
        $branch = Branch::firstOrCreate(
            ['name' => 'Main Branch'],
            [
                'address' => 'Default Location',
                'is_active' => true,
            ]
        );

        // Create Super Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'branch_id' => $branch->id,
            ]
        );
    }
}