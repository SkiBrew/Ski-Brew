<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Only seed if no admins exist yet
        if (DB::table('admin_users')->count() > 0) return;

        DB::table('admin_users')->insert([
            'name'       => 'Super Admin',
            'username'   => 'admin',
            'password'   => password_hash(env('ADMIN_PASSWORD', 'skibrew2026'), PASSWORD_BCRYPT),
            'is_super'   => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
