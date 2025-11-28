<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApartmentSpecification extends Model
{
    use HasFactory, HasRepositoryTrait;

    public array $relationships = [
        'apartment',
    ];

    public $fillable = [
        'no_of_bedroom',
        'no_of_bathroom',
//        'no_of_sqft',
        'has_laundry',
        'has_gym',
        'has_air_conditioning',
        'has_wifi',
        'has_kitchen',
        'has_parking_space',
        'has_swimming_pool',
        'has_lounge',
        'has_security',
        'apartment_id',
    ];

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }
}
