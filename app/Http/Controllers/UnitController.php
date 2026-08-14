<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Theme;
use App\Models\Unit;
use App\Services\NaturalSearchParser;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    /**
     * Daftar unit dekorasi + pencarian.
     * Mendukung pencarian bahasa natural, contoh:
     * "dekorasi ulang tahun anak budget 200 ribu tema balon"
     * -> otomatis jadi filter kategori "Tema Karakter"+"Balon" dan harga <= 200.000
     * Juga bisa deteksi nama tema acara (mis. "safari", "superhero", "y2k").
     */
    public function index(Request $request)
    {
        $query = Unit::with('categories', 'themes')->orderBy('name');
        $search = $request->query('search');
        $parsed = null;

        if ($search) {
            $parsed = NaturalSearchParser::parse($search);

            if ($parsed['budget']) {
                $query->where('price_per_day', '<=', $parsed['budget']);
            }

            if (! empty($parsed['category_ids'])) {
                $query->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $parsed['category_ids']));
            }

            if (! empty($parsed['theme_ids'])) {
                $query->whereHas('themes', fn ($q) => $q->whereIn('themes.id', $parsed['theme_ids']));
            }

            if (! empty($parsed['keywords'])) {
                $query->where('name', 'like', '%'.$parsed['keywords'].'%');
            } elseif (! $parsed['budget'] && empty($parsed['category_ids']) && empty($parsed['theme_ids'])) {
                // Tidak ada pola natural language terdeteksi -> perlakukan sebagai pencarian nama biasa.
                $query->where('name', 'like', '%'.$search.'%');
            }
        }

        if ($categoryId = $request->query('category')) {
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $categoryId));
        }

        if ($themeId = $request->query('theme')) {
            $query->whereHas('themes', fn ($q) => $q->where('themes.id', $themeId));
        }

        $units = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $themesByAge = Theme::orderBy('group_label')->orderBy('name')->get()->groupBy('age_group');

        return view('units.index', compact('units', 'categories', 'themesByAge', 'search', 'parsed'));
    }

    public function show(Unit $unit)
    {
        $unit->load('categories', 'themes');

        return view('units.show', compact('unit'));
    }
}
