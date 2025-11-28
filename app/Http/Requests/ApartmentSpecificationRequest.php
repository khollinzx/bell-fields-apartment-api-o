<?php

namespace App\Http\Requests;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Helpers\Helper;
use App\Helpers\JsonResponseAPI;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class ApartmentSpecificationRequest extends BaseFormRequest
{

    public function __construct( protected Controller $controller )
    {
        parent::__construct();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        if(in_array(basename($this->url()), ['update', 'change-password', 'create'])) {
            # validate header
            if(!$this->hasHeader('Content-Type') || $this->header('Content-Type') !== 'application/json')
                throw new HttpResponseException(JsonResponseAPI::errorResponse( 'Include Content-Type and set the value to: application/json in your header.', ResponseAlias::HTTP_BAD_REQUEST));
        }
        switch (basename($this->url())) {
            case "update":
            case "create"       : return $this->validateDetails();
        }
    }

    /**
     * @return string[]
     */
    private function validateDetails(): array
    {
        return [
            'no_of_bedroom' => "required|integer",
            'no_of_bathroom' => "required|integer",
            'no_of_sqft' => "required|integer",
            'has_laundry' => "required|boolean",
            'has_gym' => "required|boolean",
            'has_air_conditioning' => "required|boolean",
            'has_wifi' => "required|boolean",
            'has_kitchen' => "required|boolean",
            'has_parking_space' => "required|boolean",
            'has_swimming_pool' => "required|boolean",
            'has_lounge' => "required|boolean",
            'has_security' => "required|boolean",
        ];
    }

    /**
     * @return string[]
     */
    private function validateEditDetails(): array
    {
        return [
            'no_of_bedroom' => "required|integer",
            'no_of_bathroom' => "required|integer",
            'no_of_sqft' => "required|integer",
            'has_laundry' => "required|boolean",
            'has_gym' => "required|boolean",
            'has_air_conditioning' => "required|boolean",
            'has_wifi' => "required|boolean",
            'has_kitchen' => "required|boolean",
            'has_parking_space' => "required|boolean",
            'has_swimming_pool' => "required|boolean",
            'has_lounge' => "required|boolean",
            'has_security' => "required|boolean",
        ];
    }

}
