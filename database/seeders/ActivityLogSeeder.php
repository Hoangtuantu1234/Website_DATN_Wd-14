<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('activity_logs')->insert([
            [
                'id' => 1,
                'user_id' => 3,
                'action' => 'login',
                'model_type' => 'App\\Models\\User',
                'model_id' => 3,
                'properties' => NULL,
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-06-21 13:34:35',
                'updated_at' => '2026-06-21 13:34:35',
            ],
            [
                'id' => 2,
                'user_id' => 1,
                'action' => 'login',
                'model_type' => 'App\\Models\\User',
                'model_id' => 1,
                'properties' => NULL,
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-06-21 13:48:21',
                'updated_at' => '2026-06-21 13:48:21',
            ],
            [
                'id' => 3,
                'user_id' => 1,
                'action' => 'logout',
                'model_type' => 'App\\Models\\User',
                'model_id' => 1,
                'properties' => NULL,
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-06-21 13:49:15',
                'updated_at' => '2026-06-21 13:49:15',
            ],
            [
                'id' => 4,
                'user_id' => 2,
                'action' => 'login',
                'model_type' => 'App\\Models\\User',
                'model_id' => 2,
                'properties' => NULL,
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-06-21 13:49:22',
                'updated_at' => '2026-06-21 13:49:22',
            ],
            [
                'id' => 5,
                'user_id' => 1,
                'action' => 'login',
                'model_type' => 'App\\Models\\User',
                'model_id' => 1,
                'properties' => NULL,
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-06-21 13:59:51',
                'updated_at' => '2026-06-21 13:59:51',
            ],
            [
                'id' => 6,
                'user_id' => 3,
                'action' => 'login',
                'model_type' => 'App\\Models\\User',
                'model_id' => 3,
                'properties' => NULL,
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-06-21 14:00:14',
                'updated_at' => '2026-06-21 14:00:14',
            ],
            [
                'id' => 7,
                'user_id' => 2,
                'action' => 'login',
                'model_type' => 'App\\Models\\User',
                'model_id' => 2,
                'properties' => NULL,
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-06-21 14:00:20',
                'updated_at' => '2026-06-21 14:00:20',
            ],
            [
                'id' => 8,
                'user_id' => 3,
                'action' => 'login',
                'model_type' => 'App\\Models\\User',
                'model_id' => 3,
                'properties' => NULL,
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-06-21 14:00:26',
                'updated_at' => '2026-06-21 14:00:26',
            ],
            [
                'id' => 9,
                'user_id' => 2,
                'action' => 'logout',
                'model_type' => 'App\\Models\\User',
                'model_id' => 2,
                'properties' => NULL,
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-06-21 14:01:23',
                'updated_at' => '2026-06-21 14:01:23',
            ],
            [
                'id' => 10,
                'user_id' => 1,
                'action' => 'login',
                'model_type' => 'App\\Models\\User',
                'model_id' => 1,
                'properties' => NULL,
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-06-21 14:01:31',
                'updated_at' => '2026-06-21 14:01:31',
            ],
            [
                'id' => 11,
                'user_id' => 1,
                'action' => 'logout',
                'model_type' => 'App\\Models\\User',
                'model_id' => 1,
                'properties' => NULL,
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-06-21 14:02:43',
                'updated_at' => '2026-06-21 14:02:43',
            ],
            [
                'id' => 12,
                'user_id' => 2,
                'action' => 'login',
                'model_type' => 'App\\Models\\User',
                'model_id' => 2,
                'properties' => NULL,
                'ip_address' => '127.0.0.1',
                'created_at' => '2026-06-21 14:02:49',
                'updated_at' => '2026-06-21 14:02:49',
            ],
        ]);
    }
}
