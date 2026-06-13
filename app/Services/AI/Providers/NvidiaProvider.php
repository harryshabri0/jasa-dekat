<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\Concerns\ConfiguresAIHttpClient;
use App\Services\AI\Exceptions\AIProviderException;

class NvidiaProvider implements AIProviderInterface
{
    use ConfiguresAIHttpClient;

    public function name(): string
    {
        return 'nvidia';
    }

    public function ask(array $messages): string
    {
        $apiKey = config('ai.nvidia.api_key');

        if (! $apiKey) {
            throw new AIProviderException('Nvidia API key is empty.');
        }

        $response = $this->aiHttp()
            ->withToken($apiKey)
            ->acceptJson()
            ->post(rtrim(config('ai.nvidia.base_url'), '/').'/chat/completions', [
                'model' => config('ai.nvidia.model'),
                'messages' => $messages,
                'temperature' => 0.3,
            ]);

        if ($response->failed()) {
            throw new AIProviderException('Nvidia failed with HTTP '.$response->status());
        }

        $content = trim((string) data_get($response->json(), 'choices.0.message.content'));

        if ($content === '') {
            throw new AIProviderException('Nvidia returned empty content.');
        }

        return $content;
    }
}
