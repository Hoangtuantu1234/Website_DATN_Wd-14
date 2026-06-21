<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    use ApiResponse;

    public function show(Quiz $quiz): JsonResponse
    {
        $quiz->load(['questions' => fn ($q) => $q->select('id', 'quiz_id', 'question', 'type', 'points', 'sort_order')]);

        return $this->success($quiz);
    }

    public function start(Request $request, Quiz $quiz): JsonResponse
    {
        $attempt = QuizAttempt::create([
            'user_id' => $request->user()->id,
            'quiz_id' => $quiz->id,
            'started_at' => now(),
        ]);

        $quiz->load('questions.options:id,quiz_question_id,option_text');

        return $this->success([
            'attempt' => $attempt,
            'quiz' => $quiz,
        ]);
    }

    public function submit(Request $request, Quiz $quiz): JsonResponse
    {
        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:quiz_questions,id',
            'answers.*.option_ids' => 'required|array',
        ]);

        $questions = QuizQuestion::where('quiz_id', $quiz->id)->with('options')->get();
        $totalPoints = $questions->sum('points');
        $earnedPoints = 0;

        foreach ($validated['answers'] as $answer) {
            $question = $questions->firstWhere('id', $answer['question_id']);
            if (! $question) {
                continue;
            }

            $correctIds = $question->options->where('is_correct', true)->pluck('id')->sort()->values()->toArray();
            $selectedIds = collect($answer['option_ids'])->sort()->values()->toArray();

            if ($correctIds === $selectedIds) {
                $earnedPoints += $question->points;
            }
        }

        $score = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100) : 0;
        $passed = $score >= $quiz->pass_score;

        $attempt = QuizAttempt::create([
            'user_id' => $request->user()->id,
            'quiz_id' => $quiz->id,
            'score' => $score,
            'passed' => $passed,
            'answers' => $validated['answers'],
            'started_at' => now(),
            'completed_at' => now(),
        ]);

        return $this->success([
            'attempt' => $attempt,
            'score' => $score,
            'passed' => $passed,
            'pass_score' => $quiz->pass_score,
        ], $passed ? 'Chúc mừng! Bạn đã vượt qua bài kiểm tra' : 'Bạn chưa đạt điểm yêu cầu');
    }
}
