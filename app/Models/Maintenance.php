<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Maintenance extends Model
{
    use HasFactory, HasRepositoryTrait;

    /**
     * @return BelongsTo
     */
    public array $relationships = [
        'apartment',
        'priority',
        'condition',
    ];

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }

    public function priority(): BelongsTo
    {
        return $this->belongsTo(PriorityCategory::class, 'priority_category_id');
    }

    public function condition(): BelongsTo
    {
        return $this->belongsTo(ConditionCategory::class, 'condition_category_id');
    }
}
