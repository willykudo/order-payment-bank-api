<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RoleAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $roles = [
            ['slug' => 'superadmin', 'name' => 'Super Admin', 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'admin', 'name' => 'Admin', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('roles')->insert($roles);

        $superAdminRole = DB::table('roles')->where('slug', 'superadmin')->first();

        $user = DB::table('users')->insertGetId([
            'email' => 'superadmin@example.com',
            'password' => bcrypt('superadmin'),
            'phone' => '1234567890',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $admin = DB::table('admins')->insert([
            'user_id' => $user,
            'name' => 'Super Admin',
            'photo' => '',
            'role_id' => $superAdminRole->id,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
