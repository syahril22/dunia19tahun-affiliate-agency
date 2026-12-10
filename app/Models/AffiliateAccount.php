<?php

namespace App\Models;
use App\Support\ImageUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AffiliateAccount extends Model
{
    public const PLATFORMS = ['TikTok', 'Shopee'];

    public const STATUSES = ['Aktif', 'Evaluasi'];

    protected $fillable = [
        'account_name',
        'username',
        'platform',
        'niche',
        'target_audience',
        'responsible_person',
        'employee_id',
        'monthly_target',
        'status',
        'profile_image',
        'description',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function contentPerformances(): HasMany
    {
        return $this->hasMany(ContentPerformance::class);
    }

    public function getImageUrlAttribute(): string
    {
        return ImageUpload::url($this->profile_image);
    }
}
