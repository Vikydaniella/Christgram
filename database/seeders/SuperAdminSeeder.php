<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Church;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create a test church
        $church = Church::create([
            'name' => 'Test Church',
            'code' => 'TEST123',
            'is_active' => true,
        ]);

        // Create super admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@christgram.com',
            'password' => Hash::make('password'),
            'church_id' => $church->id,
            'role' => 'super_admin',
        ]);

        echo "Super admin created: admin@christgram.com / password\n";
        echo "Test church created: TEST123\n";
    }
}