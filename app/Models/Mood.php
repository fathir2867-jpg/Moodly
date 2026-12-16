<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mood extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'description',
        'color',
        'recipe',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'recipe' => 'array',
        ];
    }

    /**
     * Pakai slug di URL, misalnya /moods/cozy.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }

    public function presets(): HasMany
    {
        return $this->hasMany(Preset::class, 'base_mood_id');
    }

    /**
     * Resep lengkap 11 slider (slider yang tidak disebut di resep bernilai 0).
     */
    public function fullRecipe(): array
    {
        return Photo::normalizeAdjustments($this->recipe ?? []);
    }

    /**
     * Nilai slider setelah dikalikan intensitas mood (0–100).
     */
    public function recipeAt(int $intensity): array
    {
        $factor = max(0, min(100, $intensity)) / 100;

        return array_map(
            fn (int $value) => (int) round($value * $factor),
            $this->fullRecipe()
        );
    }
}
