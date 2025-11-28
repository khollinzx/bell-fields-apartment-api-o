<?php

namespace App\Http\Requests;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use App\Models\User;
use App\Helpers\Helper;
use App\Helpers\JsonResponseAPI;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class ApartmentRequest extends BaseFormRequest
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
        if(in_array(basename($this->url()), [])) {
            # validate header
            if(!$this->hasHeader('Content-Type') || $this->header('Content-Type') !== 'application/json')
                throw new HttpResponseException(JsonResponseAPI::errorResponse( 'Include Content-Type and set the value to: application/json in your header.', ResponseAlias::HTTP_BAD_REQUEST));
        }
        switch (basename($this->url())) {
            case "create"       : return $this->validateDetails();
            case "change_cover_image"       : return $this->validateChangeImageDetails();
            case "update"       : return $this->validateEditDetails();
        }
    }

    /**
     * @return string[]
     */
    private function validateDetails(): array
    {
        return [
            'name' => [
                "required",
                "string",
                function ($attribute, $value, $fail) {
                    $apartment = Apartment::where('name', $value)->first();
                    if($apartment) {
                        return $fail("Sorry, an apartment with that name already exists.");
                    }
                }
            ],
            'cover_image' => "required|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
            'guest_capacity' => "required|integer",
            'description' => "sometimes|string",
            'price' => "required|integer",
            'address' => "required|string",
            'no_of_bedroom' => "required|integer",
            'no_of_bathroom' => "required|integer",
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
            'name' => [
                "required",
                "string",
                function ($attribute, $value, $fail) {
                    $apartment = Apartment::where('name', $value)
                        ->where('id', '!=', $this->apartment_id)->first();
                    if($apartment) {
                        return $fail("Sorry, an apartment with that name already exists.");
                    }
                }
            ],
            'guest_capacity' => "required|integer",
            'description' => "sometimes|string",
            'price' => "required|integer",
            'address' => "required|string",
            'no_of_bedroom' => "required|integer",
            'no_of_bathroom' => "required|integer",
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
    private function validateChangeImageDetails(): array
    {
        return [
            'cover_image' => "required|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
        ];
    }

}
