<?php

namespace App\Repositories;

use App\Abstractions\AbstractClasses\BaseRepositoryAbstract;
use App\Helpers\Helper;
use App\Models\Apartment;
use App\Models\EmailProvider;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApartmentRepository extends BaseRepositoryAbstract
{

    /**
     * @var string
     */
    protected string $databaseTableName = 'apartments';
    public string $name = 'apartments';

    /**
     * @param Apartment $model
     */
    public function __construct(Apartment $model)
    {
        parent::__construct($model, $this->databaseTableName);
    }

    /**
     * Load up all the default services already integrated
     *
     * @return void
     */
    public function initialise(): void
    {
        try {
            DB::transaction(function () {
                foreach ($this->model::$defaultValues as $value) {
                    if (! $this->findSingleByWhereClause(['class' => strtoupper(Utils::searchAndReplace($value, ' ', ''))]))
                        $this->createModel([
                            'name' => $value,
                            'class' => strtoupper(Utils::searchAndReplace($value, ' ', '')),
                        ]);
                }
            });

        } catch (\Exception $exception) { Log::error($exception); }
    }

    /**
     * this find record by else where
     * @param string $column
     * @param int $recordId
     * @param array $queries
     * @return mixed
     */
    public function findByWhereNot(string $column, int $recordId, array $queries)
    {
        return $this->model::where($column, '!=', $recordId)->where($queries)->sharedLock()->first();
    }

    /**
     * @param array $queries
     * @return Model|null
     */
    public function findByWhere(array $queries): ?Model
    {
        return $this->model::with($this->model->relationships)->where($queries)->sharedLock()->first();
    }

    /**
     * @param array $queries
     * @return Builder[]|Collection
     */
    public function getByWhere(array $queries): Collection|array
    {
        return $this->model::with($this->model->relationships)->where($queries)->sharedLock()->orderByDesc('id')->get();
    }

    /**
     * @return mixed
     */
    public function fetchRecordAndSearchAttributes(array $queries = [])
    {
        try {
            $data = [];
            $records    = $this->model::with($this->model->relationships);
            $records = Helper::returnFilteredSearchedAndRelationshipWithLike(
                $records,
                $queries,
                []
            )->get();
            if (count($records))
                collect($records)->each(function ($record) use (&$data) {
                    $data[] = ($record);
                });
            return $data;
        } catch (\Exception $exception) { Log::error($exception); return []; }
    }

    /**
     * @return mixed
     */
    public function queryRecordByAttributes(array $queries = []): array
    {
        try {
            $data = [];
            if (is_null($queries))
                $records = $this->model::with($this->model->relationships)->orderBy('id', 'desc')->get();
            else $records = $this->model::with($this->model->relationships)->where($queries)->orderBy('id', 'desc')->get();
            if (count($records)) {
                collect($records)->each( function ($record) use (&$data) {
                    $data[] = ($record);
                });
            }
            return $data;
        } catch (\Exception $exception) { Log::error($exception); return []; }
    }
}
