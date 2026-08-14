<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Balon', 'description' => 'Dekorasi balon berbagai bentuk dan warna'],
            ['name' => 'Backdrop', 'description' => 'Latar dekorasi untuk area foto/panggung'],
            ['name' => 'Photobooth', 'description' => 'Properti dan perlengkapan photobooth'],
            ['name' => 'Lighting', 'description' => 'Lampu hias dan pencahayaan dekorasi'],
            ['name' => 'Furniture', 'description' => 'Meja, kursi, dan perabot pendukung acara'],
            ['name' => 'Karpet', 'description' => 'Karpet dan alas lantai untuk acara'],
            ['name' => 'Tema Karakter', 'description' => 'Dekorasi bertema karakter kartun/tokoh favorit'],
            ['name' => 'Signage & Cake Table', 'description' => 'Meja kue, signage nama/usia, dan cake topper'],
            ['name' => 'Costume & Props', 'description' => 'Kostum, aksesori foto, dan properti tangan'],
            ['name' => 'Tableware & Bar', 'description' => 'Peralatan meja makan, bar, dan minuman'],
            ['name' => 'Sound System', 'description' => 'Speaker, mikrofon, dan perlengkapan audio'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category['name']], $category);
        }
    }
}
