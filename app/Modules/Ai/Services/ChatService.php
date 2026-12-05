<?php

namespace App\Modules\Ai\Services;

use App\Modules\Ai\Repositories\KnowledgeRepository;
use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatService
{
    public function __construct(
        protected KnowledgeRepository $knowledgeRepository
    ) {}

    public function ask(string $question, ?int $userId = null): array
    {
        $chunks = $this->knowledgeRepository->search($question, 3);
        $context = $chunks->pluck('content')->implode("\n\n");

        $systemPrompt = "Anda adalah Mangrove AI, asisten virtual ramah untuk Hutan Mangrove Explore. "
            . "Jawab pertanyaan pengguna dengan singkat dan ramah. "
            . "Gunakan konteks berikut jika relevan:\n\n"
            . "KONTEKS:\n" . ($context ?: "Tidak ada konteks spesifik.") . "\n\n"
            . "PERTANYAAN: " . $question;

        $apiKey = env('GEMINI_API_KEY');
        $answer = "Maaf, layanan AI sedang sibuk. Coba lagi nanti.";

        if ($apiKey) {
            try {
                // HANYA kirim x-goog-api-key, TANPA Authorization, TANPA ?key=
                $response = Http::withHeaders([
                    'x-goog-api-key' => $apiKey,
                    'Content-Type' => 'application/json',
                ])->timeout(30)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent",
                    [
                        'contents' => [
                            ['parts' => [['text' => $systemPrompt]]]
                        ]
                    ]
                );

                if ($response->successful()) {
                    $data = $response->json();
                    $answer = $data['candidates'][0]['content']['parts'][0]['text'] ?? $answer;
                } else {
                    $errorBody = $response->json();
                    $answer = "DEBUG API ERROR: " . json_encode($errorBody);
                }
            } catch (\Exception $e) {
                Log::error('Gemini API Exception: ' . $e->getMessage());
                $answer = "Exception: " . $e->getMessage();
            }
        }

        ChatLog::create([
            'user_id' => $userId,
            'question' => $question,
            'answer' => $answer,
            'source_chunk_ids' => $chunks->pluck('id')->toArray(),
        ]);

        return [
            'answer' => $answer,
            'sources' => $chunks->pluck('title')->toArray(),
        ];
    }
}