<?php

namespace App\Models;

use App\Support\ImageUpload;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    public const CATEGORIES = [
        'Kegiatan Tim',
        'Produksi Konten',
        'Live Streaming',
        'Pencapaian',
        'Event & Workshop',
    ];

    protected $fillable = [
        'title',
        'category',
        'description',
        'image',
        'taken_at',
    ];

    protected function casts(): array
    {
        return [
            'taken_at' => 'date',
        ];
    }

    public function getImageUrlAttribute(): string
    {
        return ImageUpload::url($this->image);
    }
}
