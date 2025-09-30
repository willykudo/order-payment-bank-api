<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OtpPurposeSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('otp_purpose')->insert([
            [
                'name' => 'login',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'register',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
