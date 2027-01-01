<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'superadmin@onexternal.com'],
            [
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'password' => "3`[W)j!gJ;/'86<S",
                'role' => 'superadmin',
                'is_active' => true,
            ]
        );
    }
}
