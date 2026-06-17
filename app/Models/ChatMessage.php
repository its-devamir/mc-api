<?php

namespace App\Models;

use App\Enums\ChatSenderRole;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'sender_role',
        'text',
        'file_path',
        'file_name',
    ];

    protected function casts(): array
    {
        return [
            'sender_role' => ChatSenderRole::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
