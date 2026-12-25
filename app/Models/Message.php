<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['sender_id', 'recipient_id', 'body', 'read_at'])]
class Message extends Model
{
    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    #[Scope]
    protected function between(Builder $query, User $one, User $other): void
    {
        $query->where(fn (Builder $either) => $either
            ->where(fn (Builder $sent) => $sent->where('sender_id', $one->id)->where('recipient_id', $other->id))
            ->orWhere(fn (Builder $received) => $received->where('sender_id', $other->id)->where('recipient_id', $one->id)));
    }
}
