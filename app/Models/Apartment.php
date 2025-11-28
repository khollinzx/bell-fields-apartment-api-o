<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class Apartment extends Model
{
    use HasFactory, HasRepositoryTrait;

    /**
     * @return BelongsTo
     */
    public array $relationships = [
        'specification',
        'videos',
        'images',
    ];

//    protected $appends

    /**
     * @var string[]
     */
    public $fillable = [
        'name',
        'guest_capacity',
        'description',
        'address',
        'price',
    ];

    /**
     * @return HasOne
     */
    public function specification(): HasOne
    {
        return $this->hasOne(ApartmentSpecification::class);
    }

    /**
     * @return HasMany
     */
    public function videos(): HasMany
    {
        return $this->hasMany(ApartmentVideo::class);
    }

    /**
     * @return HasMany
     */
    public function images(): HasMany
    {
        return $this->hasMany(ApartmentImage::class);
    }

    /**
     * @return HasMany
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(ApartmentBooking::class);
    }

    public function getPriceAttribute() :float|int
    {
        $cacheKey = "campaign_price_apartment_{$this->id}";

        Log::error($cacheKey);

        return Cache::remember($cacheKey, now()->addMinutes(10), function () {
            $campaign = BookingCampaign::where('is_active', 1)->first();
            if (!$campaign) return $this->attributes['price'];

            $campaignStart = Carbon::parse($campaign->start_date);
            $campaignEnd = Carbon::parse($campaign->end_date);

            // No overlap at all
            if (Carbon::now() <= $campaignStart || Carbon::now() >= $campaignEnd)
                return $this->attributes['price'];

            $detail = BookingCampaignDetail::where('booking_campaign_id', $campaign->id)
                ->where('apartment_id', $this->id)
                ->first(['price']);

            return $detail?->price ?? $this->attributes['price'];
        });
    }

    public function getCautionFeeAttribute() :float|int
    {
        $cacheKey = "campaign_caution_apartment_{$this->id}";

        Log::error($cacheKey);

        return Cache::remember($cacheKey, now()->addMinutes(10), function () {
            $campaign = BookingCampaign::where('is_active', 1)->first();
            if (!$campaign) return $this->attributes['caution_fee'];

            $campaignStart = Carbon::parse($campaign->start_date);
            $campaignEnd = Carbon::parse($campaign->end_date);

            // No overlap at all
            if (Carbon::now() <= $campaignStart || Carbon::now() >= $campaignEnd)
                return $this->attributes['caution_fee'];

            $detail = BookingCampaignDetail::where('booking_campaign_id', $campaign->id)
                ->where('apartment_id', $this->id)
                ->first(['caution_fee']);

            return $detail?->caution_fee ?? $this->attributes['caution_fee'];
        });
    }
}
