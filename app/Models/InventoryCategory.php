<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryCategory extends Model
{
    use HasFactory, HasRepositoryTrait;

    /**
     * @return BelongsTo
     */
    public array $relationships = [
    ];

    /**
     *
     * @var array
     */
    public static array $defaultValues = [
        'Furniture',
        'Appliances',
        'Kitchen-wares',
        'Electronics',
        'Bedding',
        'Bathroom',
        'Cleaning',
    ];
}
