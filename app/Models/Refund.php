<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    use HasFactory, HasRepositoryTrait;
    /**
     * @return BelongsTo
     */
    public array $relationships = [
        'apartment',
        'admin',
        'booking',
        'bank',
        'payment_provider',
    ];

    /**
     * @return BelongsTo
     */
    public function apartment()
    {
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }

    /**
     * @return BelongsTo
     */
    public function booking()
    {
        return $this->belongsTo(ApartmentBooking::class, 'booking_id');
    }

    /**
     * @return BelongsTo
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'initiator');
    }

    /**
     * @return BelongsTo
     */
    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    /**
     * @return BelongsTo
     */
    public function payment_provider()
    {
        return $this->belongsTo(PaymentProvider::class, 'payment_provider_id');
    }
}
