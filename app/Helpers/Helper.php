<?php


namespace App\Helpers;

use App\Models\Agent;
use App\Models\AgentCustomer;
use App\Models\AgentCustomerPivot;
use App\Models\BoonNetwork;
use App\Models\Merchant;
use App\Models\StudentDataCampaignConfig;
use App\Models\UserRole;
use App\Utils\Utils;
use App\Vendings\DTOs\CampaignDataBundleOutput;
use App\Vendings\DTOs\DataBundleOutputDTO;
use Carbon\Carbon;
use Doctrine\DBAL\Query\QueryBuilder;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use SendGrid\Mail\TypeException;
use stdClass;

/**
 * Class Helper
 * @package App\Services
 */
class Helper
{
    /**
     * @param $query
     * @param array $filters
     * @param array $acceptedFilters
     * @return mixed
     */
    public static function returnFilteredSearchedAndRelationshipWithLike($query, array $filters, array $acceptedFilters): mixed
    {
        #check that the $key exists in the array of $acceptedFilters
        foreach ($filters as $key => $value) {
            $key = (new Utils())::searchAndReplace($key, '-', '.');
            if (in_array($key, $acceptedFilters) && $value)
                if (str_contains($key, '.')) {
                    // If the key contains a dot (.), it indicates a relation
                    $variables = explode('.', $key);
                    $relation = $variables[0];
                    $attribute = $variables[1];

                    $query->whereHas($relation, function ($query) use ($attribute, $value) {
                        $query->where($attribute, 'LIKE', "%$value%");
                    });
                } else {
                    $query->where($key, 'LIKE', "%$value%");
                }
        }
        return $query;
    }

    /**
     * This saves a model records
     * @param Model $model
     * @param array $records
     * @return Model
     */
    public static function saveModelRecord(Model $model, array $records = []): Model
    {
        if(count($records)) {
            foreach ($records as $k => $v)
                $model->$k = $v;

            $model->save();
        }

        return $model::find($model->id);
    }
}
