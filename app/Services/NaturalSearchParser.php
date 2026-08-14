<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Theme;

class NaturalSearchParser
{
    /**
     * Sinonim kata sehari-hari -> nama kategori resmi di database.
     */
    private const SYNONYMS = [
        'anak' => 'Tema Karakter',
        'karakter' => 'Tema Karakter',
        'kartun' => 'Tema Karakter',
        'lampu' => 'Lighting',
        'cahaya' => 'Lighting',
        'meja' => 'Furniture',
        'kursi' => 'Furniture',
        'foto' => 'Photobooth',
        'fotoboot' => 'Photobooth',
        'latar' => 'Backdrop',
        'panggung' => 'Backdrop',
    ];

    /**
     * Sinonim kata sehari-hari -> nama tema acara resmi di database.
     */
    private const THEME_SYNONYMS = [
        'sweet 17' => 'Royal Gala / Fairytale Princess',
        'sweet 16' => 'Royal Gala / Fairytale Princess',
        'sweet seventeen' => 'Royal Gala / Fairytale Princess',
        'sweet sixteen' => 'Royal Gala / Fairytale Princess',
        'gatsby' => 'Great Gatsby / 1920s Retro',
        'kasino' => 'Casino Night / Vegas Style',
        'bbq' => 'BBQ & Backyard Lounge',
        'barbeku' => 'BBQ & Backyard Lounge',
        'mocktail' => 'Cocktail & Mocktail Party',
        'karaokean' => 'Karaoke / Music Night',
        'piknik' => 'Picnic & Garden Gathering',
        'pantai' => 'Tropical / Beach Sunset',
        'retro' => 'Decade Theme (70s / 80s / 90s)',
        'jurassic' => 'Dinosaur Exploration / Jurassic World',
        'lego' => 'Building Bricks / Lego',
        'astronot' => 'Space & Astronaut',
        'luar angkasa' => 'Space & Astronaut',
        'dinosaurus' => 'Dinosaur Exploration / Jurassic World',
        'princess' => 'Princess & Castle / Frozen / Disney Princess',
        'putri' => 'Princess & Castle / Frozen / Disney Princess',
        'pelangi' => 'Rainbow & Cloud',
        'laut' => 'Under the Sea',
        'peternakan' => 'Farmyard / Barnyard',
    ];

    /**
     * Parse kalimat pencarian bahasa Indonesia menjadi filter terstruktur:
     * - budget maksimal (dari kata "budget", "murah", "300rb", "500 ribu", "1 juta", dll)
     * - kategori jenis barang (dari nama kategori langsung atau sinonim umum)
     * - tema acara (dari nama tema, salah satu alias "A / B / C", atau sinonim umum)
     * - sisa kata dipakai untuk pencarian nama unit seperti biasa
     *
     * @return array{budget: ?float, category_ids: array<int>, theme_ids: array<int>, keywords: string}
     */
    public static function parse(string $query): array
    {
        $lower = mb_strtolower($query);
        $budget = self::extractBudget($lower);
        $categoryIds = self::extractCategories($lower);
        $themeIds = self::extractThemes($lower);

        $matchedCategoryNames = Category::whereIn('id', $categoryIds)->pluck('name')->map(fn ($n) => mb_strtolower($n))->all();
        $matchedThemeWords = self::matchedThemeWords($lower);

        // Buang kata angka/budget, nama kategori/tema, dan kata sinonim yang sudah
        // dikenali dari sisa kalimat, supaya sisa kata bisa dipakai untuk pencarian nama unit.
        $cleaned = preg_replace('/\d+([.,]\d+)?\s*(ribu|rb|juta|jt)?/i', ' ', $lower);
        $stopWords = array_merge(
            ['budget', 'anggaran', 'dengan', 'untuk', 'dekorasi', 'ulang tahun', 'tema', 'murah', 'rp'],
            array_keys(self::SYNONYMS),
            array_keys(self::THEME_SYNONYMS),
            $matchedCategoryNames,
            $matchedThemeWords
        );
        $cleaned = str_ireplace($stopWords, ' ', $cleaned);
        $keywords = trim(preg_replace('/\s+/', ' ', $cleaned));

        return [
            'budget' => $budget,
            'category_ids' => $categoryIds,
            'theme_ids' => $themeIds,
            'keywords' => $keywords,
        ];
    }

    private static function extractBudget(string $text): ?float
    {
        // pola: "300rb", "300 ribu", "1 juta", "1.5jt", "Rp 300.000"
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*(ribu|rb)\b/i', $text, $m)) {
            return (float) str_replace(',', '.', $m[1]) * 1000;
        }

        if (preg_match('/(\d+(?:[.,]\d+)?)\s*(juta|jt)\b/i', $text, $m)) {
            return (float) str_replace(',', '.', $m[1]) * 1_000_000;
        }

        if (preg_match('/rp\.?\s*([\d.,]+)/i', $text, $m)) {
            $numeric = preg_replace('/[.,]/', '', $m[1]);

            return (float) $numeric;
        }

        if (preg_match('/budget\s+(\d+)/i', $text, $m)) {
            return (float) $m[1];
        }

        return null;
    }

    private static function extractCategories(string $text): array
    {
        $categories = Category::pluck('id', 'name');
        $matchedIds = [];

        foreach ($categories as $name => $id) {
            if (str_contains($text, mb_strtolower($name))) {
                $matchedIds[] = $id;
            }
        }

        foreach (self::SYNONYMS as $word => $categoryName) {
            if (str_contains($text, $word) && $categories->has($categoryName)) {
                $matchedIds[] = $categories[$categoryName];
            }
        }

        return array_values(array_unique($matchedIds));
    }

    /**
     * Nama tema sering berupa gabungan alias "A / B / C" (mis. "Superhero / Avengers / Spider-Man").
     * Cocok kalau salah satu bagiannya disebut di kalimat pencarian.
     */
    private static function extractThemes(string $text): array
    {
        $themes = Theme::pluck('id', 'name');
        $matchedIds = [];

        foreach ($themes as $name => $id) {
            $parts = array_map('trim', explode('/', mb_strtolower($name)));
            foreach ($parts as $part) {
                if ($part !== '' && str_contains($text, $part)) {
                    $matchedIds[] = $id;
                    break;
                }
            }
        }

        foreach (self::THEME_SYNONYMS as $word => $themeName) {
            if (str_contains($text, $word) && $themes->has($themeName)) {
                $matchedIds[] = $themes[$themeName];
            }
        }

        return array_values(array_unique($matchedIds));
    }

    private static function matchedThemeWords(string $text): array
    {
        $themes = Theme::pluck('name');
        $words = [];

        foreach ($themes as $name) {
            $parts = array_map('trim', explode('/', mb_strtolower($name)));
            foreach ($parts as $part) {
                if ($part !== '' && str_contains($text, $part)) {
                    $words[] = $part;
                }
            }
        }

        return $words;
    }
}
