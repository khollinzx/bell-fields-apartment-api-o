<?php

namespace App\Repositories;

use App\Abstractions\AbstractClasses\BaseRepositoryAbstract;
use App\Helpers\Helper;
use App\Models\ApartmentBooking;
use App\Models\EmailProvider;
use App\Utils\Constants;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApartmentBookingRepository extends BaseRepositoryAbstract
{

    /**
     * @var string
     */
    protected string $databaseTableName = 'apartment_bookings';
    public string $name = 'apartment_bookings';

    /**
     * @param ApartmentBooking $model
     */
    public function __construct(ApartmentBooking $model)
    {
        parent::__construct($model, $this->databaseTableName);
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
     * @param array $queries
     * @return array
     */
    public function fetchRecordsByGroup(array $queries = []): array
    {
        $data = [];
        try {
            $records = DB::table($this->databaseTableName)
                ->select(
                    "apartments.name",
                    "{$this->databaseTableName}.check_in as check_in_date",
                    "{$this->databaseTableName}.check_out as check_out_date",
                )
                ->leftJoin('apartments', "$this->databaseTableName.apartment_id", "=", "apartments.id")
                ->where("{$this->databaseTableName}.status", '=', Constants::BOOKED)
                ->groupBy()
                ->orderBy("check_in_date")
                ->get();
            return collect($records)->groupBy('check_in_date')->map(function ($groupedRecords) {
                return $groupedRecords->all();
            })->toArray();
        } catch (\Exception $exception) {
            Log::error($exception);
            return $data;
        }
    }
}
