<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Preset extends Model
{
    protected $fillable = [
        'name',
        'adjustments',
        'base_mood_id',
    ];

    protected function casts(): array
    {
        return [
            'adjustments' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function baseMood(): BelongsTo
    {
        return $this->belongsTo(Mood::class, 'base_mood_id');
    }
}
