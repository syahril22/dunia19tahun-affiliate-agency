<?php

namespace App\Models;

use App\Support\ImageUpload;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'company_name',
        'tagline',
        'about',
        'vision',
        'mission',
        'owner_name',
        'founded_year',
        'email',
        'phone',
        'address',
        'instagram',
        'tiktok',
        'logo',
    ];

    /** Misi disimpan per baris, ditampilkan sebagai daftar. */
    public function getMissionListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->mission))));
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? ImageUpload::url($this->logo) : null;
    }

    /** Mengambil profil perusahaan (hanya 1 data). */
    public static function current(): ?self
    {
        return static::query()->first();
    }
}
