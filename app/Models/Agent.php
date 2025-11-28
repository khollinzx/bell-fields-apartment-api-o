<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class Agent extends Model
{
    use HasFactory, Notifiable, HasRepositoryTrait, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'address',
        'referral_code',
        'bvn',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * @return BelongsTo
     */
    public array $relationships = [];

    /**
     *
     * @var array
     */
    public static array $defaultValues = [
        [
            "first_name" => "Tobiloba",
            "last_name" => "Balogun",
            "email" => "tobiloba.balogun@bellfieldsapartments.africa",
            "password" => "Balogun",
            "password" => "Balogun",
        ]
    ];
}
