<?php

namespace App\Models;

use App\Support\ImageUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    public const STATUSES = ['Aktif', 'Nonaktif'];

    protected $fillable = [
        'name',
        'position',
        'email',
        'phone',
        'joined_at',
        'photo',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'joined_at' => 'date',
        ];
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function affiliateAccounts(): HasMany
    {
        return $this->hasMany(AffiliateAccount::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? ImageUpload::url($this->photo) : null;
    }

    public function getInitialAttribute(): string
    {
        return strtoupper(substr(trim($this->name), 0, 1));
    }
}
