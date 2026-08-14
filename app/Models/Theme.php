<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    protected $fillable = [
        'age_group',
        'group_label',
        'name',
        'description',
    ];

    public function units()
    {
        return $this->belongsToMany(Unit::class, 'theme_unit');
    }

    public static function ageGroupLabel(string $ageGroup): string
    {
        return match ($ageGroup) {
            'balita' => 'Balita (1–4 Tahun)',
            'anak' => 'Anak-Anak (5–12 Tahun)',
            'remaja' => 'Remaja (13–17 Tahun)',
            'dewasa' => 'Dewasa (18+ Tahun)',
            default => ucfirst($ageGroup),
        };
    }
}
