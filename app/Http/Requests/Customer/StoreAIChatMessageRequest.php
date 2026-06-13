<?php

namespace App\Http\Requests\Customer;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAIChatMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isRole(UserRole::Customer) ?? false;
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'min:2', 'max:2000'],
            'session_id' => [
                'nullable',
                'integer',
                Rule::exists('ai_chat_sessions', 'id')
                    ->where(fn ($query) => $query->where('user_id', $this->user()->id)),
            ],
        ];
    }
}
