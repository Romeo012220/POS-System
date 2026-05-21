<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure branch exists
        $branch = Branch::firstOrCreate(
            ['name' => 'Main Branch'],
            [
                'address' => 'Default Location',
                'is_active' => true,
            ]
        );

        // Create admin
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