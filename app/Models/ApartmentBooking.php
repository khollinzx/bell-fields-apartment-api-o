<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ApartmentBooking extends Model
{
    use HasFactory, HasRepositoryTrait;
    /**
     * @return BelongsTo
     */
    public array $relationships = [
        'apartment',
        'admin',
        'break_down',
        'user',
        'agent',
    ];

    protected $fillable = [
        'apartment_id',
        'initiator_id',
//        'agent_id',
    ];

    /**
     * @return BelongsTo
     */
    public function apartment()
    {
        return $this->belongsTo(Apartment::class);
    }

    /**
     * @return BelongsTo
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'initiator_id');
    }

    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasOne
     */
    public function transactions()
    {
        return $this->hasOne(Transaction::class, 'booking_id');
    }

    /**
     * @return HasMany
     */
    public function break_down()
    {
        return $this->hasMany(ApartmentBookingBreakdown::class, 'booking_id');
    }

    /**
     * @return BelongsTo
     */
    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id', 'id');
    }
}
