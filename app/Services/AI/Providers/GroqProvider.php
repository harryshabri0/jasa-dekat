<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\Concerns\ConfiguresAIHttpClient;
use App\Services\AI\Exceptions\AIProviderException;

class GroqProvider implements AIProviderInterface
{
    use ConfiguresAIHttpClient;

    public function name(): string
    {
        return 'groq';
    }

    public function ask(array $messages): string
    {
        $apiKey = config('ai.groq.api_key');

        if (! $apiKey) {
            throw new AIProviderException('Groq API key is empty.');
        }

        $response = $this->aiHttp()
            ->withToken($apiKey)
            ->acceptJson()
            ->post(rtrim(config('ai.groq.base_url'), '/').'/chat/completions', [
                'model' => config('ai.groq.model'),
                'messages' => $messages,
                'temperature' => 0.3,
            ]);

        if ($response->failed()) {
            throw new AIProviderException('Groq failed with HTTP '.$response->status());
        }

        $content = trim((string) data_get($response->json(), 'choices.0.message.content'));

        if ($content === '') {
            throw new AIProviderException('Groq returned empty content.');
        }

        return $content;
    }
}
