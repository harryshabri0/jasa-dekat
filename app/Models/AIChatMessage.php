<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIChatMessage extends Model
{
    use HasFactory;

    protected $table = 'ai_chat_messages';

    protected $fillable = [
        'session_id',
        'role',
        'content',
        'provider',
        'rag_sources',
    ];

    protected function casts(): array
    {
        return [
            'rag_sources' => 'array',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(AIChatSession::class, 'session_id');
    }
}
