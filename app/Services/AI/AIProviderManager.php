<?php

namespace App\Services\AI;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\Providers\GeminiProvider;
use App\Services\AI\Providers\GroqProvider;
use App\Services\AI\Providers\NvidiaProvider;
use App\Services\AI\Providers\OpenRouterProvider;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Throwable;

class AIProviderManager
{
    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     * @return array{content: string, provider: string}
     */
    public function ask(array $messages): array
    {
        foreach (config('ai.providers', []) as $providerName) {
            try {
                $provider = $this->make($providerName);
                $content = $provider->ask($messages);

                return [
                    'content' => $content,
                    'provider' => $provider->name(),
                ];
            } catch (Throwable $exception) {
                Log::warning('AI provider failed', [
                    'provider' => $providerName,
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        return [
            'content' => config('ai.fallback_message'),
            'provider' => 'manual_fallback',
        ];
    }

    private function make(string $provider): AIProviderInterface
    {
        return match ($provider) {
            'openrouter' => new OpenRouterProvider,
            'groq' => new GroqProvider,
            'gemini' => new GeminiProvider,
            'nvidia' => new NvidiaProvider,
            default => throw new InvalidArgumentException("Unknown AI provider [{$provider}]."),
        };
    }
}

