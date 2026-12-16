<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * 11 slider Moodly beserta rentang nilainya.
     * Nama key mengikuti nama slider ramah di desain.
     */
    public const SLIDERS = [
        // Cahaya
        'terang'             => ['label' => 'Terang',             'min' => -100, 'max' => 100],
        'ketegasan'          => ['label' => 'Ketegasan',          'min' => -100, 'max' => 100],
        'area_paling_terang' => ['label' => 'Area Paling Terang', 'min' => -100, 'max' => 100],
        'area_paling_gelap'  => ['label' => 'Area Paling Gelap',  'min' => -100, 'max' => 100],
        // Warna
        'hangat_dingin'      => ['label' => 'Hangat-Dingin',      'min' => -100, 'max' => 100],
        'nuansa_hijau_ungu'  => ['label' => 'Nuansa Hijau-Ungu',  'min' => -100, 'max' => 100],
        'kekuatan_warna'     => ['label' => 'Kekuatan Warna',     'min' => -100, 'max' => 100],
        'warna_lembut'       => ['label' => 'Warna Lembut',       'min' => -100, 'max' => 100],
        // Efek
        'ketajaman'          => ['label' => 'Ketajaman',          'min' => 0,    'max' => 100],
        'gelap_di_tepi'      => ['label' => 'Gelap di Tepi',      'min' => 0,    'max' => 100],
        'efek_butiran'       => ['label' => 'Efek Butiran',       'min' => 0,    'max' => 100],
    ];

    public const MODES = ['otomatis', 'mood', 'manual'];

    public const CROP_RATIOS = ['1:1', '4:5', '9:16'];

    protected $fillable = [
        'original_name',
        'original_path',
        'thumbnail_path',
        'mime_type',
        'size',
        'width',
        'height',
        'mode',
        'mood_id',
        'mood_intensity',
        'adjustments',
        'ai_analysis',
        'crop_ratio',
        'rotation',
    ];

    protected $attributes = [
        'mode' => 'otomatis',
        'rotation' => 0,
    ];

    protected function casts(): array
    {
        return [
            'adjustments' => 'array',
            'ai_analysis' => 'array',
            'mood_intensity' => 'integer',
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'rotation' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mood(): BelongsTo
    {
        return $this->belongsTo(Mood::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scope (filter di halaman Draft Foto Saya)
    |--------------------------------------------------------------------------
    */

    public function scopeMode(Builder $query, ?string $mode): Builder
    {
        return in_array($mode, self::MODES, true)
            ? $query->where('mode', $mode)
            : $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor
    |--------------------------------------------------------------------------
    */

    protected function originalUrl(): Attribute
    {
        return Attribute::get(fn () => Storage::url($this->original_path));
    }

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::get(fn () => Storage::url($this->thumbnail_path ?? $this->original_path));
    }

    /**
     * Teks badge di kartu draft, misalnya "Otomatis", "Mood · Cozy", "Manual".
     */
    protected function modeLabel(): Attribute
    {
        return Attribute::get(fn () => match ($this->mode) {
            'mood' => 'Mood · ' . ($this->mood?->name ?? '-'),
            'manual' => 'Manual',
            default => 'Otomatis',
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Helper slider
    |--------------------------------------------------------------------------
    */

    /**
     * Semua slider bernilai 0 (tombol Natural / Reset).
     */
    public static function defaultAdjustments(): array
    {
        return array_fill_keys(array_keys(self::SLIDERS), 0);
    }

    /**
     * Melengkapi slider yang hilang, membuang key asing,
     * dan menjaga nilai tetap di dalam rentang min–max.
     */
    public static function normalizeAdjustments(array $input): array
    {
        $result = [];

        foreach (self::SLIDERS as $key => $rule) {
            $value = (int) ($input[$key] ?? 0);
            $result[$key] = max($rule['min'], min($rule['max'], $value));
        }

        return $result;
    }

    /**
     * Aturan validasi untuk dipakai di Form Request / controller.
     */
    public static function adjustmentRules(string $prefix = 'adjustments'): array
    {
        $rules = [$prefix => ['required', 'array']];

        foreach (self::SLIDERS as $key => $rule) {
            $rules["{$prefix}.{$key}"] = ['required', 'integer', "between:{$rule['min']},{$rule['max']}"];
        }

        return $rules;
    }
}
