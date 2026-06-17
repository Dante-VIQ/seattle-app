<?php

// app/Models/Service.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'icon',
        'image',
        'base_price',
        'price_label',
        'is_active',
        'display_order',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'base_price'   => 'decimal:2',
        'display_order'=> 'integer',
    ];

    protected static function booted()
    {
        static::saving(function (Service $service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->name);
            }
        });
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order')->orderBy('name');
    }

    // Price formatted
    public function getFormattedPriceAttribute(): ?string
    {
        return $this->base_price ? '$' . number_format($this->base_price, 2) : null;
    }
}