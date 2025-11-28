<?php

namespace App\Models;

use App\Traits\HasRepositoryTrait;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmailProvider extends Model
{
    use HasFactory, HasRepositoryTrait;

    protected $fillable = [
        'name'
    ];

    /**
     * @return BelongsTo
     */
    public array $relationships = [
    ];

    /**
     * @var string
     */
    protected string $databaseTableName = 'email_providers';
    public string $name = 'email_providers';


    /**
     * @return mixed
     */
    public function getClassName(): string
    {
        return $this->attributes['class'];
    }

    /**
     * @return mixed
     */
    public function isActive(): int
    {
        return $this->attributes['is_active'];
    }



    /**
     *
     * @var array
     */
    public static array $defaultValues = [
        [
            'name' => 'Php Mailer'
        ],
        [
            'name' => 'Sendgrid'
        ]
    ];
}
