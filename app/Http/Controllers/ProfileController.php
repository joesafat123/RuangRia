<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Setiap user hanya boleh punya SATU profile.
     * Form ini dipakai baik untuk membuat maupun mengubah profil sendiri.
     */
    public function edit(Request $request)
    {
        $profile = $request->user()->profile;

        return view('profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'identity_number' => 'required|string|max:30',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:L,P',
        ]);

        // updateOrCreate menjamin 1 user hanya punya 1 profile (relasi one-to-one).
        $request->user()->profile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        return redirect()->route('profile.edit')
            ->with('status', 'Profil berhasil disimpan. Anda kini terdaftar sebagai anggota.');
    }
}
