<?php

namespace App\Http\Resources;

use App\Utils\Utils;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;

class TransformDataResource extends JsonResource
{
    /*
    |--------------------------------------------------------------------------
    | Model Resource Transformer
    |--------------------------------------------------------------------------
    |
    | Instead of creating resources for each or every model created,
    | Use this by passing the required array or objects to be displayed shown you can add it as an array to $requiredObjects
    | and
    | If there are object that aren't required to be displayed or shown in the resources you can add it as an array to $ignoreObjects
    | e.g
    |
    | new TransformDataResource($record, ['name', 'age', 'phone', 'password], ['password'])
    | -------------------------------------------------------------------------
    |
    | public function fetchRecordAndSearchAttributes(array $queries = []): array
    | {
    |   try {
    |        $data = [];
    |        $records    = $this->model::with($this->model->relationships);
    |        $records = Helper::returnFilteredSearchedAndRelationshipWithLike(
    |            $records,
    |            $queries,
    |            ['name']
    |        )->orderByDesc('id')->get();
    |        if (count($records))
    |            collect($records)->each(function ($record) use (&$data, $records) {
    |               $data[] = new TransformDataResource($record, array_keys($record->toArray()));
    |           });
    |       return $data;
    |   } catch (\Exception $exception) {
    |       Log::error($exception);
    |       return [];
    |    }
    | }
    */

    /**
     * @var array
     */
    private array $requiredObjects;

    /**
     * @var array
     */
    private array $ignoreObjects;

    /**
     * @param $resource
     * @param array $requiredObjects
     * @param array $ignoreObjects
     */
    public function __construct($resource, array $requiredObjects = [], array $ignoreObjects = [])
    {
        parent::__construct($resource);
        $this->requiredObjects = $requiredObjects;
        $this->ignoreObjects = $ignoreObjects;
    }

    /**
     *
     * @return object
     */
    public function setObjectResource(): object
    {
        $data = new \stdClass();
        $this->requiredObjects = array_diff($this->requiredObjects, $this->ignoreObjects);
        # convert to an associative array
        $contents = json_decode(json_encode($this->resource), true);
        foreach($contents as $key => $value) {
            if (in_array($key, $this->requiredObjects)) {
                $data->{Utils::convertSnakeCaseToPascalCase($key)} = $value;
            }
        }
        return $data;
    }

    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): \stdClass
    {
        return $this->setObjectResource();
    }
}
