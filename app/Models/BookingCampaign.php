<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Cache;

class BookingCampaign extends Model
{
    use HasFactory, HasRepositoryTrait;
    /**
     * @return BelongsTo
     */
    public array $relationships = [
        'campaign_details',
    ];

    /**
     * @return HasMany
     */
    public function campaign_details(): HasMany
    {
        return $this->hasMany(BookingCampaignDetail::class, 'booking_campaign_id', 'id');
    }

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
        $campaign_details = BookingCampaignDetail::where('booking_campaign_id', $detail->id)->get();
        collect($campaign_details)->each(function ($campaign) {
            $cachePrice = "campaign_price_apartment_{$campaign->apartment_id}";
            $cacheCaution = "campaign_caution_apartment_{$campaign->apartment_id}";
            Cache::forget($cachePrice);
            Cache::forget($cacheCaution);
        });
    }

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }
}
