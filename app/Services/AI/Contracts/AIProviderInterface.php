<?php

namespace App\Services\AI\Contracts;

interface AIProviderInterface
{
    public function name(): string;

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function ask(array $messages): string;
}

