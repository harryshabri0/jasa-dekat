<?php

return [
    'providers' => array_filter(array_map('trim', explode(',', env('AI_PROVIDERS', 'openrouter,groq,gemini,nvidia')))),
    'timeout' => (int) env('AI_TIMEOUT', 20),
    'verify_ssl' => (bool) env('AI_VERIFY_SSL', true),
    'ca_bundle' => env('AI_CA_BUNDLE'),
    'fallback_message' => env(
        'AI_FALLBACK_MESSAGE',
        'Maaf, CS AI sedang tidak tersedia. Anda tetap bisa mencari jasa, membuat booking, atau menghubungi admin untuk bantuan lebih lanjut.'
    ),
    'openrouter' => [
        'api_key' => env('OPENROUTER_API_KEY'),
        'model' => env('OPENROUTER_MODEL', 'deepseek/deepseek-chat'),
        'base_url' => env('OPENROUTER_BASE_URL', 'https://openrouter.ai/api/v1'),
    ],
    'groq' => [
        'api_key' => env('GROQ_API_KEY'),
        'model' => env('GROQ_MODEL', 'llama-3.1-8b-instant'),
        'base_url' => env('GROQ_BASE_URL', 'https://api.groq.com/openai/v1'),
    ],
    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-1.5-flash'),
        'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
    ],
    'nvidia' => [
        'api_key' => env('NVIDIA_API_KEY'),
        'model' => env('NVIDIA_MODEL', 'meta/llama-3.1-8b-instruct'),
        'base_url' => env('NVIDIA_BASE_URL', 'https://integrate.api.nvidia.com/v1'),
    ],
];
