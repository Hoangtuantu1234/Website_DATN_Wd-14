<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('badges')->insert([
            [
                'id' => 1,
                'name' => 'Học viên chăm chỉ',
                'slug' => 'diligent-student',
                'description' => 'Hoàn thành 5 bài học',
                'icon' => NULL,
                'points_required' => 50,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 2,
                'name' => 'Bậc thầy',
                'slug' => 'master',
                'description' => 'Hoàn thành 1 khóa học',
                'icon' => NULL,
                'points_required' => 100,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
        ]);
    }
}
