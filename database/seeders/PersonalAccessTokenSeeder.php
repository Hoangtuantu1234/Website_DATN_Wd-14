<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PersonalAccessTokenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('personal_access_tokens')->insertOrIgnore([
            [
                'id' => 1,
                'tokenable_type' => 'App\\Models\\User',
                'tokenable_id' => 3,
                'name' => 'auth-token',
                'token' => 'f338f46e4215e4c8ef7a7c5600aecb0d56459d1a7a77e323d867ddf336305b49',
                'abilities' => '["*"]',
                'last_used_at' => NULL,
                'expires_at' => NULL,
                'created_at' => '2026-06-21 13:34:35',
                'updated_at' => '2026-06-21 13:34:35',
            ],
        ]);
    }
}
