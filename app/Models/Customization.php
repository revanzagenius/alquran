<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'value',
        'price_adjustment',
        'is_active'
    ];

    protected $casts = [
        'price_adjustment' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Scope untuk filter berdasarkan type
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type)->where('is_active', true);
    }

    // Get formatted price adjustment
    public function getFormattedPriceAdjustmentAttribute()
    {
        if ($this->price_adjustment > 0) {
            return '+ Rp ' . number_format($this->price_adjustment, 0, ',', '.');
        } elseif ($this->price_adjustment < 0) {
            return '- Rp ' . number_format(abs($this->price_adjustment), 0, ',', '.');
        }
        return 'GRATIS';
    }
}
