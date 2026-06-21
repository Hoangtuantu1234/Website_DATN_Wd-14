<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;

    protected string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key', '');
    }

    public function chat(string $prompt, ?string $context = null): string
    {
        if (empty($this->apiKey)) {
            return 'AI service chưa được cấu hình. Vui lòng thêm GEMINI_API_KEY vào file .env';
        }

        $fullPrompt = $context
            ? "Context bài giảng:\n{$context}\n\nCâu hỏi của học viên: {$prompt}"
            : $prompt;

        try {
            $response = Http::timeout(30)->post("{$this->baseUrl}?key={$this->apiKey}", [
                'contents' => [
                    ['parts' => [['text' => $fullPrompt]]],
                ],
            ]);

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text', 'Không thể tạo phản hồi.');
            }

            Log::error('Gemini API error', ['response' => $response->body()]);

            return 'Đã xảy ra lỗi khi gọi AI. Vui lòng thử lại sau.';
        } catch (\Exception $e) {
            Log::error('Gemini API exception', ['message' => $e->getMessage()]);

            return 'Không thể kết nối dịch vụ AI.';
        }
    }

    public function summarize(string $content): string
    {
        return $this->chat("Hãy tóm tắt nội dung bài giảng sau bằng tiếng Việt, liệt kê các ý chính:\n\n{$content}");
    }
}
