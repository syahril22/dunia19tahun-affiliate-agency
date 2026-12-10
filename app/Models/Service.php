<?php

namespace App\Models;

use App\Support\ImageUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public const CATEGORIES = [
        'Manajemen Akun',
        'Produksi Konten',
        'Live Streaming',
        'Konsultasi & Pelatihan',
        'Kerja Sama Brand',
    ];

    protected $fillable = [
        'name',
        'slug',
        'category',
        'short_description',
        'description',
        'features',
        'price',
        'price_unit',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getFeatureListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->features))));
    }

    public function getImageUrlAttribute(): string
    {
        return ImageUpload::url($this->image);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }
}
