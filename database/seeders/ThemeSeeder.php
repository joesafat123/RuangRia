<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $themes = [
            // ===== Balita (1–4 Tahun) =====
            ['age_group' => 'balita', 'group_label' => 'Dunia Hewan & Alam', 'name' => 'Safari / Jungle Adventure'],
            ['age_group' => 'balita', 'group_label' => 'Dunia Hewan & Alam', 'name' => 'Under the Sea'],
            ['age_group' => 'balita', 'group_label' => 'Dunia Hewan & Alam', 'name' => 'Farmyard / Barnyard'],
            ['age_group' => 'balita', 'group_label' => 'Karakter Kartun Favorit', 'name' => 'Cocomelon / Baby Shark'],
            ['age_group' => 'balita', 'group_label' => 'Karakter Kartun Favorit', 'name' => 'Winnie the Pooh / Mickey & Minnie Mouse'],
            ['age_group' => 'balita', 'group_label' => 'Eksplorasi & Warna', 'name' => 'Rainbow & Cloud'],
            ['age_group' => 'balita', 'group_label' => 'Eksplorasi & Warna', 'name' => 'Little Construction / Transportation'],

            // ===== Anak-Anak (5–12 Tahun) =====
            ['age_group' => 'anak', 'group_label' => 'Petualangan & Fantasi', 'name' => 'Superhero / Avengers / Spider-Man'],
            ['age_group' => 'anak', 'group_label' => 'Petualangan & Fantasi', 'name' => 'Princess & Castle / Frozen / Disney Princess'],
            ['age_group' => 'anak', 'group_label' => 'Petualangan & Fantasi', 'name' => 'Space & Astronaut'],
            ['age_group' => 'anak', 'group_label' => 'Permainan & Hobi', 'name' => 'Building Bricks / Lego'],
            ['age_group' => 'anak', 'group_label' => 'Permainan & Hobi', 'name' => 'Gaming Zone (Minecraft, Roblox, dll)'],
            ['age_group' => 'anak', 'group_label' => 'Permainan & Hobi', 'name' => 'Dinosaur Exploration / Jurassic World'],
            ['age_group' => 'anak', 'group_label' => 'Aktivitas Interaktif', 'name' => 'Cooking / Baking Class Party'],
            ['age_group' => 'anak', 'group_label' => 'Aktivitas Interaktif', 'name' => 'Art & Craft / Paint Party'],

            // ===== Remaja (13–17 Tahun) =====
            ['age_group' => 'remaja', 'group_label' => 'Tradisi Sweet 16 / Sweet 17', 'name' => 'Royal Gala / Fairytale Princess'],
            ['age_group' => 'remaja', 'group_label' => 'Tradisi Sweet 16 / Sweet 17', 'name' => 'Glow in the Dark / Neon Party'],
            ['age_group' => 'remaja', 'group_label' => 'Tradisi Sweet 16 / Sweet 17', 'name' => 'Hollywood Red Carpet'],
            ['age_group' => 'remaja', 'group_label' => 'Kasual & Estetik Remaja', 'name' => 'Y2K / 2000s Aesthetic'],
            ['age_group' => 'remaja', 'group_label' => 'Kasual & Estetik Remaja', 'name' => 'Boho Chic / Festival Vibe'],
            ['age_group' => 'remaja', 'group_label' => 'Kasual & Estetik Remaja', 'name' => 'Cozy Sleepover / Pajama Party'],

            // ===== Dewasa (18+ Tahun) =====
            ['age_group' => 'dewasa', 'group_label' => 'Elegant & Glamour', 'name' => 'Black-Tie / All-White Party'],
            ['age_group' => 'dewasa', 'group_label' => 'Elegant & Glamour', 'name' => 'Great Gatsby / 1920s Retro'],
            ['age_group' => 'dewasa', 'group_label' => 'Elegant & Glamour', 'name' => 'Casino Night / Vegas Style'],
            ['age_group' => 'dewasa', 'group_label' => 'Casual & Social', 'name' => 'BBQ & Backyard Lounge'],
            ['age_group' => 'dewasa', 'group_label' => 'Casual & Social', 'name' => 'Cocktail & Mocktail Party'],
            ['age_group' => 'dewasa', 'group_label' => 'Casual & Social', 'name' => 'Karaoke / Music Night'],
            ['age_group' => 'dewasa', 'group_label' => 'Outdoor & Nature', 'name' => 'Picnic & Garden Gathering'],
            ['age_group' => 'dewasa', 'group_label' => 'Outdoor & Nature', 'name' => 'Rooftop City View'],
            ['age_group' => 'dewasa', 'group_label' => 'Outdoor & Nature', 'name' => 'Tropical / Beach Sunset'],
            ['age_group' => 'dewasa', 'group_label' => 'Nostalgia & Pop Culture', 'name' => 'Decade Theme (70s / 80s / 90s)'],
            ['age_group' => 'dewasa', 'group_label' => 'Nostalgia & Pop Culture', 'name' => 'Movie / Series Fanatics'],
        ];

        foreach ($themes as $theme) {
            Theme::updateOrCreate(['name' => $theme['name']], $theme);
        }
    }
}
