<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cancellation extends Model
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
        [
            "name" => "Free Cancellation",
            "slug" => "full-refund",
            "percentage" => 0,
        ],
        [
            "name" => "30% Penalty Charge",
            "slug" => "thirty-percentage-fee-charge",
            "percentage" => 30,
        ],
        [
            "name" => "Same Day Cancellation for Single Booking",
            "slug" => "same-day-cancellation-for-single-booking",
            "percentage" => 5,
        ],
        [
            "name" => "Same Day Cancellation For Multiple Booking",
            "slug" => "same-day-cancellation-for-multiple-booking",
            "percentage" => 10,
        ],
        [
            "name" => "Early Departure Cancellation Without Breaking",
            "slug" => "early-departure-fee-without-breaking",
            "percentage" => 7,
        ],
        [
            "name" => "Early Departure Cancellation With Breaking",
            "slug" => "early-departure-fee-with-breaking",
            "percentage" => 10,
        ],
    ];
}
