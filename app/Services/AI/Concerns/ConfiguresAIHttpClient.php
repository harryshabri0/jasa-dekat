<?php

namespace App\Services\AI\Concerns;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

trait ConfiguresAIHttpClient
{
    protected function aiHttp(): PendingRequest
    {
        $request = Http::timeout(config('ai.timeout'));

        if (! config('ai.verify_ssl', true)) {
            return $request->withoutVerifying();
        }

        $caBundle = config('ai.ca_bundle');

        if (is_string($caBundle) && $caBundle !== '') {
            return $request->withOptions(['verify' => $caBundle]);
        }

        return $request;
    }
}
