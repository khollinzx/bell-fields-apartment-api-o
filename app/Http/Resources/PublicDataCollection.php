<?php

namespace App\Http\Resources;


use Illuminate\Http\Request;

class PublicDataCollection extends BaseCollection
{

    /**
     * @var mixed|string
     */
    protected mixed $name;

    public function __construct($resource, $name = "data")
    {
        $this->name = $name;

        parent::__construct($resource);
    }

    /**
     * Transform the resource collection into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            $this->name => $this->collection,
            'pagination' => $this->pagination
        ];
    }
}
