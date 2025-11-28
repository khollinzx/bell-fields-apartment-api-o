<?php

namespace App\Repositories;

use App\Abstractions\AbstractClasses\BaseRepositoryAbstract;
use App\Helpers\Helper;
use App\Models\EmailProvider;
use App\Models\PaymentProvider;
use App\Models\Transaction;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransactionRepository extends BaseRepositoryAbstract
{

    /**
     * @var string
     */
    protected string $databaseTableName = 'transactions';
    public string $name = 'transactions';

    /**
     * @param Transaction $model
     */
    public function __construct(Transaction $model)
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
     * Load up all the default services already integrated
     *
     * @return void
     */
    public function setPaymentIds(): void
    {
        try {
            DB::transaction(function () {
                collect($this->model::all())->each(function ($value) {
                    Log::error($value->provider);
                    $provider = PaymentProvider::repo()->findSingleByWhereClause(['class' => strtoupper(Utils::searchAndReplace($value->provider, ' ', ''))]);
                    Log::error($provider);
                    if ($provider)
                        Transaction::repo()->updateByIdAndGetBackRecord($value->id, ['payment_provider_id' => $provider->id]);
                });
            });

        } catch (\Exception $exception) { Log::error($exception); }
    }
}
