<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AIChatSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AIChatSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_chat_link_opens_empty_chat_instead_of_latest_session(): void
    {
        $user = User::create([
            'name' => 'Customer Session',
            'email' => 'customer-session@example.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Customer,
        ]);

        $session = AIChatSession::create([
            'user_id' => $user->id,
            'title' => 'Chat lama',
        ]);

        $session->messages()->create([
            'role' => 'user',
            'content' => 'Isi chat lama jangan tampil di panel baru',
        ]);

        $this->actingAs($user)
            ->get(route('customer.ai-chat.index', ['new' => 1]))
            ->assertOk()
            ->assertSee('Mulai percakapan baru dengan CS AI.')
            ->assertDontSee('Isi chat lama jangan tampil di panel baru');
    }

    public function test_customer_chat_page_hides_internal_provider_name(): void
    {
        $user = User::create([
            'name' => 'Customer Provider Label',
            'email' => 'customer-provider-label@example.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Customer,
        ]);

        $session = AIChatSession::create([
            'user_id' => $user->id,
            'title' => 'Chat provider label',
        ]);

        $session->messages()->create([
            'role' => 'assistant',
            'content' => 'Halo, ada yang bisa dibantu?',
            'provider' => 'manual_fallback',
        ]);

        $this->actingAs($user)
            ->get(route('customer.ai-chat.index', ['session' => $session->id]))
            ->assertOk()
            ->assertSee('Halo, ada yang bisa dibantu?')
            ->assertDontSee('Provider: manual_fallback')
            ->assertDontSee('manual_fallback');
    }

    public function test_customer_can_delete_one_ai_chat_session(): void
    {
        $user = User::create([
            'name' => 'Customer Delete Session',
            'email' => 'customer-delete-session@example.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Customer,
        ]);

        $session = AIChatSession::create([
            'user_id' => $user->id,
            'title' => 'Chat yang dihapus',
        ]);
        $message = $session->messages()->create([
            'role' => 'user',
            'content' => 'Tolong hapus riwayat ini.',
        ]);

        $this->actingAs($user)
            ->delete(route('customer.ai-chat.destroy', $session))
            ->assertRedirect(route('customer.ai-chat.index', ['new' => 1]));

        $this->assertDatabaseMissing('ai_chat_sessions', [
            'id' => $session->id,
        ]);
        $this->assertDatabaseMissing('ai_chat_messages', [
            'id' => $message->id,
        ]);
    }

    public function test_customer_can_delete_all_own_ai_chat_history(): void
    {
        $user = User::create([
            'name' => 'Customer Delete All',
            'email' => 'customer-delete-all@example.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Customer,
        ]);
        $otherUser = User::create([
            'name' => 'Other Delete All',
            'email' => 'other-delete-all@example.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Customer,
        ]);

        AIChatSession::create(['user_id' => $user->id, 'title' => 'Chat 1']);
        AIChatSession::create(['user_id' => $user->id, 'title' => 'Chat 2']);
        $otherSession = AIChatSession::create(['user_id' => $otherUser->id, 'title' => 'Chat orang lain']);

        $this->actingAs($user)
            ->delete(route('customer.ai-chat.destroy-all'))
            ->assertRedirect(route('customer.ai-chat.index', ['new' => 1]));

        $this->assertDatabaseMissing('ai_chat_sessions', [
            'user_id' => $user->id,
        ]);
        $this->assertDatabaseHas('ai_chat_sessions', [
            'id' => $otherSession->id,
            'user_id' => $otherUser->id,
        ]);
    }

    public function test_customer_cannot_delete_another_users_ai_chat_session(): void
    {
        $owner = User::create([
            'name' => 'Owner AI Session',
            'email' => 'owner-ai-session-delete@example.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Customer,
        ]);
        $otherUser = User::create([
            'name' => 'Other AI Session',
            'email' => 'other-ai-session-delete@example.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Customer,
        ]);

        $session = AIChatSession::create([
            'user_id' => $owner->id,
            'title' => 'Sesi milik owner',
        ]);

        $this->actingAs($otherUser)
            ->delete(route('customer.ai-chat.destroy', $session))
            ->assertForbidden();

        $this->assertDatabaseHas('ai_chat_sessions', [
            'id' => $session->id,
            'user_id' => $owner->id,
        ]);
    }
}
