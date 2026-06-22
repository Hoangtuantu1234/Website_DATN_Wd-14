<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questions = [
            [
                'id' => 1,
                'question' => 'Đây có phải là câu hỏi mẫu?',
                'type' => 'single',
                'points' => 10,
                'options' => [
                    ['text' => 'Đúng', 'is_correct' => true],
                    ['text' => 'Sai', 'is_correct' => false],
                ]
            ]
        ];

        DB::table('quizzes')->insert([
            [
                'id' => 1,
                'lesson_id' => 2,
                'title' => 'Quiz chương 1',
                'pass_score' => 70,
                'time_limit_minutes' => NULL,
                'questions' => json_encode($questions),
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 2,
                'lesson_id' => 4,
                'title' => 'Quiz chương 1',
                'pass_score' => 70,
                'time_limit_minutes' => NULL,
                'questions' => json_encode($questions),
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 3,
                'lesson_id' => 6,
                'title' => 'Quiz chương 1',
                'pass_score' => 70,
                'time_limit_minutes' => NULL,
                'questions' => json_encode($questions),
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
            [
                'id' => 4,
                'lesson_id' => 8,
                'title' => 'Quiz chương 1',
                'pass_score' => 70,
                'time_limit_minutes' => NULL,
                'questions' => json_encode($questions),
                'created_at' => '2026-06-21 13:31:54',
                'updated_at' => '2026-06-21 13:31:54',
            ],
        ]);
    }
}
