<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    use HasFactory, HasRepositoryTrait;

    /**
     * @return BelongsTo
     */
    public array $relationships = [
        'apartment',
        'category',
        'condition',
    ];

    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(InventoryCategory::class, 'inventory_category_id');
    }

    public function condition(): BelongsTo
    {
        return $this->belongsTo(ConditionCategory::class, 'condition_category_id');
    }
}
