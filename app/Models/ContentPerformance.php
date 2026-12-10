<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentPerformance extends Model
{
    protected $fillable = [
        'affiliate_account_id',
        'content_code',
        'product_name',
        'hook',
        'video_url',
        'published_at',
        'views',
        'clicks',
        'orders',
        'revenue',
        'commission',
        'production_cost',
        'production_minutes',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'views' => 'integer',
            'clicks' => 'integer',
            'orders' => 'integer',
            'revenue' => 'decimal:2',
            'commission' => 'decimal:2',
            'production_cost' => 'decimal:2',
            'production_minutes' => 'integer',
        ];
    }

    public function affiliateAccount(): BelongsTo
    {
        return $this->belongsTo(AffiliateAccount::class);
    }
}
