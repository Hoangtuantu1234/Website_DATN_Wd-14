<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LearningPathSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('learning_paths')->insert([
            [
                'id' => 1,
                'title' => 'Lộ trình Fullstack Developer',
                'slug' => 'fullstack-developer',
                'description' => 'Học theo trình tự để trở thành Fullstack Developer',
                'thumbnail' => NULL,
                'level' => 'intermediate',
                'course_ids' => json_encode([1, 2, 3, 4]),
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
        ]);
    }
}
