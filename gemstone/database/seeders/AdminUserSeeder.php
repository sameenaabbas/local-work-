<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@gemstone.com']);
        $admin->name = 'Admin';
        $admin->password = Hash::make('Admin@12345');
        $admin->email_verified_at = now();
        $admin->is_admin = true;
        $admin->save();
    }
}
