<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ThemeController extends Controller
{
    public function index()
    {
        $themes = Theme::withCount('units')
            ->orderByRaw("FIELD(age_group,'balita','anak','remaja','dewasa')")
            ->orderBy('group_label')
            ->orderBy('name')
            ->get()
            ->groupBy('age_group');

        return view('admin.themes.index', compact('themes'));
    }

    public function create()
    {
        return view('admin.themes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'age_group' => 'required|in:balita,anak,remaja,dewasa',
            'group_label' => 'nullable|string|max:255',
            'name' => ['required', 'string', 'max:255', Rule::unique('themes', 'name')],
            'description' => 'nullable|string|max:1000',
        ]);

        Theme::create($validated);

        return redirect()->route('admin.themes.index')->with('status', 'Tema berhasil ditambahkan.');
    }

    public function edit(Theme $theme)
    {
        return view('admin.themes.edit', compact('theme'));
    }

    public function update(Request $request, Theme $theme)
    {
        $validated = $request->validate([
            'age_group' => 'required|in:balita,anak,remaja,dewasa',
            'group_label' => 'nullable|string|max:255',
            'name' => ['required', 'string', 'max:255', Rule::unique('themes', 'name')->ignore($theme->id)],
            'description' => 'nullable|string|max:1000',
        ]);

        $theme->update($validated);

        return redirect()->route('admin.themes.index')->with('status', 'Tema berhasil diperbarui.');
    }

    public function destroy(Theme $theme)
    {
        $theme->delete();

        return redirect()->route('admin.themes.index')->with('status', 'Tema berhasil dihapus.');
    }
}
