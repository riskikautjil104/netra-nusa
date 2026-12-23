<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'revisionable_type',
    'revisionable_id',
    'user_id',
    'title',
    'slug',
    'excerpt',
    'body',
    'status',
    'note',
    'created_at',
])]
class Revision extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'created_at' => 'datetime',
        ];
    }

    public function revisionable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
