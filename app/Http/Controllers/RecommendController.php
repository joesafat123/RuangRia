<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Theme;
use App\Models\Unit;
use Illuminate\Http\Request;

class RecommendController extends Controller
{
    /**
     * Urutan prioritas kategori saat menyusun paket dekorasi (dipakai kalau
     * user tidak memilih tema spesifik).
     */
    private const PRIORITY = ['Backdrop', 'Balon', 'Photobooth', 'Lighting', 'Furniture', 'Karpet', 'Tema Karakter'];

    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $themesByAge = Theme::orderBy('group_label')->orderBy('name')->get()->groupBy('age_group');
        $result = null;

        if ($request->filled('budget')) {
            $validated = $request->validate([
                'guests' => 'nullable|integer|min:1|max:1000',
                'budget' => 'required|numeric|min:10000',
                'age_group' => 'nullable|in:balita,anak,remaja,dewasa',
                'theme_id' => 'nullable|exists:themes,id',
                'categories' => 'nullable|array',
                'categories.*' => 'exists:categories,id',
            ]);

            $result = $this->buildPackage(
                (float) $validated['budget'],
                (int) ($validated['guests'] ?? 0),
                $validated['categories'] ?? [],
                $validated['theme_id'] ?? null
            );
        }

        return view('recommend.index', compact('categories', 'themesByAge', 'result'));
    }

    /**
     * Algoritma greedy:
     * 1. Kalau ada tema dipilih -> prioritaskan unit yang relevan dengan tema itu.
     * 2. Susuri kategori berdasarkan urutan prioritas (atau pilihan user) untuk melengkapi paket.
     * 3. Sisa budget dipakai menambah unit tambahan termurah yang belum terpilih.
     */
    private function buildPackage(float $budget, int $guests, array $categoryIds, ?int $themeId): array
    {
        $remaining = $budget;
        $picked = collect();
        $pickedIds = [];
        $theme = $themeId ? Theme::find($themeId) : null;

        if ($theme) {
            $themedUnits = Unit::where('status', 'tersedia')
                ->whereHas('themes', fn ($q) => $q->where('themes.id', $theme->id))
                ->orderBy('price_per_day')
                ->get();

            foreach ($themedUnits as $unit) {
                if ($unit->price_per_day <= $remaining) {
                    $picked->push($unit);
                    $pickedIds[] = $unit->id;
                    $remaining -= $unit->price_per_day;
                }
            }
        }

        $priorityCategories = Category::query()
            ->when(count($categoryIds) > 0, fn ($q) => $q->whereIn('id', $categoryIds))
            ->get()
            ->sortBy(fn ($cat) => array_search($cat->name, self::PRIORITY) === false ? 99 : array_search($cat->name, self::PRIORITY));

        foreach ($priorityCategories as $category) {
            $unit = Unit::where('status', 'tersedia')
                ->whereNotIn('id', $pickedIds)
                ->whereHas('categories', fn ($q) => $q->where('categories.id', $category->id))
                ->orderBy('price_per_day')
                ->first();

            if ($unit && $unit->price_per_day <= $remaining) {
                $picked->push($unit);
                $pickedIds[] = $unit->id;
                $remaining -= $unit->price_per_day;
            }
        }

        // Sisa budget dipakai menambah unit lain termurah dulu.
        $extras = Unit::where('status', 'tersedia')
            ->whereNotIn('id', $pickedIds)
            ->orderBy('price_per_day')
            ->get();

        foreach ($extras as $unit) {
            if ($unit->price_per_day <= $remaining) {
                $picked->push($unit);
                $pickedIds[] = $unit->id;
                $remaining -= $unit->price_per_day;
            }
        }

        $tip = null;
        if ($guests > 30) {
            $tip = 'Tamu di atas 30 orang: pertimbangkan tambah unit Furniture / Karpet lebih dari 1 agar area tamu cukup luas.';
        } elseif ($guests > 0 && $guests <= 10) {
            $tip = 'Acara intim (≤10 tamu): paket ringkas seperti di bawah biasanya sudah cukup.';
        }

        $picked->each(fn ($unit) => $unit->loadMissing('categories', 'themes'));

        return [
            'units' => $picked,
            'total' => $budget - $remaining,
            'remaining' => $remaining,
            'budget' => $budget,
            'tip' => $tip,
            'theme' => $theme,
        ];
    }
}
