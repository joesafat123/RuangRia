<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Theme;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::with('categories')->orderBy('name');

        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $units = $query->paginate(10)->withQueryString();

        return view('admin.units.index', compact('units', 'search'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $themesByAge = $this->themesByAge();

        return view('admin.units.create', compact('categories', 'themesByAge'));
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        $unit = Unit::create($validated);
        $unit->categories()->sync($request->input('categories', []));
        $unit->themes()->sync($request->input('themes', []));

        return redirect()->route('admin.units.index')->with('status', 'Unit berhasil ditambahkan.');
    }

    public function edit(Unit $unit)
    {
        $categories = Category::orderBy('name')->get();
        $themesByAge = $this->themesByAge();
        $unit->load('categories', 'themes');

        return view('admin.units.edit', compact('unit', 'categories', 'themesByAge'));
    }

    public function update(Request $request, Unit $unit)
    {
        $validated = $this->validated($request, $unit->id);

        $unit->update($validated);
        $unit->categories()->sync($request->input('categories', []));
        $unit->themes()->sync($request->input('themes', []));

        return redirect()->route('admin.units.index')->with('status', 'Unit berhasil diperbarui.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();

        return redirect()->route('admin.units.index')->with('status', 'Unit berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('units', 'code')->ignore($ignoreId)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price_per_day' => 'required|numeric|min:0',
            'replacement_cost' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,disewa,perbaikan,rusak,hilang',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'themes' => 'nullable|array',
            'themes.*' => 'exists:themes,id',
        ]);
    }

    private function themesByAge()
    {
        return Theme::orderBy('group_label')->orderBy('name')->get()
            ->groupBy('age_group');
    }
}
