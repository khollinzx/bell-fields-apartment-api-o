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

class BookingCampaignRequest extends BaseFormRequest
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
        if(in_array(basename($this->url()), ['update', 'change-password'])) {
            # validate header
            if(!$this->hasHeader('Content-Type') || $this->header('Content-Type') !== 'application/json')
                throw new HttpResponseException(JsonResponseAPI::errorResponse( 'Include Content-Type and set the value to: application/json in your header.', ResponseAlias::HTTP_BAD_REQUEST));
        }
        switch (basename($this->url())) {
            case "create"       : return $this->validateCreate();
            case "update"       : return $this->validateEdit();
        }
    }

    /**
     * @return string[]
     */
    private function validateCreate(): array
    {
        return [
            'name' => "required|string",
            'description' => "nullable|string",
            'start_date' => "required|string|date_format:Y-m-d|after_or_equal:today",
            'end_date' => "required|string|date_format:Y-m-d|after_or_equal:start_date",
        ];
    }

    /**
     * @return string[]
     */
    private function validateEdit(): array
    {
        return [
            'name' => "required|string",
            'description' => "nullable|string",
            'start_date' => "required|string|date_format:Y-m-d|after_or_equal:today",
            'end_date' => "required|string|date_format:Y-m-d|after_or_equal:start_date",
        ];
    }
}
