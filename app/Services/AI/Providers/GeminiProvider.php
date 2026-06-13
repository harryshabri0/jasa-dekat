<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\Concerns\ConfiguresAIHttpClient;
use App\Services\AI\Exceptions\AIProviderException;

class GeminiProvider implements AIProviderInterface
{
    use ConfiguresAIHttpClient;

    public function name(): string
    {
        return 'gemini';
    }

    public function ask(array $messages): string
    {
        $apiKey = config('ai.gemini.api_key');

        if (! $apiKey) {
            throw new AIProviderException('Gemini API key is empty.');
        }

        $system = collect($messages)->firstWhere('role', 'system')['content'] ?? '';
        $contents = collect($messages)
            ->reject(fn (array $message): bool => $message['role'] === 'system')
            ->map(fn (array $message): array => [
                'role' => $message['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [
                    ['text' => $message['content']],
                ],
            ])
            ->values()
            ->all();

        $payload = [
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.3,
            ],
        ];

        if ($system !== '') {
            $payload['systemInstruction'] = [
                'parts' => [
                    ['text' => $system],
                ],
            ];
        }

        $endpoint = sprintf(
            '%s/models/%s:generateContent',
            rtrim(config('ai.gemini.base_url'), '/'),
            config('ai.gemini.model')
        );

        $response = $this->aiHttp()
            ->withHeaders(['x-goog-api-key' => $apiKey])
            ->acceptJson()
            ->post($endpoint, $payload);

        if ($response->failed()) {
            throw new AIProviderException('Gemini failed with HTTP '.$response->status());
        }

        $content = trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text'));

        if ($content === '') {
            throw new AIProviderException('Gemini returned empty content.');
        }

        return $content;
    }
}
