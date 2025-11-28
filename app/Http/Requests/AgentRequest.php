<?php

namespace App\Http\Requests;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Helpers\Helper;
use App\Helpers\JsonResponseAPI;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class AgentRequest extends BaseFormRequest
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
            case "edit"         : return $this->validateEdit();
            case "create"       : return $this->validateCreate();
            case "update"       : return $this->validateProfile();
            case "change-password"       : return $this->validatePassword();
        }
    }

    /**
     * @return string[]
     */
    private function validateCreate(): array
    {
        return [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|string|email|unique:admins,email,'.$this->customer_id.',id',
            'phone' => 'required|numeric',
        ];
    }

    /**
     * @return string[]
     */
    private function validateEdit(): array
    {
        return [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'phone' => 'required|numeric',
        ];
    }

    /**
     * @return string[]
     */
    private function validateProfile(): array
    {
        return [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'phone' => 'required|numeric',
        ];
    }

    /**
     * @return string[]
     */
    private function validatePassword(): array
    {
        return [
            'password' => 'required|string',
            'confirmed_password' => 'required|string|same:password',
        ];
    }
}
