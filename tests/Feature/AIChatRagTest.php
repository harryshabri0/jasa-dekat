<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\AI\AIChatService;
use Database\Seeders\AIKnowledgeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AIChatRagTest extends TestCase
{
    use RefreshDatabase;

    public function test_cs_ai_uses_rag_sources_when_ai_provider_falls_back(): void
    {
        config(['ai.providers' => []]);
        $this->seed(AIKnowledgeSeeder::class);

        $user = User::create([
            'name' => 'Customer Test',
            'email' => 'customer-rag@example.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Customer,
        ]);

        $result = app(AIChatService::class)->send($user, 'AC saya kurang dingin, masuk kategori apa?');
        $assistantMessage = $result['assistant_message'];

        $this->assertSame('manual_fallback', $assistantMessage->provider);
        $this->assertNotEmpty($assistantMessage->rag_sources);
        $this->assertStringContainsString('Servis Elektronik', $assistantMessage->content);
        $this->assertSame('Panduan memilih kategori jasa', $assistantMessage->rag_sources[0]['title']);
    }

    public function test_cs_ai_answers_light_greeting_when_ai_provider_falls_back(): void
    {
        config(['ai.providers' => []]);

        $user = User::create([
            'name' => 'Customer Test',
            'email' => 'customer-greeting@example.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Customer,
        ]);

        $result = app(AIChatService::class)->send($user, 'test hallo');
        $assistantMessage = $result['assistant_message'];

        $this->assertSame('manual_fallback', $assistantMessage->provider);
        $this->assertEmpty($assistantMessage->rag_sources);
        $this->assertStringContainsString('Mau cari jasa apa hari ini?', $assistantMessage->content);
    }

    public function test_cs_ai_understands_short_ac_keyword_in_rag_fallback(): void
    {
        config(['ai.providers' => []]);
        $this->seed(AIKnowledgeSeeder::class);

        $user = User::create([
            'name' => 'Customer AC',
            'email' => 'customer-ac@example.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Customer,
        ]);

        $result = app(AIChatService::class)->send($user, 'AC');
        $assistantMessage = $result['assistant_message'];

        $this->assertSame('manual_fallback', $assistantMessage->provider);
        $this->assertNotEmpty($assistantMessage->rag_sources);
        $this->assertStringContainsString('Servis Elektronik', $assistantMessage->content);
    }
}
