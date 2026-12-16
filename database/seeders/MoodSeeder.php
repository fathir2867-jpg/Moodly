<?php

namespace Database\Seeders;

use App\Models\Mood;
use Illuminate\Database\Seeder;

class MoodSeeder extends Seeder
{
    /**
     * Mengisi 6 mood Moodly. Resep hanya mencantumkan slider yang berubah;
     * slider lain otomatis dianggap 0 (lihat Mood::fullRecipe()).
     */
    public function run(): void
    {
        $moods = [
            [
                'slug' => 'cozy',
                'name' => 'Cozy',
                'description' => 'Hangat dan lembut, seperti sore di kafe.',
                'color' => '#D98B5F',
                'recipe' => [
                    'hangat_dingin' => 18,
                    'kekuatan_warna' => 10,
                    'warna_lembut' => 8,
                    'ketegasan' => -4,
                ],
            ],
            [
                'slug' => 'sinematik',
                'name' => 'Sinematik',
                'description' => 'Kontras teal-oranye ala adegan film.',
                'color' => '#2F6F73',
                'recipe' => [
                    'ketegasan' => 20,
                    'area_paling_terang' => -15,
                    'area_paling_gelap' => 10,
                    'hangat_dingin' => -8,
                    'nuansa_hijau_ungu' => -6,
                    'kekuatan_warna' => -5,
                    'gelap_di_tepi' => 20,
                ],
            ],
            [
                'slug' => 'dreamy',
                'name' => 'Dreamy',
                'description' => 'Pastel terang dan sedikit berkabut.',
                'color' => '#B9A2E0',
                'recipe' => [
                    'terang' => 15,
                    'ketegasan' => -20,
                    'area_paling_gelap' => 20,
                    'hangat_dingin' => -5,
                    'nuansa_hijau_ungu' => 10,
                    'kekuatan_warna' => -15,
                    'warna_lembut' => 10,
                ],
            ],
            [
                'slug' => 'moody',
                'name' => 'Moody',
                'description' => 'Gelap, dalam, dan penuh cerita.',
                'color' => '#4A4E69',
                'recipe' => [
                    'terang' => -15,
                    'ketegasan' => 15,
                    'area_paling_terang' => -20,
                    'area_paling_gelap' => -10,
                    'hangat_dingin' => -10,
                    'kekuatan_warna' => -25,
                    'gelap_di_tepi' => 30,
                ],
            ],
            [
                'slug' => 'segar',
                'name' => 'Segar',
                'description' => 'Cerah dan hijau, cocok untuk outdoor.',
                'color' => '#6BBF8A',
                'recipe' => [
                    'terang' => 8,
                    'ketegasan' => 10,
                    'area_paling_gelap' => 10,
                    'hangat_dingin' => -4,
                    'nuansa_hijau_ungu' => -10,
                    'kekuatan_warna' => 15,
                    'warna_lembut' => 20,
                    'ketajaman' => 10,
                ],
            ],
            [
                'slug' => 'retro',
                'name' => 'Retro',
                'description' => 'Kuning hangat seperti film lama.',
                'color' => '#C9A227',
                'recipe' => [
                    'ketegasan' => -10,
                    'area_paling_gelap' => 15,
                    'hangat_dingin' => 25,
                    'nuansa_hijau_ungu' => 8,
                    'kekuatan_warna' => -15,
                    'gelap_di_tepi' => 15,
                    'efek_butiran' => 35,
                ],
            ],
        ];

        foreach ($moods as $index => $mood) {
            Mood::updateOrCreate(
                ['slug' => $mood['slug']],
                $mood + ['sort_order' => $index + 1]
            );
        }
    }
}
