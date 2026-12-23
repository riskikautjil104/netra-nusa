<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'organization', 'email', 'topic', 'message', 'consent_at', 'ip_address'])]
class ContactMessage extends Model
{
    public const TOPICS = [
        'Pertanyaan Umum',
        'Kolaborasi & Kemitraan',
        'Permintaan Data / Publikasi',
        'Media & Wawancara',
        'Lainnya',
    ];

    protected function casts(): array
    {
        return [
            'consent_at' => 'datetime',
            'handled_at' => 'datetime',
        ];
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
