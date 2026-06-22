<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChapterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chapters')->insert([
            [
                'id' => 1,
                'course_id' => 1,
                'title' => 'Chương 1: Giới thiệu',
                'sort_order' => 0,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 2,
                'course_id' => 2,
                'title' => 'Chương 1: Giới thiệu',
                'sort_order' => 0,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 3,
                'course_id' => 3,
                'title' => 'Chương 1: Giới thiệu',
                'sort_order' => 0,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 4,
                'course_id' => 4,
                'title' => 'Chương 1: Giới thiệu',
                'sort_order' => 0,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
        ]);
    }
}
