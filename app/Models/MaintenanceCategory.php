<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceCategory extends Model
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
        'Plumbing',
        'Cleaning',
        'HVAC',
        'Appliance Repair',
        'Electrical',
        'Tiling & Flooring',
        'Structural',
        'Other',
    ];
}
