<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('lessons')->insert([
            [
                'id' => 1,
                'chapter_id' => 1,
                'title' => 'Bài 1: Tổng quan khóa học',
                'content' => 'Nội dung bài giảng giới thiệu về Laravel từ Zero đến Hero',
                'type' => 'video',
                'video_url' => 'https://example.com/video1.mp4',
                'duration_seconds' => 600,
                'is_preview' => 1,
                'sort_order' => 0,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 2,
                'chapter_id' => 1,
                'title' => 'Bài 2: Kiến thức nền tảng',
                'content' => 'Nội dung bài giảng nền tảng',
                'type' => 'video',
                'video_url' => 'https://example.com/video2.mp4',
                'duration_seconds' => 1200,
                'is_preview' => 0,
                'sort_order' => 1,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 3,
                'chapter_id' => 2,
                'title' => 'Bài 1: Tổng quan khóa học',
                'content' => 'Nội dung bài giảng giới thiệu về React.js Masterclass',
                'type' => 'video',
                'video_url' => 'https://example.com/video1.mp4',
                'duration_seconds' => 600,
                'is_preview' => 1,
                'sort_order' => 0,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 4,
                'chapter_id' => 2,
                'title' => 'Bài 2: Kiến thức nền tảng',
                'content' => 'Nội dung bài giảng nền tảng',
                'type' => 'video',
                'video_url' => 'https://example.com/video2.mp4',
                'duration_seconds' => 1200,
                'is_preview' => 0,
                'sort_order' => 1,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 5,
                'chapter_id' => 3,
                'title' => 'Bài 1: Tổng quan khóa học',
                'content' => 'Nội dung bài giảng giới thiệu về UI/UX Design Fundamentals',
                'type' => 'video',
                'video_url' => 'https://example.com/video1.mp4',
                'duration_seconds' => 600,
                'is_preview' => 1,
                'sort_order' => 0,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 6,
                'chapter_id' => 3,
                'title' => 'Bài 2: Kiến thức nền tảng',
                'content' => 'Nội dung bài giảng nền tảng',
                'type' => 'video',
                'video_url' => 'https://example.com/video2.mp4',
                'duration_seconds' => 1200,
                'is_preview' => 0,
                'sort_order' => 1,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 7,
                'chapter_id' => 4,
                'title' => 'Bài 1: Tổng quan khóa học',
                'content' => 'Nội dung bài giảng giới thiệu về Python cho Data Science',
                'type' => 'video',
                'video_url' => 'https://example.com/video1.mp4',
                'duration_seconds' => 600,
                'is_preview' => 1,
                'sort_order' => 0,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 8,
                'chapter_id' => 4,
                'title' => 'Bài 2: Kiến thức nền tảng',
                'content' => 'Nội dung bài giảng nền tảng',
                'type' => 'video',
                'video_url' => 'https://example.com/video2.mp4',
                'duration_seconds' => 1200,
                'is_preview' => 0,
                'sort_order' => 1,
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
        ]);
    }
}
