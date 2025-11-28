<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleATour extends Model
{
    use HasFactory, HasRepositoryTrait;

    public array $relationships = [
    ];
}
