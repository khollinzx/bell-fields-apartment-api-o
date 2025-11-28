<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class BookingCampaignDetail extends Model
{
    use HasFactory, HasRepositoryTrait;
    /**
     * @return BelongsTo
     */
    public array $relationships = [
        'apartment'
    ];

    protected static function booted()
    {
        static::saved(function ($detail) {
            static::clearCacheFor($detail);
        });

        static::updated(function ($detail) {
            static::clearCacheFor($detail);
        });

        static::deleted(function ($detail) {
            static::clearCacheFor($detail);
        });
    }

    protected static function clearCacheFor($detail)
    {
        $cachePrice = "campaign_price_apartment_{$detail->apartment_id}";
        $cacheCaution = "campaign_caution_apartment_{$detail->apartment_id}";
        Cache::forget($cachePrice);
        Cache::forget($cacheCaution);
    }

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }
}
