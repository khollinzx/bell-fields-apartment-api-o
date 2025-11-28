<?php

namespace App\Http\Requests;

use App\Http\Controllers\Controller;
use App\Helpers\CustomError;
use App\Helpers\Helper;
use App\Helpers\JsonResponseAPI;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class BaseFormRequest extends FormRequest
{
    protected Controller $controller;
    /**
     * BaseFormRequest constructor.
     */
   public function __construct()
   {
       parent::__construct();
       $this->controller =  new Controller();
   }

    /**
     * THis overrides the default throwable failed message in json format
     * @param Validator $validator
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        Log::error("Form validation error", [$validator->errors()]);
        throw new HttpResponseException(
            JsonResponseAPI::errorResponse(
                $validator->errors()->first(),
                JsonResponseAPI::$UNPROCESSABLE_ENTITY,
                "Form Error"
            )
        );
    }

    /**
     * @return array
     */
    public function messages(): array
    {
        return CustomError::customErrorMessages();
    }
}
