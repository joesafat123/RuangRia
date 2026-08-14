<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'price_per_day',
        'replacement_cost',
        'image',
        'status',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'replacement_cost' => 'decimal:2',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_unit');
    }

    public function themes()
    {
        return $this->belongsToMany(Theme::class, 'theme_unit');
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'tersedia';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'tersedia' => 'Tersedia',
            'disewa' => 'Disewa',
            'perbaikan' => 'Perbaikan',
            'rusak' => 'Rusak',
            'hilang' => 'Hilang',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeColor(): string
    {
        return match ($this->status) {
            'tersedia' => 'success',
            'disewa' => 'secondary',
            'perbaikan' => 'warning',
            'rusak' => 'danger',
            'hilang' => 'dark',
            default => 'secondary',
        };
    }
}
