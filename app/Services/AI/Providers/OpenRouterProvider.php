<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\Concerns\ConfiguresAIHttpClient;
use App\Services\AI\Exceptions\AIProviderException;

class OpenRouterProvider implements AIProviderInterface
{
    use ConfiguresAIHttpClient;

    public function name(): string
    {
        return 'openrouter';
    }

    public function ask(array $messages): string
    {
        $apiKey = config('ai.openrouter.api_key');

        if (! $apiKey) {
            throw new AIProviderException('OpenRouter API key is empty.');
        }

        $response = $this->aiHttp()
            ->withToken($apiKey)
            ->withHeaders([
                'HTTP-Referer' => config('app.url'),
                'X-Title' => config('app.name'),
            ])
            ->acceptJson()
            ->post(rtrim(config('ai.openrouter.base_url'), '/').'/chat/completions', [
                'model' => config('ai.openrouter.model'),
                'messages' => $messages,
                'temperature' => 0.3,
            ]);

        if ($response->failed()) {
            throw new AIProviderException('OpenRouter failed with HTTP '.$response->status());
        }

        $content = trim((string) data_get($response->json(), 'choices.0.message.content'));

        if ($content === '') {
            throw new AIProviderException('OpenRouter returned empty content.');
        }

        return $content;
    }
}
