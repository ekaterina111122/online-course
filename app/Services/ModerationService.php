<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class ModerationService
{
    protected const MODEL = 'llama3.1';
    protected const CACHE_TTL = 3600;

   public function moderate(string $text): array
{
    $cacheKey = 'moderation_' . md5($text);
    if (Cache::has($cacheKey)) {
        return Cache::get($cacheKey);
    }
    if ($this->hasProfanity($text)) {
        return $this->saveResult($cacheKey, false, 'Отзыв содержит нецензурную лексику');
    }
    $host = config('services.ollama.host', 'http://127.0.0.1:11434');
    try {
        $response = Http::timeout(10)->post($host . '/api/generate', [
            'model' => self::MODEL,
            'prompt' => "Ты строгий модератор...",
            'stream' => false,
            'options' => ['temperature' => 0.0, 'num_predict' => 10],
        ]);
        if ($response->successful()) {
            $answer = trim($response->json('response') ?? '');
            if (stripos($answer, 'BLOCK') !== false) {
                return $this->saveResult($cacheKey, false, 'Отзыв содержит неприемлемые выражения');
            }
        }
    } catch (\Exception $e) {
        Log::error('Ollama exception, allowing review', ['error' => $e->getMessage()]);
    }

    return $this->saveResult($cacheKey, true, null);
}

   private function hasProfanity(string $text): bool
{
    $badWords = [
        'блять', 'бля', 'сука', 'суки', 'сучка', 'хуй', 'хуя', 'пизда', 'пиздец',
        'ебать', 'ебанный', 'ебучий', 'нахер', 'нахуй', 'залупа', 'мудак', 'гандон',
        'пидор', 'тварь', 'сволочь', 'блядина', 'хуесос', 'проститутка', 'шлюха',
        'редиска', 'дурак', 'дура', 'дурачок', 'иди ты'
    ];
    $lower = mb_strtolower($text);
    foreach ($badWords as $word) {
        if (mb_strpos($lower, $word) !== false) {
            return true;
        }
    }
    return false;
}

    protected function saveResult(string $key, bool $isClean, ?string $message): array
    {
        $result = ['is_clean' => $isClean, 'message' => $message];
        Cache::put($key, $result, self::CACHE_TTL);
        return $result;
    }
}